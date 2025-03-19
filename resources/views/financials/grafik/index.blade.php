@extends('layouts.app')
@section('title')
    Laporan Grafik
@endsection


@section('style')
    <style>
        table tbody tr td {
            text-align: center
        }
    </style>
@endsection


@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Grafik</span>
@endsection

@section('content')
    <div class="container">

        <div class="card p-4 mb-4">
            <form action="{{ route('grafik.filter') }}" method="post">
                @csrf
                <div class="row align-items-center">
                    <div class="col-12 col-md-6">
                        <label>Dari</label>
                        <input type="date" class="form-control" name="from"
                            value="{{ $from ?? now()->startOfMonth()->toDateString() }}">
                    </div>

                    <div class="col-12 col-md-6">
                        <label>Sampai</label>
                        <input type="date" class="form-control" name="to"
                            value="{{ $to ?? now()->endOfMonth()->toDateString() }}">
                    </div>


                    <div class="col-12 col-md-4 mt-2">
                        <button type="submit" class="btn btn-outline-success">Proses</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="container mt-4 card p-4">
            <div class="row">
                <div class="col-md-6">
                    <h5>Grafik Jumlah Produk Terjual (Top 10)</h5>
                    <canvas id="chartJumlahProduk"></canvas>
                </div>
                <div class="col-md-6">
                    <h5>Grafik Nominal Produk Terjual (Top 10)</h5>
                    <canvas id="chartNominalProduk"></canvas>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5>Grafik Top Penjualan Berdasarkan Kategori</h5>
                    <canvas id="chartKategori"></canvas>
                </div>
                <div class="col-md-6">
                    <h5>Grafik Top Penjualan Berdasarkan Kategori (Pie Chart)</h5>
                    <div class="d-flex justify-content-center">
                        <div style="width: 400px; height: 400px;">
                            <canvas id="chartKategoriPie"></canvas>
                        </div>
                    </div>

                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12">
                    <h5>Grafik Penjualan Per Bulan</h5>
                    <canvas id="chartPerBulan"></canvas>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx1 = document.getElementById('chartJumlahProduk').getContext('2d');
        const ctx2 = document.getElementById('chartNominalProduk').getContext('2d');
        const ctx3 = document.getElementById('chartKategori').getContext('2d');
        const ctx4 = document.getElementById('chartKategoriPie').getContext('2d');
        const ctx5 = document.getElementById('chartPerBulan').getContext('2d');

        const product_top = @json($product_top);
        const product_top_nominal = @json($product_top_nominal);
        const kategori_top = @json($kategori_top);
        const penjualan = @json($penjualan);


        document.addEventListener("DOMContentLoaded", function() {
            // Kode untuk menggambar grafik
            const labels = Object.keys(product_top).map(label => label.length > 15 ? label.substring(0, 15) +
                '...' : label);

            const labels_nominal = Object.keys(product_top_nominal).map(label => label.length > 15 ? label
                .substring(0, 15) +
                '...' : label);


            const data_stock = Object.values(product_top).map(item => item);
            const data_nominal = Object.values(product_top_nominal).map(item => item);

            new Chart(ctx1, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Terjual',
                        data: data_stock,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: labels_nominal,
                    datasets: [{
                        label: 'Nominal Penjualan',
                        data: data_nominal,
                        backgroundColor: 'rgba(75, 192, 192, 0.6)'
                    }]
                },
                options: {
                    indexAxis: 'y', // Membuat grafik menjadi horizontal
                    responsive: true,
                    scales: {
                        x: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            const labels_kategori = Object.keys(kategori_top).map(label => label);
            const data_kategori = Object.values(kategori_top).map(item => item);

            new Chart(ctx3, {
                type: 'bar',
                data: {
                    labels: labels_kategori,
                    datasets: [{
                        label: 'Jumlah Terjual',
                        data: data_kategori,
                        backgroundColor: 'rgba(255, 99, 132, 0.6)'
                    }]
                }
            });

            new Chart(ctx4, {
                type: 'pie',
                data: {
                    labels: labels_kategori,
                    datasets: [{
                        data: data_kategori,
                        backgroundColor: labels_kategori.map((_, index) => {
                            const colors = [
                                'rgba(255, 99, 132, 0.6)',
                                'rgba(54, 162, 235, 0.6)',
                                'rgba(255, 206, 86, 0.6)',
                                'rgba(75, 192, 192, 0.6)',
                                'rgba(153, 102, 255, 0.6)',
                                'rgba(255, 159, 64, 0.6)',
                                'rgba(201, 203, 207, 0.6)',
                                'rgba(255, 99, 71, 0.6)',
                                'rgba(144, 238, 144, 0.6)',
                                'rgba(173, 216, 230, 0.6)',
                                'rgba(255, 182, 193, 0.6)',
                                'rgba(240, 230, 140, 0.6)',
                                'rgba(32, 178, 170, 0.6)',
                                'rgba(218, 112, 214, 0.6)',
                                'rgba(244, 164, 96, 0.6)',
                                'rgba(46, 139, 87, 0.6)',
                                'rgba(123, 104, 238, 0.6)',
                                'rgba(0, 191, 255, 0.6)',
                                'rgba(255, 215, 0, 0.6)',
                                'rgba(139, 69, 19, 0.6)'
                            ];
                            return colors[index % colors.length];
                        })

                    }]
                },
                options: {
                    responsive: true,
                }
            });

            const labels_penjualan = Object.keys(penjualan).map(label => label);
            const data_penjualan = Object.values(penjualan).map(item => item);

            new Chart(ctx5, {
                type: 'line',
                data: {
                    labels: labels_penjualan,
                    datasets: [{
                        label: 'Penjualan per Bulan',
                        data: data_penjualan,
                        borderColor: 'rgba(75, 192, 192, 1)',
                        fill: false
                    }]
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {

        });
    </script>
@endsection
