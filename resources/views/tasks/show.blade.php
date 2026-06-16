@extends('layouts.app')

@section('content')
<div class="container-fluid text-white">

    <div class="glass-card p-4">

        <h3 class="fw-bold">{{ $task->title }}</h3>

        <p class="text-light mt-3">
            {{ $task->description }}
        </p>

        <p>
            <strong>Category:</strong>
            {{ $task->category->name ?? 'No Category' }}
        </p>

        <a href="{{ route('tasks.index') }}" class="btn btn-light">
            Back
        </a>

    </div>

</div>
@endsection