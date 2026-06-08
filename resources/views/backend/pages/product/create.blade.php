@extends('layouts.backend.app')

@section('title', 'Add Product')

@section('content')

    <div class="card p-4">

        <h3>Add Product</h3>

        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <!-- Category -->
            <div class="mb-3">

                <label>Category</label>

                <select name="category_id" class="form-control">

                    <option value="">
                        Select Category
                    </option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

            </div>

            <!-- Name -->
            <div class="mb-3">

                <label>Name</label>

                <input type="text" name="name" id="name" class="form-control">

            </div>

            <!-- Slug -->
            <div class="mb-3">

                <label>Slug</label>

                <input type="text" name="slug" id="slug" class="form-control">

            </div>

            <!-- Thumbnail -->
            <div class="mb-3">

                <label>Thumbnail</label>

                <input type="file" name="thumbnail" class="form-control">

            </div>

            <!-- Gallery -->
            <div class="mb-3">

                <label>Gallery Images</label>

                <input type="file" name="gallery[]" multiple class="form-control">

            </div>

            <!-- Prices -->
            <div class="mb-3">

                <label>Sale Price</label>

                <input type="number" name="sale_price" class="form-control">

            </div>

            <div class="mb-3">

                <label>Original Price</label>

                <input type="number" name="original_price" class="form-control">

            </div>

            <!-- Description -->
            <div class="mb-3">

                <label>Description</label>

                <textarea name="description" class="form-control" rows="4"></textarea>

            </div>

            <!-- Color -->
            <div class="mb-3">

                <label>Color</label>

                <input type="text" name="color" class="form-control">

            </div>

            <!-- Weight -->
            <div class="mb-3">

                <label>Weight</label>

                <input type="text" name="weight" class="form-control">

            </div>
            <!-- Stock -->
            <div class="mb-3">

                <label>Stock Quantity</label>

                <input type="number" name="stock" class="form-control" min="0" value="0"
                    placeholder="Enter stock quantity">

            </div>
            <button class="btn btn-primary">
                Save Product
            </button>

        </form>

    </div>

    <script>
        document.getElementById('name')
            .addEventListener('keyup', function() {

                let slug = this.value
                    .toLowerCase()
                    .replace(/ /g, '-');

                document
                    .getElementById('slug')
                    .value = slug;
            });
    </script>

@endsection
