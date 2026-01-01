@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Panel Admina</h1>
    <p class="text-gray-600 mt-2">Zarządzaj treścią kompendium Arena Albionu</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-sm font-medium text-gray-600">Liczba przedmiotów</h2>
                <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Item::count() }}</p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.items.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                Zobacz wszystkie →
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-sm font-medium text-gray-600">Dodaj przedmiot</h2>
                <p class="text-sm text-gray-500 mt-1">Utwórz nowy wpis</p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.items.create') }}" class="text-green-600 hover:text-green-800 text-sm font-medium">
                Dodaj nowy →
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-sm font-medium text-gray-600">Kategorie</h2>
                <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Item::distinct('category')->count('category') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
