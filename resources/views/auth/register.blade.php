@extends('layouts.app')
@section('title', 'Register')
@section('content')
<section class="auth-layout" aria-label="Create an account">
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
            <p class="eyebrow">Make room to grow</p>
            <h2>Great learning starts with a great community.</h2>
            <p>Join your institute workspace to create courses and support students at every step.</p>
        </div>
        <p class="auth-aside-note">A thoughtful space for teaching and growth.</p>
    </aside>

    <div class="auth-card">
        <div class="auth-heading">
            <p class="eyebrow">Get started</p>
            <h1>Create your account</h1>
            <p>Set up your staff account to access the institute workspace.</p>
        </div>
        @include('partials.errors')
        <form class="auth-form" action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="field">
                <label for="name">Full name</label>
                <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Your name" required>
            </div>
            <div class="field">
                <label for="email">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="you@institute.com" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" placeholder="At least 8 characters" required>
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" placeholder="Enter it again" required>
            </div>
            <button class="auth-submit" type="submit">Create account</button>
        </form>
        <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
    </div>
</section>
@endsection
