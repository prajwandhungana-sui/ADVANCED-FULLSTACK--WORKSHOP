@extends('layouts.app')
@section('title', 'Log In')
@section('content')
<div class="card">
    <div class="header"><h1>Log In</h1></div>
    @include('partials.errors')
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>
        </div>
        <div class="field">
            <label><input type="checkbox" name="remember" value="1" style="width:auto"> Remember me</label>
        </div>
        <button type="submit">Log In</button>
    </form>
</div>
@endsection
