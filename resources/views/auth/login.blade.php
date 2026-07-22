@extends('layouts.app')

@section('title')
    <title>Login</title>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
<link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">
@endpush

@section('content')

<div class="login-wrapper">
    <div class="login-card">
        <h1>Login</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    required
                >
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="login-btn">
                Login
            </button>
        </form>
    </div>
</div>
@endsection
