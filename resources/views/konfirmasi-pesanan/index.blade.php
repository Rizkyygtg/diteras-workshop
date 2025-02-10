@extends('layouts.app')
@section('title')
    Konfirmasi Pesanan
@endsection


@section('style')
    <style>
        table tbody tr td {
            text-align: center
        }
    </style>
@endsection


@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Konfirmasi
        Pesanan</span>
@endsection

@section('content')
    <div class="container">
        <div class="card px-2 py-2 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Transaksi</h5>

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
                                <th>Tipe Pesanan</th>
                                <th>Nama Customer</th>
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
                                    $totalPriceAll += $item->total_price;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->id }}</td>
                                    <td>Rp.{{ number_format($item->total_price + $item->biaya_layanan + $item->biaya_kurir) }}</td>
                                    <td>Rp.{{ number_format($item->total_pay) }}</td>
                                    <td>Rp.{{ number_format($item->total_return) }}</td>
                                    <td>{{ $item->tipe_pesanan == 'ditempat' ? 'Ditempat' : 'Diluar' }}</td>
                                    <td><span class="badge bg-label-primary">{{ $item->customer_name }}</span></td>
                                    <td><span class="badge bg-label-danger">{{ $item->payment_type }}</span></td>

                                    <td>
                                        <span class="badge bg-label-warning">Menunggu</span>
                                    </td>
                                    <td>
                                        <div class="row gap-1">
                                            {{-- <div class="col-4">
                                                <button data-bs-toggle="modal" data-bs-target="#delete-spending" class="btn"><i class="bx bxs-trash text-danger"
                                                        title="hapus"></i></button>
                                            </div> --}}
                                            <div class="col-4">
                                                <button onclick="showModal({{ $item }})" class="btn">
                                                    <i class="bx bxs-info-circle text-info" title="Detail Pesanan"></i>

                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            {{-- <tr>
                                <td colspan="9" style="text-align: right;">Total Keseluruhan Harga : </td>
                                <td>Rp.{{ number_format($totalPriceAll) }}</td>
                            </tr> --}}
                            <tr>
                                <th>No</th>
                                <th>Kode TR</th>
                                <th>Total Harga</th>
                                <th>Total Bayar</th>
                                <th>Kembalian</th>
                                <th>Tipe Pesanan</th>
                                <th>Nama Customer</th>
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

    <form id="formProses" action="{{ route('konfirmasi-pesanan.proses') }}" method="post">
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



                            <form action="{{ route('transactions.export-pdf') }}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="table-responsive">
                                        <table id="tableDetailPesanan" class="table">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Menu</th>
                                                    <th>QTY</th>
                                                    <th>Subtotal</th>
                                                </tr>
                                            </thead>


                                        </table>
                                    </div>

                                    <h5>Informasi Pesanan</h5>
                                    <div id="contentInformasiPesanan" class="d-flex flex-column gap-3">
                                        {{-- content --}}



                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">
                                        Close
                                    </button>
                                    <button disabled id="submitProses" type="submit" class="btn btn-primary">Proses
                                        Pesanan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        const kontenTable = document.getElementById('kontenTable');
        const badgeKonfirmasiPesanan = document.getElementById('badgeKonfirmasiPesanan');

        var pusher = new Pusher('df67d433807c9cfc3275', {
            cluster: 'ap1'
        });

        var channel = pusher.subscribe('transaction');
        channel.bind('konfirmasi-pesanan', function(data) {
            // Get the current table content
            let currentContent = kontenTable.innerHTML;

            const item = JSON.parse(data.data);

            

            // Add new row at the beginning of the table
            let newRow = `
                <tr>
                    <td>1</td>
                    <td>${item.id}</td>
                    <td>Rp.${new Intl.NumberFormat('id-ID').format(item.total_price + item.biaya_layanan + item.biaya_kurir)}</td>
                    <td>Rp.${new Intl.NumberFormat('id-ID').format(item.total_pay)}</td> 
                    <td>Rp.${new Intl.NumberFormat('id-ID').format(item.total_return)}</td>
                    <td>${item.tipe_pesanan == 'ditempat' ? 'Ditempat' : 'Diluar'}</td>
                    <td><span class="badge bg-label-primary">${item.customer_name}</span></td>
                    <td><span class="badge bg-label-danger">${item.payment_type}</span></td>
                    <td>
                        <span class="badge bg-label-warning">Menunggu</span>
                    </td>
                    <td>
                        <div class="row gap-1">
                            <div class="col-4">
                                <button onclick="showModal(${JSON.stringify(item).replace(/"/g, '&quot;')})" class="btn">
                                    <i class="bx bxs-info-circle text-info" title="Detail Pesanan"></i>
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
            if (badgeKonfirmasiPesanan.innerHTML === "") {
                badgeKonfirmasiPesanan.innerHTML = "1";
            } else {
                badgeKonfirmasiPesanan.innerHTML = parseInt(badgeKonfirmasiPesanan.innerHTML) + 1;
            }
        });

        const contentInformasiPesanan = document.getElementById('contentInformasiPesanan');

        const tableDetailPesanan = document.getElementById('tableDetailPesanan');

        const showModal = (item) => {

            
            
            if (typeof item === 'string') {
                item = JSON.parse(item);
            }
            console.log(item);

            let detailPesanan = item.detail_transaction;

            let html = '';
            let no = 1;
            detailPesanan.forEach((item) => {
                html += `
                    <tr>
                        <td>${no++}</td>
                        <td>${item.menu.name}</td>
                        <td>${item.qty}</td>
                        <td>Rp. ${new Intl.NumberFormat('id-ID').format(item.sub_total)}</td>
                    </tr>
                `;
            });


            tableDetailPesanan.innerHTML = `
                <input type="text" name="id_transaction" value="${item.id}" hidden  class="form-control">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>QTY</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    ${html}
                </tbody>
            `;



            if (item.tipe_pesanan == 'ditempat') {
                contentInformasiPesanan.innerHTML = `
                    <div class="col">
                        <label for="">Total Harga</label>
                        <input id="total-harga" type="text" name="total_harga" value="${numberWithCommas(item.total_price)}" disabled class="form-control">
                    </div>
                    <div class="col">
                        <label for="">Total Bayar</label>
                        <input id="total-bayar" oninput="formatInputRupiah()" type="text" name="total_bayar" value="" required class="form-control">
                    </div>
                    <div class="col">
                        <label for="">Kembalian</label>
                        <input id="total-kembalian" type="text" name="kembalian" disabled class="form-control">
                    </div>
                    <div class="col">
                        <label for="">No Meja</label>
                        <input required type="number" name="no_meja" class="form-control">
                    </div>
                `;
            } else {
                let buttonsubmitProses = document.getElementById('submitProses');
                buttonsubmitProses.disabled = false;

                contentInformasiPesanan.innerHTML = `
                    <div class="col">
                        <label for="">Total Bayar</label>
                        <input disabled type="text" name="payy" value="${numberWithCommas(item.total_pay) ?? "-"}" class="form-control">
                    </div>
                    <div class="col">
                        <label for="">Total Kembalian</label>
                        <input disabled type="text" name="rett" value="${numberWithCommas(item.total_return) ?? "-"}" class="form-control">
                    </div>
                    <div class="col">
                        <label for="">Alamat</label>
                        <input disabled type="text" name="alamat" value="${item.gedung.name ?? "-"}" class="form-control">
                    </div>
                    <div class="col">
                        <label for="">No HP</label>
                        <input disabled type="text" name="nohp" value="${item.customer.nohp ?? "-"}" class="form-control">
                   </div>
                `;
            }

            $('#detail-pesanan').modal('show');
        }

        function numberWithCommas(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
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
        $(document).ready(function() {});
    </script>
@endsection
