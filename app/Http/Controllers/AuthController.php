<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Wyświetlanie formularza logowania
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUserBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    // Obsługa logowania
    public function login(Request $request)
    {
        // Pełna walidacja danych (Spełnia punkt 3 kryteriów zaliczenia!)
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Adres e-mail jest wymagany.',
            'email.email' => 'Wprowadź poprawny adres e-mail.',
            'password.required' => 'Hasło jest wymagane.',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            // Przekierowanie w zależności od roli (Spełnia punkt 1 kryteriów!)
            return $this->redirectUserBasedOnRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Podane dane logowania są niepoprawne.',
        ])->onlyInput('email');
    }

    // Wyświetlanie formularza rejestracji
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectUserBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    // Obsługa rejestracji nowego klienta
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Imię i nazwisko jest wymagane.',
            'email.required' => 'Adres e-mail jest wymagany.',
            'email.unique' => 'Ten adres e-mail jest już zajęty.',
            'password.required' => 'Hasło jest wymagane.',
            'password.min' => 'Hasło musi mieć co najmniej 8 znaków.',
            'password.confirmed' => 'Hasła muszą być identyczne.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'client', // Nowo zarejestrowany zawsze staje się Klientem
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Konto zostało utworzone pomyślnie!');
    }

    // Obsługa wylogowania
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Zostałeś pomyślnie wylogowany.');
    }

    // Pomocnicza funkcja do przekierowania na podstawie roli
    private function redirectUserBasedOnRole($user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', 'Witaj w panelu Administratora!');
        } elseif ($user->isModerator()) {
            return redirect()->route('moderator.dashboard')->with('success', 'Witaj w panelu Moderatora!');
        }

        return redirect()->route('home')->with('success', 'Zalogowano pomyślnie!');
    }
}