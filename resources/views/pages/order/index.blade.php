@extends('layouts.app')

@section('title', 'orders')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Orders</h1>
                <div class="section-header-button">
                                            <a href="{{ route('order.create') }}" class="btn btn-primary" style="background-color: #ff6b35; border-color: #ff6b35;">Add New</a>
                </div>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">orders</a></div>
                    <div class="breadcrumb-item">All orders</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        @include('layouts.alert')
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>All orders</h4>
                            </div>
                            <div class="card-body">
                                <div class="float-right">
                                    <form method="GET" action="{{ route('order.index') }}">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search by payment method or kasir" name="search">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" style="background-color: #ff6b35; border-color: #ff6b35;"><i class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="clearfix mb-3"></div>

                                <div class="table-responsive">
                                    <table class="table-striped table">
                                        <tr>
                                            <th>ID</th>
                                            <th>Transaction Time</th>
                                            <th>Payment Method</th>
                                            <th>Kasir</th>
                                            <th>Total Items</th>
                                            <th>Sub Total</th>
                                            <th>Tax</th>
                                            <th>Discount</th>
                                            <th>Payment Amount</th>
                                            <th>Action</th>
                                        </tr>
                                        @foreach ($orders as $order)
                                            <tr>
                                                <td>{{ $order->id }}</td>
                                                <td>{{ \Carbon\Carbon::parse($order->transaction_time)->format('Y-m-d H:i:s') }}</td>
                                                <td>
                                                    <span class="badge badge-{{ $order->payment_method == 'cash' ? 'success' : ($order->payment_method == 'card' ? 'info' : 'warning') }}">
                                                        {{ ucfirst($order->payment_method) }}
                                                    </span>
                                                </td>
                                                <td>{{ $order->nama_kasir }}</td>
                                                <td>{{ $order->total_item }}</td>
                                                <td>Rp {{ number_format($order->sub_total, 0, ',', '.') }}</td>
                                                <td>Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
                                                <td>Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                                                <td>Rp {{ number_format($order->payment_amount, 0, ',', '.') }}</td>
                                                <td>
                                                    <div class="d-flex justify-content-center">
                                                        <a href='{{ route('order.show', $order->id) }}'
                                                            class="btn btn-sm btn-success btn-icon">
                                                            <i class="fas fa-eye"></i>
                                                            View
                                                        </a>
                                                        
                                                        <a href='{{ route('order.edit', $order->id) }}'
                                                            class="btn btn-sm btn-info btn-icon ml-1" style="background-color: #ff6b35; border-color: #ff6b35;">
                                                            <i class="fas fa-edit"></i>
                                                            Edit
                                                        </a>

                                                        <form action="{{ route('order.destroy', $order->id) }}" method="POST"
                                                            class="ml-1">
                                                            <input type="hidden" name="_method" value="DELETE" />
                                                            <input type="hidden" name="_token"
                                                                value="{{ csrf_token() }}" />
                                                            <button class="btn btn-sm btn-danger btn-icon confirm-delete">
                                                                <i class="fas fa-times"></i> Delete
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach


                                    </table>
                                </div>
                                <div class="float-right">
                                    {{ $orders->withQueryString()->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
    <script src="{{ asset('library/selectric/public/jquery.selectric.min.js') }}"></script>

    <!-- Page Specific JS File -->
    <script src="{{ asset('js/page/features-posts.js') }}"></script>
@endpush
