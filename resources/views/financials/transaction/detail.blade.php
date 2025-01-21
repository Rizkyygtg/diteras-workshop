@extends('layouts.app')

@section('title')
    Detail Transaksi
@endsection

@section('search')
    <a href="{{ route('transactions.index') }}" style="text-decoration: none; margin-right: 5px">Data Pengeluaran /
    </a><span>Detail Pengeluaran</span>
@endsection

@section('content')
    <div class="container">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Total : Rp. {{ number_format($transaction->total_price) }} 💸
                            </h5>
                            <p class="mb-4">
                                Status Transaksi : <span class="badge bg-label-danger">Selesai</span>
                            </p>
                            <a href="{{ route('receipt', ['transactionId' => $transaction->id]) }}" target="_blank"
                                class="btn btn-sm btn-outline-primary">Cetak Ulang Struk</a>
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
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6" style="text-align: right">Total :</th>
                                <th>Rp. {{ number_format($transaction->total_price) }}</th>
                                
                            </tr>
                            <tr>
                                <th colspan="6" style="text-align: right">Keuntungan :</th>
                                <th>Rp. {{ number_format($keuntungan) }}</th>
                                
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
