@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-gray-800 rounded-2xl shadow-xl border border-gray-700 p-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-100">Edytuj Użytkownika: <span class="text-red-400">{{ $user->name }}</span></h2>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-2">Imię i Nazwisko</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-gray-950 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-100 focus:ring-2 focus:ring-red-500 focus:outline-none">
            @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-2">Adres E-mail</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full bg-gray-950 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-100 focus:ring-2 focus:ring-red-500 focus:outline-none">
            @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-2">Rola w systemie</label>
            <select name="role" class="w-full bg-gray-950 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-100 focus:ring-2 focus:ring-red-500 focus:outline-none">
                <option value="client" {{ old('role', $user->role) == 'client' ? 'selected' : '' }}>Client (Klient)</option>
                <option value="moderator" {{ old('role', $user->role) == 'moderator' ? 'selected' : '' }}>Moderator</option>
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin (Administrator)</option>
            </select>
            @error('role') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="bg-gray-950/50 p-4 rounded-xl border border-gray-700/50">
            <label class="block text-sm font-medium text-gray-300 mb-2">Zmień hasło (Opcjonalnie)</label>
            <input type="password" name="password" placeholder="Pozostaw puste, aby nie zmieniać" class="w-full bg-gray-950 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-100 focus:ring-2 focus:ring-red-500 focus:outline-none">
            @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-700">
            <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-white text-sm">Anuluj</a>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-xl text-sm transition shadow-md">
                Zaktualizuj dane
            </button>
        </div>
    </form>
</div>
@endsection