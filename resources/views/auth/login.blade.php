@extends('layouts.app')

@section('title', 'Log in | Simple Todo')

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-14rem)] w-full max-w-md flex-col justify-center">
        <div class="animate-fade-up text-center">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Welcome back</h1>
            <p class="mt-2 text-slate-500 dark:text-slate-400">Log in to see your personal todo list.</p>
        </div>

        <section class="card animate-fade-up mt-6">
            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="form-input" placeholder="you@example.com">
                </div>

                <div>
                    <label for="password" class="form-label">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="form-input" placeholder="Your password">
                </div>

                <label class="flex items-center gap-2 text-sm font-medium text-slate-600 dark:text-slate-300">
                    <input name="remember" type="checkbox" value="1" class="h-4 w-4 rounded border-slate-300 text-indigo-600 accent-indigo-600">
                    Remember me
                </label>

                <button type="submit" class="btn btn-primary w-full">Log in</button>
            </form>
        </section>

        <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">
            New here?
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300">Create an account</a>.
        </p>
    </div>
@endsection
