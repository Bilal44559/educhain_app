<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Educhain Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen text-gray-800">

    <nav class="bg-white shadow mb-6">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="text-xl font-bold text-indigo-700">
                Educhain
            </div>

            <div class="flex items-center space-x-6">
                @auth
                    @if (auth()->user()->role === 'publisher_admin')
                        <a href="{{ route('preferences') }}" class="text-sm font-medium hover:text-indigo-600">Preferences</a>
                        <a href="{{ route('notifications.send') }}" class="text-sm font-medium hover:text-indigo-600">Send
                            Notification</a>
                    @elseif(auth()->user()->role === 'student')
                        <a href="{{ route('preferences') }}"
                            class="text-sm font-medium hover:text-indigo-600">Preferences</a>
                    @endif

                    @php
                        $unreadCount = \App\Models\Notification::where('user_id', auth()->id())
                            ->where('read', false)
                            ->count();
                    @endphp

                    <a href="{{ route('notifications.index') }}" class="relative">
                        🔔
                        @if ($unreadCount > 0)
                            <span
                                class="absolute -top-1 -right-1 bg-red-600 text-white text-xs px-1.5 rounded-full">{{ $unreadCount }}</span>
                        @endif
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-sm font-medium text-red-500 hover:text-red-700">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4">
        @yield('content')
    </main>

</body>

</html>
