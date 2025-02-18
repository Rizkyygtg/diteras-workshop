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
        Open Bill</span>
@endsection

@section('content')
    <div class="container">
        {{-- <div class="card px-2 py-2 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Transaksi</h5>

            </div>
            <!-- Additional content related to "Data Menu" goes here -->

            
        </div> --}}

        {{-- <ul class="nav nav-underline">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="/admin/dapur">Transaksi</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/admin/peminjaman/dapur">Peminjaman Ruangan</a>
            </li>
        </ul> --}}


        <div class="card mt-4">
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
                                <th>No Meja / Alamat</th>
                                <th>Tanggal</th>
                                <th>Metode Pembayaran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        @php
                            $totalPriceAll = 0;
                        @endphp
                        <tbody id="kontenTable">
                            @foreach ($transactions as $item)
                                @php
                                    $totalPriceAll += $item->total_price + $item->biaya_layanan + $item->biaya_kurir;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->id }}</td>
                                    <td>Rp.{{ number_format($item->total_price + $item->biaya_layanan + $item->biaya_kurir + $item->biaya_takeaway) }}
                                    </td>
                                    <td>Rp.{{ number_format($item->total_pay) }}</td>
                                    <td>Rp.{{ number_format($item->total_return) }}</td>
                                    <td><span class="badge bg-label-primary">{{ $item->customer_name }}</span></td>
                                    <td>{{ $item->nomeja ?? $item->gedung->name }}</td>
                                    <td>{{ $item->created_at }}</td>
                                    <td><span class="badge bg-label-danger">{{ $item->payment_type }}</span></td>

                                    <td>
                                        <span class="badge bg-label-warning">Sedang diproses</span>
                                    </td>
                                    <td>
                                        <div class="row gap-1">
                                            {{-- <div class="col-4">
                                                <button data-bs-toggle="modal" data-bs-target="#delete-spending" class="btn"><i class="bx bxs-trash text-danger"
                                                        title="hapus"></i></button>
                                            </div> --}}
                                            <div class="col-4">
                                                <button class="btn">
                                                    <a href="{{ route('dapur.show', ['transaction' => $item->id]) }}">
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
                            {{-- <tr>
                                <td colspan="8" style="text-align: right;">Total Keseluruhan Harga : </td>
                                <td>Rp.{{ number_format($totalPriceAll) }}</td>
                            </tr> --}}
                            <tr>
                                <th>No</th>
                                <th>Kode TR</th>
                                <th>Total Harga</th>
                                <th>Total Bayar</th>
                                <th>Kembalian</th>
                                <th>Nama Customer</th>
                                <th>No Meja / Alamat</th>
                                <th>Tanggal</th>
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


    <div class="col-lg-4 col-md-6">
        <small class="text-light fw-semibold"></small>
        <div class="mt-3">
            <div class="modal fade" id="delete-spending" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Hapus Transaksi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <h6 class="m-3">Apakah kamu yakin ingin menghapus data transaksi ini ?</h6>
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
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        $(document).ready(function() {
            // Pusher.logToConsole = true;
            const kontenTable = document.getElementById('kontenTable');
            const badgeDapur = document.getElementById('badgeDapur');

            var pusher = new Pusher('df67d433807c9cfc3275', {
                cluster: 'ap1'
            });

            var channel = pusher.subscribe('transaction');
            channel.bind('dapur', function(data) {

                // Get the current table content
                let currentContent = kontenTable.innerHTML;

                // Add new row at the beginning of the table
                let newRow = `
                    <tr>
                        <td>1</td>
                        <td>${data.data.id}</td>
                        <td>Rp.${new Intl.NumberFormat('id-ID').format(data.data.total_price + data.data.biaya_layanan + data.data.biaya_kurir)}</td>
                        <td>Rp.${new Intl.NumberFormat('id-ID').format(data.data.total_pay)}</td>
                        <td>Rp.${new Intl.NumberFormat('id-ID').format(data.data.total_return)}</td>
                        <td><span class="badge bg-label-primary">${data.data.customer_name}</span></td>
                        <td>${data.data.nomeja ?? data.data.gedung.name}</td>
                        <td>${data.data.created_at}</td>
                        <td><span class="badge bg-label-danger">${data.data.payment_type}</span></td>
                        <td>
                            <span class="badge bg-label-warning">Sedang diproses</span>
                        </td>
                        <td>
                            <div class="row gap-1">
                                <div class="col-4">
                                    <button class="btn">
                                        <a href="/admin/dapur/${data.data.id}">
                                            <i class="bx bxs-info-circle text-info" title="Detail Pesanan"></i>
                                        </a>
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                `;

                // Combine new row with existing content
                kontenTable.innerHTML = newRow + currentContent;

                // Update all row numbers
                let rows = kontenTable.getElementsByTagName('tr');
                for (let i = 0; i < rows.length; i++) {
                    rows[i].getElementsByTagName('td')[0].textContent = i + 1;
                }

                // Update badge count
                if (badgeDapur.innerHTML === "") {
                    badgeDapur.innerHTML = "1";
                } else {
                    badgeDapur.innerHTML = parseInt(badgeDapur.innerHTML) + 1;
                }


            });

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
