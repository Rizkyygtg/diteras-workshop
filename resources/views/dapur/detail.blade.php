@extends('layouts.app')

@section('title')
    Detail Transaksi
@endsection

@section('search')
    <a href="{{ route('dapur') }}" style="text-decoration: none; margin-right: 5px">Open Bill /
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
                                <p class="">
                                    {{ $transaction->tipe_pesanan == 'ditempat' ? 'No Meja' : 'Alamat' }} : <span
                                        class="badge bg-label-danger">{{ $transaction->tipe_pesanan == 'ditempat' ? $transaction->nomeja : $transaction->gedung->name }}</span>
                                </p>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-4">
                                @if ($transaction->status !== 'diproses')
                                    <a href="{{ route('receipt', ['transactionId' => $transaction->id]) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">Cetak Ulang Struk</a>
                                @endif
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
                                    @if (Auth::user()->role == 'admin')
                                        <td class="">
                                            @if ($item->status == 'diproses')
                                                <form id="selesaikanItem" action="{{ route('dapur.proses.menu') }}"
                                                    method="post">
                                                    @csrf
                                                    <input type="text" name="id" value="{{ $item->id }}"
                                                        hidden>
                                                    <div class="d-flex gap-2">
                                                        <button name="selesaikan"
                                                            class="btn btn-sm btn-outline-success">Selesaikan</button>
                                                        <button name="cancel"
                                                            class="btn btn-sm btn-outline-danger">Cancel</button>
                                                    </div>
                                                </form>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    @else
                                        <td>
                                            -
                                        </td>
                                    @endif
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
                                <th colspan="7" style="text-align: right">Biaya Pesanan :</th>
                                <th>Rp. {{ number_format($pesanan) }}</th>

                            </tr>

                            <tr>
                                <th colspan="7" style="text-align: right">Biaya Layanan :</th>
                                <th>Rp. {{ number_format($transaction->biaya_layanan) }}</th>

                            </tr>

                            <tr>
                                <th colspan="7" style="text-align: right">Biaya Kurir :</th>
                                <th>Rp. {{ number_format($transaction->biaya_kurir) }}</th>

                            </tr>
                            @if ($transaction->biaya_takeaway > 0)
                                <tr>
                                    <th colspan="7" style="text-align: right">Biaya Bungkus :</th>
                                    <th>Rp. {{ number_format($transaction->biaya_takeaway) }}</th>

                                </tr>
                            @endif


                            @if ($transaction->discount_transaction)
                                <tr>
                                    <th colspan="7" style="text-align: right">Discount :</th>
                                    @if ($transaction->discount_transaction->type == 'percent')
                                        <th>{{ $transaction->discount_transaction->amount }}%</th>
                                    @else
                                        <th>Rp. {{ number_format($transaction->discount_transaction->amount) }}</th>
                                    @endif

                                </tr>
                            @endif

                            <tr>
                                <th colspan="7" style="text-align: right">Total :</th>
                                <th>Rp. {{ number_format($transaction->total_price_final) }}</th>

                            </tr>

                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <form id="formProsesBayarNanti" action="{{ route('dapur.proses.belum_bayar') }}" method="post">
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
                                <div class="alert alert-warning" role="alert">
                                    <i class='bx bx-info-circle me-1'></i>
                                    Transaksi ini masih belum dibayar. Harap selesaikan pembayaran terlebih dahulu.
                                </div>

                                <h5>Informasi Pesanan</h5>
                                <div id="contentInformasiPesanan" class="d-flex flex-column gap-3">
                                    <input type="text" name="id" value="{{ $transaction->id }}" hidden
                                        class="form-control">
                                    <div class="col">
                                        <label for="">Nama Customer</label>
                                        <input type="text" name="customer_name"
                                            value="{{ $transaction->customer_name }}" readonly class="form-control">
                                    </div>
                                    <div class="mt-2">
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
                                    <div class="col">
                                        <label for="">Total Harga</label>
                                        <input id="total-harga" type="text" name="total_harga"
                                            value="{{ number_format($transaction->total_price_final) }}" disabled
                                            class="form-control">
                                    </div>
                                    <div class="col">
                                        <label for="">Total Bayar</label>
                                        <input id="total-bayar" oninput="formatInputRupiah()" type="text"
                                            name="total_bayar" value="" required class="form-control">
                                    </div>
                                    <div class="col">
                                        <label for="">Kembalian</label>
                                        <input id="total-kembalian" type="text" name="kembalian" disabled
                                            class="form-control">
                                    </div>

                                    <div class="col">
                                        <label for="">Metode Pembayaran</label>
                                        <select name="payment_type" class="form-select" required>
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

        // console.log(transaksi);

        function numberWithCommas(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function hitungDiskon() {
            let tipeDiskon = document.getElementById('tipe_diskon').value;
            let nominalDiskon = document.getElementById('nominal_diskon').value.replace(/,/g, '');
            let totalHarga = document.getElementById('total-harga');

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
            var input = document.getElementById("total-bayar");
            let totalHarga = document.getElementById('total-harga').value;
            var nilai = parseInt(input.value.replace(/[^0-9]/g, ''), 10);


            if (isNaN(nilai)) {
                input.value = 0;
            } else {
                input.value = numberWithCommas(nilai);
                let totalHargaInt = totalHarga.replace(',', '');
                let totalBayarInt = input.value.replace(',', '');
                let totalKembalian = document.getElementById('total-kembalian');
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


        // document.getElementById('selesaikanItem').addEventListener('submit', function(event) {
        //     event.preventDefault();

        //     Swal.fire({
        //         title: 'Konfirmasi Data',
        //         text: "Apakah kamu yakin ingin menyelesaikan pesanan ini ?",
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#3085d6',
        //         cancelButtonColor: '#d33',
        //         confirmButtonText: 'Ya, simpan!'
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             Swal.fire({
        //                 title: 'Loading...',
        //                 html: 'Please wait...',
        //                 allowOutsideClick: false,
        //                 allowEscapeKey: false,
        //                 allowEnterKey: false,
        //                 showConfirmButton: false,
        //                 didOpen: () => {
        //                     Swal.showLoading();
        //                 }
        //             });
        //             this.submit();
        //         }
        //     });
        // });

        document.getElementById('selesaikanPesanan').addEventListener('submit', function(event) {
            event.preventDefault();

            if (transaksi.bayar_nanti == 'ya') {
                $('#detail-pesanan').modal('show');
            } else {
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
            }

        });

        document.getElementById('formProsesBayarNanti').addEventListener('submit', function(event) {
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
