@extends('layouts.app')

@section('content')
<div class="space-y-10">
    
    <div class="relative bg-gradient-to-r from-gray-800 to-indigo-950 rounded-3xl overflow-hidden shadow-2xl border border-gray-700/50 p-8 sm:p-12">
        <div class="relative z-10 max-w-2xl">
            <h1 class="text-4xl sm:text-5xl font-black tracking-tight text-white mb-4">
                Wydruki 3D na miarę <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400">Twojej wyobraźni</span>
            </h1>
            <p class="text-gray-300 text-base sm:text-lg mb-6 leading-relaxed">
                Witaj w <strong class="text-indigo-400">mgt space</strong>! Tworzymy precyzyjne figurki, praktyczne organizery oraz elastyczne części mechaniczne z materiałów PLA, PETG i TPU. 
            </p>
        </div>
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-800 pb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-100">Nasze Wydruki 3D</h2>
            <p class="text-gray-400 text-sm mt-1">Przeglądaj gotowe projekty lub znajdź coś dla siebie</p>
        </div>

        <form action="{{ route('home') }}" method="GET" class="flex w-full md:w-auto max-w-md gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Szukaj po nazwie lub opisie..." 
                   class="w-full md:w-64 bg-gray-950 border border-gray-700 rounded-lg px-4 py-2 text-sm text-gray-200 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
            
            @if($search)
                <a href="{{ route('home') }}" class="bg-gray-800 hover:bg-gray-700 text-gray-300 px-3 py-2 rounded-lg text-sm flex items-center justify-center transition">
                    Wyczyść
                </a>
            @endif

            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2 rounded-lg text-sm transition">
                Szukaj
            </button>
        </form>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-12 bg-gray-800/30 border border-gray-800 rounded-2xl">
            <p class="text-gray-400 text-lg">Nie znaleziono produktów spełniających kryteria wyszukiwania.</p>
            <a href="{{ route('home') }}" class="text-indigo-400 hover:underline mt-2 inline-block text-sm">Pokaż wszystkie produkty</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($products as $product)
                <div class="bg-gray-800 rounded-2xl overflow-hidden shadow-lg border border-gray-700/60 flex flex-col justify-between hover:border-indigo-500/50 transition duration-300">
                    
                    <div class="h-48 bg-gradient-to-br from-gray-900 to-gray-800 flex items-center justify-center border-b border-gray-700 relative">
                        <span class="text-gray-600 font-mono text-xs tracking-widest uppercase">mgt space 3D PRINT</span>
                        <span class="absolute top-4 right-4 bg-gray-900/80 backdrop-blur-sm px-2.5 py-1 rounded-full text-xs font-semibold {{ $product->stock > 0 ? 'text-green-400' : 'text-red-400' }}">
                            {{ $product->stock > 0 ? 'Dostępny: ' . $product->stock . ' szt.' : 'Brak na stanie' }}
                        </span>
                    </div>

                    <div class="p-6 flex-grow flex flex-col justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-gray-100 mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-400 text-sm line-clamp-3 leading-relaxed mb-4">
                                {{ $product->description }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-gray-700/50 flex items-center justify-between">
                            <div>
                                <span class="text-xs text-gray-500 uppercase block tracking-wider">Cena</span>
                                <span class="text-2xl font-black text-indigo-400">{{ number_format($product->price, 2, ',', ' ') }} zł</span>
                            </div>

                            @auth
                                @if($product->stock > 0)
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition transform active:scale-95 shadow-md">
                                            Do koszyka
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="bg-gray-700 text-gray-500 font-bold py-2 px-4 rounded-lg text-sm cursor-not-allowed">
                                        Niedostępny
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="bg-gray-950 hover:bg-gray-900 text-gray-400 border border-gray-700 font-medium py-2 px-3 rounded-lg text-xs transition text-center">
                                    Zaloguj się, aby kupić
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10 bg-gray-800/40 p-4 rounded-xl border border-gray-800">
            {{ $products->appends(['search' => $search])->links() }}
        </div>
    @endif

</div>
@endsection