@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Przeszukaj Przedmioty</h1>
        <p class="text-gray-600">Znajdź przedmioty z gry Arena Albionu</p>
    </div>

    <div class="mb-8">
        <div class="max-w-2xl mx-auto">
            <input
                type="text"
                id="search-input"
                placeholder="Wpisz nazwę lub kategorię przedmiotu..."
                class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >
        </div>
    </div>

    <div id="loading" class="text-center hidden">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900"></div>
        <p class="mt-2 text-gray-600">Wyszukiwanie...</p>
    </div>

    <div id="no-results" class="text-center text-gray-600 hidden">
        <p>Nie znaleziono przedmiotów.</p>
    </div>

    <div id="results" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    </div>
</div>
@endsection
