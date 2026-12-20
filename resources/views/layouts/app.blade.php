<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Simple Todo')</title>
    <script>
        (function () {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased selection:bg-indigo-200 selection:text-indigo-900 dark:bg-slate-950 dark:text-slate-200 dark:selection:bg-indigo-500/30 dark:selection:text-indigo-100">
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-40 left-1/2 h-96 w-[44rem] -translate-x-1/2 rounded-full bg-gradient-to-br from-indigo-300/50 via-violet-300/35 to-sky-300/25 blur-3xl dark:from-indigo-600/20 dark:via-violet-600/15 dark:to-sky-600/10"></div>
        <div class="absolute -right-24 bottom-0 h-96 w-96 rounded-full bg-violet-300/30 blur-3xl dark:bg-violet-600/10"></div>
    </div>

    <header class="sticky top-0 z-20 border-b border-slate-200/70 bg-white/70 backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/60">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-3 px-4 sm:px-6">
            <a href="{{ auth()->check() ? route('space.index') : route('login') }}" class="group flex items-center gap-2.5">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 text-white shadow-lg shadow-indigo-500/30 transition group-hover:scale-105">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m5 12 4.5 4.5L19 7" />
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">NASA Space Explorer</span>
            </a>

            <div class="flex items-center gap-1.5 sm:gap-3">
                <button id="theme-toggle" type="button" class="icon-button" aria-label="Toggle dark mode" aria-pressed="false">
                    <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
                    </svg>
                    <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
                    </svg>
                </button>

                @auth
                    <span class="hidden items-center gap-2 rounded-full border border-slate-200 bg-white/70 py-1 pr-3 pl-1 sm:flex dark:border-white/10 dark:bg-white/5">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-500 text-xs font-bold text-white">
                            {{ Str::of(auth()->user()->name)->substr(0, 1)->upper() }}
                        </span>
                        <span class="max-w-40 truncate text-sm font-medium text-slate-700 dark:text-slate-200">{{ auth()->user()->name }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost px-3 py-2">Log out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost px-3 py-2">Log in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary px-3 py-2">Sign up</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-6 sm:py-12">
        @if (session('status'))
            <div class="animate-fade-up mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300" role="status">
                <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="m8.5 12 2.5 2.5 4.5-5" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="animate-fade-up mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300" role="alert">
                <p class="font-semibold">Please check the form:</p>
                <ul class="mt-1.5 list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mx-auto w-full max-w-5xl px-4 pb-8 text-center text-xs text-slate-400 sm:px-6 dark:text-slate-600">
        Built with Laravel &middot; {{ now()->year }}
    </footer>
</body>
</html>
