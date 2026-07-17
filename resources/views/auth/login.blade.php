@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-[60vh]">
    <div class="w-full max-w-md bg-gray-800 rounded-2xl shadow-xl border border-gray-700 p-8">
        <h2 class="text-3xl font-extrabold text-center mb-6 text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-500">
            Witaj ponownie!
        </h2>
        <p class="text-gray-400 text-sm text-center mb-8">Zaloguj się do swojego konta mgt space</p>

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf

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

            <!-- Zapamiętaj mnie -->
            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="rounded bg-gray-950 border-gray-700 text-indigo-600 focus:ring-indigo-500">
                <label for="remember" class="ml-2 text-sm text-gray-400">Zapamiętaj mnie</label>
            </div>

            <!-- Przycisk zaloguj -->
            <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-3 rounded-lg shadow-md transition transform active:scale-95">
                Zaloguj się
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-400">
            Nie masz konta? <a href="{{ route('register') }}" class="text-indigo-400 hover:underline">Zarejestruj się</a>
        </div>
    </div>
</div>
@endsection