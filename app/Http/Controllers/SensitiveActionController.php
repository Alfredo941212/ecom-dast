<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class SensitiveActionController extends Controller
{
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'confirmed', 'min:15'],
        ]);

        /** @var \App\Models\User $user */
        $user = User::findOrFail(Auth::id());

        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'La contraseña actual no es correcta.',
            ]);
        }

        $compromised = [
            '123456789',
            'password123456',
            'qwertyuiop12345',
            'admin1234567890',
            '123456789123456',
        ];

        if (in_array(strtolower($request->new_password), $compromised, true)) {
            throw ValidationException::withMessages([
                'new_password' => 'La nueva contraseña no es segura.',
            ]);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Contraseña actualizada correctamente.');
    }
}