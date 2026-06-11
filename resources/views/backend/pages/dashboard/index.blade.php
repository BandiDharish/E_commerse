
@extends('layouts.backend.app')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid">

    <!-- Dashboard Cards -->
    <div class="row g-4 mb-4">

        <!-- Categories -->
        <div class="col-lg-4 col-md-6">

            <div class="card border-0 shadow rounded-4 dashboard-card bg-primary text-white">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <p class="mb-2 fw-semibold">

                            Total Categories

                        </p>

                        <h2 class="fw-bold">

                            {{ $totalCategories }}

                        </h2>

                    </div>

                    <i class="fa fa-list fs-1 opacity-50"></i>

                </div>

            </div>

        </div>

        <!-- Products -->
        <div class="col-lg-4 col-md-6">

            <div class="card border-0 shadow rounded-4 dashboard-card bg-success text-white">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <p class="mb-2 fw-semibold">

                            Total Products

                        </p>

                        <h2 class="fw-bold">

                            {{ $totalProducts }}

                        </h2>

                    </div>

                    <i class="fa fa-box fs-1 opacity-50"></i>

                </div>

            </div>

        </div>

        <!-- Welcome -->
        <div class="col-lg-4 col-md-12">

            <div class="card border-0 shadow rounded-4 dashboard-card bg-dark text-white">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <p class="mb-2 fw-semibold">

                            Admin Panel

                        </p>

                        <h3 class="fw-bold">

                            Welcome Admin 👋

                        </h3>

                    </div>

                    <i class="fa fa-user-shield fs-1 opacity-50"></i>

                </div>

            </div>

        </div>

    </div>


    <!-- Success Message -->
    @if (session('success'))

        <div class="alert alert-success rounded-4 shadow-sm">

            {{ session('success') }}

        </div>

    @endif


    <!-- Orders -->
    <div class="card border-0 shadow-lg rounded-4">

        <div class="card-header bg-white border-0 py-4">

            <h4 class="fw-bold mb-0">

                Order Management

            </h4>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>#ID</th>
                        <th>User</th>
                        <th>Address</th>
                        <th>Products</th>
                        <th>Payment</th>
                        <th>Total</th>
                        <th>View</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($orders as $order)

                        <tr>

                            <td>

                                <strong>

                                    #{{ $order->id }}

                                </strong>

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

                                <span class="badge bg-info text-dark rounded-pill px-3 py-2">

                                    {{ ucfirst(
                                        $order->payment?->payment_status
                                        ?? 'pending'
                                    ) }}

                                </span>

                            </td>

                            <td>

                                <strong>

                                    ₹{{ number_format($order->total_amount, 2) }}

                                </strong>

                            </td>

                            <!-- View -->
                            <td>

                                <button
                                    type="button"
                                    class="btn btn-outline-info btn-sm rounded-pill px-3"

                                    data-bs-toggle="modal"
                                    data-bs-target="#orderModal{{ $order->id }}">

                                    View

                                </button>

                            </td>

                            <!-- Status -->
                            <td>

                                <form
                                    action="{{ route('order.status.update', $order->id) }}"
                                    method="POST">

                                    @csrf

                                    <select
                                        name="status"
                                        class="form-select rounded-3">

                                        <option value="pending"
                                            {{ $order->status == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="processing"
                                            {{ $order->status == 'processing' ? 'selected' : '' }}>
                                            Processing
                                        </option>

                                        <option value="shipped"
                                            {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                            Shipped
                                        </option>

                                        <option value="out_for_delivery"
                                            {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}>
                                            Out For Delivery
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

                            <!-- Update -->
                            <td>

                                <button
                                    type="submit"
                                    class="btn btn-dark btn-sm rounded-pill px-4">

                                    Update

                                </button>

                                </form>

                            </td>

                        </tr>


                        <!-- Order Modal -->
                        <div
                            class="modal fade"
                            id="orderModal{{ $order->id }}"
                            tabindex="-1">

                            <div class="modal-dialog modal-lg">

                                <div class="modal-content rounded-4 border-0">

                                    <div class="modal-header border-0">

                                        <h5 class="fw-bold">

                                            Order #{{ $order->id }}

                                        </h5>

                                        <button
                                            type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal">
                                        </button>

                                    </div>

                                    <div class="modal-body">

                                        <div class="row g-4">

                                            <!-- Product -->
                                            <div class="col-md-4">

                                                @if($order->product?->thumbnail)

                                                    <img
                                                        src="{{ asset('storage/' . $order->product->thumbnail) }}"
                                                        class="img-fluid rounded-4 shadow-sm"
                                                        style="height:250px;width:100%;object-fit:cover;">

                                                @endif

                                            </div>

                                            <!-- Details -->
                                            <div class="col-md-8">

                                                <h4 class="fw-bold mb-3">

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

                            <td colspan="9" class="text-center py-4">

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

