@extends('layouts.app')
@section('title')
    Laporan Grafik
@endsection

@section('style')
    <style>
        @font-face {
            font-family: 'Calibri';
            src: local('Calibri');
        }

        .card-custom {
            border: 1px solid #e3e6f0;
            border-radius: 12px;
            background: #fff;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.05);
        }

        .chart-title {
            font-family: 'Calibri', sans-serif;
            font-size: 1.2rem;
            font-weight: 400; 
            color: #000000;    
            margin-bottom: 20px;
            text-align: left;  
            display: block;
        }

        .chart-wrapper {
            position: relative;
            height: 400px;
            width: 100%;
        }

        .no-border-col {
            border: none !important;
        }

        .graph-row {
            margin-bottom: 50px;
        }

        /* Pastikan semua kolom memiliki padding yang sama */
        .graph-row .col-md-6 {
            padding-left: 15px;
            padding-right: 15px;
        }
    </style>
@endsection

@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Grafik</span>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="card p-4 mb-4" style="border-radius: 10px;">
            <form action="{{ route('grafik.filter') }}" method="post">
                @csrf
                <div class="row align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Dari</label>
                        <input type="date" class="form-control shadow-sm" name="from" value="{{ $from ?? '2026-02-01' }}">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Sampai</label>
                        <input type="date" class="form-control shadow-sm" name="to" value="{{ $to ?? '2026-02-28' }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-success w-100">Proses</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-custom">
            <!-- Baris 1: Grafik Kategori -->
            <div class="row graph-row">
                <div class="col-md-6 no-border-col">
                    <span class="chart-title">Grafik Kategori (Total Transaksi Kotor)</span>
                    <div class="chart-wrapper">
                        <canvas id="chartAtasBar"></canvas>
                    </div>
                </div>
                <div class="col-md-6 no-border-col">
                    <span class="chart-title">Grafik Kategori</span>
                    <div class="chart-wrapper">
                        <canvas id="chartAtasPie"></canvas>
                    </div>
                </div>
            </div>

            <!-- Baris 2: Top Penjualan Berdasarkan Kategori -->
            <div class="row graph-row">
                <div class="col-md-6 no-border-col">
                    <span class="chart-title">Grafik Top Penjualan Berdasarkan Kategori</span>
                    <div class="chart-wrapper">
                        <canvas id="chartKatBarDetail"></canvas>
                    </div>
                </div>
                <div class="col-md-6 no-border-col">
                    <span class="chart-title">Grafik Top Penjualan Berdasarkan Kategori (Pie Chart)</span>
                    <div class="chart-wrapper">
                        <canvas id="chartKatPieDetail"></canvas>
                    </div>
                </div>
            </div>

            <!-- Baris 3: Produk Terjual Top 10 -->
            <div class="row graph-row">
                <div class="col-md-6 no-border-col">
                    <span class="chart-title">Grafik Jumlah Produk Terjual (Top 10)</span>
                    <div class="chart-wrapper">
                        <canvas id="chartTopQty"></canvas>
                    </div>
                </div>
                <div class="col-md-6 no-border-col">
                    <span class="chart-title">Grafik Nominal Produk Terjual (Top 10)</span>
                    <div class="chart-wrapper">
                        <canvas id="chartTopNominal"></canvas>
                    </div>
                </div>
            </div>

            <!-- Baris 4: Grafik Bulanan (Full Width) -->
            <div class="row">
                <div class="col-md-12">
                    <span class="chart-title">Grafik Penjualan Per Bulan</span>
                    <div class="chart-wrapper" style="height: 400px;">
                        <canvas id="chartLineBulanan"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dataKat = @json($kategori_top);
            const dataKatRupiah = @json($kategori_rupiah);
            const dataProdQty = @json($product_top);
            const dataProdNom = @json($product_top_nominal);
            const dataJual = @json($penjualan);

            const palettePastel = ['#FFB1C1', '#9AD0F5', '#FFE5A0', '#A5DFDF', '#CCB1FF', '#FFCC99', '#E2E2E2', '#FF9F40', '#99FF99', '#B1E4E4'];

            // GRAFIK PERTAMA KIRI - Total Transaksi Kotor (RUPIAH)
            new Chart(document.getElementById('chartAtasBar'), {
                type: 'bar',
                data: {
                    labels: Object.keys(dataKatRupiah),
                    datasets: [{
                        label: 'Total Rupiah',
                        data: Object.values(dataKatRupiah),
                        backgroundColor: '#7494e8',
                        barPercentage: 0.5 
                    }]
                },
                options: { 
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + 
                                        new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.raw);
                                }
                            }
                        }
                    }
                }
            });

            // GRAFIK PERTAMA KANAN - Pie Chart Kategori (RUPIAH)
            new Chart(document.getElementById('chartAtasPie'), {
                type: 'pie',
                data: {
                    labels: Object.keys(dataKatRupiah),
                    datasets: [{ data: Object.values(dataKatRupiah), backgroundColor: palettePastel }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { position: 'top', labels: { usePointStyle: true } },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + 
                                        new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.raw);
                                }
                            }
                        }
                    }
                }
            });

            // GRAFIK KEDUA DAN SETERUSNYA - TETAP QTY
            new Chart(document.getElementById('chartKatBarDetail'), {
                type: 'bar',
                data: {
                    labels: Object.keys(dataKat),
                    datasets: [{ label: 'Jumlah Terjual', data: Object.values(dataKat), backgroundColor: '#FFB1C1' }]
                },
                options: { maintainAspectRatio: false }
            });

            new Chart(document.getElementById('chartKatPieDetail'), {
                type: 'pie',
                data: {
                    labels: Object.keys(dataKat),
                    datasets: [{ data: Object.values(dataKat), backgroundColor: palettePastel }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'left' } }
                }
            });

            new Chart(document.getElementById('chartTopQty'), {
                type: 'bar',
                data: {
                    labels: Object.keys(dataProdQty),
                    datasets: [{ label: 'Qty', data: Object.values(dataProdQty), backgroundColor: '#8ecae6' }]
                },
                options: { maintainAspectRatio: false }
            });

            new Chart(document.getElementById('chartTopNominal'), {
                type: 'bar',
                data: {
                    labels: Object.keys(dataProdNom),
                    datasets: [{ label: 'Nominal', data: Object.values(dataProdNom), backgroundColor: '#99d9d9' }]
                },
                options: { 
                    indexAxis: 'y', 
                    maintainAspectRatio: false,
                    layout: { padding: { left: 20 } },
                    scales: {
                        x: { ticks: { callback: (v) => v.toLocaleString() } }
                    }
                }
            });

            new Chart(document.getElementById('chartLineBulanan'), {
                type: 'line',
                data: {
                    labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                    datasets: [{ 
                        label: 'Penjualan per Bulan', 
                        data: Object.values(dataJual), 
                        borderColor: '#4bc0c0', 
                        backgroundColor: 'rgba(75, 192, 192, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#4bc0c0'
                    }]
                },
                options: { 
                    maintainAspectRatio: false,
                    scales: { 
                        y: { 
                            min: 0, 
                            max: 120000000, 
                            ticks: { 
                                stepSize: 20000000, 
                                callback: (v) => v.toLocaleString() 
                            } 
                        } 
                    }
                }
            });
        });
    </script>
@endsection