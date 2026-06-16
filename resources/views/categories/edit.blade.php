@extends('layouts.app')

@section('content')
<div class="container-fluid text-white">

    <h3 class="mb-4 fw-bold">Edit Category</h3>

    <div class="glass-card p-4">

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Category Name</label>
                <input type="text"
                       name="name"
                       value="{{ $category->name }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control">
                    {{ $category->description }}
                </textarea>
            </div>

            <button class="btn btn-light">Update</button>
        </form>

    </div>

</div>
@endsection