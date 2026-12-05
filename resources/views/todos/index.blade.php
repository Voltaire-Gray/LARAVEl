@extends('layouts.app')

@section('title', 'My todos | Simple Todo')

@section('content')
    @php
        $total = $todos->count();
        $completed = $todos->where('completed', true)->count();
        $remaining = $total - $completed;
        $progress = $total > 0 ? (int) round($completed / $total * 100) : 0;
    @endphp

    <div class="space-y-8">
        <header class="animate-fade-up flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold tracking-wider text-indigo-600 uppercase dark:text-indigo-400">Your workspace</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl dark:text-white">My todo list</h1>
                <p class="mt-2 text-slate-500 dark:text-slate-400">Add a task, then mark it complete when it is done.</p>
            </div>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                Hi, <span class="font-semibold text-slate-800 dark:text-white">{{ auth()->user()->name }}</span>
            </p>
        </header>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="card flex items-center gap-4 p-4">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $total }}</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Total tasks</p>
                </div>
            </div>

            <div class="card flex items-center gap-4 p-4">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $remaining }}</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Still to do</p>
                </div>
            </div>

            <div class="card flex items-center gap-4 p-4">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8.5 12 2.5 2.5 4.5-5" />
                    </svg>
                </span>
                <div>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $completed }}</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Completed</p>
                </div>
            </div>
        </div>

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,360px)_minmax(0,1fr)]">
            <section class="card animate-fade-up lg:sticky lg:top-24">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 text-white shadow-lg shadow-indigo-500/25">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Add a todo</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">What needs doing?</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('todos.store') }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="title" class="form-label">Task</label>
                        <input id="title" name="title" value="{{ old('title') }}" required maxlength="255" class="form-input" placeholder="For example: Read chapter one">
                    </div>

                    <div>
                        <label for="description" class="form-label">
                            Notes <span class="font-normal text-slate-400 dark:text-slate-500">(optional)</span>
                        </label>
                        <textarea id="description" name="description" maxlength="2000" class="form-input min-h-24 resize-y" placeholder="Add a little more detail">{{ old('description') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-full">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Add todo
                    </button>
                </form>
            </section>

            <section class="card animate-fade-up">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-slate-100 text-slate-600 dark:bg-white/5 dark:text-slate-300">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="8" y="3" width="8" height="4" rx="1" />
                                <path d="M16 5h2a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h2M9 12l2 2 4-4" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Your tasks</h2>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $completed }} of {{ $total }} complete</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-semibold text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400">{{ $total }}</span>
                </div>

                @if ($total > 0)
                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-white/10">
                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 transition-all duration-500" style="width: {{ $progress }}%"></div>
                    </div>
                @endif

                @if ($todos->isEmpty())
                    <div class="mt-5 flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 px-6 py-12 text-center dark:border-white/10">
                        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-indigo-50 text-indigo-500 dark:bg-indigo-500/10 dark:text-indigo-400">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="8" y="3" width="8" height="4" rx="1" />
                                <path d="M16 5h2a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h2" />
                                <path d="M9 13h6M9 17h4" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-base font-semibold text-slate-900 dark:text-white">No todos yet</h3>
                        <p class="mt-1 max-w-xs text-sm text-slate-500 dark:text-slate-400">Add your first task using the form and it will show up here.</p>
                    </div>
                @else
                    <ul class="mt-5 divide-y divide-slate-100 dark:divide-white/5">
                        @foreach ($todos as $todo)
                            <li class="group flex items-start gap-3 py-4 sm:gap-4">
                                <form method="POST" action="{{ route('todos.toggle', $todo) }}" class="mt-0.5">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="{{ $todo->completed ? 'Mark as not done' : 'Mark as complete' }}" aria-label="{{ $todo->completed ? 'Mark as not done' : 'Mark as complete' }}" class="grid h-6 w-6 cursor-pointer place-items-center rounded-full border-2 transition outline-none focus-visible:ring-4 focus-visible:ring-indigo-500/30 {{ $todo->completed ? 'border-indigo-500 bg-indigo-500 text-white' : 'border-slate-300 text-transparent hover:border-indigo-400 dark:border-slate-600' }}">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m5 12 4.5 4.5L19 7" />
                                        </svg>
                                    </button>
                                </form>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-base font-semibold break-words {{ $todo->completed ? 'text-slate-400 line-through dark:text-slate-500' : 'text-slate-800 dark:text-slate-100' }}">{{ $todo->title }}</h3>
                                        @if ($todo->completed)
                                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">Completed</span>
                                        @endif
                                    </div>
                                    @if ($todo->description)
                                        <p class="mt-1.5 text-sm break-words text-slate-500 dark:text-slate-400">{{ $todo->description }}</p>
                                    @endif
                                </div>

                                <div class="transition sm:opacity-0 sm:group-hover:opacity-100 sm:focus-within:opacity-100">
                                    <form method="POST" action="{{ route('todos.destroy', $todo) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete todo" aria-label="Delete todo" class="icon-button hover:text-rose-600 dark:hover:text-rose-400">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4h6v3" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
