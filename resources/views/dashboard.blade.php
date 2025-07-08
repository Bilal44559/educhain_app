@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-2">Welcome, {{ Auth::user()->name }}</h1>
        <p class="text-gray-600">Role: {{ Auth::user()->role }}</p>
    </div>
@endsection
