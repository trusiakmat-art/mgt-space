<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mgt space - Sklep z wydrukami 3D</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 flex flex-col min-screen min-h-screen">

    <nav class="bg-gray-800 border-b border-gray-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-black tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-500">
                        mgt space
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition">Sklep</a>
                    
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-md text-sm font-medium transition">Panel Admina</a>
                        @endif

                        @if(Auth::user()->isModerator() || Auth::user()->isAdmin())
                            <a href="{{ route('moderator.dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm font-medium transition">Panel Moderatora</a>
                        @endif

                        <a href="{{ route('cart.index') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition flex items-center space-x-1.5 bg-gray-900/40 border border-gray-700/50 rounded-xl">
                            <span>🛒 Koszyk</span>
                            @if(session()->has('cart') && count(session('cart')) > 0)
                                <span class="bg-indigo-600 text-white text-xs px-2 py-0.5 rounded-full font-bold">
                                    {{ count(session('cart')) }}
                                </span>
                            @endif
                        </a>

                        <span class="text-gray-400 text-sm">Zalogowany jako: <strong class="text-gray-200">{{ Auth::user()->name }}</strong> ({{ Auth::user()->role }})</span>
                        
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-400 hover:text-red-400 text-sm font-medium transition">Wyloguj</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-300 hover:text-white text-sm font-medium transition">Zaloguj się</a>
                        <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium transition">Zarejestruj się</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 w-full">
        @if(session('success'))
            <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-lg shadow-md mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-lg shadow-md mb-4">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        @yield('content')
    </main>

    <footer class="bg-gray-800 border-t border-gray-700 py-6">
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-500 text-sm">
            &copy; 2026 mgt space. Wszystkie prawa zastrzeżone. Projekt na zaliczenie - Uniwersytet WSB Merito Poznań.
        </div>
    </footer>

</body>
</html>