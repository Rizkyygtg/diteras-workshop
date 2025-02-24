<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="{{ url(asset('img/logo-kotak.png')) }}">
    <title>{{ config('app.name') }} | Nota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">

    <style>
        .truncate {
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            max-width: 7em;
            /* Sesuaikan dengan panjang maksimal yang diinginkan */
        }
    </style>
</head>



<body style="width: 350px">
    <div class="container">
        <div class="identitas">
            <img src="{{ url(asset('/assets/img/logoo.png')) }}" alt="Logo Dikasir" class="mx-auto d-block"
                width="80">
        </div>
        <hr style="border-top: 2px dotted rgb(0, 0, 0)" class="mb-0">
        <div class="d-flex justify-content-between" style="font-size: 14px;">
            <div class="order">
                <p style="margin-bottom: 1px;">{{ $transaction->id }}</p>
            </div>
            <div class="value">
                <p style="margin-bottom: 1px; text-align: right;">
                    {{ date('Y-m-d h:m', strtotime(\Carbon\Carbon::now())) }}</p>
                {{-- <p style="margin-bottom: 1px; text-align: right;">Pelayan : Pelayan</p> --}}
            </div>
        </div>
        <div class="d-flex justify-content-between" style="font-size: 14px;">
            <div class="order">
                <p style="margin-bottom: 1px;">Customer : {{ $transaction->customer_name }}</p>
            </div>
            <div class="value">
                <p style="margin-bottom: 1px;">No Meja : {{ $transaction->nomeja }}</p>
            </div>
        </div>
        <hr class="mb-1 mt-0" style="border-top: 2px dotted rgb(0, 0, 0)">

        <table style="width: 330px">
            <thead>
                <tr style="font-size: 14px">
                    <th>Menu</th>
                    <th>Qty</th>
                    {{-- <th>Keterangan</th> --}}
                    <th>Harga</th>
                    <th>Sub Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->detailTransaction as $item)
                    <tr>
                        <td style="font-size: 14px; max-width: 180px; width : 180px; word-break: break-all">
                            {{ $item->menu->name }}</td>
                        <td style="font-size: 14px; ">{{ $item->qty }}</td>
                        {{-- <td style="font-size: 11px">{{ $item->catatan }}</td> --}}
                        <td style="font-size: 14px">{{ number_format($item->menu->harga_jual) }}</td>
                        <td style="font-size: 14px">{{ number_format($item->sub_total) }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="font-size: 14px;" colspan="4">
                            @foreach ($item->detailCatatanMenu as $detail)
                                <div style="font-size: 14px; color: #666; padding-left: 10px;">
                                    • {{ $detail->catatan }} ({{ $detail->jumlah }}x)
                                </div>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>



        <hr style="border-top: 2px dotted rgb(0, 0, 0)" class="mb-2 mt-2">
        <div class="d-flex justify-content-between">
            <div class="bayar" style="font-size: 14px;">
                <p class="fw-bold mb-2" style="line-height: 1;">Model Pembayaran</p>
                {{-- <p class="mb-2" style="line-height: 1;">Subtotal</p>
                <p class="mb-2" style="line-height: 1;">Diskon</p> --}}
                <p class="fw-bold mb-2" style="line-height: 1;">Biaya Pesanan</p>
                <p class="fw-bold mb-2" style="line-height: 1;">Biaya Layanan</p>
                @if ($transaction->biaya_takeaway != 0)
                    <p class="fw-bold mb-2" style="line-height: 1;">Biaya Bungkus</p>
                @endif

                @if ($transaction->biaya_kurir != 0)
                    <p class="fw-bold mb-2" style="line-height: 1;">Biaya Kurir</p>
                @endif
                @if ($transaction->peminjaman)
                    <p class="fw-bold mb-2" style="line-height: 1;">Biaya Sewa</p>
                @endif

                @if ($transaction->discount_transaction)
                    <p class="fw-bold mb-2" style="line-height: 1;">Diskon</p>
                @endif

                <p class="fw-bold mb-2" style="line-height: 1;">Total Harga</p>
                <p class="fw-bold mb-2" style="line-height: 1;">Bayar</p>
                <p class="fw-bold mb-2" style="line-height: 1;">Kembali</p>
            </div>
            <div class="value-bayar mb-1" style="font-size: 14px;">
                <p class="mb-2" style="line-height: 1; text-align: right;">{{ $transaction->payment_type }}</p>
                </p>
                {{-- @if ($penjualan->diskon == null)
                    <p class="mb-2" style="line-height: 1; text-align: right;"> 0 %</p>
                @else
                    <p class="mb-2" style="line-height: 1; text-align: right;">{{ $penjualan->diskon }} %</p>
                @endif --}}
                <p class="mb-2" style="line-height: 1; text-align: right;">
                    Rp.{{ number_format($transaction->total_price) }}</p>
                <p class="mb-2" style="line-height: 1; text-align: right;">
                    Rp.{{ number_format($transaction->biaya_layanan) }}</p>
                @if ($transaction->biaya_takeaway != 0)
                    <p class="mb-2" style="line-height: 1; text-align: right;">
                        Rp.{{ number_format($transaction->biaya_takeaway) }}</p>
                @endif

                @if ($transaction->biaya_kurir != 0)
                    <p class="mb-2" style="line-height: 1; text-align: right;">
                        Rp.{{ number_format($transaction->biaya_kurir) }}</p>
                @endif
                @if ($transaction->peminjaman)
                    <p class="mb-2" style="line-height: 1; text-align: right;">
                        Rp.{{ number_format($transaction->peminjaman->biaya_sewa) }}</p>
                @endif

                @if ($transaction->discount_transaction)
                    <p class="mb-2" style="line-height: 1; text-align: right;">
                        @if ($transaction->discount_transaction->type == 'percent')
                            {{ $transaction->discount_transaction->amount }}%
                        @else
                            Rp{{ number_format($transaction->discount_transaction->amount) }}
                        @endif
                    </p>
                @endif

                <p class="mb-2" style="line-height: 1; text-align: right;">
                    Rp.{{ number_format($transaction->total_price_final) }}
                </p>
                <p class="mb-2" style="line-height: 1; text-align: right;">
                    Rp.{{ number_format($transaction->total_pay) }}</p>
                <p class="mb-2" style="line-height: 1; text-align: right;">
                    Rp.{{ number_format($transaction->total_return) }}
                </p>
            </div>
        </div>

        <hr style="border-top: 2px dotted rgb(0, 0, 0)" class="mt-1 mb-2">
        <p style="font-size:14px">Note : <strong><i>Jangan buang struk pembayaran !</i></strong></p>
        <p class="text-center fw-bold mb-0 mt-1" style="font-size: 14px;">Terima Kasih</p>
        <p class="text-center fw-bold mb-1" style="font-size: 14px;">Atas Kunjungan Anda</p>
        <p class="text-center fw-bold mt-1" style="font-size: 14px;">Created By:TEFA JTI</p>
    </div>

    <script>
        window.print();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous">
    </script>
</body>

</html>
