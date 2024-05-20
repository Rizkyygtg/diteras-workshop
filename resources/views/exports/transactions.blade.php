<head>
    <style>
        #customers {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #customers td,
        #customers th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        #customers tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        #customers tr:hover {
            background-color: #ddd;
        }

        #customers th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: #04AA6D;
            color: white;
        }
    </style>
</head>

<body>
    <h1 style="text-align: center">Daftar Transaksi</h1>
    <p>Transaksi Dari : {{ \Carbon\Carbon::parse($from)->format('y-m-d') }} sampai :
        {{ \Carbon\Carbon::parse($to)->format('y-m-d') }}</p>
    <table id="customers">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Customer Name</th>
                <th>Status</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($transactions as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->customer_name }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->total_price }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td align="right" colspan="3">Total</td>
                <td align="right" colspan="4">Rp.{{ number_format($total) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
