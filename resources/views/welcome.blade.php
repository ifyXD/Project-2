<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Potato Kitchen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-b from-amber-50 to-orange-50">
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-amber-600">🥔 Potato Kitchen</span>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <span class="text-gray-700">Welcome, {{ auth()->user()->name }}</span>
                        <a href="{{ route('dashboard') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded">Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900">Login</a>
                        <a href="{{ route('register') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-4">🥔 Welcome to Potato Kitchen</h1>
            <p class="text-xl text-gray-600 mb-8">Your favorite destination for delicious potato recipes and cooking tips!</p>

            @guest
                <div class="space-x-4">
                    <a href="{{ route('login') }}" class="inline-block bg-amber-600 hover:bg-amber-700 text-white px-8 py-3 rounded-lg font-semibold transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="inline-block bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold transition">
                        Sign Up
                    </a>
                </div>
            @else
                <a href="{{ route('dashboard') }}" class="inline-block bg-amber-600 hover:bg-amber-700 text-white px-8 py-3 rounded-lg font-semibold transition">
                    Go to Dashboard
                </a>
            @endguest
        </div>

        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                <h2 class="text-2xl font-bold text-amber-600 mb-3">🍟 Recipes</h2>
                <p class="text-gray-600">Discover our collection of delicious potato recipes from around the world.</p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                <h2 class="text-2xl font-bold text-amber-600 mb-3">👨‍🍳 Cooking Tips</h2>
                <p class="text-gray-600">Learn expert cooking techniques and tips to perfect your potato dishes.</p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                <h2 class="text-2xl font-bold text-amber-600 mb-3">🌟 Community</h2>
                <p class="text-gray-600">Join our community of potato enthusiasts and share your creations.</p>
            </div>
        </div>
    </main>
</body>
</html>
