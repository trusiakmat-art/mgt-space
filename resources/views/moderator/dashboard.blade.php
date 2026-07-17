@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="border-b border-gray-800 pb-4">
        <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-500">
            Panel Moderacji Asortymentu
        </h1>
        <p class="text-gray-400 text-sm mt-1">Zarządzanie produktami i stanami magazynowymi sklepu mgt space</p>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 shadow-lg flex flex-col justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-100 mb-2">Katalog Wydruków 3D</h3>
                <p class="text-gray-400 text-sm leading-relaxed mb-4">
                    Dodawaj nowe modele, aktualizuj ceny, modyfikuj opisy oraz kontroluj dostępność sztuk na magazynie (pełna obsługa operacji CRUD).
                </p>
            </div>
            <a href="{{ route('moderator.products.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold text-center py-2.5 px-4 rounded-xl transition md:w-max">
                Zarządzaj produktami &rarr;
            </a>
        </div>
    </div>
</div>
@endsection