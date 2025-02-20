@extends('layouts.app')

@section('title')
    Detail Transaksi
@endsection

@section('search')
    <a href="{{ route('transactions.index') }}" style="text-decoration: none; margin-right: 5px">Transaksi /
    </a><span>Detail Transaksi</span>
@endsection

@section('content')
    <div class="container">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Total : Rp.
                                {{ number_format($transaction->total_price_final) }}
                                💸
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
                            @foreach ($transaction->detailTransaction as $item)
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




                            @php
                                $pesanan = 0;

                                foreach ($transaction->detailTransaction as $key => $value) {
                                    # code...
                                    $pesanan += $value->sub_total;
                                }
                            @endphp


                            <tr>
                                <th colspan="6" style="text-align: right">Biaya Pesanan :</th>
                                <th>Rp. {{ number_format($pesanan) }}</th>

                            </tr>

                            <tr>
                                <th colspan="6" style="text-align: right">Biaya Layanan :</th>
                                <th>Rp. {{ number_format($transaction->biaya_layanan) }}</th>

                            </tr>

                            <tr>
                                <th colspan="6" style="text-align: right">Biaya Kurir :</th>
                                <th>Rp. {{ number_format($transaction->biaya_kurir) }}</th>

                            </tr>
                            @if ($transaction->biaya_takeaway > 0)
                                <tr>
                                    <th colspan="6" style="text-align: right">Biaya Bungkus :</th>
                                    <th>Rp. {{ number_format($transaction->biaya_takeaway) }}</th>

                                </tr>
                            @endif

                            @if ($transaction->peminjaman)
                                <tr>
                                    <th colspan="6" style="text-align: right">Biaya Sewa :</th>
                                    <th>Rp. {{ number_format($transaction->peminjaman->biaya_sewa) }}</th>

                                </tr>
                            @endif


                            @if ($transaction->discount_transaction)
                                <tr>
                                    <th colspan="6" style="text-align: right">Discount :</th>
                                    @if ($transaction->discount_transaction->type == 'percent')
                                        <th>{{ $transaction->discount_transaction->amount }}%</th>
                                    @else
                                        <th>Rp. {{ number_format($transaction->discount_transaction->amount) }}</th>
                                    @endif

                                </tr>
                            @endif

                            <tr>
                                <th colspan="6" style="text-align: right">Total :</th>
                                <th>Rp. {{ number_format($transaction->total_price_final) }}</th>

                            </tr>
                            <tr>
                                <th colspan="6" style="text-align: right">Total Bayar :</th>
                                <th>Rp. {{ number_format($transaction->total_pay) }}</th>

                            </tr>

                            <tr>
                                <th colspan="6" style="text-align: right">Kembalian :</th>
                                <th>Rp. {{ number_format($transaction->total_return) }}</th>

                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
