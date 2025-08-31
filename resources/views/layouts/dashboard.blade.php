@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Statistik Utama -->
    <div class="row">
        <!-- Total Pendapatan Hari Ini -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
                    <p>Pendapatan Hari Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <a href="{{ route('pesanan.index') }}" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <!-- Total Pesanan Hari Ini -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $todayOrders }}</h3>
                    <p>Pesanan Hari Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <a href="{{ route('pesanan.index') }}" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <!-- Total Pengeluaran Bulan Ini -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>Rp {{ number_format($monthlyExpenses, 0, ',', '.') }}</h3>
                    <p>Pengeluaran Bulan Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <a href="{{ route('pengeluaran.index') }}" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <!-- Laba Kotor Bulan Ini -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>Rp {{ number_format($grossProfit, 0, ',', '.') }}</h3>
                    <p>Laba Kotor Bulan Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Daftar Pesanan Terbaru -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">5 Pesanan Terbaru</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No. Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                <tr>
                                    <td>{{ $order->nomor_pesanan }}</td>
                                    <td>{{ $order->nama_pemesan }}</td>
                                    <td>Rp {{ number_format($order->total_akhir, 0, ',', '.') }}</td>
                                    <td><span class="badge bg-success">Selesai</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengeluaran Terakhir -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">5 Pembelian Stok Terakhir</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentExpenses as $expense)
                                <tr>
                                    <td>{{ $expense->kodeBelanja }}</td>
                                    <td>{{ $expense->barang->namaBarang ?? '-' }}</td>
                                    <td>{{ $expense->jumlahBeli }}</td>
                                    <td>Rp {{ number_format($expense->totalHarga, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="{{ asset('assets/adminlte/plugins/chart.js/Chart.min.js') }}"></script>
<script>
$(function () {
    // Revenue vs Expense Chart
    var revExpCtx = document.getElementById('revenueExpenseChart').getContext('2d');
    var revExpChart = new Chart(revExpCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueExpenseChart['labels']) !!},
            datasets: [
                {
                    label: 'Pendapatan',
                    backgroundColor: 'rgba(60,141,188,0.9)',
                    borderColor: 'rgba(60,141,188,0.8)',
                    data: {!! json_encode($revenueExpenseChart['revenue']) !!},
                    fill: false
                },
                {
                    label: 'Pengeluaran',
                    backgroundColor: 'rgba(210, 54, 54, 0.9)',
                    borderColor: 'rgba(210, 54, 54, 0.8)',
                    data: {!! json_encode($revenueExpenseChart['expense']) !!},
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + context.raw.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    }
                }
            }
        }
    });

    // Top Products Chart
    var topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
    var topProductsChart = new Chart(topProductsCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($topProducts->pluck('nama_produk')->toArray()) !!},
            datasets: [{
                data: {!! json_encode($topProducts->pluck('total_terjual')->toArray()) !!},
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
});
</script>
@endsection
