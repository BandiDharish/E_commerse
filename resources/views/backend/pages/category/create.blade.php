@extends('layouts.backend.app')

@section('title', 'Add Category')

@section('content')

<div class="card p-4">

    <h3>Add Category</h3>

    <form action="{{ route('category.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <!-- Category Name -->
        <div class="mb-3">

            <label>Name</label>

            <input type="text"
                name="name"
                id="category_name"
                class="form-control"
                placeholder="Enter Category Name">

        </div>

        <!-- Slug -->
        <div class="mb-3">

            <label>Slug</label>

            <input type="text"
                name="slug"
                id="slug"
                class="form-control"
                placeholder="Slug Auto Generate">

        </div>

        <!-- Image -->
        <div class="mb-3">

            <label>Image</label>

            <input type="file"
                name="image"
                class="form-control">

        </div>

        <button type="submit"
            class="btn btn-primary">

            Save Category

        </button>

    </form>

</div>

<!-- Auto Slug Script -->
<script>
    document.getElementById('category_name')
        .addEventListener('keyup', function () {

            let name = this.value;

            let slug = name
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');

            document.getElementById('slug')
                .value = slug;
        });
</script>

@endsection