@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-gray-800 rounded-2xl shadow-xl border border-gray-700 p-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-100">Karta Techniczna Produktu</h2>

    <div class="space-y-4 text-sm">
        <div class="grid grid-cols-3 border-b border-gray-700 pb-3">
            <span class="text-gray-400 font-medium">ID produktu:</span>
            <span class="col-span-2 font-mono text-gray-300">{{ $product->id }}</span>
        </div>
        <div class="grid grid-cols-3 border-b border-gray-700 pb-3">
            <span class="text-gray-400 font-medium">Nazwa modelu:</span>
            <span class="col-span-2 text-gray-100 font-bold text-base">{{ $product->name }}</span>
        </div>
        <div class="grid grid-cols-3 border-b border-gray-700 pb-3">
            <span class="text-gray-400 font-medium">Cena detaliczna:</span>
            <span class="col-span-2 text-xl font-black text-indigo-400">{{ number_format($product->price, 2, ',', ' ') }} zł</span>
        </div>
        <div class="grid grid-cols-3 border-b border-gray-700 pb-3">
            <span class="text-gray-400 font-medium">Dostępność:</span>
            <span class="col-span-2 text-gray-300">{{ $product->stock }} sztuk na magazynie</span>
        </div>
        <div class="flex flex-col border-b border-gray-700 pb-4">
            <span class="text-gray-400 font-medium mb-1">Opis techniczny:</span>
            <p class="text-gray-300 bg-gray-950/40 p-4 rounded-xl border border-gray-700/50 leading-relaxed">{{ $product->description }}</p>
        </div>
    </div>

    <div class="flex justify-end space-x-3 pt-6 mt-2">
        <a href="{{ route('moderator.products.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg text-xs transition">
            Powrót do listy
        </a>
        <a href="{{ route('moderator.products.edit', $product->id) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-2 px-4 rounded-lg text-xs transition">
            Edytuj model
        </a>
    </div>
</div>
@endsection