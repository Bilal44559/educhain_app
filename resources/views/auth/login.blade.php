<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Educhain | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-md rounded px-10 py-8 w-full max-w-sm">
        <h2 class="text-2xl font-bold text-center mb-6 text-indigo-700">Educhain Login</h2>

        @if ($errors->any())
            <div class="mb-4">
                <ul class="text-red-600 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:border-indigo-400"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-medium mb-1">Password</label>
                <input type="password" name="password"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:border-indigo-400"
                    required>
            </div>

            <div class="mb-6">
                <button type="submit"
                    class="w-full bg-indigo-600 text-white font-semibold py-2 rounded hover:bg-indigo-700 transition">
                    Login
                </button>
            </div>
        </form>
    </div>

</body>

</html>
