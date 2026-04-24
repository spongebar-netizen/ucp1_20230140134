<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\Category;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = auth()->user()->todos()->with('category')->latest()->get();
        return view('todo.index', compact('todos'));
    }

    public function create()
    {
        $categories = auth()->user()->categories;
        return view('todo.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        auth()->user()->todos()->create($request->only('title', 'category_id'));

        return redirect()->route('todo.index')->with('success', 'Todo created successfully.');
    }

    public function edit(Todo $todo)
    {
        if ($todo->user_id !== auth()->id()) abort(403);
        
        $categories = auth()->user()->categories;
        return view('todo.edit', compact('todo', 'categories'));
    }

    public function update(Request $request, Todo $todo)
    {
        if ($todo->user_id !== auth()->id()) abort(403);

        if ($request->has('is_complete')) {
            $todo->update(['is_complete' => true]);
            return back()->with('success', 'Todo marked as complete.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $todo->update($request->only('title', 'category_id'));

        return redirect()->route('todo.index')->with('success', 'Todo updated successfully.');
    }

    public function destroy(Todo $todo)
    {
        if ($todo->user_id !== auth()->id()) abort(403);

        $todo->delete();

        return redirect()->route('todo.index')->with('success', 'Todo deleted successfully.');
    }
}
