@extends('layouts.app')
@section('title', 'Log In')
@section('content')
<section class="auth-layout" aria-label="Account sign in">
    <aside class="auth-aside">
        <a class="auth-aside-brand" href="{{ route('login') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                    <path d="M4 8.5 12 4l8 4.5-8 4.5L4 8.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M7 10.2v4.4c2.8 2.1 7.2 2.1 10 0v-4.4M20 9v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span><strong>Training Institute</strong><small>Learning portal</small></span>
        </a>
        <div class="auth-aside-copy">
            <p class="eyebrow">Built for better learning</p>
            <h2>Everything your institute needs, in one place.</h2>
            <p>Keep courses organized, care for your student community, and make every learning journey count.</p>
        </div>
        <p class="auth-aside-note">A thoughtful space for teaching and growth.</p>
    </aside>

    <div class="auth-card">
        <div class="auth-heading">
            <p class="eyebrow">Welcome back</p>
            <h1>Log in to your account</h1>
            <p>Enter your details to continue to your learning workspace.</p>
        </div>
        @include('partials.errors')
        <form class="auth-form" action="{{ route('login.store') }}" method="POST">
            @csrf
            <div class="field">
                <label for="email">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="you@institute.com" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" placeholder="Enter your password" required>
            </div>
            <label class="checkbox-field">
                <input type="checkbox" name="remember" value="1">
                <span>Remember me</span>
            </label>
            <button class="auth-submit" type="submit">Log in</button>
        </form>
        <p class="auth-switch">New to the institute? <a href="{{ route('register') }}">Create an account</a></p>
    </div>
</section>
@endsection
