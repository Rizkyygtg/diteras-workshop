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
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Data Open Bill</span>
@endsection

@section('content')
    <div class="container">
        {{-- Alert Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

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
                                    $totalPriceAll += $item->total_price_final;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->id }}</td>
                                    <td>Rp.{{ number_format($item->total_price_final) }}</td>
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
                                        <div class="d-flex gap-1 justify-content-center">
                                            @if (Auth::user()->role === 'admin')
                                                <button class="btn btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#delete-transaction" data-id="{{ $item->id }}"
                                                    data-customer="{{ $item->customer_name }}">
                                                    <i class="bx bxs-trash text-danger" title="Hapus"></i>
                                                </button>
                                            @endif
                                            <button class="btn btn-sm">
                                                <a href="{{ route('dapur.show', ['transaction' => $item->id]) }}">
                                                    <i class="bx bxs-info-circle text-info" title="Detail Pesanan"></i>
                                                </a>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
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

    {{-- Modal Delete Transaction --}}
    <div class="col-lg-4 col-md-6">
        <div class="mt-3">
            <div class="modal fade" id="delete-transaction" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Hapus Transaksi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">Apakah Anda yakin ingin menghapus transaksi ini?</p>
                            <p class="text-muted mb-0">Customer: <strong id="customerName"></strong></p>
                            <p class="text-muted mb-0">Kode Transaksi: <strong id="transactionCode"></strong></p>
                            <div class="alert alert-warning mt-3" role="alert">
                                <i class="bx bx-info-circle"></i> Data yang dihapus tidak dapat dikembalikan!
                            </div>
                        </div>
                        <form id="delete-transaction-form" action="{{ route('dapur.delete') }}" method="post">
                            @csrf
                            <input type="hidden" id="transactionIdToDelete" name="id">
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                    Batal
                                </button>
                                <button type="submit" class="btn btn-danger">
                                    <i class="bx bx-trash"></i> Ya, Hapus
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Export PDF --}}
    <div class="col-lg-4 col-md-6">
        <div class="mt-3">
            <div class="modal fade" id="tambah-menu" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Export PDF</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('transactions.export-pdf') }}" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="row gap-1">
                                    <div class="col">
                                        <label>Dari</label>
                                        <input type="date" name="from" class="form-control">
                                    </div>
                                    <div class="col">
                                        <label>Sampai</label>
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

    {{-- Modal Export Excel --}}
    <div class="col-lg-4 col-md-6">
        <div class="mt-3">
            <div class="modal fade" id="export-excel" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Export EXCEL</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form action="{{ route('transactions.export-excel') }}" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="row gap-1">
                                    <div class="col">
                                        <label>Dari</label>
                                        <input type="date" name="from" class="form-control">
                                    </div>
                                    <div class="col">
                                        <label>Sampai</label>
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

    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        $(document).ready(function() {
            // Modal Delete Transaction Handler
            $('#delete-transaction').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var transactionId = button.data('id');
                var customerName = button.data('customer');

                $('#transactionIdToDelete').val(transactionId);
                $('#customerName').text(customerName);
                $('#transactionCode').text(transactionId);
            });

            // Pusher Configuration
            const kontenTable = document.getElementById('kontenTable');
            const badgeDapur = document.getElementById('badgeDapur');

            var pusher = new Pusher('df67d433807c9cfc3275', {
                cluster: 'ap1'
            });

            var channel = pusher.subscribe('transaction');
            channel.bind('dapur', function(data) {
                let currentContent = kontenTable.innerHTML;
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
                            <div class="d-flex gap-1 justify-content-center">
                                <button class="btn btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#delete-transaction"
                                        data-id="${data.data.id}"
                                        data-customer="${data.data.customer_name}">
                                    <i class="bx bxs-trash text-danger" title="Hapus"></i>
                                </button>
                                <button class="btn btn-sm">
                                    <a href="/admin/dapur/${data.data.id}">
                                        <i class="bx bxs-info-circle text-info" title="Detail Pesanan"></i>
                                    </a>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;

                kontenTable.innerHTML = newRow + currentContent;

                let rows = kontenTable.getElementsByTagName('tr');
                for (let i = 0; i < rows.length; i++) {
                    rows[i].getElementsByTagName('td')[0].textContent = i + 1;
                }

                if (badgeDapur && badgeDapur.innerHTML === "") {
                    badgeDapur.innerHTML = "1";
                } else if (badgeDapur) {
                    badgeDapur.innerHTML = parseInt(badgeDapur.innerHTML) + 1;
                }
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);
        });
    </script>
@endsection
