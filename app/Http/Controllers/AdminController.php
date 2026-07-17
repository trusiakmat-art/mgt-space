<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Wyświetlenie pulpitu Admina
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // LIST: Wyświetlenie wszystkich użytkowników
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    // READ: Szczegóły jednego użytkownika
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    // CREATE: Formularz dodawania nowego użytkownika
    public function create()
    {
        return view('admin.users.create');
    }

    // STORE: Zapisanie nowego użytkownika z formularza (z walidacją!)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:client,moderator,admin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Użytkownik został pomyślnie dodany.');
    }

    // EDIT: Formularz edycji użytkownika
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // UPDATE: Zapisanie zmodyfikowanych danych (z walidacją!)
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:client,moderator,admin',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        // Jeśli wpisano nowe hasło, zmień je
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Dane użytkownika zostały zaktualizowane.');
    }

    // DELETE: Usunięcie użytkownika z bazy
    public function destroy(User $user)
    {
        // Zabezpieczenie: Administrator nie może usunąć samego siebie!
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'Nie możesz usunąć własnego konta!');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Użytkownik został pomyślnie usunięty.');
    }
}