<header class="sticky top-0 z-40 border-b border-slate-200 bg-slate-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between md:py-4 lg:px-8">
        <a class="flex items-center gap-3 no-underline" href="{{ auth()->check() ? route('courses.index') : route('login') }}">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-blue-600" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                    <path d="M4 8.5 12 4l8 4.5-8 4.5L4 8.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M7 10.2v4.4c2.8 2.1 7.2 2.1 10 0v-4.4M20 9v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="grid leading-tight">
                <strong class="text-sm md:text-base">Training Institute</strong>
                <small class="mt-1 text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-slate-400">Learning portal</small>
            </span>
        </a>

        <nav class="flex flex-wrap items-center gap-1 md:flex-nowrap md:gap-2" aria-label="Primary navigation">
            @guest
                <a class="rounded-md px-3 py-2 text-sm font-medium text-slate-200 hover:bg-slate-800" href="{{ route('login') }}">Log in</a>
                <a class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-500" href="{{ route('register') }}">Create account</a>
            @endguest

            @auth
                <div class="flex items-center gap-1">
                    <a class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('courses.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800' }}" href="{{ route('courses.index') }}">Courses</a>
                    <a class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('students.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800' }}" href="{{ route('students.index') }}">Students</a>
                </div>
                <span class="hidden h-7 w-px bg-slate-700 md:block" aria-hidden="true"></span>
                <span class="hidden items-center gap-2 text-sm text-slate-300 lg:flex">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-slate-800 text-xs font-bold" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="max-w-32 truncate">{{ auth()->user()->name }}</span>
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="cursor-pointer rounded-md border border-slate-700 px-3 py-2 text-sm font-medium text-slate-200 hover:bg-slate-800" type="submit">Log Out</button>
                </form>
            @endauth
        </nav>
    </div>
</header>
