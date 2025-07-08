@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded shadow max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold mb-4">Notification Preferences</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('preferences.save') }}">
            @csrf

            <div class="space-y-6">
                @foreach ($types as $type => $meta)
                    @php
                        $pref = $preferences[$type] ?? null;
                    @endphp
                    <div class="border p-4 rounded bg-gray-50">
                        <h3 class="text-lg font-semibold">{{ $meta['title'] }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $meta['description'] }}</p>

                        <div class="flex items-center space-x-4">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="preferences[{{ $type }}][in_app]"
                                    @checked($pref?->in_app ?? true) class="mr-2">
                                In-App
                            </label>

                            <label class="inline-flex items-center">
                                <input type="checkbox" name="preferences[{{ $type }}][email]"
                                    @checked($pref?->email ?? false) class="mr-2">
                                Email
                            </label>

                            <label class="inline-flex items-center">
                                <input type="checkbox" name="preferences[{{ $type }}][enabled]"
                                    @checked($pref?->enabled ? true : false) class="mr-2">
                                Enable {{ $meta['title'] }}
                            </label>

                            <label class="inline-flex items-center">
                                <span class="mr-2">Frequency:</span>
                                <select name="preferences[{{ $type }}][frequency]"
                                    class="border rounded px-2 py-1 text-sm">
                                    @foreach (['immediate', 'daily', 'weekly'] as $freq)
                                        <option value="{{ $freq }}"
                                            {{ ($pref?->frequency ?? 'immediate') === $freq ? 'selected' : '' }}>
                                            {{ ucfirst($freq) }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 text-right">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded">
                    Save Preferences
                </button>
            </div>
        </form>
    </div>
@endsection
