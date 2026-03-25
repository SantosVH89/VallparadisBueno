<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Mostra el formulari de login
     * Si l'usuari ja està autenticat, redirigim al dashboard
     */
    public function showLogin()
    {
        // Si ja tenim una sessió activa, no cal mostrar el formulari
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Processa la petició de login (Inici de sessió)
     * Valida les credencials i crea la sessió de Laravel
     */
    public function login(Request $request)
    {
        // Validem que ens arriben les dades necessàries
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Intentem fer el login amb les credencials proporcionades
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Si és correcte, regenerem la sessió per seguretat (evita session fixation)
            $request->session()->regenerate();

            // Redirigim al dashboard
            return redirect()->intended(route('dashboard'));
        }

        // Si falla, tornem enrere amb un missatge d'error
        return back()->withErrors([
            'email' => 'Les credencials proporcionades no són correctes.',
        ])->onlyInput('email');
    }

    /**
     * Tanca la sessió de l'usuari i el redirigeix al login
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidem la sessió i regenerem el token per seguretat
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
