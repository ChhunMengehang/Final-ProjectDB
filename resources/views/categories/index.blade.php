@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4 text-white">
        <h3 class="fw-bold">
            <i class="bi bi-folder2-open"></i> Categories
        </h3>
        <p class="text-light opacity-75">Manage your categories</p>
    </div>

    <a href="{{ route('categories.create') }}" class="btn btn-light mb-3">
        + Create Category
    </a>

    <div class="row g-4">

        @foreach ($categories as $category)
            <div class="col-md-6 col-lg-4">
                <div class="glass-card p-4 text-center">

                    <i class="bi bi-folder fs-1 mb-3"></i>

                    <h5 class="fw-bold text-white">
                        {{ $category->name }}
                    </h5>

                    <p class="text-light opacity-75">
                        {{ Str::limit($category->description, 80) }}
                    </p>

                    <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm btn-light">
                        View
                    </a>

                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this category?')">
                            Delete
                        </button>
                    </form>

                </div>
            </div>
        @endforeach

    </div>
</div>
@endsection