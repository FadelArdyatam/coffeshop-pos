@extends('layouts.app')

@section('title', 'Detail Order')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-timepicker/css/bootstrap-timepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-tagsinput/dist/bootstrap-tagsinput.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Detail Order</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="{{ route('order.index') }}">Orders</a></div>
                    <div class="breadcrumb-item">Detail Order</div>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Informasi Order</h4>
                                <div class="card-header-action">
                                    <a href="{{ route('order.edit', $order->id) }}" class="btn btn-primary" style="background-color: #ff6b35; border-color: #ff6b35;">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="150"><strong>ID Order</strong></td>
                                                <td>: {{ $order->id }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Transaction Time</strong></td>
                                                <td>: {{ \Carbon\Carbon::parse($order->transaction_time)->format('Y-m-d H:i:s') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Payment Method</strong></td>
                                                <td>: 
                                                    <span class="badge badge-{{ $order->payment_method == 'cash' ? 'success' : ($order->payment_method == 'card' ? 'info' : 'warning') }}">
                                                        {{ ucfirst($order->payment_method) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Order Type</strong></td>
                                                <td>: 
                                                    <span class="badge badge-{{ $order->order_type == 'dine_in' ? 'primary' : ($order->order_type == 'take_away' ? 'secondary' : 'info') }}">
                                                        {{ ucfirst(str_replace('_', ' ', $order->order_type)) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kasir</strong></td>
                                                <td>: {{ $order->nama_kasir }} (ID: {{ $order->id_kasir }})</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="150"><strong>Total Items</strong></td>
                                                <td>: {{ $order->total_item }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sub Total</strong></td>
                                                <td>: Rp {{ number_format($order->sub_total, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tax</strong></td>
                                                <td>: Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Discount</strong></td>
                                                <td>: Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Service Charge</strong></td>
                                                <td>: Rp {{ number_format($order->service_charge, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total</strong></td>
                                                <td>: Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Payment Amount</strong></td>
                                                <td>: <strong>Rp {{ number_format($order->payment_amount, 0, ',', '.') }}</strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                @if($order->orderItems->count() > 0)
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <h5>Order Items</h5>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Product</th>
                                                        <th>Quantity</th>
                                                        <th>Price</th>
                                                        <th>Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($order->orderItems as $item)
                                                    <tr>
                                                        <td>{{ $item->product_name ?? 'Product' }}</td>
                                                        <td>{{ $item->quantity }}</td>
                                                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <div class="card-footer text-right">
                                <a href="{{ route('order.index') }}" class="btn btn-secondary">Back to List</a>
                                <a href="{{ route('order.edit', $order->id) }}" class="btn btn-primary" style="background-color: #ff6b35; border-color: #ff6b35;">Edit Order</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
@endpush 