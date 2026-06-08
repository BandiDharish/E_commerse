@extends('layouts.backend.app')

@section('title', 'Edit Product')

@section('content')

    <div class="card p-4">

        <h3>Edit Product</h3>

        <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- Category -->
            <div class="mb-3">

                <label>Category</label>

                <select name="category_id" class="form-control">

                    <option value="">
                        Select Category
                    </option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>

                            {{ $category->name }}

                        </option>
                    @endforeach

                </select>

            </div>

            <!-- Product Name -->
            <div class="mb-3">

                <label>Name</label>

                <input type="text" name="name" id="name" value="{{ $product->name }}" class="form-control">

            </div>

            <!-- Slug -->
            <div class="mb-3">

                <label>Slug</label>

                <input type="text" name="slug" id="slug" value="{{ $product->slug }}" class="form-control">

            </div>

            <!-- Thumbnail -->
            <div class="mb-3">

                <label>Current Thumbnail</label>
                <br>

                @if ($product->thumbnail)
                    <img src="{{ asset('uploads/product/' . $product->thumbnail) }}" width="100" class="mb-2">
                @endif

                <input type="file" name="thumbnail" class="form-control">

            </div>

            <!-- Gallery Images -->
            <div class="mb-3">

                <label>Gallery Images</label>

                <input type="file" name="gallery[]" multiple class="form-control">

            </div>

            <!-- Old Gallery -->
            <div class="mb-3">

                <label>Current Gallery</label>
                <br>

                @if ($product->gallery)

                    @php
                        $gallery = explode(',', $product->gallery);
                    @endphp

                    @foreach ($gallery as $image)
                        <img src="{{ asset('uploads/product/gallery/' . $image) }}" width="70" height="70"
                            style="object-fit:cover; margin:3px;">
                    @endforeach
                @else
                    No Gallery

                @endif

            </div>

            <!-- Sale Price -->
            <div class="mb-3">

                <label>Sale Price</label>

                <input type="number" name="sale_price" value="{{ $product->sale_price }}" class="form-control">

            </div>

            <!-- Original Price -->
            <div class="mb-3">

                <label>Original Price</label>

                <input type="number" name="original_price" value="{{ $product->original_price }}" class="form-control">

            </div>

            <!-- Description -->
            <div class="mb-3">

                <label>Description</label>

                <textarea name="description" class="form-control" rows="4">{{ $product->description }}</textarea>

            </div>

            <!-- Color -->
            <div class="mb-3">

                <label>Color</label>

                <input type="text" name="color" value="{{ $product->color }}" class="form-control">

            </div>

            <!-- Weight -->
            <div class="mb-3">

                <label>Weight</label>

                <input type="text" name="weight" value="{{ $product->weight }}" class="form-control">

            </div>
            <!-- Stock -->
            <div class="mb-3">

                <label>Stock Quantity</label>

                <input type="number" name="stock" class="form-control" min="0" value="{{ $product->stock }}">

            </div>

            <button class="btn btn-primary">
                Update Product
            </button>

        </form>

    </div>

    <!-- Auto Slug -->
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
