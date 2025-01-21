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
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Data
        Penjualan</span>
@endsection

@section('content')
    <div class="container">
        {{-- <div class="card px-2 py-2 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Penjualan</h5>
                <div>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambah-menu">
                        Export PDF
                    </button>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#export-excel">
                        Export Excel
                    </button>
                </div>
            </div>
        </div> --}}

        <div class="card px-2 py-2 mb-4">
            <form action="{{ route('reports.filter') }}" method="post">
                @csrf
                <div class="row align-items-center">
                    <div class="col-12 col-md-4">
                        <label for="">Dari</label>
                        <input type="date" class="form-control" name="from" value="{{ $from ?? '' }}">
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="">Sampai</label>
                        <input type="date" class="form-control" name="to" value="{{ $to ?? '' }}">
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="">Metode</label>
                        <select name="payment_type" id="" class="form-control">

                            @if (isset($paymentType))
                                <option {{ $paymentType == 'all' ? 'selected' : '' }} value="all">Semua</option>
                                <option {{ $paymentType == 'cash' ? 'selected' : '' }} value="cash">CASH</option>
                                <option {{ $paymentType == 'qris' ? 'selected' : '' }} value="qris">QRIS</option>
                            @else
                                <option value="all">Semua</option>
                                <option value="cash">CASH</option>
                                <option value="qris">QRIS</option>
                            @endif

                        </select>
                    </div>
                    <div class="col-12 col-md-4 mt-2">
                        <button class="btn btn-outline-success" type="submit">Proses</button>
                    </div>
                </div>
            </form>
            <!-- Additional content related to "Data Menu" goes here -->
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="display">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Customer</th>
                                <th>Nama Menu</th>
                                <th>Foto</th>
                                <th>Harga Jual</th>
                                {{-- <th>Harga Beli</th> --}}
                                <th>Jumlah</th>
                                <th>Sub Total</th>
                                <th>Status</th>
                                <th>Metode Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        @php
                            $totalPriceAll = 0;
                            $keuntungan = 0;
                        @endphp
                        <tbody>
                            @foreach ($reports as $item)
                                @php
                                    $totalPriceAll += $item->sub_total;
                                    $keuntungan += ($item->Menu->harga_jual - $item->Menu->harga_beli) * $item->qty;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="badge bg-label-dark">{{ $item->transaction->customer_name }}</span>
                                    </td>
                                    <td>{{ $item->Menu->name }}</td>
                                    <td><img class="rounded"
                                            src="{{ asset('/uploads/images/menus/') . '/' . $item->Menu->picture }}"
                                            style="height: 50px" alt=""></td>

                                    <td>Rp.{{ number_format($item->Menu->harga_jual) }}</td>
                                    {{-- <td>Rp.{{ number_format($item->Menu->harga_beli) }}</td> --}}
                                    <td>{{ $item->qty }}</td>
                                    <td>Rp.{{ number_format($item->sub_total) }}</td>
                                    <td><span class="badge bg-label-primary">Selesai</span></td>
                                    <td><span class="badge bg-label-danger">{{ $item->transaction->payment_type }}</span>
                                    </td>

                                    <td>
                                        <div class="row gap-1">
                                            {{-- <div class="col-4">
                                                <a href=""><i class="bx bxs-trash text-danger"
                                                        title="hapus"></i></a>
                                            </div> --}}
                                            <div class="col-4">
                                                <a
                                                    href="{{ route('transactions.show', ['transaction' => $item->transaction->id]) }}">
                                                    <i class="bx bxs-info-circle text-info" title="Detail Pesanan"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="9" style="text-align: right;">Total Keseluruhan Harga : </td>
                                <td>Rp.{{ number_format($totalPriceAll) }}</td>
                            </tr>
                            {{-- <tr>
                                <td colspan="9" style="text-align: right;">Total Keuntungan : </td>
                                <td>Rp.{{ number_format($keuntungan) }}</td>
                            </tr> --}}
                            <tr>
                                <th>No</th>
                                <th>Nama Customer</th>
                                <th>Nama Menu</th>
                                <th>Foto</th>
                                <th>Harga Jual</th>
                                {{-- <th>Harga Beli</th> --}}
                                <th>Jumlah</th>
                                <th>Sub Total</th>
                                <th>Status</th>
                                <th>Metode Pembayaran</th>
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
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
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


    <div class="col-lg-4 col-md-6">
        <small class="text-light fw-semibold"></small>
        <div class="mt-3">
            <div class="modal fade" id="delete-spending" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Hapus Pengeluaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <h6 class="m-3">Apakah kamu yakin ingin menghapus data pengeluaran ini ?</h6>
                        <form id="delete-spending-form" method="post">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" id="menuIdToDelete" value="" name="id">
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-danger"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Yes, Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {

            $('#delete-spending').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var menuId = button.data('id'); // Extract data-id attribute from the clicked button
                $('#menuIdToDelete').val(menuId); // Set the value of the hidden input
                // Dynamically set the action URL of the form
                var formAction = "{{ route('spendings.destroy', ['spending' => ':spendingId']) }}";
                formAction = formAction.replace(':spendingId', menuId);
                $('#delete-spending-form').attr('action', formAction);
            });
        });
    </script>
@endsection
