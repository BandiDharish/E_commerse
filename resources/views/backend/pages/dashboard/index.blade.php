@extends('layouts.backend.app')

@section('title', 'Dashboard')

@section('content')

    <div class="container-fluid">

        <div class="row">

            <!-- Total Categories -->
            <div class="col-md-4 mb-4">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-body">

                        <h5>Total Categories</h5>

                        <h2>
                            {{ $totalCategories }}
                        </h2>

                    </div>
                </div>
            </div>

            <!-- Total Products -->
            <div class="col-md-4 mb-4">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-body">

                        <h5>Total Products</h5>

                        <h2>
                            {{ $totalProducts }}
                        </h2>

                    </div>
                </div>
            </div>

            <!-- Welcome -->
            <div class="col-md-4 mb-4">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-body text-center">

                        <h4>
                            Welcome Admin 👋
                        </h4>

                    </div>
                </div>
            </div>

        </div>
        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <!-- Orders Table -->
        <div class="card shadow border-0">
            <div class="card-header">
                <h4>
                    All Orders
                </h4>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Address</th>
                            <th>Products</th>
                            <th>Payment</th>
                            <th>Total</th>
                            <th>view</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($orders as $order)
                            <tr>

                                <td>
                                    {{ $order->id }}
                                </td>

                                <td>
                                    {{ $order->user->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $order->address->street ?? '' }},
                                    {{ $order->address->city ?? '' }},
                                    {{ $order->address->country ?? '' }}
                                </td>

                                <td>
                                    {{ $order->product_summary }}
                                </td>
                                <td>
                                    {{ $order->payment_method }}
                                </td>

                                <td>
                                    ₹{{ $order->total_amount }}
                                </td>
                                <td>

                                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#orderModal{{ $order->id }}">

                                        View
                                    </button>

                                </td>

                                <td>

                                    <form action="{{ route('order.status.update', $order->id) }}" method="POST">

                                        @csrf

                                        <select name="status" class="form-select">

                                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>

                                            <option value="processing"
                                                {{ $order->status == 'processing' ? 'selected' : '' }}>
                                                Processing
                                            </option>

                                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                                Shipped
                                            </option>

                                            <option value="delivered"
                                                {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                                Delivered
                                            </option>

                                            <option value="cancelled"
                                                {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                                Cancelled
                                            </option>

                                        </select>

                                </td>

                                <td>

                                    <button type="submit" class="btn btn-primary btn-sm">

                                        Update
                                    </button>

                                    </form>

                                </td>

                            </tr>


                            <!-- Modal -->
                            <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">

                                <div class="modal-dialog modal-lg">

                                    <div class="modal-content">

                                        <div class="modal-header">

                                            <h5 class="modal-title">
                                                Order #{{ $order->id }}
                                            </h5>

                                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                                            </button>

                                        </div>

                                        <div class="modal-body">

                                            <div class="row">


                                                <div class="col-md-4">

                                                    @if ($order->product && $order->product->thumbnail)
                                                        <a
                                                            href="{{ route('products.productdetails', $order->product->id) }}">

                                                            <img src="{{ asset('storage/' . $order->product->thumbnail) }}"
                                                                alt="{{ $order->product->name }}"
                                                                class="img-fluid rounded border"
                                                                style="width:100%; height:250px; object-fit:cover;">

                                                        </a>
                                                    @endif

                                                </div>




                                                <div class="col-md-8">

                                                    <h4>
                                                        {{ $order->product?->name }}
                                                    </h4>

                                                    <p>
                                                        <strong>Products:</strong>
                                                        {{ $order->product_summary }}
                                                    </p>

                                                    <p>
                                                        <strong>Quantity:</strong>
                                                        {{ $order->quantity }}
                                                    </p>

                                                    <p>
                                                        <strong>Customer:</strong>
                                                        {{ $order->address?->first_name }}
                                                        {{ $order->address?->last_name }}
                                                    </p>

                                                    <p>
                                                        <strong>Email:</strong>
                                                        {{ $order->address?->email }}
                                                    </p>

                                                    <p>
                                                        <strong>Phone:</strong>
                                                        {{ $order->address?->phone }}
                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center">
                                    No Orders Found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

@endsection
