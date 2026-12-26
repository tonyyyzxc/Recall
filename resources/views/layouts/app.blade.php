<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F4F6FA">
    <title>@yield('title', 'Dashboard') · Recall</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var forced = new URLSearchParams(window.location.search).get('theme');
                var saved = localStorage.getItem('recall-theme');
                var theme = (forced === 'dark' || forced === 'light') ? forced : saved;
                document.documentElement.dataset.theme = theme === 'dark' ? 'dark' : 'light';
            } catch (error) {
                document.documentElement.dataset.theme = 'light';
            }

            try {
                if (sessionStorage.getItem('recall-chat-open') === 'true') {
                    document.documentElement.classList.add('rc-chat-open');
                }
            } catch (error) {
                // Chat state is restored by the app script when session storage is available.
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="recall-app">
    <a class="rc-skip" href="#main">Skip to content</a>

    @include('partials.sidebar')

    <div class="rc-main">
        <header class="rc-mobile-bar">
            <div class="rc-mobile-top">
                <a href="{{ route('dashboard') }}" class="rc-brand" aria-label="Recall dashboard">
                    <span class="rc-logo-mark"><x-icon name="bolt" /></span>
                    <span class="rc-wordmark">Recall</span>
                </a>
                <div class="rc-mobile-actions">
                    <button type="button" class="rc-icon-btn rc-theme-btn" data-recall-theme-toggle aria-label="Toggle dark mode">
                        <x-icon name="moon" class="rc-theme-moon" />
                        <x-icon name="sun" class="rc-theme-sun" />
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rc-btn rc-btn-ghost rc-btn-sm">Sign out</button>
                    </form>
                </div>
            </div>
            <nav aria-label="Mobile navigation" class="rc-mobile-nav">
                <a href="{{ route('dashboard') }}" class="rc-mobile-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Dashboard</a>
                <a href="{{ route('subjects.index') }}" class="rc-mobile-link {{ request()->routeIs('subjects.*', 'topics.*', 'notes.*') ? 'is-active' : '' }}">Subjects</a>
                <a href="{{ route('quizzes.index') }}" class="rc-mobile-link {{ request()->routeIs('quizzes.*') ? 'is-active' : '' }}">Quizzes</a>
                <a href="{{ route('progress.index') }}" class="rc-mobile-link {{ request()->routeIs('progress.*') ? 'is-active' : '' }}">Progress</a>
            </nav>
        </header>

        <main id="main" class="rc-content">
            @if (session('status'))
                <div class="rc-alert rc-alert-success" role="status">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="rc-alert rc-alert-error" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any() && old('_form') === null)
                <div class="rc-alert rc-alert-error" role="alert">
                    @foreach ($errors->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')

            @php
                $chatUser = auth()->user();
                $chatFirstName = \Illuminate\Support\Str::of($chatUser?->name ?? 'there')->trim()->explode(' ')->first();
                $chatIsConfigured = app(\App\Services\StudyAssistant::class)->isConfigured();
                $chatHistory = $chatUser ? \App\Models\ChatTurn::recentFor($chatUser) : collect();
            @endphp

            <aside id="global-recall-chat" class="rc-card rc-chat rc-global-chat" aria-label="Ask Recall" aria-hidden="true" inert>
                <div class="rc-chat-head">
                    <span class="rc-chat-icon"><x-icon name="sparkles" /></span>
                    <div>
                        <h2 class="rc-h2">Ask Recall</h2>
                        <p class="rc-muted rc-small">Notes first, then general answers</p>
                    </div>
                    <button type="button" class="rc-chat-clear" data-chat-clear data-endpoint="{{ route('ai.chat.clear') }}" @if ($chatHistory->isEmpty()) hidden @endif>Clear</button>
                </div>
                <div class="rc-chat-messages" data-chat-messages>
                    <div class="rc-bubble rc-bubble-ai" data-chat-persistent>
                        <p>Hi {{ $chatFirstName }} — ask me anything, dawg. I'll use your notes when they help and answer generally otherwise.</p>
                    </div>
                    @unless ($chatIsConfigured)
                        <div class="rc-bubble rc-bubble-ai rc-bubble-note" data-chat-persistent>
                            <p>{{ \App\Services\StudyAssistant::MISSING_KEY_MESSAGE }}</p>
                        </div>
                    @endunless
                    @foreach ($chatHistory as $turn)
                        @php
                            $chatResponse = is_array($turn->response) ? $turn->response : [];
                            $chatClaims = is_array($chatResponse['claims'] ?? null) ? $chatResponse['claims'] : [];
                        @endphp
                        <div class="rc-bubble rc-bubble-user">
                            <p>{{ $turn->question }}</p>
                        </div>
                        <div class="rc-bubble rc-bubble-ai">
                            <div class="rc-answer">
                                @if (($chatResponse['mode'] ?? 'notes') === 'general')
                                    <p>{{ $chatResponse['answer'] ?? '' }}</p>
                                @else
                                    @if (is_string($chatResponse['reply'] ?? null) && trim($chatResponse['reply']) !== '')
                                        <p class="rc-chat-reply">{{ $chatResponse['reply'] }}</p>
                                    @endif
                                    <ul class="rc-claims">
                                        @foreach ($chatClaims as $claim)
                                            @continue (! is_array($claim))
                                            <li class="rc-claim">
                                                <p>{{ $claim['text'] ?? '' }}</p>
                                                <span class="rc-cite">{{ $claim['note'] ?? '' }} · {{ \App\Services\NoteRetriever::pageRangeLabel($claim['page_start'] ?? null, $claim['page_end'] ?? null) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <form class="rc-chat-form" data-ask-form data-endpoint="{{ route('ai.ask') }}" data-chat="true">
                    <label class="rc-sr-only" for="global-dashboard-ask">Ask Recall a question</label>
                    <input id="global-dashboard-ask" name="question" class="rc-input" type="text" placeholder="Ask about your notes or anything…" autocomplete="off" maxlength="2000" required>
                    <button class="rc-send" type="submit" aria-label="Send question">
                        <x-icon name="send" />
                    </button>
                </form>
            </aside>
        </main>
    </div>

    <button class="rc-chat-toggle" type="button" data-chat-toggle aria-controls="global-recall-chat" aria-expanded="false" aria-label="Open Ask Recall">
        <x-icon name="sparkles" class="rc-chat-toggle-open" />
        <x-icon name="x" class="rc-chat-toggle-close" />
    </button>

    @include('partials.delete-confirm-modal')

    @stack('scripts')
</body>
</html>
