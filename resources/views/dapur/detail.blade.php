@extends('layouts.app')

@section('title')
    Detail Transaksi
@endsection

@section('search')
    <a href="{{ route('dapur') }}" style="text-decoration: none; margin-right: 5px">Dapur /
    </a><span>Detail Transaksi</span>
@endsection

@section('content')
    <div class="container">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-12">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Total : Rp. {{ number_format($transaction->total_price + $transaction->biaya_layanan) }} 💸
                            </h5>
                            <div class="d-flex gap-md-5 flex-wrap">
                                <p class="card-title">Total Bayar : Rp. {{ number_format($transaction->total_pay) }}</p>
                                <p class="card-title">Total Kembalian : Rp.
                                    {{ number_format($transaction->total_return) }}</p>
                            </div>

                            <div class="d-flex gap-md-5 flex-wrap">
                                <p class="">
                                    Status Transaksi : <span
                                        class="badge bg-label-primary">{{ $transaction->status }}</span>
                                </p>
                                <p class="">
                                    {{ $transaction->tipe_pesanan == 'ditempat' ? 'No Meja' : 'Alamat' }} : <span
                                        class="badge bg-label-danger">{{ $transaction->tipe_pesanan == 'ditempat' ? $transaction->nomeja : $transaction->gedung->name }}</span>
                                </p>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <a href="{{ route('receipt', ['transactionId' => $transaction->id]) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">Cetak Ulang Struk</a>
                                <form id="selesaikanPesanan" action="{{ route('dapur.proses') }}" method="post">
                                    @csrf
                                    <input type="text" name="id" value="{{ $transaction->id }}" hidden>
                                    <button class="btn btn-sm btn-outline-success">Selesaikan Pesanan</button>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="card">
            <div class="card-title m-3">
                <h4 class="badge bg-label-primary">Detail Pesanan</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Menu</th>
                                <th>Foto</th>
                                <th>Harga Jual</th>
                                {{-- <th>Harga Beli</th> --}}
                                <th>Jumlah</th>
                                <th>Sub Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $keuntungan = 0;
                            @endphp
                            @foreach ($transaction->detailTransaction as $item)
                                @php
                                    $keuntungan += ($item->menu->harga_jual - $item->menu->harga_beli) * $item->qty;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->menu->name }}</td>
                                    <td>
                                        <img style="height: 50px" class="rounded"
                                            src="{{ asset('/uploads/images/menus/') . '/' . $item->menu->picture }}"
                                            alt="" srcset="">
                                    </td>
                                    <td>{{ number_format($item->menu->harga_jual) }}</td>
                                    {{-- <td>{{ number_format($item->menu->harga_beli) }}</td> --}}
                                    <td>{{ $item->qty }}</td>
                                    <td><span
                                            class="badge bg-label-success text-black">Rp.{{ number_format($item->sub_total) }}</span>
                                    </td>
                                    <td><span class="badge bg-label-info text-black">{{ $item->status }}</span></td>
                                    <td class="">
                                        @if ($item->status == 'diproses')
                                            <form id="selesaikanItem" action="{{ route('dapur.proses.menu') }}"
                                                method="post">
                                                @csrf
                                                <input type="text" name="id" value="{{ $item->id }}" hidden>
                                                <div class="d-flex gap-2">
                                                    <button name="selesaikan"
                                                        class="btn btn-sm btn-outline-success">Selesaikan</button>
                                                    {{-- <button name="cancel"
                                                        class="btn btn-sm btn-outline-danger">Cancel</button> --}}
                                                </div>
                                            </form>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="7" style="text-align: right">Total :</th>
                                <th>Rp. {{ number_format($transaction->total_price + $transaction->biaya_layanan) }}</th>

                            </tr>

                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('selesaikanItem').addEventListener('submit', function(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Data',
                text: "Apakah kamu yakin ingin menyelesaikan pesanan ini ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, simpan!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Loading...',
                        html: 'Please wait...',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    this.submit();
                }
            });
        });

        document.getElementById('selesaikanPesanan').addEventListener('submit', function(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Data',
                text: "Apakah kamu yakin ingin menyelesaikan pesanan ini ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, simpan!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Loading...',
                        html: 'Please wait...',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    this.submit();
                }
            });
        });
    </script>
@endsection
