@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Register</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
            @error('name')<div class="error">{{ $message }}</div>@enderror

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<div class="error">{{ $message }}</div>@enderror

            <label for="role">I am a</label>
            <select id="role" name="role" required>
                <option value="supplier" @selected(old('role') === 'supplier')>Supplier</option>
                <option value="client" @selected(old('role') === 'client')>Client</option>
            </select>
            @error('role')<div class="error">{{ $message }}</div>@enderror

            <label for="company_name">Company name (for clients)</label>
            <input id="company_name" name="company_name" value="{{ old('company_name') }}">
            @error('company_name')<div class="error">{{ $message }}</div>@enderror

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password')<div class="error">{{ $message }}</div>@enderror

            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>

            <p><button type="submit" class="btn">Create account</button></p>
        </form>
    </div>
@endsection
