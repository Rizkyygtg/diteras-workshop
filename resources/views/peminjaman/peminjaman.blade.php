@extends('layouts.app')
@section('title')
    Dapur
@endsection


@section('style')
    <style>
        table tbody tr td {
            text-align: center
        }
    </style>
@endsection


@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Data
        Dapur</span>
@endsection

@section('content')
    <div class="container">
        <div class="card px-2 py-2 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Peminjaman</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('peminjaman.add') }}">
                        <button type="button" class="btn btn-primary">
                            <i class='bx bx-plus'></i> Tambah
                        </button>
                    </a>
                </div>
            </div>
            <!-- Additional content related to "Data Menu" goes here -->
        </div>


        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="display">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode TR</th>
                                <th>Total Harga</th>
                                <th>Total Bayar</th>
                                <th>Kembalian</th>
                                <th>Nama Customer</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        @php
                            $totalPriceAll = 0;
                        @endphp
                        <tbody>
                            @foreach ($transactions as $item)
                                @php
                                    $totalPriceAll += $item->total_price;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->id }}</td>
                                    <td>Rp.{{ number_format($item->total_price) }}</td>
                                    <td>Rp.{{ number_format($item->total_pay) }}</td>
                                    <td>Rp.{{ number_format($item->total_return) }}</td>
                                    <td><span class="badge bg-label-primary">{{ $item->customer_name }}</span></td>

                                    <td>
                                        <span class="badge bg-label-warning">{{ $item->status }}</span>
                                    </td>
                                    <td>
                                        <div class="row gap-1">
                                            {{-- <div class="col-4">
                                                <button data-bs-toggle="modal" data-bs-target="#delete-spending" class="btn"><i class="bx bxs-trash text-danger"
                                                        title="hapus"></i></button>
                                            </div> --}}
                                            <div class="col-4">
                                                <button class="btn">
                                                    <a href="{{ route('peminjaman.show', ['transaction' => $item->id]) }}">
                                                        <i class="bx bxs-info-circle text-info" title="Detail Pesanan"></i>
                                                    </a>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7" style="text-align: right;">Total Keseluruhan Harga : </td>
                                <td>Rp.{{ number_format($totalPriceAll) }}</td>
                            </tr>
                            <tr>
                                <th>No</th>
                                <th>Kode TR</th>
                                <th>Total Harga</th>
                                <th>Total Bayar</th>
                                <th>Kembalian</th>
                                <th>Nama Customer</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <small class="text-light fw-semibold"></small>
        <div class="mt-3">
            <div class="modal fade" id="tambah-menu" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Export PDF</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('transactions.export-pdf') }}" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="row gap-1">
                                    <div class="col">
                                        <label for="">Dari</label>
                                        <input type="date" name="from" class="form-control">
                                    </div>
                                    <div class="col">
                                        <label for="">Sampai</label>
                                        <input type="date" name="to" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">
                                    Close
                                </button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <small class="text-light fw-semibold"></small>
        <div class="mt-3">
            <div class="modal fade" id="export-excel" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Export EXCEL</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('transactions.export-excel') }}" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="row gap-1">
                                    <div class="col">
                                        <label for="">Dari</label>
                                        <input type="date" name="from" class="form-control">
                                    </div>
                                    <div class="col">
                                        <label for="">Sampai</label>
                                        <input type="date" name="to" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">
                                    Close
                                </button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script></script>
@endsection
