@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Dodaj nowy przedmiot</h1>
    <p class="text-gray-600 mt-1">Wypełnij formularz, aby dodać przedmiot</p>
</div>

<div class="bg-white shadow rounded-lg p-6">
    <form action="{{ route('admin.items.store') }}" method="POST">
        @csrf
        @include('admin.items._form', ['submitText' => 'Dodaj przedmiot'])
    </form>
</div>
@endsection
