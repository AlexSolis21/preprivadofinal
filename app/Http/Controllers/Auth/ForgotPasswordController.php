<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => ['required','email']]);

        // Si no vamos a enviar correos, generamos un token y mostramos el enlace al usuario.
        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors(['email' => 'No se encontró un usuario con ese correo.']);
        }

    // Generar token de restablecimiento
    // Usar el facade Password para crear el token directamente
    $token = Password::createToken($user);

        // Construir enlace de restablecimiento (mostrar al usuario en pantalla)
        $link = route('restablecer-contrasena.form', $token) . '?email=' . urlencode($user->email);

        return back()->with('reset_link', $link)->with('status', 'Enlace de restablecimiento generado. Úsalo inmediatamente.');
    }
}
