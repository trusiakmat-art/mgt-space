@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-gray-800 rounded-2xl shadow-xl border border-gray-700 p-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-100">Karta Użytkownika</h2>

    <div class="space-y-4 text-sm">
        <div class="grid grid-cols-3 border-b border-gray-700 pb-3">
            <span class="text-gray-400 font-medium">ID konta:</span>
            <span class="col-span-2 font-mono text-gray-300">{{ $user->id }}</span>
        </div>
        <div class="grid grid-cols-3 border-b border-gray-700 pb-3">
            <span class="text-gray-400 font-medium">Imię i Nazwisko:</span>
            <span class="col-span-2 text-gray-100 font-bold">{{ $user->name }}</span>
        </div>
        <div class="grid grid-cols-3 border-b border-gray-700 pb-3">
            <span class="text-gray-400 font-medium">Adres E-mail:</span>
            <span class="col-span-2 text-gray-300">{{ $user->email }}</span>
        </div>
        <div class="grid grid-cols-3 border-b border-gray-700 pb-3">
            <span class="text-gray-400 font-medium">Rola systemowa:</span>
            <span class="col-span-2">
                <span class="bg-red-500/10 text-red-400 border border-red-500/20 px-2 py-0.5 rounded text-xs font-bold">{{ $user->role }}</span>
            </span>
        </div>
        <div class="grid grid-cols-3 pb-3">
            <span class="text-gray-400 font-medium">Data utworzenia:</span>
            <span class="col-span-2 text-gray-400">{{ $user->created_at }}</span>
        </div>
    </div>

    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-700 mt-6">
        <a href="{{ route('admin.users.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg text-xs transition">
            Powrót do listy
        </a>
        <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-2 px-4 rounded-lg text-xs transition">
            Edytuj dane
        </a>
    </div>
</div>
@endsection