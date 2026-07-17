@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-800 pb-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-100">Katalog Produktów</h2>
            <p class="text-gray-400 text-sm mt-1">Lista wszystkich wydruków 3D dostępnych w ofercie</p>
        </div>
        <a href="{{ route('moderator.products.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-5 rounded-xl text-sm transition shadow-md">
            + Dodaj nowy produkt
        </a>
    </div>

    <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-950 text-gray-400 text-xs uppercase tracking-wider border-b border-gray-700">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Nazwa wydruku</th>
                        <th class="px-6 py-4">Cena</th>
                        <th class="px-6 py-4">Magazyn</th>
                        <th class="px-6 py-4 text-right">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 text-sm text-gray-200">
                    @foreach($products as $product)
                        <tr class="hover:bg-gray-700/30 transition">
                            <td class="px-6 py-4 font-mono text-gray-500">{{ $product->id }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-100">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-indigo-400 font-bold">{{ number_format($product->price, 2, ',', ' ') }} zł</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->stock > 0 ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                                    {{ $product->stock }} szt.
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('moderator.products.show', $product->id) }}" class="text-blue-400 hover:underline text-xs">Pokaż</a>
                                <a href="{{ route('moderator.products.edit', $product->id) }}" class="text-yellow-400 hover:underline text-xs">Edytuj</a>
                                <form action="{{ route('moderator.products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Czy na pewno chcesz usunąć ten produkt z katalogu?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:underline text-xs">Usuń</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection