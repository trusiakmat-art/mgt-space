@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-800 pb-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-100">Zarządzanie Użytkownikami</h2>
            <p class="text-gray-400 text-sm mt-1">Lista wszystkich zarejestrowanych kont w systemie</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-5 rounded-xl text-sm transition shadow-md">
            + Dodaj użytkownika
        </a>
    </div>

    <!-- Tabela -->
    <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-950 text-gray-400 text-xs uppercase tracking-wider border-b border-gray-700">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Imię i Nazwisko</th>
                        <th class="px-6 py-4">E-mail</th>
                        <th class="px-6 py-4">Rola</th>
                        <th class="px-6 py-4 text-right">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 text-sm text-gray-200">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-700/30 transition">
                            <td class="px-6 py-4 font-mono text-gray-500">{{ $user->id }}</td>
                            <td class="px-6 py-4 font-semibold">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-gray-400">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold 
                                    @if($user->isAdmin()) bg-red-500/20 text-red-400 border border-red-500/30
                                    @elseif($user->isModerator()) bg-blue-500/20 text-blue-400 border border-blue-500/30
                                    @else bg-gray-900 text-gray-400 border border-gray-700 @endif">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="text-blue-400 hover:underline text-xs">Pokaż</a>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="text-yellow-400 hover:underline text-xs">Edytuj</a>
                                
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Czy na pewno chcesz usunąć tego użytkownika?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:underline text-xs">Usuń</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection