@extends('layouts.app')

@section('content')
<div class="bg-white p-6 max-w-3xl mx-auto rounded shadow">
    <h2 class="text-xl font-bold mb-4">Send Manual Notification</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('notifications.send.submit') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-1 font-medium">Notification Type</label>
            <select name="type" class="w-full border px-3 py-2 rounded">
                @foreach($types as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Target Users</label>
            <select name="target" class="w-full border px-3 py-2 rounded">
                <option value="all">All Students</option>
                <option value="selected">Select Users (coming soon)</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Send Mode</label>
            <select name="mode" class="w-full border px-3 py-2 rounded">
                <option value="instant">Instant</option>
                <option value="schedule">Schedule</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Schedule Time (optional)</label>
            <input type="datetime-local" name="schedule_time" class="w-full border px-3 py-2 rounded">
        </div>

        <div class="text-right">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Send Notification
            </button>
        </div>
    </form>
</div>
@endsection
