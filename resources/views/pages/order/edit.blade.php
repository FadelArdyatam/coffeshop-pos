@extends('layouts.app')

@section('title', 'Edit Order')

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
                <h1>Edit Order</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="{{ route('order.index') }}">Orders</a></div>
                    <div class="breadcrumb-item">Edit Order</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Form Edit Order</h2>

                <div class="card">
                    <form action="{{ route('order.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-header">
                            <h4>Data Order</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Payment Amount</label>
                                        <input type="number" step="0.01" id="payment_amount"
                                            class="form-control @error('payment_amount') is-invalid @enderror"
                                            name="payment_amount" value="{{ old('payment_amount', $order->payment_amount) }}" required>
                                        @error('payment_amount')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Sub Total</label>
                                        <input type="number" step="0.01" id="sub_total"
                                            class="form-control @error('sub_total') is-invalid @enderror"
                                            name="sub_total" value="{{ old('sub_total', $order->sub_total) }}" required>
                                        @error('sub_total')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tax</label>
                                        <input type="number" step="0.01" id="tax"
                                            class="form-control @error('tax') is-invalid @enderror"
                                            name="tax" value="{{ old('tax', $order->tax) }}" required>
                                        @error('tax')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Discount</label>
                                        <input type="number" step="0.01" id="discount"
                                            class="form-control @error('discount') is-invalid @enderror"
                                            name="discount" value="{{ old('discount', $order->discount) }}" required>
                                        @error('discount')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Service Charge</label>
                                        <input type="number" step="0.01" id="service_charge"
                                            class="form-control @error('service_charge') is-invalid @enderror"
                                            name="service_charge" value="{{ old('service_charge', $order->service_charge) }}" required>
                                        @error('service_charge')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Total</label>
                                        <input type="number" step="0.01" id="total"
                                            class="form-control @error('total') is-invalid @enderror"
                                            name="total" value="{{ old('total', $order->total) }}" required readonly>
                                        @error('total')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Payment Method</label>
                                        <select class="form-control @error('payment_method') is-invalid @enderror" name="payment_method" required>
                                            <option value="">Pilih Metode Pembayaran</option>
                                            <option value="cash" {{ old('payment_method', $order->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                            <option value="card" {{ old('payment_method', $order->payment_method) == 'card' ? 'selected' : '' }}>Card</option>
                                            <option value="qris" {{ old('payment_method', $order->payment_method) == 'qris' ? 'selected' : '' }}>QRIS</option>
                                            <option value="transfer" {{ old('payment_method', $order->payment_method) == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                        </select>
                                        @error('payment_method')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Total Item</label>
                                        <input type="number"
                                            class="form-control @error('total_item') is-invalid @enderror"
                                            name="total_item" value="{{ old('total_item', $order->total_item) }}" required>
                                        @error('total_item')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>ID Kasir</label>
                                        <input type="number"
                                            class="form-control @error('id_kasir') is-invalid @enderror"
                                            name="id_kasir" value="{{ old('id_kasir', $order->id_kasir) }}" required>
                                        @error('id_kasir')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Nama Kasir</label>
                                        <input type="text"
                                            class="form-control @error('nama_kasir') is-invalid @enderror"
                                            name="nama_kasir" value="{{ old('nama_kasir', $order->nama_kasir) }}" required>
                                        @error('nama_kasir')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Transaction Time</label>
                                        <input type="datetime-local"
                                            class="form-control @error('transaction_time') is-invalid @enderror"
                                            name="transaction_time" value="{{ old('transaction_time', date('Y-m-d\TH:i', strtotime($order->transaction_time))) }}" required>
                                        @error('transaction_time')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Order Type</label>
                                        <select class="form-control @error('order_type') is-invalid @enderror" name="order_type" required>
                                            <option value="">Pilih Tipe Order</option>
                                            <option value="dine_in" {{ old('order_type', $order->order_type) == 'dine_in' ? 'selected' : '' }}>Dine In</option>
                                            <option value="take_away" {{ old('order_type', $order->order_type) == 'take_away' ? 'selected' : '' }}>Take Away</option>
                                            <option value="delivery" {{ old('order_type', $order->order_type) == 'delivery' ? 'selected' : '' }}>Delivery</option>
                                        </select>
                                        @error('order_type')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right card-footer">
                            <button type="button" class="btn btn-secondary" onclick="window.location.href='{{ route('order.index') }}'">Cancel</button>
                            <button class="btn btn-primary" style="background-color: #ff6b35; border-color: #ff6b35;">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        // Fungsi untuk menghitung total secara otomatis
        function calculateTotal() {
            const subTotal = parseFloat(document.getElementById('sub_total').value) || 0;
            const tax = parseFloat(document.getElementById('tax').value) || 0;
            const discount = parseFloat(document.getElementById('discount').value) || 0;
            const serviceCharge = parseFloat(document.getElementById('service_charge').value) || 0;
            
            // Rumus: sub_total + tax + service_charge - discount
            const total = subTotal + tax + serviceCharge - discount;
            
            document.getElementById('total').value = total.toFixed(2);
        }

        // Event listeners untuk input yang mempengaruhi perhitungan
        document.getElementById('sub_total').addEventListener('input', calculateTotal);
        document.getElementById('tax').addEventListener('input', calculateTotal);
        document.getElementById('discount').addEventListener('input', calculateTotal);
        document.getElementById('service_charge').addEventListener('input', calculateTotal);

        // Hitung total saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            calculateTotal();
        });
    </script>
@endpush
