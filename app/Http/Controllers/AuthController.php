<?php

namespace App\Http\Controllers;

use App\Models\LoginAudit;
use App\Models\MfaChallenge;
use App\Models\User;
use App\Notifications\NewDeviceLoginNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('register');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function showMfaVerify()
    {
        return view('mfa-verify');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:15'],
        ]);

        $this->validatePasswordNotCompromised($request->password);

        $user = User::create([
            'name' => $request->name,
            'email' => strtolower(trim($request->email)),
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('verification.notice')
            ->with('success', 'Tu cuenta fue creada. Ahora verifica tu correo para continuar.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($request->email));
        $password = $request->password;

        if (!Auth::attempt(['email' => $email, 'password' => $password])) {
            Log::warning('Intento fallido de login', [
                'email' => $email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            LoginAudit::create([
                'email' => $email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'failed',
                'reason' => 'Credenciales inválidas',
            ]);

            return back()->withErrors([
                'login' => 'Las credenciales no son válidas.',
            ])->withInput();
        }

        $request->session()->regenerate();

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (!$user) {
            return back()->withErrors([
                'login' => 'No se pudo autenticar al usuario.',
            ]);
        }

        if (!$user->hasVerifiedEmail()) {
            Auth::logout();

            LoginAudit::create([
                'email' => $email,
                'user_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'blocked',
                'reason' => 'Correo no verificado',
            ]);

            return back()->withErrors([
                'login' => 'Debes verificar tu correo antes de ingresar.',
            ]);
        }

        if ($user->isAdmin() && !$user->mfa_enabled) {
            Auth::logout();

            LoginAudit::create([
                'email' => $email,
                'user_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'blocked',
                'reason' => 'Administrador sin MFA habilitada',
            ]);

            return back()->withErrors([
                'login' => 'La cuenta administradora requiere MFA habilitada.',
            ]);
        }

        if ($user->mfa_enabled) {
            $code = (string) random_int(100000, 999999);

            MfaChallenge::where('user_id', $user->id)->delete();

            MfaChallenge::create([
                'user_id' => $user->id,
                'code' => Hash::make($code),
                'expires_at' => now()->addMinutes(5),
            ]);

            Log::info("Código MFA para {$user->email}: {$code}");

            LoginAudit::create([
                'email' => $user->email,
                'user_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'mfa_required',
                'reason' => 'Segundo factor requerido',
            ]);

            session(['mfa_user_id' => $user->id]);

            Auth::logout();

            return redirect('/mfa/verify');
        }

        LoginAudit::create([
            'email' => $user->email,
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => 'success',
            'reason' => 'Inicio de sesión correcto',
        ]);

        $this->handleLoginMetadata($request, $user);

        return redirect('/perfil');
    }

    public function verifyMfa(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $userId = session('mfa_user_id');

        if (!$userId) {
            return redirect('/login')->withErrors([
                'login' => 'Sesión MFA inválida.',
            ]);
        }

        $challenge = MfaChallenge::where('user_id', $userId)->latest()->first();

        if (!$challenge || now()->greaterThan($challenge->expires_at)) {
            LoginAudit::create([
                'user_id' => $userId,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'failed',
                'reason' => 'Código MFA expirado',
            ]);

            return redirect('/login')->withErrors([
                'login' => 'El código MFA expiró.',
            ]);
        }

        if (!Hash::check($request->code, $challenge->code)) {
            LoginAudit::create([
                'user_id' => $userId,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'failed',
                'reason' => 'Código MFA incorrecto',
            ]);

            return back()->withErrors([
                'code' => 'Código MFA incorrecto.',
            ]);
        }

        /** @var \App\Models\User $user */
        $user = User::findOrFail($userId);

        Auth::login($user);
        $request->session()->regenerate();

        $challenge->delete();
        session()->forget('mfa_user_id');

        LoginAudit::create([
            'email' => $user->email,
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => 'success',
            'reason' => 'Inicio de sesión exitoso con MFA',
        ]);

        $this->handleLoginMetadata($request, $user);

        return redirect('/perfil');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Sesión cerrada.');
    }

    private function handleLoginMetadata(Request $request, User $user): void
    {
        $isNewDevice = $this->isNewDevice($request, $user);

        $user->update([
            'last_login_ip' => $request->ip(),
            'last_login_user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        if ($isNewDevice) {
            $user->notify(new NewDeviceLoginNotification(
                $request->ip(),
                (string) $request->userAgent()
            ));

            LoginAudit::create([
                'email' => $user->email,
                'user_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'new_device',
                'reason' => 'Inicio de sesión desde nuevo dispositivo',
            ]);
        }
    }

    private function isNewDevice(Request $request, User $user): bool
    {
        return $user->last_login_ip !== $request->ip()
            || $user->last_login_user_agent !== (string) $request->userAgent();
    }

    private function validatePasswordNotCompromised(string $password): void
    {
        $compromised = [
            '123456789',
            'password123456',
            'qwertyuiop12345',
            'admin1234567890',
            '123456789123456',
            'admin',
            'laschivas',
            '111111111111111',
            'qazwsxedcrfvtgb',
        ];

        if (in_array(strtolower($password), $compromised, true)) {
            throw ValidationException::withMessages([
                'password' => 'La contraseña elegida no es segura.',
            ]);
        }
    }
}