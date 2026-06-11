@extends('layouts.backend.app')

@section('title', 'orders')

@section('content')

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
            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Address</th>
                        <th>Products</th>
                        <th>Qty</th>
                        <th>Payment</th>
                        <th>Total</th>
                        <th>Order_Status</th>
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
                                {{ $order->quantity }}
                            </td>

                            <td>

                                <span
                                    class="badge
                                             @if ($order->payment?->payment_status == 'paid') bg-success

                                             @elseif($order->payment?->payment_status == 'pending')
                                                 bg-warning text-dark

                                             @elseif($order->payment?->payment_status == 'failed')
                                                    bg-danger

                                             @else
                                                 bg-secondary @endif
    ">

                                    {{ ucfirst($order->payment?->payment_status ?? 'pending') }}

                                </span>

                            </td>

                            <td>
                                ₹{{ $order->total_amount }}
                            </td>

                            <td>

                                <form action="{{ route('order.status.update', $order->id) }}" method="POST">

                                    @csrf

                                    <select name="status" class="form-select form-select-sm">

                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                            Processing
                                        </option>

                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                            Shipped
                                        </option>
                                        <option value="out_for_delivery" {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}> 
                                            Out For Delivery
                                        </option>

                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                            Delivered
                                        </option>

                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                            Cancelled
                                        </option>

                                    </select>

                            </td>

                            <td>

                                <button type="submit" class="btn btn-warning btn-sm">

                                    Update
                                </button>

                                </form>

                            </td>

                        </tr>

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
@endsection
