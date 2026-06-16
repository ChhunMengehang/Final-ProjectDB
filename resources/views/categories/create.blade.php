@extends('layouts.app')

@section('content')
<div class="container-fluid text-white">

    <h3 class="mb-4 fw-bold">Create Category</h3>

    <div class="glass-card p-4">

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Category Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>

            <button class="btn btn-light">Save</button>
        </form>

    </div>

</div>
@endsection