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
                            <h5 class="card-title text-primary">Total : Rp.
                                {{ number_format($transaction->total_price_final) }}
                                💸
                            </h5>

                            <div class="d-flex gap-md-5 flex-wrap">
                                <p class="">
                                    Status Transaksi : <span
                                        class="badge bg-label-primary">{{ $transaction->status }}</span>
                                </p>
                                <p class="">Tempat : <span class="badge bg-label-danger">
                                        {{ $detail_peminjaman['data']['room_type']['space']['name'] ?? '' }}</span>
                                </p>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <a href="{{ route('receipt', ['transactionId' => $transaction->id]) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">Cetak Ulang Struk</a>



                                <button onclick="showModal()" class="btn btn-sm btn-outline-success">Selesaikan
                                    Pesanan</button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="card">
            <div class="card-title m-3 d-flex justify-content-between align-items-center">
                <h4 class="badge bg-label-primary">Detail Pesanan</h4>
                <a href="{{ route('peminjaman.pesanan', ['transaction' => $transaction->id]) }}"
                    class="btn btn-sm btn-outline-primary">Tambah Pesanan</a>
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
                                $pesanan = 0;
                            @endphp
                            @foreach ($transaction->detailTransaction as $item)
                                @php
                                    $pesanan += $item->sub_total;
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
                                            <form action="{{ route('dapur.proses.menu') }}" method="post">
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
                                <th colspan="7" style="text-align: right">Biaya Sewa :</th>
                                <th>Rp. {{ number_format($transaction->peminjaman->biaya_sewa) }}</th>
                            </tr>
                            <tr>
                                <th colspan="7" style="text-align: right">Biaya Pesanan :</th>
                                <th>Rp. {{ number_format($pesanan) }}</th>
                            </tr>
                            <tr>
                                <th colspan="7" style="text-align: right">Biaya Layanan :</th>
                                <th>Rp. {{ number_format($transaction->biaya_layanan) }}</th>
                            </tr>
                            @if ($transaction->biaya_takeaway > 0)
                                <tr>
                                    <th colspan="7" style="text-align: right">Biaya Bungkus :</th>
                                    <th>Rp. {{ number_format($transaction->biaya_takeaway) }}</th>
                                </tr>
                            @endif
                            <tr>
                                <th colspan="7" style="text-align: right">Total Harga :</th>
                                <th>Rp. {{ number_format($transaction->total_price_final) }}</th>
                            </tr>

                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <form id="formProses" action="{{ route('peminjaman.proses') }}" method="post">
        @csrf
        <div class="col-lg-4 col-md-6">
            <small class="text-light fw-semibold"></small>
            <div class="mt-3">
                <div class="modal fade" id="detail-pesanan" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel1">Detail Pesanan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <div class="modal-body">
                                <input type="text" name="transaction_id" value="{{ $transaction->id }}" hidden>



                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label for="">Diskon</label>
                                        <div class="d-flex gap-2">
                                            <select name="tipe_diskon" id="tipe_diskon" class="form-control"
                                                onchange="hitungDiskon()">
                                                <option
                                                    {{ $transaction->discount_transaction && $transaction->discount_transaction->type == 'percent' ? 'selected' : '' }}
                                                    value="persen">Persen (%)</option>
                                                <option
                                                    {{ $transaction->discount_transaction && $transaction->discount_transaction->type == 'nominal' ? 'selected' : '' }}
                                                    value="nominal">Nominal</option>
                                            </select>
                                            <input name="nominal_diskon" type="text"
                                                value="{{ number_format($transaction->discount_transaction->amount ?? 0) }}"
                                                id="nominal_diskon" class="form-control" placeholder="0"
                                                oninput="hitungDiskon()">
                                        </div>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="total_harga" class="form-label">Total Harga</label>
                                        <input id="total_harga" readonly name="total_harga"
                                            value="{{ number_format($transaction->total_price_final) }}"
                                            class="form-control" />
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label for="total_bayar" class="form-label">Total Bayar</label>
                                        <input oninput="formatInputRupiah()" id="total_bayar" name="total_bayar"
                                            value="" class="form-control" />
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label for="total_kembalian" class="form-label">Kembalian</label>
                                        <input readonly id="total_kembalian" name="total_kembalian" value=""
                                            class="form-control" />
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                                        <select name="metode_pembayaran" id="metode_pembayaran" class="form-select">
                                            <option value="cash">Cash</option>
                                            <option value="qris">QRIS</option>
                                        </select>
                                    </div>

                                </div>
                            </div>


                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">
                                    Close
                                </button>
                                <button disabled id="submitProses" type="submit" class="btn btn-primary">Proses
                                    Pesanan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        const transaksi = @json($transaction);

        function numberWithCommas(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function hitungDiskon() {
            let tipeDiskon = document.getElementById('tipe_diskon').value;
            let nominalDiskon = document.getElementById('nominal_diskon').value.replace(/,/g, '');
            let totalHarga = document.getElementById('total_harga');

            if (isNaN(nominalDiskon) || nominalDiskon === '') {
                nominalDiskon = '';
            }

            let hargaAwal = transaksi.total_price_final;
            let discount = 0;

            if (tipeDiskon === 'persen') {
                discount = (hargaAwal * nominalDiskon) / 100;
            } else {
                discount = parseInt(nominalDiskon);
            }

            let hargaAkhir = hargaAwal - discount;
            document.getElementById('nominal_diskon').value = numberWithCommas(nominalDiskon);
            totalHarga.value = numberWithCommas(hargaAkhir);

            formatInputRupiah()
        }

        function formatInputRupiah() {
            var input = document.getElementById("total_bayar");
            let totalHarga = document.getElementById('total_harga').value;
            var nilai = parseInt(input.value.replace(/[^0-9]/g, ''), 10);


            if (isNaN(nilai)) {
                input.value = 0;
            } else {
                input.value = numberWithCommas(nilai);
                let totalHargaInt = totalHarga.replaceAll(',', '');
                let totalBayarInt = input.value.replaceAll(',', '');
                let totalKembalian = document.getElementById('total_kembalian');
                let totalKembalianInt = totalBayarInt - totalHargaInt;

                let buttonsubmitProses = document.getElementById('submitProses');

                if (totalKembalianInt < 0) {
                    totalKembalian.style.color = 'red';
                    buttonsubmitProses.disabled = true;
                } else {
                    totalKembalian.style.color = 'black';
                    buttonsubmitProses.disabled = false;
                }

                totalKembalian.value = 'Rp.' + numberWithCommas(totalKembalianInt);
            }
        }

        const showModal = () => {
            $('#detail-pesanan').modal('show');
        }
    </script>
@endsection
