@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Search Results for "{{ $keyword }}"</h3>

    <hr>

    <h4>Tasks</h4>

    @forelse($tasks as $task)
        <div class="card mb-2">
            <div class="card-body">
                {{ $task->title }}
            </div>
        </div>
    @empty
        <p>No tasks found.</p>
    @endforelse

    <hr>

    <h4>Categories</h4>

    @forelse($categories as $category)
        <div class="card mb-2">
            <div class="card-body">
                {{ $category->name }}
            </div>
        </div>
    @empty
        <p>No categories found.</p>
    @endforelse

</div>

@endsection