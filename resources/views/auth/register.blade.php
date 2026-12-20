@extends('layouts.app')

@section('title', 'Create account | Simple Todo')

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-14rem)] w-full max-w-md flex-col justify-center">
        <div class="animate-fade-up text-center">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Create your account</h1>
            <p class="mt-2 text-slate-500 dark:text-slate-400">Sign up to save and manage your NASA bookmarks.</p>
        </div>

        <section class="card animate-fade-up mt-6">
            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="form-label">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="255" class="form-input" placeholder="Your name">
                </div>

                <div>
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="form-input" placeholder="you@example.com">
                </div>

                <div>
                    <label for="password" class="form-label">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" class="form-input" placeholder="At least 8 characters">
                </div>

                <div>
                    <label for="password_confirmation" class="form-label">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="form-input" placeholder="Repeat your password">
                </div>

                <button type="submit" class="btn btn-primary w-full">Create account</button>
            </form>
        </section>

        <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">
            Already registered?
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300">Log in</a>.
        </p>
    </div>
@endsection
