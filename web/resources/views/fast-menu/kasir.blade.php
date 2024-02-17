@extends('layouts.app')
@section('search')
    <div class="navbar-nav align-items-center">
        <div class="nav-item d-flex align-items-center">
            <i class="bx bx-search fs-4 lh-0"></i>
            <input type="text" id="searchInput" class="form-control border-0 shadow-none" placeholder="Cari Customer"
                aria-label="Search..." onkeypress="handleKeyPress(event)" />
        </div>
    </div>
@endsection



@section('content')
    <div class="container">
        <div class="row mb-2">
            <div class="col-12 col-md-7 mb-2">
                <div id="transaction" class="card table-responsive">
                    <table class="table table-flush">
                        <thead>
                            <tr>
                                <th>ID TRANSAKSI</th>
                                <th>TOTAL</th>
                                <th>STATUS</th>
                                <th>TANGGAL PESAN</th>
                                <th>NO MEJA</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>Rp.{{ number_format($item->total_price) }}</td>
                                    <td>
                                        @if ($item->status == 'wait')
                                            <span class="badge bg-label-danger">Belum bayar</span>
                                        @else
                                            <span class="badge bg-label-success">Sudah bayar</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('y-m-d h:m') }}</td>
                                    <td>{{ $item->table->number_table }}</td>
                                    <td>
                                        @if ($item->status != 'wait')
                                            <button class="btn btn-warning" disabled>Pilih</button>
                                        @else
                                            <button onclick="displayOrderBeforeConvertToJson('{{ $item }}')"
                                                type="button" class="btn btn-warning">Pilih</button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-12 col-md-5">
                <div id="from-detail" class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col">
                                <p class="badge bg-label-primary">Kode Transaksi</->
                            </div>
                            <div class="col">
                                <p class="badge bg-label-success text-dark" id="kode_tr">-</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <p class="badge bg-label-primary">Order</->
                            </div>
                            <div class="col">
                                <p class="badge bg-label-success text-dark">{{ \Carbon\Carbon::now()->format('y-m-d') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body mt-2">

                        <div class="row">
                            <div class="col">
                                <label for="">Nama Customer</label>
                            </div>
                            <div class="col">
                                <input for="" id="nama-customer" disabled value="-"
                                    class="form-control"></input>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col">
                                <label for="">Total Harga</label>
                            </div>
                            <div class="col">
                                <input for="" id="total-harga" value="0" disabled class="form-control"></input>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col">
                                <label for="">Total Bayar</label>
                            </div>
                            <div class="col">
                                <input for="" oninput="formatInputRupiah()" id="total-bayar" placeholder="0"
                                    class="form-control"></input>
                            </div>
                        </div>
                        <div class="mt-2">
                            <label for="">Metode Pembayaran</label>
                            <select name="" id="metode_pembayaran" class="form-control">
                                <option value="cash">CASH</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>
                        <div class="row mt-2">
                            <div class="col">
                                <label for="">Kembalian</label>
                            </div>
                            <div class="col">
                                <span for="" id="total-kembalian">Rp.0</span>
                            </div>
                        </div>
                        <section id="detail-transaction">
                        </section>
                        <div class="row">
                            <div class="col">
                                <button type="button" onclick="bayarOrder()"
                                    class="btn btn-primary w-100 mt-2">Bayar</button>
                            </div>
                            <div class="col">
                                <button type="button" onclick="resetOrder()"
                                    class="btn btn-danger w-100 mt-2">Reset</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card container mt-4">
            <div class="card-title">
                Daftar menu belum disajikan
            </div>
            <div class="table-responsive">
                <table id="example">
                    <thead>
                        <tr>
                            <th>Kode TR</th>
                            <th>Nama Menu</th>
                            <th>Foto</th>
                            <th>No Meja</th>
                            <th>Status</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Sub total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($detailTransactions as $item)
                            <tr>
                                <td class="text-center">{{ $item->transaction->id }}</td>
                                <td class="text-center">{{ $item->menu->name }}</td>
                                <td class="text-center">
                                    <img style="height: 50px" class="rounded"
                                        src="{{ asset('/dikasir/images/menus/') . '/' . $item->menu->picture }}"
                                        alt="" srcset="">
                                </td>
                                <td class="text-center">{{ $item->transaction->table->number_table }}</td>
                                <td class="text-center">
                                    <span class="badge bg-label-primary">{{ $item->status }}</span>
                                </td>
                                <td class="text-center">Rp.{{ number_format($item->menu->price) }}</td>
                                <td class="text-center">{{ $item->qty }}</td>
                                <td class="text-center">Rp.{{ number_format($item->sub_total) }}</td>
                                <td class="text-center">
                                    <form action="{{ route('remind') }}" method="post">
                                        @csrf
                                        <input type="text" name="id" hidden value="{{ $item->id }}">
                                        <button class="btn btn-outline-primary">Ingatkan Pemasak</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    {{-- <div class="modal fade" id="bayarModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel3">Bayar Transaksi <span class="badge bg-label-success"
                            id="transaction_code"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('transactions.pay') }}" method="post" id="paymentForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <input type="text" hidden id="trcode" name="id">
                            <div class="col mb-3">
                                <label for="nameLarge" class="form-label">Customer Name</label>
                                <input type="text" readonly id="customerName" class="form-control"
                                    placeholder="Enter Name" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label for="nameLarge" class="form-label">Total Harga</label>
                                <input type="text" name="total_price" readonly id="totalPrice"
                                    class="form-control" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label for="nameLarge" class="form-label">Bayar</label>
                                <input type="text" name="total_pay" id="totalBayar" class="form-control"
                                    placeholder="Enter Pay" oninput="formatNumber()" />
                            </div>
                            <div class="col mb-3">
                                <label for="nameLarge" class="form-label">Kembalian</label>
                                <input type="text" name="total_return" readonly id="totalKembalian"
                                    class="form-control" value="0" />
                            </div>
                        </div>
                        <label for="nameLarge" id="" class="form-label">Metode Pembayaran</label>
                        <select name="" id="payment_type" class="form-control">
                            <option value="cash" selected>CASH</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                        <button type="submit" class="btn btn-primary">Bayar</button>
                    </div>
                </form>
            </div>
        </div>
    </div> --}}


@section('script-js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('searchInput').focus();
            var totalBayarInput = document.getElementById('totalBayar');
            var totalPriceInput = document.getElementById('totalPrice');
            var totalKembalianInput = document.getElementById('totalKembalian');
            let replacedTtalBayar = totalBayarInput.replace(',', '');
            let replacedTotalPrice = totalBayarInput.replace(',', '');

            totalBayarInput.addEventListener('input', function() {
                var totalBayar = parseFloat(replacedTtalBayar.value) || 0;
                var totalPrice = parseFloat(replacedTotalPrice.value) || 0;


                var kembalian = totalBayar - totalPrice;

                totalKembalianInput.value = kembalian.toLocaleString('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                });
            });
        });

        function formatNumber() {
            // Get the input element
            var inputElement = document.getElementById('totalBayar');

            // Get the input value
            var inputValue = inputElement.value;

            // Remove non-numeric characters
            var numericValue = inputValue.replace(/[^0-9]/g, '');

            // Format the number using number_format or any other formatting logic you prefer
            var formattedValue = numberWithCommas(numericValue);

            // Update the input value with the formatted number
            inputElement.value = formattedValue;

        }

        function numberWithCommas(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }


        function checkBayar() {
            var totalPrice = document.getElementById('total-harga').value;
            var totalBayar = document.getElementById('total-bayar').value;
            let total = parseFloat(totalPrice);
            let bayar = parseFloat(totalBayar);
            if (bayar < total) {
                alert('Total bayar kurang');
                return false;
            } else {
                return true;
            }
        }


        $(document).ready(function() {
            $('#bayar').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                console.log("test");
            });
            bayar();
        });

        function bayar() {
            $('#paymentForm').submit(function(event) {
                event.preventDefault();
                let id = document.getElementById('trcode').value;
                let totalPrice = document.getElementById('totalPrice').value;
                let totalPay = document.getElementById('totalBayar').value;
                let totalReturn = document.getElementById('totalKembalian').value;
                let payment_type = document.getElementById('payment_type').value;

                let replacedTotalPrice = totalPrice.replace(',', '');
                let replacedTotalPay = totalPay.replace(',', '');

                let dataRequest = {
                    total_pay: parseInt(replacedTotalPay),
                    total_price: parseInt(replacedTotalPrice),
                    id: id,
                    payment_type: payment_type
                };
                console.log(dataRequest);

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: dataRequest,
                    beforeSend: function() {
                        // setting a timeout
                        Swal.fire({
                            title: 'Processing...',
                            onBeforeOpen: () => {
                                Swal.showLoading();
                            },
                            allowOutsideClick: false,
                            showConfirmButton: false,
                        });
                    },
                    success: function(data) {
                        Swal.close();
                        if (data.status) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Transaction Successful!',
                                text: 'Redirecting to the receipt...',
                                showConfirmButton: false,
                                timer: 2000,
                                allowOutsideClick: false
                            }).then(function() {
                                window.open("/admin/struk/" + data.data.id);
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Transaction Failed!',
                                text: data.message,
                                confirmButtonColor: '#d33',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(error) {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Transaction Failed!',
                            text: error.responseJSON.message,
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });
        }


        function handleKeyPress(event) {
            if (event.key === 'Enter') {
                // Ambil nilai dari input teks
                var searchValue = document.getElementById('searchInput').value;

                // Ambil base URL dari environment
                var baseUrl = '{{ route('search-transactions') }}';

                // Kirim permintaan API
                searchCustomerAPI(baseUrl, searchValue);
            }
        }

        function searchCustomerAPI(baseUrl, searchValue) {
            // Kirim permintaan fetch atau Ajax ke endpoint API

            fetch(baseUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        // Tambahkan header lain jika diperlukan
                    },
                    body: JSON.stringify({
                        customer_name: searchValue
                    }),
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status) {
                        // Transaksi ditemukan, tampilkan dalam elemen <div id="transaction">
                        displayTransactions(data.data);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Transaction Failed!',
                            text: data.message,
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'OK'
                        });
                        clearTable();
                    }
                })
                .catch(error => {
                    console.log(error);
                    clearTable();
                });
        }

        function clearTable() {
            var table = document.getElementById("transactionTable");
            table.innerHTML = "";
        }

        function displayTransactions(transactions) {
            console.log(transactions);
            var transactionDiv = document.getElementById('transaction');

            transactionDiv.innerHTML = '';
            var table = document.createElement('table');
            table.classList.add('table');
            table.classList.add('table-flush');
            table.id = 'transactionTable';
            // Buat elemen header tabel
            var headerRow = table.createTHead().insertRow(0);
            var headers = ['Transaction ID', 'Amount', 'Status', 'Tanggal Pesan', 'No Meja', 'Aksi'];
            headers.forEach(headerText => {
                var th = document.createElement('th');
                th.textContent = headerText;
                headerRow.appendChild(th);
            });

            transactions.forEach(transaction => {
                var row = table.insertRow();
                var cell1 = row.insertCell(0);
                var cell2 = row.insertCell(1);
                var cell3 = row.insertCell(2);
                var cell4 = row.insertCell(3);
                var cell6 = row.insertCell(4);
                var cell5 = row.insertCell(5);

                var date = new Date(transaction.created_at);

                cell1.textContent = transaction.id;
                cell2.textContent = numberWithCommas(transaction.total_price);
                cell6.textContent = transaction.table.number_table;
                var statusBadge = document.createElement('span');
                var statusText = transaction.status == 'wait' ? 'belum dibayar' : 'sudah dibayar';
                statusBadge.textContent = statusText;
                statusBadge.classList.add('badge', transaction.status == 'wait' ? 'bg-label-success' :
                    'bg-label-primary');
                cell3.appendChild(statusBadge);
                cell4.textContent = date.toISOString().slice(0, 19).replace('T', ' ');
                var actionButton = document.createElement('button');
                actionButton.classList.add('btn', transaction.status == 'wait' ? 'btn-warning' : 'btn-success');
                actionButton.classList.add('btn-bayar');
                // untuk tidak membuat modal terbuka
                // actionButton.setAttribute('data-bs-toggle', 'modal');
                // actionButton.setAttribute('data-bs-target', '#bayarModal');
                // actionButton.setAttribute('data-transaction', transaction);
                actionButton.id = 'bayar';
                if (transaction.status != 'wait') {
                    actionButton.disabled = true;
                }

                actionButton.addEventListener('click', function() {
                    // let transactionCode = document.getElementById('transaction_code');
                    // let transactionCodeInput = document.getElementById('trcode');

                    // let customerName = document.getElementById('customerName');
                    // let totalPrice = document.getElementById('totalPrice');
                    // let totalBayar = document.getElementById('totalBayar');
                    // let totalKembalian = document.getElementById('totalKembalian');

                    // transactionCode.textContent = transaction.id;
                    // transactionCodeInput.value = transaction.id;
                    // customerName.value = transaction.customer_name;
                    // totalPrice.value = numberWithCommas(transaction.total_price);
                    displayOrder(transaction);
                });

                actionButton.textContent = transaction.status == 'wait' ? 'Pilih' : 'Sudah Bayar';
                cell5.appendChild(actionButton);
            });
            transactionDiv.appendChild(table);
        }

        function displayOrder(transaction) {
            console.log(transaction);
            var baseUrl = '{{ asset('/dikasir/images/menus/') }}';


            let detailTransactionContainer = document.getElementById('detail-transaction');
            detailTransactionContainer.innerHTML = '';

            // Buat elemen div untuk menampilkan detail transaksi
            var transactionDetailDiv = document.createElement('div');
            transactionDetailDiv.classList.add('transaction-detail');

            // Buat judul untuk detail transaksi
            var transactionTitle = document.createElement('h5');
            transactionTitle.textContent = 'Daftar Pesanan';
            transactionDetailDiv.appendChild(transactionTitle);

            // Loop melalui setiap item transaksi
            transaction.detail_transaction.forEach(item => {
                // Buat elemen div untuk setiap item transaksi
                var itemDiv = document.createElement('div');
                itemDiv.classList.add('transaction-item');
                itemDiv.classList.add('d-flex');
                itemDiv.classList.add('align-items-center');
                itemDiv.classList.add('justify-content-between');
                itemDiv.classList.add('mt-2');


                // Buat elemen img untuk menampilkan gambar menu
                var menuImage = document.createElement('img');
                menuImage.src = `${baseUrl}/${item.menu.picture}`; // Mengatur src gambar
                menuImage.alt = item.menu.name; // Mengatur teks alternatif
                menuImage.classList.add('menu-image'); // Menambahkan kelas untuk styling
                menuImage.classList.add('rounded');
                menuImage.style.height = '60px';
                itemDiv.appendChild(menuImage);

                // Buat elemen span untuk menyimpan informasi nama menu
                var itemName = document.createElement('span');
                itemName.textContent = `${item.menu.name} `;
                itemName.classList.add('ml-1',
                    'text-truncate'
                ); // Menambahkan kelas Bootstrap 'ml-1' untuk margin kiri dan 'text-truncate' untuk teks yang terpotong
                itemName.style.maxWidth =
                    '100px'; // Menetapkan lebar maksimum menjadi 100pxitemDiv.appendChild(itemName);
                itemDiv.appendChild(itemName);


                // Buat elemen span untuk menyimpan informasi jumlah (qty)
                var itemQty = document.createElement('span');
                itemQty.textContent = `${item.qty} `;
                itemDiv.appendChild(itemQty);

                // Buat elemen span untuk menyimpan informasi subtotal
                var itemSubtotal = document.createElement('span');
                itemSubtotal.textContent = `Rp` + numberWithCommas(transaction.total_price);
                itemDiv.appendChild(itemSubtotal);

                // Tambahkan item transaksi ke dalam container detail transaksi
                transactionDetailDiv.appendChild(itemDiv);
            });
            // Tambahkan container detail transaksi ke dalam elemen detailTransactionContainer
            detailTransactionContainer.appendChild(transactionDetailDiv);
            let namaCustomer = document.getElementById('nama-customer');
            let totalHarga = document.getElementById('total-harga');
            namaCustomer.value = transaction.customer_name;
            totalHarga.value = numberWithCommas(transaction.total_price);
            let kode_tr_span = document.getElementById('kode_tr');
            kode_tr_span.innerHTML = transaction.id;
        }

        function resetOrder() {
            let detailTransactionContainer = document.getElementById('detail-transaction');
            detailTransactionContainer.innerHTML = '';
            let namaCustomer = document.getElementById('nama-customer');
            let totalHarga = document.getElementById('total-harga');
            namaCustomer.value = '-';
            totalHarga.value = 0;
            let kode_tr_span = document.getElementById('kode_tr');
            kode_tr_span.innerHTML = '-';
        }


        function bayarOrder() {

            let kode_tr = document.getElementById('kode_tr').innerHTML;
            let payment_type = document.getElementById('metode_pembayaran').value;

            if (kode_tr == '-') {
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: "Harap pilih transaksi terlebih dahulu",
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'CLOSE'
                });
            } else {
                let totalPrice = document.getElementById('total-harga').value;
                let totalPay = document.getElementById('total-bayar').value;
                let totalPriceInt = totalPrice.replace(",", "");
                let totalPayInt = totalPay.replace(",", "");
                if (totalPay == '' || parseInt(totalPayInt) < parseInt(totalPriceInt)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan',
                        text: "Nominal Bayar kurang",
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'CLOSE'
                    });
                } else {
                    let dataRequest = {
                        total_pay: parseInt(totalPayInt),
                        total_price: parseInt(totalPriceInt),
                        id: kode_tr,
                        payment_type: payment_type
                    };
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('transactions.pay') }}",
                        data: dataRequest,
                        beforeSend: function() {
                            // setting a timeout
                            Swal.fire({
                                title: 'Processing...',
                                onBeforeOpen: () => {
                                    Swal.showLoading();
                                },
                                allowOutsideClick: false,
                                showConfirmButton: false,
                            });
                        },
                        success: function(data) {
                            Swal.close();
                            if (data.status) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Transaction Successful!',
                                    text: 'Redirecting to the receipt...',
                                    showConfirmButton: false,
                                    timer: 2000,
                                    allowOutsideClick: false
                                }).then(function() {
                                    window.open("/admin/struk/" + data.data.id);
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Transaction Failed!',
                                    text: data.message,
                                    confirmButtonColor: '#d33',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(error) {
                            Swal.close();
                            Swal.fire({
                                icon: 'error',
                                title: 'Transaction Failed!',
                                text: error.responseJSON.message,
                                confirmButtonColor: '#d33',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            }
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
                totalKembalian.innerHTML = 'Rp.' + numberWithCommas(totalKembalianInt);
            }
        }

        function displayOrderBeforeConvertToJson(transaction) {
            let transactionJson = JSON.parse(transaction);
            displayOrder(transactionJson);
        }
    </script>
@endsection
@endsection
