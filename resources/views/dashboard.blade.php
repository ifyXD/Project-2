@extends('layouts.app')

@section('title', 'Dashboard - Potato Kitchen')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-4">Welcome to Your Dashboard!</h1>
    <p class="text-gray-700 mb-6">
        Hello <span class="font-semibold">{{ auth()->user()->name }}</span>, you've successfully logged in to Potato Kitchen.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-amber-50 border border-amber-200 rounded-lg p-6">
            <h2 class="text-xl font-semibold text-amber-900 mb-2">Your Account</h2>
            <p class="text-amber-700">
                <strong>Email:</strong> {{ auth()->user()->email }}
            </p>
        </div>

        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
            <h2 class="text-xl font-semibold text-green-900 mb-2">Member Since</h2>
            <p class="text-green-700">
                {{ auth()->user()->created_at->format('F j, Y') }}
            </p>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h2 class="text-xl font-semibold text-blue-900 mb-2">Status</h2>
            <p class="text-blue-700">
                ✓ Active
            </p>
        </div>
    </div>

    <div class="mt-8 p-6 bg-gradient-to-r from-amber-100 to-orange-100 rounded-lg border border-amber-300">
        <h2 class="text-2xl font-bold text-amber-900 mb-2">🥔 Welcome to Potato Kitchen!</h2>
        <p class="text-amber-800">
            Your account has been successfully created and you're now logged in. Feel free to explore and enjoy our delicious potato recipes and cooking tips!
        </p>
    </div>
</div>
@endsection
