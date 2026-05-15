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
</head>

<body style="width: 350px">
    <div class="container">

        {{-- HEADER: Logo kiri, No. urut kanan --}}
        <div class="d-flex justify-content-between align-items-center">
            <div style="width: 60px;"></div> {{-- spacer biar logo tetap tengah --}}
            <div class="text-center">
                <img src="{{ url(asset('/assets/img/logoo.png')) }}" alt="Logo" width="80">
            </div>
            <div style="text-align: right; width: 60px;">
                <p style="margin: 0; font-size: 35px; font-weight: bold; line-height: 1;">
                    {{ $transaction->daily_number }}
                </p>
            </div>
        </div>

        <hr style="border-top: 2px dotted rgb(0, 0, 0)" class="mb-0 mt-1">

        {{-- ID Transaksi & Tanggal --}}
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <p style="margin-bottom: 1px; font-size: 14px;">{{ $transaction->id }}</p>
            </div>
            <div style="text-align: right;">
                <p style="margin-bottom: 1px; font-size: 14px;">
                    {{ date('Y-m-d H:i', strtotime(\Carbon\Carbon::now())) }}
                </p>
            </div>
        </div>

        {{-- Customer & No Meja --}}
        <div class="d-flex justify-content-between" style="font-size: 14px;">
            <div>
                <p style="margin-bottom: 1px;">Customer : {{ $transaction->customer_name }}</p>
            </div>
            <div>
                <p style="margin-bottom: 1px;">No Meja : {{ $transaction->nomeja }}</p>
            </div>
        </div>

        <hr class="mb-1 mt-0" style="border-top: 2px dotted rgb(0, 0, 0)">

        {{-- Tabel Menu --}}
        <table style="width: 330px">
            <thead>
                <tr style="font-size: 14px">
                    <th>Menu</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Sub Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->detailTransaction as $item)
                    <tr>
                        <td style="font-size: 14px; max-width: 180px; width: 180px; word-break: break-all">
                            {{ $item->menu->name }}</td>
                        <td style="font-size: 14px;">{{ $item->qty }}</td>
                        <td style="font-size: 14px">{{ number_format($item->menu->harga_jual) }}</td>
                        <td style="font-size: 14px">{{ number_format($item->sub_total) }}</td>
                    </tr>
                    <tr>
                        <td colspan="4">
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

        {{-- Rincian Pembayaran --}}
        <div class="d-flex justify-content-between">
            <div style="font-size: 14px;">
                <p class="fw-bold mb-2" style="line-height: 1;">Model Pembayaran</p>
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
            <div style="font-size: 14px; text-align: right;">
                <p class="mb-2" style="line-height: 1;">{{ $transaction->payment_type }}</p>
                <p class="mb-2" style="line-height: 1;">Rp.{{ number_format($transaction->total_price) }}</p>
                <p class="mb-2" style="line-height: 1;">Rp.{{ number_format($transaction->biaya_layanan) }}</p>
                @if ($transaction->biaya_takeaway != 0)
                    <p class="mb-2" style="line-height: 1;">Rp.{{ number_format($transaction->biaya_takeaway) }}</p>
                @endif
                @if ($transaction->biaya_kurir != 0)
                    <p class="mb-2" style="line-height: 1;">Rp.{{ number_format($transaction->biaya_kurir) }}</p>
                @endif
                @if ($transaction->peminjaman)
                    <p class="mb-2" style="line-height: 1;">Rp.{{ number_format($transaction->peminjaman->biaya_sewa) }}</p>
                @endif
                @if ($transaction->discount_transaction)
                    <p class="mb-2" style="line-height: 1;">
                        @if ($transaction->discount_transaction->type == 'percent')
                            {{ $transaction->discount_transaction->amount }}%
                        @else
                            Rp{{ number_format($transaction->discount_transaction->amount) }}
                        @endif
                    </p>
                @endif
                <p class="mb-2" style="line-height: 1;">Rp.{{ number_format($transaction->total_price_final) }}</p>
                <p class="mb-2" style="line-height: 1;">Rp.{{ number_format($transaction->total_pay) }}</p>
                <p class="mb-2" style="line-height: 1;">Rp.{{ number_format($transaction->total_return) }}</p>
            </div>
        </div>

        <hr style="border-top: 2px dotted rgb(0, 0, 0)" class="mt-1 mb-2">
        <p style="font-size: 14px">Note : <strong><i>Jangan buang struk pembayaran !</i></strong></p>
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