@extends('layouts.app')

@section('content')
<div class="container-fluid text-white">

    <h3 class="mb-4 fw-bold">Create Task</h3>

    <div class="glass-card p-4">
<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-control">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">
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
           class="form-control bg-dark text-white border-secondary">
</div>


    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="done">Done</option>
        </select>
    </div>

    <button class="btn btn-light">Save</button>
</form>

    </div>
</div>
@endsection