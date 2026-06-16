@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4 text-white">
        <h3 class="fw-bold">
            <i class="bi bi-list-task"></i> Tasks
        </h3>
        <p class="text-light opacity-75">All your tasks</p>
    </div>

    <a href="{{ route('tasks.create') }}" class="btn btn-light mb-3">
        + Create Task
    </a>

    <div class="row g-4">

        @foreach ($tasks as $task)
            <div class="col-md-6 col-lg-4">
                <div class="glass-card p-4">

                    <h5 class="fw-bold text-white">
                        {{ $task->title }}
                    </h5>

                    <p class="text-light opacity-75">
                        {{ Str::limit($task->description, 80) }}
                    </p>

                    <p class="text-light">
                        Category: {{ $task->category->name ?? 'No Category' }}
                    </p>

                    <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-sm btn-light">
                        View
                    </a>

                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this task?')">
                            Delete
                        </button>
                    </form>

                </div>
            </div>
        @endforeach

    </div>
</div>
@endsection