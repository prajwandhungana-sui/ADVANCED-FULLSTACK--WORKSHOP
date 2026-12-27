@extends('layouts.app')
@section('title', 'Log In')
@section('content')
<section class="mx-auto grid w-full max-w-4xl grid-cols-1 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl md:grid-cols-2" aria-label="Account sign in">
    <aside class="hidden flex-col justify-between bg-slate-900 p-8 text-white md:flex lg:p-12">
        <a class="flex items-center gap-3" href="{{ route('login') }}">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-white text-slate-900" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                    <path d="M4 8.5 12 4l8 4.5-8 4.5L4 8.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M7 10.2v4.4c2.8 2.1 7.2 2.1 10 0v-4.4M20 9v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span><strong>Training Institute</strong><small>Learning portal</small></span>
        </a>
        <div class="my-auto">
            <p class="text-xs font-bold uppercase tracking-widest text-blue-300">Built for better learning</p>
            <h2 class="mt-3 text-3xl font-bold leading-tight lg:text-4xl">Everything your institute needs, in one place.</h2>
            <p class="mt-4 text-sm leading-7 text-slate-300">Keep courses organized, care for your student community, and make every learning journey count.</p>
        </div>
        <p class="text-sm text-slate-400">A thoughtful space for teaching and growth.</p>
    </aside>

    <div class="flex flex-col justify-center p-6 sm:p-8">
        <div class="mb-6">
            <p class="text-xs font-bold uppercase tracking-widest text-blue-700">Welcome back</p>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">Log in to your account</h1>
            <p class="mt-2 text-sm text-slate-500">Enter your details to continue to your learning workspace.</p>
        </div>
        @include('partials.errors')
        <form class="grid gap-4" action="{{ route('login.store') }}" method="POST">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="email">Email address</label>
                <input class="block w-full rounded-md border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="you@institute.com" required autofocus>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="password">Password</label>
                <input class="block w-full rounded-md border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="password" type="password" name="password" autocomplete="current-password" placeholder="Enter your password" required>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input class="h-4 w-4 accent-blue-600" type="checkbox" name="remember" value="1">
                <span>Remember me</span>
            </label>
            <button class="mt-2 min-h-11 cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" type="submit">Log in</button>
        </form>
        <p class="mt-5 text-center text-sm text-slate-500">New to the institute? <a class="font-semibold text-blue-700 hover:underline" href="{{ route('register') }}">Create an account</a></p>
    </div>
</section>
@endsection
