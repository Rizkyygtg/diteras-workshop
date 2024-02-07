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
        <div id="transaction" class="card table-responsive">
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


    <div class="modal fade" id="bayarModal" tabindex="-1" aria-hidden="true">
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
                                <input type="text" name="total_price" readonly id="totalPrice" class="form-control" />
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
                                <input type="text" name="total_return" readonly id="totalKembalian" class="form-control"
                                    value="0" />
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
    </div>


@section('script-js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('searchInput').focus();
            var totalBayarInput = document.getElementById('totalBayar');
            var totalPriceInput = document.getElementById('totalPrice');
            var totalKembalianInput = document.getElementById('totalKembalian');

            totalBayarInput.addEventListener('input', function() {
                var totalBayar = parseFloat(totalBayarInput.value) || 0;
                var totalPrice = parseFloat(totalPriceInput.value) || 0;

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
            var totalPrice = document.getElementById('totalPrice').value;
            var totalBayar = document.getElementById('totalBayar').value;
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
                let dataRequest = {
                    total_pay: parseInt(totalPay),
                    total_price: parseInt(totalPrice),
                    id: id,
                    payment_type: payment_type
                };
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
                var baseUrl = '{{ env('APP_URL') }}';

                // Kirim permintaan API
                searchCustomerAPI(baseUrl, searchValue);
            }
        }

        function searchCustomerAPI(baseUrl, searchValue) {
            // Kirim permintaan fetch atau Ajax ke endpoint API
            var url = baseUrl + "/api/v1/kasir/search";
            fetch(url, {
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
                cell2.textContent = transaction.total_price;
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
                actionButton.setAttribute('data-bs-toggle', 'modal');
                actionButton.setAttribute('data-bs-target', '#bayarModal');
                actionButton.setAttribute('data-transaction', transaction);
                actionButton.id = 'bayar';
                if (transaction.status != 'wait') {
                    actionButton.disabled = true;
                }

                actionButton.addEventListener('click', function() {
                    let transactionCode = document.getElementById('transaction_code');
                    let transactionCodeInput = document.getElementById('trcode');

                    let customerName = document.getElementById('customerName');
                    let totalPrice = document.getElementById('totalPrice');
                    let totalBayar = document.getElementById('totalBayar');
                    let totalKembalian = document.getElementById('totalKembalian');


                    transactionCode.textContent = transaction.id;
                    transactionCodeInput.value = transaction.id;
                    customerName.value = transaction.customer_name;
                    totalPrice.value = numberWithCommas(transaction.total_price);
                });

                actionButton.textContent = transaction.status == 'wait' ? 'Bayar' : 'Sudah Bayar';
                cell5.appendChild(actionButton);
            });
            transactionDiv.appendChild(table);
        }
    </script>
@endsection
@endsection
