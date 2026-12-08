<header class="site-header">
    <div class="nav-inner">
        <a class="brand" href="{{ auth()->check() ? route('courses.index') : route('login') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                    <path d="M4 8.5 12 4l8 4.5-8 4.5L4 8.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M7 10.2v4.4c2.8 2.1 7.2 2.1 10 0v-4.4M20 9v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="brand-copy">
                <strong>Training Institute</strong>
                <small>Learning portal</small>
            </span>
        </a>

        <nav class="nav-actions" aria-label="Primary navigation">
            @guest
                <a class="nav-link" href="{{ route('login') }}">Log in</a>
                <a class="button button-small" href="{{ route('register') }}">Create account</a>
            @endguest

            @auth
                <div class="primary-nav">
                    <a class="nav-link @if(request()->routeIs('courses.*')) is-active @endif" href="{{ route('courses.index') }}">Courses</a>
                    <a class="nav-link @if(request()->routeIs('students.*')) is-active @endif" href="{{ route('students.index') }}">Students</a>
                </div>
                <span class="nav-divider" aria-hidden="true"></span>
                <span class="user-chip">
                    <span class="user-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="user-name">{{ auth()->user()->name }}</span>
                </span>
                <form class="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="logout-button" type="submit">Log Out</button>
                </form>
            @endauth
        </nav>
    </div>
</header>
