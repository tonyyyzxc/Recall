@php
    $user = auth()->user();
    $parts = preg_split('/\s+/', trim($user->name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $initials = collect($parts)->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
@endphp
<aside class="rc-sidebar" aria-label="Sidebar">
    <div class="rc-sidebar-top">
        <a href="{{ route('dashboard') }}" class="rc-brand" aria-label="Recall dashboard">
            <span class="rc-logo-mark"><x-icon name="bolt" /></span>
            <span class="rc-wordmark">Recall</span>
        </a>
    </div>

    <nav class="rc-nav" aria-label="Main navigation">
        <a href="{{ route('dashboard') }}" class="rc-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <x-icon name="dashboard" />
            Dashboard
        </a>
        <a href="{{ route('subjects.index') }}" class="rc-nav-link {{ request()->routeIs('subjects.*', 'topics.*', 'notes.*') ? 'is-active' : '' }}" @if (request()->routeIs('subjects.*', 'topics.*', 'notes.*')) aria-current="page" @endif>
            <x-icon name="book" />
            Subjects
        </a>
        <a href="{{ route('quizzes.index') }}" class="rc-nav-link {{ request()->routeIs('quizzes.*') ? 'is-active' : '' }}" @if (request()->routeIs('quizzes.*')) aria-current="page" @endif>
            <x-icon name="quiz" />
            Quizzes
        </a>
        <a href="{{ route('progress.index') }}" class="rc-nav-link {{ request()->routeIs('progress.*') ? 'is-active' : '' }}" @if (request()->routeIs('progress.*')) aria-current="page" @endif>
            <x-icon name="progress" />
            Progress
        </a>
    </nav>

    <div class="rc-sidebar-bottom">
        <div class="rc-profile" data-profile-menu>
            <button type="button" class="rc-user-card rc-profile-trigger" data-profile-toggle aria-expanded="false" aria-controls="sidebar-profile-menu" aria-label="Account menu for {{ $user->name }}">
                <span class="rc-avatar" aria-hidden="true">{{ $initials }}</span>
                <span class="rc-user-meta">
                    <span class="rc-user-name">{{ $user->name }}</span>
                    <span class="rc-user-plan">Free plan</span>
                </span>
                <span class="rc-profile-chevron" aria-hidden="true">
                    <x-icon name="chevron-right" />
                </span>
            </button>

            <div id="sidebar-profile-menu" class="rc-profile-dropup" data-profile-dropup aria-hidden="true" inert>
                <button type="button" class="rc-theme-row" data-recall-theme-toggle aria-label="Toggle dark mode">
                    <span class="rc-theme-row-icon">
                        <x-icon name="moon" class="rc-theme-moon" />
                        <x-icon name="sun" class="rc-theme-sun" />
                    </span>
                    <span class="rc-theme-row-label">Toggle theme</span>
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rc-signout">
                        <x-icon name="logout" />
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
