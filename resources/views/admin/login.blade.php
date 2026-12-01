@extends('admin.layout')
@section('title', 'Log in')
@section('content')
<main class="a-login">
    <div class="a-panel">
        <h1>{{ setting('brand_name', config('app.name')) }} admin</h1>
        <form method="post" action="{{ route('admin.login.attempt') }}" novalidate>
            @csrf
            <div class="a-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username" autofocus
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')<p class="a-error" id="email-error">{{ $message }}</p>@enderror
            </div>
            <div class="a-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <div class="a-field">
                <label class="a-check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            </div>
            <button class="a-btn" type="submit">Log in</button>
        </form>
    </div>
</main>
@endsection
