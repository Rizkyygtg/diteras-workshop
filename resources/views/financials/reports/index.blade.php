@extends('layouts.app')
@section('title')
    Laporan Penjualan
@endsection


@section('style')
    <style>
        table tbody tr td {
            text-align: center
        }
    </style>
@endsection


@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Laporan
        Penjualan</span>
@endsection

@section('content')
    <div class="container">

        <div class="card p-4 mb-4">
            <form action="{{ route('reports.filter') }}" method="post">
                @csrf
                <div class="row align-items-center">
                    <div class="col-12 col-md-6">
                        <label>Dari</label>
                        <input type="date" class="form-control" name="from" value="{{ $from ?? '' }}">
                    </div>

                    <div class="col-12 col-md-6">
                        <label>Sampai</label>
                        <input type="date" class="form-control" name="to" value="{{ $to ?? '' }}">
                    </div>


                    <div class="col-12 col-md-4 mt-2">
                        <button type="submit" class="btn btn-outline-success">Proses</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card p-4">
            <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Penjualan</h5>
                    <h3 class="card-text">Rp {{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}</h3>
                </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Penjualan Cash</h5>
                    <h3 class="card-text">Rp {{ number_format($totalTransaksiByCash ?? 0, 0, ',', '.') }}</h3>
                </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Penjualan QRIS</h5>
                    <h3 class="card-text">Rp {{ number_format($totalTransaksiByQris ?? 0, 0, ',', '.') }}</h3>
                </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Jumlah Transaksi</h5>
                    <h3 class="card-text">{{ $jumlahTransaksi ?? 0 }}</h3>
                </div>
                </div>
            </div>
            {{-- <div class="col-md-4 mb-3">
                <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h5 class="card-title">Keuntungan Teras (Cash)</h5>
                    <h3 class="card-text">Rp {{ number_format($keuntunganTerasCash ?? 0, 0, ',', '.') }}</h3>
                </div>
                </div>
            </div> --}}
            <div class="col-md-4 mb-3">
                <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">Keuntungan TEFA (Cash)</h5>
                    <h3 class="card-text">Rp {{ number_format($keuntunganTefaCash ?? 0, 0, ',', '.') }}</h3>
                </div>
                </div>
            </div>
            {{-- <div class="col-md-4 mb-3">
                <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h5 class="card-title">Keuntungan Teras (QRIS)</h5>
                    <h3 class="card-text">Rp {{ number_format($keuntunganTerasQris ?? 0, 0, ',', '.') }}</h3>
                </div>
                </div>
            </div> --}}
            <div class="col-md-4 mb-3">
                <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">Keuntungan TEFA (QRIS)</h5>
                    <h3 class="card-text">Rp {{ number_format($keuntunganTefaQris ?? 0, 0, ',', '.') }}</h3>
                </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Keuntungan</h5>
                    <h3 class="card-text">Rp {{ number_format($keuntungan ?? 0, 0, ',', '.') }}</h3>
                </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-dark text-white">
                <div class="card-body">
                    <h5 class="card-title">Biaya Peminjaman</h5>
                    <h3 class="card-text">Rp {{ number_format($totalPeminjaman ?? 0, 0, ',', '.') }}</h3>
                </div>
                </div>
            </div>
            </div>
        </div>
        
    </div>


    <script>
        $(document).ready(function() {

        });
    </script>
@endsection
