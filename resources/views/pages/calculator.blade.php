@extends('layouts.app')

@section('title', 'Kalkulator')

@push('style')
    <style>
        .calculator-container {
            max-width: 600px;
            margin: 0 auto;
        }
        .calc-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
        }
        .calc-section h4 {
            color: #ff6b35;
            margin-bottom: 15px;
        }
        .result-box {
            background: #e9ecef;
            border: 2px solid #ff6b35;
            border-radius: 5px;
            padding: 10px;
            font-weight: bold;
            text-align: center;
            font-size: 18px;
            color: #495057;
        }
        .form-group label {
            font-weight: 600;
            color: #495057;
        }
        .btn-calc {
            background-color: #ff6b35;
            border-color: #ff6b35;
            color: white;
        }
        .btn-calc:hover {
            background-color: #e55a2b;
            border-color: #e55a2b;
            color: white;
        }
    </style>
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Kalkulator</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item">Kalkulator</div>
                </div>
            </div>

            <div class="section-body">
                <div class="calculator-container">
                    
                    <!-- Kalkulator Sederhana -->
                    <div class="calc-section">
                        <h4><i class="fas fa-calculator"></i> Kalkulator Sederhana</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Angka Pertama</label>
                                    <input type="number" step="0.01" id="num1" class="form-control" placeholder="Masukkan angka pertama">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Angka Kedua</label>
                                    <input type="number" step="0.01" id="num2" class="form-control" placeholder="Masukkan angka kedua">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Operasi</label>
                                    <select id="operation" class="form-control">
                                        <option value="add">Penjumlahan (+)</option>
                                        <option value="subtract">Pengurangan (-)</option>
                                        <option value="multiply">Perkalian (×)</option>
                                        <option value="divide">Pembagian (÷)</option>
                                        <option value="power">Pangkat (^)</option>
                                        <option value="percentage">Persentase (%)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="result-box" id="simple-result">
                                    Hasil: 0
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kalkulator Persentase -->
                    <div class="calc-section">
                        <h4><i class="fas fa-percentage"></i> Kalkulator Persentase</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nilai Awal</label>
                                    <input type="number" step="0.01" id="initial-value" class="form-control" placeholder="Masukkan nilai awal">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Persentase (%)</label>
                                    <input type="number" step="0.01" id="percentage-value" class="form-control" placeholder="Masukkan persentase">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="result-box" id="percentage-result">
                                    Hasil: 0
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kalkulator Diskon -->
                    <div class="calc-section">
                        <h4><i class="fas fa-tags"></i> Kalkulator Diskon</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Harga Asli</label>
                                    <input type="number" step="0.01" id="original-price" class="form-control" placeholder="Masukkan harga asli">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Persentase Diskon (%)</label>
                                    <input type="number" step="0.01" id="discount-percentage" class="form-control" placeholder="Masukkan persentase diskon">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="result-box" id="discount-result">
                                    Harga Setelah Diskon: Rp 0
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kalkulator Pajak -->
                    <div class="calc-section">
                        <h4><i class="fas fa-receipt"></i> Kalkulator Pajak</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Sub Total</label>
                                    <input type="number" step="0.01" id="subtotal" class="form-control" placeholder="Masukkan sub total">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Pajak (%)</label>
                                    <input type="number" step="0.01" id="tax-rate" class="form-control" placeholder="Masukkan persentase pajak" value="11">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Service Charge (%)</label>
                                    <input type="number" step="0.01" id="service-charge-rate" class="form-control" placeholder="Masukkan service charge" value="10">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="result-box" id="tax-result">
                                    Total: Rp 0
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kalkulator Keuntungan -->
                    <div class="calc-section">
                        <h4><i class="fas fa-chart-line"></i> Kalkulator Keuntungan</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Harga Jual</label>
                                    <input type="number" step="0.01" id="selling-price" class="form-control" placeholder="Masukkan harga jual">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Harga Beli</label>
                                    <input type="number" step="0.01" id="buying-price" class="form-control" placeholder="Masukkan harga beli">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="result-box" id="profit-result">
                                    Keuntungan: Rp 0 (0%)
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
    <script>
        // Fungsi untuk format angka ke format rupiah
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(angka);
        }

        // Kalkulator Sederhana
        function calculateSimple() {
            const num1 = parseFloat(document.getElementById('num1').value) || 0;
            const num2 = parseFloat(document.getElementById('num2').value) || 0;
            const operation = document.getElementById('operation').value;
            let result = 0;

            switch(operation) {
                case 'add':
                    result = num1 + num2;
                    break;
                case 'subtract':
                    result = num1 - num2;
                    break;
                case 'multiply':
                    result = num1 * num2;
                    break;
                case 'divide':
                    result = num2 !== 0 ? num1 / num2 : 0;
                    break;
                case 'power':
                    result = Math.pow(num1, num2);
                    break;
                case 'percentage':
                    result = (num1 * num2) / 100;
                    break;
            }

            document.getElementById('simple-result').textContent = `Hasil: ${result.toFixed(2)}`;
        }

        // Kalkulator Persentase
        function calculatePercentage() {
            const initialValue = parseFloat(document.getElementById('initial-value').value) || 0;
            const percentageValue = parseFloat(document.getElementById('percentage-value').value) || 0;
            const result = (initialValue * percentageValue) / 100;
            
            document.getElementById('percentage-result').textContent = `Hasil: ${result.toFixed(2)}`;
        }

        // Kalkulator Diskon
        function calculateDiscount() {
            const originalPrice = parseFloat(document.getElementById('original-price').value) || 0;
            const discountPercentage = parseFloat(document.getElementById('discount-percentage').value) || 0;
            const discountAmount = (originalPrice * discountPercentage) / 100;
            const finalPrice = originalPrice - discountAmount;
            
            document.getElementById('discount-result').textContent = `Harga Setelah Diskon: ${formatRupiah(finalPrice)}`;
        }

        // Kalkulator Pajak
        function calculateTax() {
            const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
            const taxRate = parseFloat(document.getElementById('tax-rate').value) || 0;
            const serviceChargeRate = parseFloat(document.getElementById('service-charge-rate').value) || 0;
            
            const taxAmount = (subtotal * taxRate) / 100;
            const serviceChargeAmount = (subtotal * serviceChargeRate) / 100;
            const total = subtotal + taxAmount + serviceChargeAmount;
            
            document.getElementById('tax-result').textContent = `Total: ${formatRupiah(total)}`;
        }

        // Kalkulator Keuntungan
        function calculateProfit() {
            const sellingPrice = parseFloat(document.getElementById('selling-price').value) || 0;
            const buyingPrice = parseFloat(document.getElementById('buying-price').value) || 0;
            const profit = sellingPrice - buyingPrice;
            const profitPercentage = buyingPrice !== 0 ? (profit / buyingPrice) * 100 : 0;
            
            document.getElementById('profit-result').textContent = `Keuntungan: ${formatRupiah(profit)} (${profitPercentage.toFixed(2)}%)`;
        }

        // Event listeners untuk kalkulator sederhana
        document.getElementById('num1').addEventListener('input', calculateSimple);
        document.getElementById('num2').addEventListener('input', calculateSimple);
        document.getElementById('operation').addEventListener('change', calculateSimple);

        // Event listeners untuk kalkulator persentase
        document.getElementById('initial-value').addEventListener('input', calculatePercentage);
        document.getElementById('percentage-value').addEventListener('input', calculatePercentage);

        // Event listeners untuk kalkulator diskon
        document.getElementById('original-price').addEventListener('input', calculateDiscount);
        document.getElementById('discount-percentage').addEventListener('input', calculateDiscount);

        // Event listeners untuk kalkulator pajak
        document.getElementById('subtotal').addEventListener('input', calculateTax);
        document.getElementById('tax-rate').addEventListener('input', calculateTax);
        document.getElementById('service-charge-rate').addEventListener('input', calculateTax);

        // Event listeners untuk kalkulator keuntungan
        document.getElementById('selling-price').addEventListener('input', calculateProfit);
        document.getElementById('buying-price').addEventListener('input', calculateProfit);

        // Inisialisasi perhitungan saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            calculateSimple();
            calculatePercentage();
            calculateDiscount();
            calculateTax();
            calculateProfit();
        });
    </script>
@endpush 