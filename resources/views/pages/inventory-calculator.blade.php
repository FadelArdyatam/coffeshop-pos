@extends('layouts.app')

@section('title', 'Kalkulator Inventory')

@push('style')
    <style>
        .calculator-container {
            max-width: 800px;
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
            padding: 15px;
            font-weight: bold;
            text-align: center;
            font-size: 16px;
            color: #495057;
            margin-top: 15px;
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
        .summary-box {
            background: #d4edda;
            border: 2px solid #28a745;
            border-radius: 5px;
            padding: 15px;
            margin-top: 15px;
        }
        .summary-box h5 {
            color: #155724;
            margin-bottom: 10px;
        }
    </style>
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Kalkulator Inventory</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item">Kalkulator Inventory</div>
                </div>
            </div>

            <div class="section-body">
                <div class="calculator-container">
                    
                    <!-- Kalkulator Stok -->
                    <div class="calc-section">
                        <h4><i class="fas fa-boxes"></i> Kalkulator Stok</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Stok Awal</label>
                                    <input type="number" id="initial-stock" class="form-control" placeholder="Masukkan stok awal">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Stok Masuk</label>
                                    <input type="number" id="stock-in" class="form-control" placeholder="Masukkan stok masuk">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Stok Keluar</label>
                                    <input type="number" id="stock-out" class="form-control" placeholder="Masukkan stok keluar">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="result-box" id="stock-result">
                                    Stok Akhir: 0
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kalkulator Harga -->
                    <div class="calc-section">
                        <h4><i class="fas fa-dollar-sign"></i> Kalkulator Harga</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Harga Beli</label>
                                    <input type="number" step="0.01" id="buying-price" class="form-control" placeholder="Masukkan harga beli">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Margin (%)</label>
                                    <input type="number" step="0.01" id="margin-percentage" class="form-control" placeholder="Masukkan margin" value="30">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Biaya Tambahan</label>
                                    <input type="number" step="0.01" id="additional-cost" class="form-control" placeholder="Biaya tambahan" value="0">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="result-box" id="price-result">
                                    Harga Jual: Rp 0
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kalkulator Keuntungan -->
                    <div class="calc-section">
                        <h4><i class="fas fa-chart-line"></i> Kalkulator Keuntungan</h4>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Harga Jual</label>
                                    <input type="number" step="0.01" id="selling-price-profit" class="form-control" placeholder="Harga jual">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Harga Beli</label>
                                    <input type="number" step="0.01" id="buying-price-profit" class="form-control" placeholder="Harga beli">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Jumlah Terjual</label>
                                    <input type="number" id="quantity-sold" class="form-control" placeholder="Jumlah terjual">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Biaya Operasional</label>
                                    <input type="number" step="0.01" id="operational-cost" class="form-control" placeholder="Biaya operasional" value="0">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="summary-box" id="profit-summary">
                                    <h5>Ringkasan Keuntungan:</h5>
                                    <div>Keuntungan per Unit: Rp 0</div>
                                    <div>Keuntungan Total: Rp 0</div>
                                    <div>Margin: 0%</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kalkulator Reorder Point -->
                    <div class="calc-section">
                        <h4><i class="fas fa-exclamation-triangle"></i> Kalkulator Reorder Point</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Rata-rata Penggunaan Harian</label>
                                    <input type="number" step="0.01" id="daily-usage" class="form-control" placeholder="Penggunaan per hari">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Lead Time (Hari)</label>
                                    <input type="number" id="lead-time" class="form-control" placeholder="Waktu pengiriman" value="7">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Safety Stock</label>
                                    <input type="number" id="safety-stock" class="form-control" placeholder="Stok aman" value="10">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="result-box" id="reorder-result">
                                    Reorder Point: 0 unit
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kalkulator Break Even Point -->
                    <div class="calc-section">
                        <h4><i class="fas fa-balance-scale"></i> Kalkulator Break Even Point</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Fixed Cost</label>
                                    <input type="number" step="0.01" id="fixed-cost" class="form-control" placeholder="Biaya tetap">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Harga Jual per Unit</label>
                                    <input type="number" step="0.01" id="selling-price-bep" class="form-control" placeholder="Harga jual per unit">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Variable Cost per Unit</label>
                                    <input type="number" step="0.01" id="variable-cost" class="form-control" placeholder="Biaya variabel per unit">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="result-box" id="bep-result">
                                    Break Even Point: 0 unit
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

        // Kalkulator Stok
        function calculateStock() {
            const initialStock = parseFloat(document.getElementById('initial-stock').value) || 0;
            const stockIn = parseFloat(document.getElementById('stock-in').value) || 0;
            const stockOut = parseFloat(document.getElementById('stock-out').value) || 0;
            
            const finalStock = initialStock + stockIn - stockOut;
            
            document.getElementById('stock-result').textContent = `Stok Akhir: ${finalStock} unit`;
        }

        // Kalkulator Harga
        function calculatePrice() {
            const buyingPrice = parseFloat(document.getElementById('buying-price').value) || 0;
            const marginPercentage = parseFloat(document.getElementById('margin-percentage').value) || 0;
            const additionalCost = parseFloat(document.getElementById('additional-cost').value) || 0;
            
            const marginAmount = (buyingPrice * marginPercentage) / 100;
            const sellingPrice = buyingPrice + marginAmount + additionalCost;
            
            document.getElementById('price-result').textContent = `Harga Jual: ${formatRupiah(sellingPrice)}`;
        }

        // Kalkulator Keuntungan
        function calculateProfit() {
            const sellingPrice = parseFloat(document.getElementById('selling-price-profit').value) || 0;
            const buyingPrice = parseFloat(document.getElementById('buying-price-profit').value) || 0;
            const quantitySold = parseFloat(document.getElementById('quantity-sold').value) || 0;
            const operationalCost = parseFloat(document.getElementById('operational-cost').value) || 0;
            
            const profitPerUnit = sellingPrice - buyingPrice;
            const totalProfit = (profitPerUnit * quantitySold) - operationalCost;
            const margin = buyingPrice !== 0 ? (profitPerUnit / buyingPrice) * 100 : 0;
            
            const summary = `
                <h5>Ringkasan Keuntungan:</h5>
                <div>Keuntungan per Unit: ${formatRupiah(profitPerUnit)}</div>
                <div>Keuntungan Total: ${formatRupiah(totalProfit)}</div>
                <div>Margin: ${margin.toFixed(2)}%</div>
            `;
            
            document.getElementById('profit-summary').innerHTML = summary;
        }

        // Kalkulator Reorder Point
        function calculateReorderPoint() {
            const dailyUsage = parseFloat(document.getElementById('daily-usage').value) || 0;
            const leadTime = parseFloat(document.getElementById('lead-time').value) || 0;
            const safetyStock = parseFloat(document.getElementById('safety-stock').value) || 0;
            
            const reorderPoint = (dailyUsage * leadTime) + safetyStock;
            
            document.getElementById('reorder-result').textContent = `Reorder Point: ${reorderPoint.toFixed(0)} unit`;
        }

        // Kalkulator Break Even Point
        function calculateBEP() {
            const fixedCost = parseFloat(document.getElementById('fixed-cost').value) || 0;
            const sellingPrice = parseFloat(document.getElementById('selling-price-bep').value) || 0;
            const variableCost = parseFloat(document.getElementById('variable-cost').value) || 0;
            
            const contributionMargin = sellingPrice - variableCost;
            const bep = contributionMargin !== 0 ? fixedCost / contributionMargin : 0;
            
            document.getElementById('bep-result').textContent = `Break Even Point: ${bep.toFixed(0)} unit`;
        }

        // Event listeners untuk kalkulator stok
        document.getElementById('initial-stock').addEventListener('input', calculateStock);
        document.getElementById('stock-in').addEventListener('input', calculateStock);
        document.getElementById('stock-out').addEventListener('input', calculateStock);

        // Event listeners untuk kalkulator harga
        document.getElementById('buying-price').addEventListener('input', calculatePrice);
        document.getElementById('margin-percentage').addEventListener('input', calculatePrice);
        document.getElementById('additional-cost').addEventListener('input', calculatePrice);

        // Event listeners untuk kalkulator keuntungan
        document.getElementById('selling-price-profit').addEventListener('input', calculateProfit);
        document.getElementById('buying-price-profit').addEventListener('input', calculateProfit);
        document.getElementById('quantity-sold').addEventListener('input', calculateProfit);
        document.getElementById('operational-cost').addEventListener('input', calculateProfit);

        // Event listeners untuk kalkulator reorder point
        document.getElementById('daily-usage').addEventListener('input', calculateReorderPoint);
        document.getElementById('lead-time').addEventListener('input', calculateReorderPoint);
        document.getElementById('safety-stock').addEventListener('input', calculateReorderPoint);

        // Event listeners untuk kalkulator break even point
        document.getElementById('fixed-cost').addEventListener('input', calculateBEP);
        document.getElementById('selling-price-bep').addEventListener('input', calculateBEP);
        document.getElementById('variable-cost').addEventListener('input', calculateBEP);

        // Inisialisasi perhitungan saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            calculateStock();
            calculatePrice();
            calculateProfit();
            calculateReorderPoint();
            calculateBEP();
        });
    </script>
@endpush 