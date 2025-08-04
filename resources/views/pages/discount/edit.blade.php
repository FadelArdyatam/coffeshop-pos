@extends('layouts.app')

@section('title', 'Edit Discount')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-timepicker/css/bootstrap-timepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-tagsinput/dist/bootstrap-tagsinput.css') }}">
    <style>
        .preview-box {
            background: #e9ecef;
            border: 2px solid #ff6b35;
            border-radius: 5px;
            padding: 10px;
            font-weight: bold;
            text-align: center;
            font-size: 16px;
            color: #495057;
            margin-top: 10px;
        }
    </style>
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Edit Discount</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Forms</a></div>
                    <div class="breadcrumb-item">Discounts</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Discounts</h2>

                <form action="{{ route('discount.update', $discount->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $discount->name }}">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description">{{ $discount->description }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="type">Type</label>
                        <select class="form-control" id="type" name="type">
                            <option value="fixed" {{ $discount->type == 'fixed' ? 'selected' : '' }}>Fixed</option>
                            <option value="percentage" {{ $discount->type == 'percentage' ? 'selected' : '' }}>Percentage</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="value">Value</label>
                        <input type="text" class="form-control" id="value" name="value" value="{{ $discount->value }}">
                    </div>

                    <!-- Preview Box untuk menampilkan hasil perhitungan -->
                    <div class="preview-box" id="discount-preview">
                        Preview: Masukkan nilai untuk melihat hasil
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="active" {{ $discount->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $discount->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="expired_date">Expired Date</label>
                        <input type="date" class="form-control" id="expired_date" name="expired_date" value="{{ $discount->expired_date }}">
                    </div>

                    <div class="card-footer text-right">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='{{ url()->previous() }}'">Cancel</button>
                        <button class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        // Fungsi untuk format angka ke format rupiah
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(angka);
        }

        // Fungsi untuk menghitung preview diskon
        function calculateDiscountPreview() {
            const type = document.getElementById('type').value;
            const value = parseFloat(document.getElementById('value').value) || 0;
            let previewText = '';

            if (type === 'fixed') {
                previewText = `Diskon Tetap: ${formatRupiah(value)}`;
            } else if (type === 'percentage') {
                previewText = `Diskon Persentase: ${value}%`;
                
                // Contoh perhitungan dengan harga Rp 100.000
                const examplePrice = 100000;
                const discountAmount = (examplePrice * value) / 100;
                const finalPrice = examplePrice - discountAmount;
                
                previewText += `<br>Contoh: Harga Rp 100.000 → Diskon ${formatRupiah(discountAmount)} → Harga Akhir ${formatRupiah(finalPrice)}`;
            }

            document.getElementById('discount-preview').innerHTML = previewText;
        }

        // Event listeners
        document.getElementById('type').addEventListener('change', calculateDiscountPreview);
        document.getElementById('value').addEventListener('input', calculateDiscountPreview);

        // Inisialisasi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            calculateDiscountPreview();
        });
    </script>
@endpush
