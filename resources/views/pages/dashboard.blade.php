@extends('layouts.app')

@section('title', 'Dashboard Coffee Shop')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/jqvmap/dist/jqvmap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/summernote/dist/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/chart.js/dist/Chart.min.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Dashboard Coffee Shop</h1>
            </div>
            
            <!-- Statistik Cards -->
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="background-color: #ff6b35;">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Orders</h4>
                            </div>
                            <div class="card-body">
                                {{-- {{ \App\Models\Order::count() }} --}}
                                150
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="background-color: #ff8c42;">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Revenue</h4>
                            </div>
                            <div class="card-body">
                                {{-- Rp {{ number_format(\App\Models\Order::sum('payment_amount'), 0, ',', '.') }} --}}
                                30
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="background-color: #ffa726;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Customers</h4>
                            </div>
                            <div class="card-body">
                                {{-- {{ \App\Models\Order::distinct('id_kasir')->count() }} --}}
                                76
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="background-color: #ffb74d;">
                            <i class="fas fa-coffee"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Today Orders</h4>
                            </div>
                            <div class="card-body">
                                12{{-- {{ \App\Models\Order::whereDate('transaction_time', today())->count() }} --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row">
                <div class="col-lg-8 col-md-12 col-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Revenue Chart (Last 7 Days)</h4>
                            <div class="card-header-action">
                                <div class="btn-group">
                                    <a href="#" class="btn btn-primary" style="background-color: #ff6b35; border-color: #ff6b35;">Week</a>
                                    <a href="#" class="btn">Month</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="position: relative; height: 300px; width: 100%;">
                                <canvas id="revenueChart"></canvas>
                            </div>
                            <div class="statistic-details mt-sm-4">
                                <div class="statistic-details-item">
                                    <span class="text-muted"><span class="text-primary" style="color: #ff6b35 !important;"><i class="fas fa-caret-up"></i></span> 7%</span>
                                    <div class="detail-value">Rp {{ number_format(\App\Models\Order::whereDate('transaction_time', today())->sum('payment_amount'), 0, ',', '.') }}</div>
                                    <div class="detail-name">Today's Revenue</div>
                                </div>
                                <div class="statistic-details-item">
                                    <span class="text-muted"><span class="text-danger"><i class="fas fa-caret-down"></i></span> 23%</span>
                                    <div class="detail-value">Rp {{ number_format(\App\Models\Order::whereBetween('transaction_time', [now()->startOfWeek(), now()->endOfWeek()])->sum('payment_amount'), 0, ',', '.') }}</div>
                                    <div class="detail-name">This Week's Revenue</div>
                                </div>
                                <div class="statistic-details-item">
                                    <span class="text-muted"><span class="text-primary" style="color: #ff6b35 !important;"><i class="fas fa-caret-up"></i></span>9%</span>
                                    <div class="detail-value">Rp {{ number_format(\App\Models\Order::whereMonth('transaction_time', now()->month)->sum('payment_amount'), 0, ',', '.') }}</div>
                                    <div class="detail-name">This Month's Revenue</div>
                                </div>
                                <div class="statistic-details-item">
                                    <span class="text-muted"><span class="text-primary" style="color: #ff6b35 !important;"><i class="fas fa-caret-up"></i></span> 19%</span>
                                    <div class="detail-value">Rp {{ number_format(\App\Models\Order::whereYear('transaction_time', now()->year)->sum('payment_amount'), 0, ',', '.') }}</div>
                                    <div class="detail-name">This Year's Revenue</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 col-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Payment Methods</h4>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="position: relative; height: 250px; width: 100%;">
                                <canvas id="paymentMethodChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Recent Orders</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Transaction Time</th>
                                            <th>Payment Method</th>
                                            <th>Kasir</th>
                                            <th>Total Items</th>
                                            <th>Payment Amount</th>
                                            <th>Order Type</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(\App\Models\Order::latest('transaction_time')->take(5)->get() as $order)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($order->transaction_time)->format('Y-m-d H:i:s') }}</td>
                                            <td>
                                                <span class="badge badge-{{ $order->payment_method == 'cash' ? 'success' : ($order->payment_method == 'card' ? 'info' : 'warning') }}">
                                                    {{ ucfirst($order->payment_method) }}
                                                </span>
                                            </td>
                                            <td>{{ $order->nama_kasir }}</td>
                                            <td>{{ $order->total_item }}</td>
                                            <td>Rp {{ number_format($order->payment_amount, 0, ',', '.') }}</td>
                                            <td>
                                                <span class="badge badge-{{ $order->order_type == 'dine_in' ? 'primary' : ($order->order_type == 'take_away' ? 'secondary' : 'info') }}">
                                                    {{ ucfirst(str_replace('_', ' ', $order->order_type)) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Type Distribution -->
            <div class="row">
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Order Type Distribution</h4>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="position: relative; height: 250px; width: 100%;">
                                <canvas id="orderTypeChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Top Performing Kasir</h4>
                        </div>
                        <div class="card-body">
                            @php
                                $topKasir = \App\Models\Order::selectRaw('nama_kasir, COUNT(*) as total_orders, SUM(payment_amount) as total_revenue')
                                    ->groupBy('nama_kasir')
                                    ->orderBy('total_revenue', 'desc')
                                    ->take(5)
                                    ->get();
                            @endphp
                            @foreach($topKasir as $kasir)
                            <div class="mb-4">
                                <div class="float-right text-small font-weight-bold text-muted">{{ $kasir->total_orders }} orders</div>
                                <div class="mb-1 font-weight-bold">{{ $kasir->nama_kasir }}</div>
                                <div class="progress" data-height="3">
                                    <div class="progress-bar" role="progressbar" 
                                         data-width="{{ ($kasir->total_revenue / $topKasir->first()->total_revenue) * 100 }}%" 
                                         aria-valuenow="{{ ($kasir->total_revenue / $topKasir->first()->total_revenue) * 100 }}" 
                                         aria-valuemin="0" aria-valuemax="100"
                                         style="background-color: #ff6b35;"></div>
                                </div>
                                <div class="text-small text-muted">Rp {{ number_format($kasir->total_revenue, 0, ',', '.') }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
    <script src="{{ asset('library/simpleweather/jquery.simpleWeather.min.js') }}"></script>
    <script src="{{ asset('library/chart.js/dist/Chart.min.js') }}"></script>
    <script src="{{ asset('library/jqvmap/dist/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset('library/jqvmap/dist/maps/jquery.vmap.world.js') }}"></script>
    <script src="{{ asset('library/summernote/dist/summernote-bs4.min.js') }}"></script>
    <script src="{{ asset('library/chocolat/dist/js/jquery.chocolat.min.js') }}"></script>

    <!-- Page Specific JS File -->
    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['Jan 1', 'Jan 2', 'Jan 3', 'Jan 4', 'Jan 5', 'Jan 6', 'Jan 7'],
                datasets: [{
                    label: 'Revenue',
                    data: [1500000, 2200000, 1800000, 2500000, 3000000, 2800000, 3200000],
                    borderColor: '#ff6b35',
                    backgroundColor: 'rgba(255, 107, 53, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // Payment Method Chart
        const paymentCtx = document.getElementById('paymentMethodChart').getContext('2d');
        const paymentChart = new Chart(paymentCtx, {
            type: 'doughnut',
            data: {
                labels: ['Cash', 'Card', 'QRIS', 'Transfer'],
                datasets: [{
                    data: [45, 25, 20, 10],
                    backgroundColor: ['#ff6b35', '#ff8c42', '#ffa726', '#ffb74d'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Order Type Chart
        const orderTypeCtx = document.getElementById('orderTypeChart').getContext('2d');
        const orderTypeChart = new Chart(orderTypeCtx, {
            type: 'bar',
            data: {
                labels: ['Dine In', 'Take Away', 'Delivery'],
                datasets: [{
                    label: 'Orders',
                    data: [60, 30, 10],
                    backgroundColor: ['#ff6b35', '#ff8c42', '#ffa726'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endpush
