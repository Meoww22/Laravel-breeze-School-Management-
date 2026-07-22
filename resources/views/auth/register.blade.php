@extends('layouts.app')

@section('title')
    <title>Register Here</title>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
<link rel="icon" type="image/png" href="{{ asset('graduation.png') }}">
@endpush

@section('content')

    <div class="page-wrapper">
        <div class="register-card">
            <h1>Register</h1>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="field">
                    <label>Name</label>
                    <input type="text" name="name" value="{{ old('name') }}">
                    @error('name') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}">
                    @error('email') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password">
                    @error('password') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation">
                </div>

                <button type="submit">Register</button>
            </form>

            <p class="login-link">
                Already have an account?
                <a href="{{ route('login') }}">Login here</a>
            </p>
        </div>
    </div>
@endsection
