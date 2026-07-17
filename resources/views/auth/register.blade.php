@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-[60vh]">
    <div class="w-full max-w-md bg-gray-800 rounded-2xl shadow-xl border border-gray-700 p-8">
        <h2 class="text-3xl font-extrabold text-center mb-6 text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-500">
            Załóż konto
        </h2>
        <p class="text-gray-400 text-sm text-center mb-8">Dołącz do społeczności druku 3D w mgt space</p>

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Imię i Nazwisko -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Imię i Nazwisko</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full bg-gray-950 border border-gray-700 rounded-lg px-4 py-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                @error('name')
                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Adres E-mail</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full bg-gray-950 border border-gray-700 rounded-lg px-4 py-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                @error('email')
                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Hasło -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Hasło</label>
                <input type="password" name="password" id="password" class="w-full bg-gray-950 border border-gray-700 rounded-lg px-4 py-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                @error('password')
                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Potwierdzenie hasła -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Potwierdź hasło</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full bg-gray-950 border border-gray-700 rounded-lg px-4 py-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
            </div>

            <!-- Przycisk rejestracji -->
            <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-3 rounded-lg shadow-md transition transform active:scale-95">
                Zarejestruj się
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-400">
            Masz już konto? <a href="{{ route('login') }}" class="text-indigo-400 hover:underline">Zaloguj się</a>
        </div>
    </div>
</div>
@endsection