@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-4">Your Notifications</h2>

        @if ($notifications->isEmpty())
            <p class="text-gray-500">No notifications yet.</p>
        @else
            <ul class="space-y-4">
                @foreach ($notifications as $notification)
                    <li class="border p-4 rounded {{ $notification->read ? 'bg-gray-100' : 'bg-blue-50' }}">
                        <h3 class="font-semibold text-indigo-700">{{ $notification->title }}</h3>
                        <p class="text-gray-700">{{ $notification->body }}</p>
                        <small class="text-gray-500">{{ $notification->created_at->diffForHumans() }}</small>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
