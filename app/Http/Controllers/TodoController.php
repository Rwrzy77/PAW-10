<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TodoController extends Controller
{
    public function index(Request $request): View
    {
        $query = auth()->user()->todos()->latest();

        $filter = $request->get('filter', 'all');
        if ($filter === 'pending') {
            $query->where('is_done', false);
        } elseif ($filter === 'done') {
            $query->where('is_done', true);
        }

        $todos = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => auth()->user()->todos()->count(),
            'pending' => auth()->user()->todos()->where('is_done', false)->count(),
            'done' => auth()->user()->todos()->where('is_done', true)->count(),
        ];

        return view('todos.index', compact('todos', 'filter', 'stats'));
    }

    public function create(): View
    {
        return view('todos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'task' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ]);

        auth()->user()->todos()->create($validated);

        return redirect()->route('todos.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Todo $todo): View
    {
        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo): RedirectResponse
    {
        $validated = $request->validate([
            'task' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ]);

        $todo->update($validated);

        return redirect()->route('todos.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Todo $todo): RedirectResponse
    {
        $todo->delete();

        return redirect()->route('todos.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    public function toggle(Todo $todo): RedirectResponse
    {
        $todo->update(['is_done' => ! $todo->is_done]);

        $message = $todo->is_done
            ? 'Tugas ditandai selesai.'
            : 'Tugas ditandai belum selesai.';

        return redirect()->route('todos.index')
            ->with('success', $message);
    }
}
