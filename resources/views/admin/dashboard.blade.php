@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="border-b border-gray-800 pb-4">
        <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-orange-500">
            Panel Administratora
        </h1>
        <p class="text-gray-400 text-sm mt-1">Główne centrum zarządzania aplikacją mgt space</p>
    </div>

    <!-- Karty statystyk/skrótów -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Zarządzanie użytkownikami -->
        <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 shadow-lg flex flex-col justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-100 mb-2">Baza Użytkowników</h3>
                <p class="text-gray-400 text-sm leading-relaxed mb-4">
                    Przeglądaj, edytuj uprawnienia, dodawaj nowych członków zespołu oraz zarządzaj kontami klientów (Pełna funkcjonalność CRUD).
                </p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white font-semibold text-center py-2.5 px-4 rounded-xl transition">
                Zarządzaj użytkownikami &rarr;
            </a>
        </div>

        <!-- Szybki skrót do produktów -->
        <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 shadow-lg flex flex-col justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-100 mb-2">Asortyment Sklepu</h3>
                <p class="text-gray-400 text-sm leading-relaxed mb-4">
                    Jako Administrator masz również pełny wgląd w produkty 3D oraz stany magazynowe w panelu moderacji.
                </p>
            </div>
            <a href="{{ route('moderator.dashboard') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold text-center py-2.5 px-4 rounded-xl transition">
                Przejdź do produktów &rarr;
            </a>
        </div>
    </div>
</div>
@endsection