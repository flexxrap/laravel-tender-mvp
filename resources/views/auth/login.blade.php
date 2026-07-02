@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Log in</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<div class="error">{{ $message }}</div>@enderror

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password')<div class="error">{{ $message }}</div>@enderror

            <p><button type="submit" class="btn">Log in</button></p>
        </form>
        <p class="muted">No account? <a href="{{ route('register') }}">Register</a></p>
    </div>
@endsection
