<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin login | {{ setting('brand_name', config('app.name')) }}</title>
    <link rel="icon" href="{{ asset('favicon-32.png') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-brand p-4">
    <form method="POST" action="{{ route('admin.login.attempt') }}" class="w-full max-w-sm space-y-4 rounded-2xl bg-white p-8 shadow-2xl" novalidate>
        @csrf
        <h1 class="text-center text-[32px]">Admin login</h1>
        @if (session('status'))<p class="rounded-lg border border-green-300 bg-green-50 p-3 text-sm text-green-900" role="status">{{ session('status') }}</p>@endif
        <x-admin.field name="email" type="email" label="Email" required autocomplete="username" id="login" />
        <x-admin.field name="password" type="password" label="Password" required autocomplete="current-password" id="login" />
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="accent-brand"> Keep me signed in</label>
        <x-admin.button type="submit" class="w-full" variant="secondary">Sign in</x-admin.button>
    </form>
</body>
</html>
