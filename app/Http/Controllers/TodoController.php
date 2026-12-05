<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TodoController extends Controller
{
    public function index(Request $request): View
    {
        // Going through the user's relationship keeps this list private to that account.
        $todos = $request->user()->todos()->latest()->get();

        return view('todos.index', compact('todos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $request->user()->todos()->create($validated);

        return redirect()->route('todos.index')->with('status', 'Todo added.');
    }

    public function toggle(Request $request, int $todo): RedirectResponse
    {
        // Looking up through the user's todos blocks access to another account's items.
        $todoItem = $request->user()->todos()->findOrFail($todo);
        $todoItem->update(['completed' => ! $todoItem->completed]);

        return redirect()->route('todos.index')->with('status', 'Todo updated.');
    }

    public function destroy(Request $request, int $todo): RedirectResponse
    {
        $request->user()->todos()->findOrFail($todo)->delete();

        return redirect()->route('todos.index')->with('status', 'Todo deleted.');
    }
}
