@extends('layouts.app')

@section('content')
<div class="container-fluid text-white">

    <h3 class="mb-4 fw-bold">Edit Task</h3>

    <div class="glass-card p-4">

        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title"
                    value="{{ $task->title }}"
                    class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control">
                    {{ $task->description }}
                </textarea>
            </div>

<div class="mb-3">
    <label>Category</label>
    <select name="category_id" class="form-control">
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ $task->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label for="due_date" class="form-label text-white">Due Date & Time</label>
    <input type="datetime-local" 
           name="due_date" 
           id="due_date" 
           class="form-control bg-dark text-white border-secondary"
           value="{{ $task->due_date ? $task->due_date->format('Y-m-d\TH:i') : '' }}">
</div>

<!-- ADD THIS -->
<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control" required>
        <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
        <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Done</option>
    </select>
</div>

            <button class="btn btn-light">Update</button>
        </form>

    </div>
</div>
@endsection