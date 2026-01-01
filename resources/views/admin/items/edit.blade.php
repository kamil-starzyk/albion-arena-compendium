@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Edytuj przedmiot</h1>
    <p class="text-gray-600 mt-1">Zaktualizuj informacje o przedmiocie</p>
</div>

<div class="bg-white shadow rounded-lg p-6">
    <form action="{{ route('admin.items.update', $item) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.items._form', ['submitText' => 'Zaktualizuj przedmiot'])
    </form>
</div>
@endsection
