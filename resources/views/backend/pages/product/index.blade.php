@extends('layouts.backend.app')

@section('title', 'Product List')

@section('content')

    <div class="card p-4">

        <div class="d-flex justify-content-between mb-3">

            <h3>Product List</h3>

            <a href="{{ route('product.create') }}" class="btn btn-primary">

                Add Product
            </a>

        </div>

        <!-- Scroll Table -->
        <div style="overflow-x:auto; overflow-y:auto; max-height:500px;">

            <table class="table table-bordered table-striped">

                <thead class="table-dark sticky-top">

                    <tr>
                        <th>ID</th>
                        <th>Thumbnail</th>
                        <th>Category</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Gallery</th>
                        <th>Sale Price</th>
                        <th>Original Price</th>
                        <th>Stock</th>
                        <th>Description</th>
                        <th>Color</th>
                        <th>Weight</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            <!-- ID -->
                            <td>
                                {{ $product->id }}
                            </td>

                            <!-- Thumbnail -->
                            <td>

                                @if ($product->thumbnail)
                                    <img src="{{ asset('storage/' . $product->thumbnail) }}" width="70" height="70"
                                        style="object-fit:cover;">
                                @else
                                    No Image
                                @endif

                            </td>

                            <!-- Category -->
                            <td>
                                {{ $product->category->name ?? 'No Category' }}
                            </td>

                            <!-- Name -->
                            <td>
                                {{ $product->name }}
                            </td>

                            <!-- Slug -->
                            <td>
                                {{ $product->slug }}
                            </td>

                            <!-- Gallery -->
                            <!-- Gallery -->
                            <td>

                                @if ($product->gallery)
                                    @php
                                        $gallery = explode(',', $product->gallery);
                                    @endphp

                                    @foreach ($gallery as $image)
                                        <img src="{{ asset('storage/' . $image) }}" width="40" height="40"
                                            style="object-fit:cover; margin:2px;">
                                    @endforeach
                                @else
                                    No Gallery
                                @endif

                            </td>

                            <!-- Sale Price -->
                            <td>
                                ₹{{ $product->sale_price }}
                            </td>

                            <!-- Original Price -->
                            <td>
                                ₹{{ $product->original_price }}
                            </td>
                            <td>

                                @if ($product->stock > 0)
                                    <span class="badge bg-success">

                                        {{ $product->stock }}

                                    </span>
                                @else
                                    <span class="badge bg-danger">

                                        Out Of Stock

                                    </span>
                                @endif

                            </td>
                            <!-- Description -->
                            <td style="min-width:200px;">
                                {{ $product->description }}
                            </td>

                            <!-- Color -->
                            <td>
                                {{ $product->color }}
                            </td>

                            <!-- Weight -->
                            <td>
                                {{ $product->weight }}
                            </td>

                            <!-- Date -->
                            <td>
                                {{ $product->created_at->format('d-m-Y') }}
                            </td>

                            <!-- Action -->
                            <td>

                                <a href="{{ route('product.edit', $product->id) }}" class="btn btn-warning btn-sm mb-1">

                                    Edit
                                </a>

                                <form action="{{ route('product.delete', $product->id) }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">

                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="13" class="text-center">

                                No Products Found

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
