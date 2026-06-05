@extends('layouts.backend.app')

@section('title', 'Category List')

@section('content')

    <div class="card shadow p-4">

        <div class="d-flex justify-content-between mb-3">

            <h3>Category List</h3>

            <a href="{{ route('category.create') }}" class="btn btn-primary">

                Add Category
            </a>

        </div>

        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $category)
                    <tr>

                        <td>{{ $category->id }}</td>

                        <td>
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" width="80" style="object-fit:cover;">
                            @else
                                No Image
                            @endif
                        </td>

                        <td>{{ $category->name }}</td>

                        <td>{{ $category->slug }}</td>

                        <td>

                            <a href="{{ route('category.edit', $category->id) }}" class="btn btn-warning btn-sm">

                                Edit
                            </a>

                            <form action="{{ route('category.delete', $category->id) }}" method="POST" class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">

                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            No Categories Found
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

@endsection
