@extends('layouts.backend.app')

@section('title', 'Edit Category')

@section('content')

    <div class="card p-4">

        <h3>Edit Category</h3>

        <form action="{{ route('category.update', $category->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="mb-3">

                <label>Name</label>

                <input type="text" name="name" value="{{ $category->name }}" class="form-control">

            </div>

            <!-- Slug -->
            <div class="mb-3">

                <label>Slug</label>

                <input type="text" name="slug" value="{{ $category->slug }}" class="form-control">

            </div>

            <!-- Old Image -->
            <div class="mb-3">

                <label>Current Image</label>
                <br>

                @if ($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" width="70">
                @endif

            </div>

            <!-- New Image -->
            <div class="mb-3">

                <label>Change Image</label>

                <input type="file" name="image" class="form-control">

            </div>

            <button type="submit" class="btn btn-primary">

                Update Category

            </button>

        </form>

    </div>

@endsection
