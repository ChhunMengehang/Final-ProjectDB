@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="glass-card p-4 mb-4">
    <form action="{{ route('search') }}" method="GET">
        <div class="input-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search"
                   value="{{ request('search') }}">
            <button class="btn btn-light" type="submit">
                <i class="bi bi-search"></i> Search
            </button>
        </div>
    </form>
</div>

    <!-- Page Title -->
    <div class="mb-4 text-white">
        <h3 class="fw-bold">
            <i class="bi bi-speedometer2"></i> Dashboard
        </h3>
        <p class="text-light opacity-75">
            Welcome back! Manage your tasks and categories here.
        </p>
    </div>

    <!-- Status Message -->
    @if (session('status'))
        <div class="alert alert-success glass-card">
            <i class="bi bi-check-circle"></i>
            {{ session('status') }}
        </div>
    @endif

    <div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="glass-card p-3 text-center">
            <h2>{{ $totalTasks }}</h2>
            <p class="mb-0">Total Tasks</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-card p-3 text-center">
            <h2>{{ $completedTasks }}</h2>
            <p class="mb-0">Completed</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-card p-3 text-center">
            <h2>{{ $pendingTasks }}</h2>
            <p class="mb-0">Pending</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-card p-3 text-center">
            <h2>{{ $totalCategories }}</h2>
            <p class="mb-0">Categories</p>
        </div>
    </div>

</div>

    <!-- MAIN CARDS -->
    <div class="row g-4 mb-4">

        <!-- Logged In -->
        <div class="col-md-6 col-lg-4">
            <div class="glass-card p-4 text-center">
                <i class="bi bi-person-check-fill fs-1 mb-3"></i>
                <h5 class="fw-bold text-white">You are logged in!</h5>
                <p class="text-light opacity-75">
                    Your session is active and secure.
                </p>
            </div>
        </div>

        <!-- Tasks -->
        <div class="col-md-6 col-lg-4">
            <div class="glass-card p-4 text-center">
                <i class="bi bi-check2-square fs-1 mb-3"></i>
                <h5 class="fw-bold text-white">Tasks</h5>
                <p class="text-light opacity-75">
                    Manage and track your daily tasks.
                </p>

                <a href="{{ route('tasks.index') }}" class="btn btn-light btn-sm mt-2">
                    Open Tasks
                </a>
            </div>
        </div>

        <!-- Categories -->
        <div class="col-md-6 col-lg-4">
            <div class="glass-card p-4 text-center">
                <i class="bi bi-folder2-open fs-1 mb-3"></i>
                <h5 class="fw-bold text-white">Categories</h5>
                <p class="text-light opacity-75">
                    Organize tasks into categories.
                </p>

                <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm mt-2">
                    Open Categories
                </a>
            </div>
        </div>

    </div>

    <!-- RECENT TASKS SECTION -->
<!-- RECENT TASKS SECTION -->
<div class="row">
    <div class="col-12">
        <div class="glass-card p-4 text-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-clock-history"></i> Recent Tasks
                </h5>
                <a href="{{ route('tasks.index') }}" class="btn btn-link text-white btn-sm p-0 text-decoration-none">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-dark table-borderless bg-transparent mb-0">
                    <thead>
                        <tr class="border-bottom border-secondary">
                            <th class="bg-transparent opacity-75">Task Title</th>
                            <th class="bg-transparent opacity-75">Status</th>
                            <th class="bg-transparent opacity-75">Due Date</th>
                            <th class="bg-transparent opacity-75">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTasks as $task)
                            @php
                                // Urgency detection helper logic
                                $isOverdue = $task->due_date && $task->due_date->isPast() && $task->status !== 'completed';
                                $isUrgent = $task->due_date && $task->due_date->isFuture() && $task->due_date->diffInHours(now()) <= 24 && $task->status !== 'completed';
                            @endphp
                            <tr class="align-middle">
                                <td class="bg-transparent">{{ $task->title }}</td>
                                <td class="bg-transparent">
                                    <span class="badge {{ $task->status === 'completed' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                </td>
                                <td class="bg-transparent text-nowrap">
                                    @if($task->due_date)
                                        <span class="{{ $isOverdue ? 'text-danger fw-bold' : ($isUrgent ? 'text-warning' : 'text-light opacity-75') }}">
                                            <i class="bi {{ $isOverdue || $isUrgent ? 'bi-exclamation-triangle-fill animate-pulse' : 'bi-calendar3' }} me-1"></i>
                                            {{ $task->due_date->format('M d, Y H:i') }}
                                            @if($isOverdue)
                                                <small class="d-block text-danger">(Overdue)</small>
                                            @elseif($isUrgent)
                                                <small class="d-block text-warning">(Due Soon)</small>
                                            @endif
                                        </span>
                                    @else
                                        <span class="text-white opacity-25">-</span>
                                    @endif
                                </td>
                                <td class="bg-transparent opacity-75 small">
                                    {{ $task->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center bg-transparent opacity-50 py-3">
                                    No recent tasks found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


</div>

@endsection
