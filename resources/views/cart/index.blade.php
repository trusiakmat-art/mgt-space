@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="border-b border-gray-800 pb-4">
        <h2 class="text-2xl font-bold text-gray-100">Twój Koszyk Zakupowy</h2>
        <p class="text-gray-400 text-sm mt-1">Przeglądaj wybrane modele przed sfinalizowaniem zamówienia</p>
    </div>

    @if(empty($cart))
        <div class="text-center py-12 bg-gray-800/30 border border-gray-800 rounded-2xl">
            <p class="text-gray-400 text-lg">Twój koszyk jest obecnie pusty.</p>
            <a href="{{ route('home') }}" class="text-indigo-400 hover:underline mt-2 inline-block text-sm">&larr; Powrót do sklepu</a>
        </div>
    @else
        <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-950 text-gray-400 text-xs uppercase tracking-wider border-b border-gray-700">
                            <th class="px-6 py-4">Produkt</th>
                            <th class="px-6 py-4">Cena jednostkowa</th>
                            <th class="px-6 py-4">Ilość</th>
                            <th class="px-6 py-4">Suma</th>
                            <th class="px-6 py-4 text-right">Akcje</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700 text-sm text-gray-200">
                        @foreach($cart as $id => $item)
                            <tr class="hover:bg-gray-700/30 transition">
                                <td class="px-6 py-4 font-semibold text-gray-100">{{ $item['name'] }}</td>
                                <td class="px-6 py-4 text-gray-300">{{ number_format($item['price'], 2, ',', ' ') }} zł</td>
                                <td class="px-6 py-4">
                                    <span class="bg-gray-950 px-3 py-1.5 rounded-lg border border-gray-700 font-mono">
                                        {{ $item['quantity'] }} szt.
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-indigo-400 font-bold">
                                    {{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} zł
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:underline text-xs">Usuń z koszyka</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Podsumowanie finansowe i akcja -->
            <div class="bg-gray-950/60 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between border-t border-gray-700 gap-4">
                <div>
                    <span class="text-xs text-gray-400 uppercase tracking-wider block">Łączna kwota do zapłaty</span>
                    <span class="text-2xl font-black text-indigo-400">{{ number_format($total, 2, ',', ' ') }} zł</span>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-gray-400 hover:text-white text-sm transition">Kontynuuj zakupy</a>
                    <form action="{{ route('cart.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-xl text-sm transition shadow-md">
                            Złóż zamówienie (Kupuję i płacę)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection