@extends('layouts.app')

@section('content')
<div class="container-fluid text-white">

    <div class="glass-card p-4 text-center">

        <i class="bi bi-folder2-open fs-1 mb-3"></i>

        <h3 class="fw-bold">{{ $category->name }}</h3>

        <p class="text-light mt-3">
            {{ $category->description }}
        </p>

        <a href="{{ route('categories.index') }}" class="btn btn-light mt-3">
            Back
        </a>

    </div>

</div>
@endsection