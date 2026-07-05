<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SSO OAuth Testing</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        <div class="text-center mb-6">
            <div class="inline-block bg-green-100 text-green-700 text-sm font-medium px-3 py-1 rounded-full mb-3">
                Login berhasil
            </div>
            @if ($user->avatar)
                <img src="{{ $user->avatar }}" alt="Avatar" class="w-16 h-16 rounded-full mx-auto mb-3">
            @endif
            <h1 class="text-xl font-semibold">{{ $user->name }}</h1>
            <p class="text-gray-500">{{ $user->email }}</p>
        </div>

        <dl class="text-sm space-y-2 border-t pt-4">
            <div class="flex justify-between">
                <dt class="text-gray-500">User ID (lokal)</dt>
                <dd class="font-mono">{{ $user->id }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Google ID</dt>
                <dd class="font-mono">{{ $user->google_id }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Role (custom claim)</dt>
                <dd class="font-mono">{{ $user->role }}</dd>
            </div>
        </dl>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="w-full border border-gray-300 rounded-lg py-2 hover:bg-gray-50 transition">
                Logout
            </button>
        </form>
    </div>
</body>
</html>