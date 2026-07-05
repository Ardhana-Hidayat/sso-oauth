<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Authorize - SSO OAuth Testing</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-sm">
        <h1 class="text-xl font-semibold mb-1">Izinkan Akses</h1>
        <p class="text-gray-500 text-sm mb-4">
            <strong>{{ $client->name }}</strong> ingin mengakses akun kamu ({{ $user->email }}).
        </p>

        @unless (empty($scopes))
            <ul class="text-sm text-gray-600 list-disc pl-5 mb-4">
                @foreach ($scopes as $scope)
                    <li>{{ $scope->description }}</li>
                @endforeach
            </ul>
        @endunless

        <form method="POST" action="{{ route('passport.authorizations.approve') }}">
            @csrf
            <input type="hidden" name="client_id" value="{{ $client->id }}" />
            <input type="hidden" name="auth_token" value="{{ $authToken }}" />
            <button type="submit" class="w-full bg-blue-600 text-white rounded-lg py-2 mb-2 hover:bg-blue-700">
                Authorize
            </button>
        </form>

        <form method="POST" action="{{ route('passport.authorizations.deny') }}">
            @csrf
            <input type="hidden" name="client_id" value="{{ $client->id }}" />
            <input type="hidden" name="auth_token" value="{{ $authToken }}" />
            <input type="hidden" name="_method" value="DELETE" />
            <button type="submit" class="w-full border border-gray-300 rounded-lg py-2 hover:bg-gray-50">
                Deny
            </button>
        </form>
    </div>
</body>
</html>