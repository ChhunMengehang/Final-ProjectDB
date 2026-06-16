<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('category')->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('tasks.create', compact('categories'));
    }
    public function show(Task $task)
{
    
    return view('tasks.show', compact('task'));
}

public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'nullable',
        'category_id' => 'required',
        'due_date' => 'nullable|date', // Added validation rule
    ]);

    Task::create([
        'title' => $request->title,
        'description' => $request->description,
        'category_id' => $request->category_id,
        'due_date' => $request->due_date, // Added due_date field
        'user_id' => auth()->id(), 
    ]);

    return redirect()->route('tasks.index');
}

public function edit(Task $task)
{
    $categories = Category::all();

    return view('tasks.edit', compact('task', 'categories'));
}

public function update(Request $request, Task $task)
{
    $request->validate([
        'title' => 'required',
        'category_id' => 'required',
        'due_date' => 'nullable|date', // Added validation rule
    ]);

    $status = $request->status === 'done' ? 'completed' : $request->status;

    $task->update([
        'category_id' => $request->category_id,
        'title' => $request->title,
        'description' => $request->description,
        'status' => $status,
        'due_date' => $request->due_date // Added due_date field
    ]);

    return redirect()->route('tasks.index');
}


public function destroy(Task $task)
{
    $task->delete();

    return redirect()->route('tasks.index');
}
}