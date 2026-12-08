@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="card">
    <div class="header"><h1>Register</h1></div>
    @include('partials.errors')
    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <div class="field">
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="new-password" required>
        </div>
        <div class="field">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
        </div>
        <button type="submit">Register</button>
    </form>
</div>
@endsection
