@extends('layouts.app')
@section('title')
    Kasir
@endsection
@section('search')
    <div class="navbar-nav align-items-center">
        <div class="nav-item d-flex align-items-center">
            <i class="bx bx-search fs-4 lh-0"></i>
            <input type="text" id="searchInput" class="form-control border-0 shadow-none" placeholder="Cari Menu"
                aria-label="Search..." onkeypress="handleKeyPress(event)" />
        </div>
    </div>
@endsection

@section('onstart')
    handleStart({{ $menus }})
@endsection

@section('content')
    <div class="container">

        <div class="row mb-2">
            <div class="col-12 col-md-7 mb-2">
                <div class="card card-responsive p-3">
                    <div class="d-flex flex-row pb-2" style="overflow-x: auto">
                        <button id="tabSemua" onclick="changeTab('semua')"
                            class="btn btn-primary text-nowrap">Semua</button>
                        <button id="tabCoffee" onclick="changeTab('coffee')" class="btn text-nowrap">Coffee</button>
                        <button id="tabMilk" onclick="changeTab('milk')" class="btn text-nowrap">Milk</button>
                        <button id="tabNonCoffee" onclick="changeTab('non coffee')" class="btn text-nowrap">Non
                            Coffee</button>
                        <button id="tabPastry" onclick="changeTab('pastry')" class="btn text-nowrap">Pastry</button>
                        <button id="tabRice" onclick="changeTab('rice')" class="btn text-nowrap">Rice</button>
                        <button id="tabIndomie" onclick="changeTab('indomie')" class="btn text-nowrap">Indomie</button>
                        <button id="tabNoodleKolagen" onclick="changeTab('noodle kolagen')" class="btn text-nowrap">Noodle
                            Kolagen</button>
                        <button id="tabNoodleMala" onclick="changeTab('noodle mala')" class="btn text-nowrap">Noodle
                            Mala</button>
                        <button id="tabNoodleChiliOil" onclick="changeTab('noodle chili oil')"
                            class="btn text-nowrap">Noodle Chili Oil</button>
                        <button id="tabSnack" onclick="changeTab('snack')" class="btn text-nowrap">Snack</button>

                    </div>
                    <div id="containerMenu" class="row overflow-auto p-2" style="max-height: 70dvh;">
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-5">
                <div id="from-detail" class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <button onclick="openScanModal()" class="btn btn-primary btn-sm d-flex align-items-center gap-1 w-100">
                                <i class="bx bx-qr-scan fs-5"></i>
                                <span>Scan QR Pesanan Customer</span>
                            </button>
                        </div>
                        <div class="row">
                            <div class="col">
                                <p class="badge bg-label-primary">Order</->
                            </div>
                            <div class="col">
                                <p class="badge bg-label-success text-dark">{{ \Carbon\Carbon::now()->format('y-m-d') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body mt-2">
                        <div id="containerIdTransaksi" style="display: none;" class="row">
                            <div class="col">
                                <label for="">ID Transaksi</label>
                            </div>
                            <div class="col">
                                <input for="" id="id-transaksi" disabled value=""
                                    class="form-control"></input>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col">
                                <label for="">Nama Customer</label>
                            </div>
                            <div class="col">
                                <input for="" id="nama-customer" value="" class="form-control"
                                    autocomplete="off"></input>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col">
                                <label for="">Total Harga</label>
                            </div>
                            <div class="col">
                                <input for="" id="total-harga" value="0" disabled class="form-control"
                                    autocomplete="off"></input>
                            </div>
                        </div>
                        <div id="divTotalBayar" class="row mt-2">
                            <div class="col">
                                <label for="">Total Bayar</label>
                            </div>
                            <div class="col">
                                <input for="" oninput="formatInputRupiah()" id="total-bayar" placeholder="0"
                                    autocomplete="off" class="form-control"></input>
                            </div>
                        </div>

                        <div id="divPasHarga" class="row mt-2">
                            <div class="col">
                                <button onclick="setHargaPas()" class="btn btn-outline-primary w-100">Harga Pas</button>
                            </div>
                            <div class="col">
                                <button onclick="tambahSepuluhRibu()"
                                    class="btn btn-outline-primary w-100">+10.000</button>
                            </div>
                            <div class="col">
                                <button onclick="tambahSeribu()" class="btn btn-outline-primary w-100">+1.000</button>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col">
                                <label for="">No Meja</label>
                            </div>
                            <div class="col">
                                <input for="" type="number" value="" id="nomeja" name="nomeja"
                                    autocomplete="off" class="form-control"></input>
                            </div>
                        </div>
                        <div id="divPembayaran" class="mt-2">
                            <label for="">Pembayaran</label>
                            <select onchange="onChangePembayaran(this)" name="" id="pembayaran"
                                autocomplete="off" class="form-control">
                                <option value="bayar_langsung">Langsung Bayar</option>
                                <option value="bayar_nanti">Bayar Nanti</option>
                            </select>
                        </div>
                        <div id="divMetodePembayaran" class="mt-2">
                            <label for="">Metode Pembayaran</label>
                            <select name="" id="metode_pembayaran" class="form-control">
                                <option value="cash">CASH</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>

                        <div id="divDiskon" class="mt-2">
                            <label for="">Diskon</label>
                            <div class="d-flex gap-2">
                                <select name="" id="tipe_diskon" class="form-control" onchange="hitungDiskon()">
                                    <option value="persen">Persen (%)</option>
                                    <option value="nominal">Nominal</option>
                                </select>
                                <input type="text" id="nominal_diskon" class="form-control" placeholder="0"
                                    oninput="hitungDiskon()">
                            </div>
                        </div>

                        <div id="divKembalian" class="row mt-2">
                            <div class="col">
                                <label for="">Kembalian</label>
                            </div>
                            <div class="col">
                                <span for="" id="total-kembalian">Rp.0</span>
                            </div>
                        </div>
                        <div id="divBiayaBungkus" style="display: flex;" class="row mt-2">
                            <div class="col">
                                <label for="">Biaya Bungkus</label>
                            </div>
                            <div class="col">
                                <span for="" id="biaya-bungkus">Rp.0</span>
                            </div>
                        </div>
                        <section id="detail-transaction">
                        </section>
                        <div class="row mt-2">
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
    </div>

    <!-- Modal for adding notes -->
    <div class="modal fade" id="notesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Catatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Level</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="level" id="level1" value="Level 1">
                            <label class="btn btn-outline-primary" for="level1">Level 1</label>
                            <input type="radio" class="btn-check" name="level" id="level2" value="Level 2">
                            <label class="btn btn-outline-primary" for="level2">Level 2</label>
                            <input type="radio" class="btn-check" name="level" id="level3" value="Level 3">
                            <label class="btn btn-outline-primary" for="level3">Level 3</label>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Pedas</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="pedas" id="tidak-pedas"
                                value="Tidak Pedas">
                            <label class="btn btn-outline-primary" for="tidak-pedas">Tidak Pedas</label>
                            <input type="radio" class="btn-check" name="pedas" id="pedas" value="Pedas">
                            <label class="btn btn-outline-primary" for="pedas">Pedas</label>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Gula</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="gula" id="dengan-gula"
                                value="Dengan Gula">
                            <label class="btn btn-outline-primary" for="dengan-gula">Dengan Gula</label>
                            <input type="radio" class="btn-check" name="gula" id="tanpa-gula" value="Tanpa Gula">
                            <label class="btn btn-outline-primary" for="tanpa-gula">Tanpa Gula</label>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Bungkus</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="bungkus" id="ya-bungkus" value="Bungkus">
                            <label class="btn btn-outline-primary" for="ya-bungkus">Ya Bungkus</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="itemNotes">Catatan Tambahan</label>
                        <textarea class="form-control" id="itemNotes" rows="3" placeholder="Tambahkan catatan khusus..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="menuQuantity">Jumlah Menu</label>
                        <div class="input-group">
                            <button type="button" class="btn btn-outline-primary"
                                onclick="decrementQuantity()">-</button>
                            <input type="number" class="form-control text-center" id="menuQuantity" min="1"
                                value="1" readonly>
                            <button type="button" class="btn btn-outline-primary"
                                onclick="incrementQuantity()">+</button>
                        </div>
                    </div>

                    <script>
                        function incrementQuantity() {
                            const input = document.getElementById('menuQuantity');
                            input.value = parseInt(input.value) + 1;
                        }

                        function decrementQuantity() {
                            const input = document.getElementById('menuQuantity');
                            if (parseInt(input.value) > 1) {
                                input.value = parseInt(input.value) - 1;
                            }
                        }
                    </script>

                    <div class="form-group mb-3 mt-4">
                        <div class="text-end mb-3">
                            <button type="button" class="btn btn-primary btn-sm" onclick="addNote()">
                                <i class="bx bx-plus"></i> Tambah
                            </button>
                        </div>
                        <label class="form-label">List Catatan</label>
                        <table class="table table-bordered">
                            <tr>
                                <th>Catatan</th>
                                <th>Jumlah Menu</th>
                            </tr>
                            <tbody id="content-tabel-catatan">
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end mb-3">
                        <button type="button" class="btn btn-danger btn-sm" onclick="clearNote()">
                            <i class="bx bx-trash"></i> Clear
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button data-bs-dismiss="modal" type="button" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    {{-- =====================================================
         MODAL SCAN QR PESANAN CUSTOMER
         ===================================================== --}}
    <div class="modal fade" id="scanModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bx bx-qr-scan"></i> Scan QR Pesanan Customer
                    </h5>
                    <button type="button" class="close" onclick="tutupModalScan()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-3">
                    <div id="qr-reader" style="width:100%; border-radius:8px; overflow:hidden;"></div>
                    <div id="scan-status" class="text-center mt-3 text-muted">
                        <i class="bx bx-camera"></i> Arahkan kamera ke QR Code pesanan customer...
                    </div>
                    <div class="mt-3">
                        <label class="font-weight-bold">Atau masukkan ID Transaksi manual:</label>
                        <div class="input-group mt-1">
                            <input type="text" id="manualTrxId" class="form-control"
                                placeholder="Contoh: TRK2026031320181747"
                                style="text-transform:uppercase;"
                                oninput="this.value = this.value.toUpperCase()"
                                onkeypress="if(event.key==='Enter'){ cariManual(); }">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-primary" onclick="cariManual()">Cari</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="tutupModalScan()">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- html5-qrcode library --}}
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

@section('script-js')
    <script>
        let selectedTab = "semua"
        let menus = []
        let isUpdateTransaksi = false;
        let totalHargaSebelumDiskon = 0;

        const handleStart = (menu) => {
            menus = menu
            renderMenu(menus, "semua")
        }

        function setHargaPas() {
            let totalHarga = document.getElementById('total-harga').value
            document.getElementById('total-bayar').value = totalHarga
            formatInputRupiah()
        }

        function tambahSepuluhRibu() {
            var input = document.getElementById('total-bayar');
            var currentValue = input.value.replace(/,/g, '');
            var newValue = parseInt(currentValue || 0) + 10000;
            input.value = numberWithCommas(newValue);
            formatInputRupiah();
        }

        function tambahSeribu() {
            var input = document.getElementById('total-bayar');
            var currentValue = input.value.replace(/,/g, '');
            var newValue = parseInt(currentValue || 0) + 1000;
            input.value = numberWithCommas(newValue);
            formatInputRupiah();
        }

        const tabSemua = document.getElementById('tabSemua')
        const tabCoffee = document.getElementById('tabCoffee')
        const tabMilk = document.getElementById('tabMilk')
        const tabNonCoffee = document.getElementById('tabNonCoffee')
        const tabPastry = document.getElementById('tabPastry')
        const tabRice = document.getElementById('tabRice')
        const tabIndomie = document.getElementById('tabIndomie')
        const tabNoodleKolagen = document.getElementById('tabNoodleKolagen')
        const tabNoodleMala = document.getElementById('tabNoodleMala')
        const tabNoodleChiliOil = document.getElementById('tabNoodleChiliOil')
        const tabSnack = document.getElementById('tabSnack')

        const allTab = [tabSemua, tabCoffee, tabMilk, tabNonCoffee, tabPastry, tabRice, tabIndomie, tabNoodleKolagen,
            tabNoodleMala, tabNoodleChiliOil, tabSnack
        ]

        const totalBayar = document.getElementById('total-bayar')
        const divBiayaBungkus = document.getElementById('divBiayaBungkus')
        const divMetodePembayaran = document.getElementById('divMetodePembayaran')
        const isBungkus = document.getElementById('ya_bungkus')
        const containerMenu = document.getElementById('containerMenu')
        const divPembayaran = document.getElementById('divPembayaran')
        const divTotalBayar = document.getElementById('divTotalBayar')
        const divKembalian = document.getElementById('divKembalian')
        const divPasHarga = document.getElementById('divPasHarga')
        const divDiskon = document.getElementById('divDiskon')

        var selectedMenuCart = null
        let biayaBungkus = 0;

        const onChangePembayaran = (ev) => {
            if (ev.value == 'bayar_langsung') {
                divMetodePembayaran.style.display = 'block'
                divTotalBayar.style.display = 'flex'
                divKembalian.style.display = 'flex'
                divPasHarga.style.display = 'flex'
                divDiskon.style.display = 'flex'
            } else {
                divMetodePembayaran.style.display = 'none'
                divTotalBayar.style.display = 'none'
                divKembalian.style.display = 'none'
                divPasHarga.style.display = 'none'
                divDiskon.style.display = 'none'
            }
            renderDetail(listCart);
        }

        const onChangeBungkus = (ev) => {
            if (ev.value == 'ya') {
                divBiayaBungkus.style.display = 'flex'
            } else {
                divBiayaBungkus.style.display = 'none'
            }
            renderDetail(listCart);
        }

        const renderMenu = (menu, tab) => {
            if (tab != "semua") {
                menu = menu.filter(item => item.category == tab)
            }

            containerMenu.innerHTML = ''
            menu.forEach(item => {
                let card = document.createElement('div')
                card.classList.add('col', 'col-6', 'col-md-4', 'col-lg-3', 'mt-3')
                card.innerHTML = `
                <div onclick="clickItem('${item.id}')" class="card">
                    <img src='/uploads/images/menus/${item.picture}' class="img-fluid object-fit-cover" style="height: 150px;" alt="Picture">
                    <div class="card-body">
                        <h5 class="card-title">${item.name}</h5>
                        <p style="font-size: 12px;" class="card-text mb-0">Stock: ${item.stock}</p>
                        <p style="font-size: 12px;" class="card-text mb-0"><strong>Rp ${numberWithCommas(item.harga_jual)}</strong></p>
                    </div>
                </div>
                `
                containerMenu.appendChild(card)
            })

            if (menu.length === 0) {
                let emptyMessage = document.createElement('div');
                emptyMessage.classList.add('col-12', 'text-center', 'mt-3');
                emptyMessage.innerHTML = `
                    <div class="alert alert-warning" role="alert">
                        Menu tidak tersedia.
                    </div>
                `;
                containerMenu.appendChild(emptyMessage);
            }
        }

        const handleTab = (tabSelected) => {
            allTab.forEach((item) => {
                item.classList.remove('btn-primary')
            })
            tabSelected.classList.add('btn-primary')
        }

        const changeTab = (tab) => {
            selectedTab = tab
            document.getElementById('searchInput').value = ''

            if (tab == 'semua') { handleTab(tabSemua) }
            else if (tab == 'coffee') { handleTab(tabCoffee) }
            else if (tab == 'milk') { handleTab(tabMilk) }
            else if (tab == 'non coffee') { handleTab(tabNonCoffee) }
            else if (tab == 'pastry') { handleTab(tabPastry) }
            else if (tab == 'rice') { handleTab(tabRice) }
            else if (tab == 'indomie') { handleTab(tabIndomie) }
            else if (tab == 'noodle kolagen') { handleTab(tabNoodleKolagen) }
            else if (tab == 'noodle mala') { handleTab(tabNoodleMala) }
            else if (tab == 'noodle chili oil') { handleTab(tabNoodleChiliOil) }
            else { handleTab(tabSnack) }

            renderMenu(menus, selectedTab)
        }

        document.addEventListener('DOMContentLoaded', function() {});

        function formatNumber() {
            var inputElement = document.getElementById('totalBayar');
            var inputValue = inputElement.value;
            var numericValue = inputValue.replace(/[^0-9]/g, '');
            var formattedValue = numberWithCommas(numericValue);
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
                var button = $(event.relatedTarget);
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
                let nomeja = document.getElementById('nomeja').value;

                let replacedTotalPrice = totalPrice.replaceAll(',', '');
                let replacedTotalPay = totalPay.replaceAll(',', '');

                let dataRequest = {
                    total_pay: parseInt(replacedTotalPay),
                    total_price: parseInt(replacedTotalPrice),
                    id: id,
                    payment_type: payment_type,
                    nomeja: nomeja,
                };

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: dataRequest,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Processing...',
                            onBeforeOpen: () => { Swal.showLoading(); },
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
                var searchValue = document.getElementById('searchInput').value;
                handleTab(tabSemua)
                renderMenu(menus.filter(item => item.name.toLowerCase().includes(searchValue.toLowerCase())), "semua")
            }
        }

        function searchCustomerAPI(baseUrl, searchValue) {
            fetch(baseUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ customer_name: searchValue }),
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status) {
                        displayTransactions(data.data);
                    } else {
                        Swal.fire({ icon: 'error', title: 'Transaction Failed!', text: data.message, confirmButtonColor: '#d33', confirmButtonText: 'OK' });
                        clearTable();
                    }
                })
                .catch(error => { console.log(error); clearTable(); });
        }

        function clearTable() {
            var table = document.getElementById("transactionTable");
            table.innerHTML = "";
        }

        function displayTransactions(transactions) {
            var transactionDiv = document.getElementById('transaction');
            transactionDiv.innerHTML = '';
            var table = document.createElement('table');
            table.classList.add('table', 'table-flush');
            table.id = 'transactionTable';
            var headerRow = table.createTHead().insertRow(0);
            ['Transaction ID', 'Amount', 'Status', 'Tanggal Pesan', 'No Meja', 'Aksi'].forEach(headerText => {
                var th = document.createElement('th');
                th.textContent = headerText;
                headerRow.appendChild(th);
            });

            transactions.forEach(transaction => {
                var row = table.insertRow();
                var cell1 = row.insertCell(0), cell2 = row.insertCell(1), cell3 = row.insertCell(2),
                    cell4 = row.insertCell(3), cell6 = row.insertCell(4), cell5 = row.insertCell(5);
                var date = new Date(transaction.created_at);
                cell1.textContent = transaction.id;
                cell2.textContent = numberWithCommas(transaction.total_price);
                cell6.textContent = transaction.table.number_table;
                var statusBadge = document.createElement('span');
                statusBadge.textContent = transaction.status == 'wait' ? 'belum dibayar' : 'sudah dibayar';
                statusBadge.classList.add('badge', transaction.status == 'wait' ? 'bg-label-success' : 'bg-label-primary');
                cell3.appendChild(statusBadge);
                cell4.textContent = date.toISOString().slice(0, 19).replace('T', ' ');
                var actionButton = document.createElement('button');
                actionButton.classList.add('btn', transaction.status == 'wait' ? 'btn-warning' : 'btn-success', 'btn-bayar');
                actionButton.id = 'bayar';
                if (transaction.status != 'wait') actionButton.disabled = true;
                actionButton.addEventListener('click', function() { displayOrder(transaction); });
                actionButton.textContent = transaction.status == 'wait' ? 'Pilih' : 'Sudah Bayar';
                cell5.appendChild(actionButton);
            });
            transactionDiv.appendChild(table);
        }

        function displayOrder(transaction) {
            let containerIdTransaksi = document.getElementById('containerIdTransaksi');
            containerIdTransaksi.style.display = 'block';
            let idTransaksi = document.getElementById('id-transaksi');
            idTransaksi.value = transaction.id;
            var baseUrl = '{{ asset('/dikasir/images/menus/') }}';
            let detailTransactionContainer = document.getElementById('detail-transaction');
            detailTransactionContainer.innerHTML = '';
            var transactionDetailDiv = document.createElement('div');
            transactionDetailDiv.classList.add('transaction-detail');
            var transactionTitle = document.createElement('h5');
            transactionTitle.textContent = 'Daftar Pesanan';
            transactionDetailDiv.appendChild(transactionTitle);
            transaction.detail_transaction.forEach(item => {
                var itemDiv = document.createElement('div');
                itemDiv.classList.add('transaction-item', 'd-flex', 'align-items-center', 'justify-content-between', 'mt-2');
                var menuImage = document.createElement('img');
                menuImage.src = `${baseUrl}/${item.menu.picture}`;
                menuImage.alt = item.menu.name;
                menuImage.classList.add('menu-image', 'rounded');
                menuImage.style.height = '60px';
                itemDiv.appendChild(menuImage);
                var itemName = document.createElement('span');
                itemName.textContent = `${item.menu.name} `;
                itemName.classList.add('ml-1', 'text-truncate');
                itemName.style.maxWidth = '100px';
                itemDiv.appendChild(itemName);
                var itemQty = document.createElement('span');
                itemQty.textContent = `${item.qty} `;
                itemDiv.appendChild(itemQty);
                var itemSubtotal = document.createElement('span');
                itemSubtotal.textContent = `Rp` + numberWithCommas(transaction.total_price);
                itemDiv.appendChild(itemSubtotal);
                transactionDetailDiv.appendChild(itemDiv);
            });
            detailTransactionContainer.appendChild(transactionDetailDiv);
            document.getElementById('nama-customer').value = transaction.customer_name;
            document.getElementById('total-harga').value = numberWithCommas(transaction.total_price);
        }

        function resetOrder() {
            document.getElementById('detail-transaction').innerHTML = '';
            document.getElementById('nama-customer').value = '';
            document.getElementById('total-harga').value = 0;
            biayaBungkus = 0;
            document.getElementById('containerIdTransaksi').style.display = 'none';
            listCart = [];

            // ══ FIX 2: reset flag saat Reset diklik ══
            isUpdateTransaksi = false;

            document.getElementById('total-kembalian').innerHTML = 'Rp.0';
            renderBiayaBungkus()
        }

        function bayarOrder() {
            let payment_type = document.getElementById('metode_pembayaran').value;
            let totalPrice = document.getElementById('total-harga').value;
            let totalPay = document.getElementById('total-bayar').value;
            let totalPriceInt = totalPrice.replaceAll(",", "");
            let totalPayInt = totalPay.replaceAll(",", "");
            let customerName = document.getElementById('nama-customer').value;
            let nomeja = document.getElementById('nomeja').value;

            if ((totalPay == '' || parseInt(totalPayInt) < parseInt(totalPriceInt)) && pembayaran.value == 'bayar_langsung') {
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan',
                    text: "Nominal Bayar kurang",
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'CLOSE'
                });
            } else {
                let dataRequest = {};

                if (isUpdateTransaksi) {
                    // ══ MODE QR: proses transaksi existing dari customer ══
                    dataRequest = {
                        total_pay: parseInt(totalPayInt),
                        total_price: parseInt(totalPriceInt),
                        payment_type: payment_type,
                        id_transaksi: document.getElementById('id-transaksi').value
                    }
                } else {
                    // ══ MODE NORMAL: buat transaksi baru dari kasir ══
                    dataRequest = {
                        total_pay: parseInt(totalPayInt),
                        total_price: parseInt(totalPriceInt),
                        customer: customerName,
                        payment_type: payment_type,
                        cart: listCart,
                        nomeja: nomeja,
                        biaya_layanan: pengaturan.biaya_layanan,
                        pembayaran: document.getElementById('pembayaran').value,
                        biaya_bungkus: biayaBungkus,
                        kategoriDiskon: document.getElementById('tipe_diskon').value,
                        nominalDiskon: document.getElementById('nominal_diskon').value.replaceAll(',', ''),
                        total_harga_sebelum_diskon: totalHargaSebelumDiskon
                    };
                }

                Swal.fire({
                    title: 'Konfirmasi Pembayaran',
                    text: `Total Pembayaran: Rp${numberWithCommas(totalPriceInt)}`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Bayar!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'POST',
                            url: "{{ secure_url(route('transactions.pay')) }}",
                            data: dataRequest,
                            beforeSend: function() {
                                Swal.fire({
                                    title: 'Processing...',
                                    onBeforeOpen: () => { Swal.showLoading(); },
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
                                        if (document.getElementById('pembayaran').value !== 'bayar_nanti') {
                                            window.open("/admin/struk/" + data.data.id);
                                        }
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({ icon: 'error', title: 'Transaction Failed!', text: data.message, confirmButtonColor: '#d33', confirmButtonText: 'OK' });
                                }
                            },
                            error: function(error) {
                                Swal.fire({ icon: 'error', title: 'Transaction Failed!', text: error.responseJSON.message, confirmButtonColor: '#d33', confirmButtonText: 'OK' });
                            }
                        });
                    }
                });
            }
        }

        function hitungDiskon() {
            let tipeDiskon = document.getElementById('tipe_diskon').value;
            let nominalDiskon = document.getElementById('nominal_diskon').value;

            if (tipeDiskon === 'nominal') {
                nominalDiskon = nominalDiskon.replace(/[^0-9]/g, '');
                document.getElementById('nominal_diskon').value = numberWithCommas(nominalDiskon);
            } else if (tipeDiskon === 'persen') {
                nominalDiskon = nominalDiskon.replace(/[^0-9]/g, '');
                if (parseInt(nominalDiskon) > 100) nominalDiskon = '100';
                document.getElementById('nominal_diskon').value = nominalDiskon;
            }

            if (tipeDiskon === 'nominal') {
                nominalDiskon = nominalDiskon.replace(/[^0-9]/g, '');
                document.getElementById('nominal_diskon').value = numberWithCommas(nominalDiskon);
            }

            formatInputRupiah();
        }

        function formatInputRupiah() {
            var input = document.getElementById("total-bayar");
            var nilai = parseInt(input.value.replace(/[^0-9]/g, ''), 10);

            let tipeDiskon = document.getElementById('tipe_diskon').value;
            let nominalDiskon = document.getElementById('nominal_diskon').value;
            let nominalDiskonInt = parseInt(nominalDiskon.replaceAll(',', '')) || 0;
            let diskon = 0;

            if (tipeDiskon === 'nominal') {
                diskon = nominalDiskonInt;
            } else if (tipeDiskon === 'persen') {
                diskon = (totalHargaSebelumDiskon * nominalDiskonInt) / 100;
            }

            let hargaSetelahDiskon = totalHargaSebelumDiskon - diskon;
            let totalHargaHtml = document.getElementById('total-harga')
            totalHargaHtml.value = numberWithCommas(hargaSetelahDiskon);

            if (isNaN(nilai)) {
                input.value = 0;
            } else {
                input.value = numberWithCommas(nilai);
                let totalHargaInt = totalHargaHtml.value.replaceAll(',', '');
                let totalBayarInt = input.value.replaceAll(',', '');
                let totalKembalian = document.getElementById('total-kembalian');
                let totalKembalianInt = totalBayarInt - totalHargaInt;
                totalKembalian.innerHTML = 'Rp.' + numberWithCommas(totalKembalianInt);
            }
        }

        let transaction = {};
        let listCart = [];
        let isWithNoTable = false;
        let totalHarga = 0;

        const pengaturan = @json($pengaturan);

        const shortcutCatatan = {
            level1: document.getElementById('level1'),
            level2: document.getElementById('level2'),
            level3: document.getElementById('level3'),
            tidakPedas: document.getElementById('tidak-pedas'),
            pedas: document.getElementById('pedas'),
            denganGula: document.getElementById('dengan-gula'),
            tanpaGula: document.getElementById('tanpa-gula'),
            catatanTambahan: document.getElementById('itemNotes'),
            bungkus: document.getElementById('ya-bungkus')
        }

        const contentTabelCatatan = document.getElementById('content-tabel-catatan');
        const menuCatatanQty = document.getElementById('menuQuantity');

        const renderIsiCatatan = () => {
            contentTabelCatatan.innerHTML = '';
            const itemCart = listCart.find(item => item.id == selectedMenuCart.id)
            itemCart.catatan.forEach(catatan => {
                const tr = document.createElement('tr');
                tr.innerHTML = `<td>${catatan.keterangan}</td><td>${catatan.jumlah}</td>`
                contentTabelCatatan.appendChild(tr);
            })
            renderDetail(listCart);
        }

        const clearNote = () => {
            shortcutCatatan.level1.checked = false;
            shortcutCatatan.level2.checked = false;
            shortcutCatatan.level3.checked = false;
            shortcutCatatan.tidakPedas.checked = false;
            shortcutCatatan.pedas.checked = false;
            shortcutCatatan.denganGula.checked = false;
            shortcutCatatan.tanpaGula.checked = false;
            shortcutCatatan.bungkus.checked = false;
            shortcutCatatan.catatanTambahan.value = '';

            const itemCart = listCart.find(item => item.id == selectedMenuCart.id)
            itemCart.catatan.map(catatan => {
                if (catatan.isBungkus) {
                    if (['rice','indomie','noodle kolagen','noodle mala','noodle chili oil','snack'].includes(itemCart.kategori)) {
                        biayaBungkus -= catatan.jumlah * 1000
                    }
                }
            })
            itemCart.catatan = []
            renderIsiCatatan();
            renderBiayaBungkus();
        }

        const biayaBungkusElement = document.getElementById('biaya-bungkus')

        const renderBiayaBungkus = () => {
            divBiayaBungkus.style.display = 'flex'
            biayaBungkusElement.innerHTML = `Rp ${numberWithCommas(biayaBungkus)}`
            renderDetail(listCart);
        }

        const addNote = () => {
            let resultString = ''
            if (shortcutCatatan.level1.checked) { resultString += 'Level 1, '; }
            else if (shortcutCatatan.level2.checked) { resultString += 'Level 2, '; }
            else if (shortcutCatatan.level3.checked) { resultString += 'Level 3, '; }
            if (shortcutCatatan.tidakPedas.checked) { resultString += 'Tidak Pedas, '; }
            else if (shortcutCatatan.pedas.checked) { resultString += 'Pedas, '; }
            if (shortcutCatatan.denganGula.checked) { resultString += 'Dengan Gula, '; }
            else if (shortcutCatatan.tanpaGula.checked) { resultString += 'Tanpa Gula, '; }
            if (shortcutCatatan.bungkus.checked) { resultString += 'Bungkus, '; }
            resultString += shortcutCatatan.catatanTambahan.value

            if (resultString == '') return;

            const resStringWithoutComma = resultString.endsWith(', ') ? resultString.slice(0, -2) : resultString;
            const itemCart = listCart.find(item => item.id == selectedMenuCart.id)
            let isBungkus = false;
            if (shortcutCatatan.bungkus.checked) {
                isBungkus = true;
                if (['rice','indomie','noodle kolagen','noodle mala','noodle chili oil','snack'].includes(itemCart.kategori)) {
                    biayaBungkus += menuCatatanQty.value * 1000
                }
                renderBiayaBungkus()
            }

            itemCart.catatan.push({ keterangan: resStringWithoutComma, jumlah: menuCatatanQty.value, isBungkus: isBungkus })

            shortcutCatatan.level1.checked = false;
            shortcutCatatan.level2.checked = false;
            shortcutCatatan.level3.checked = false;
            shortcutCatatan.tidakPedas.checked = false;
            shortcutCatatan.pedas.checked = false;
            shortcutCatatan.denganGula.checked = false;
            shortcutCatatan.tanpaGula.checked = false;
            shortcutCatatan.bungkus.checked = false;
            shortcutCatatan.catatanTambahan.value = '';
            menuCatatanQty.value = 1;
            renderIsiCatatan();
        }

        const renderDetail = (list) => {
            let detailTransactionContainer = document.getElementById('detail-transaction');
            detailTransactionContainer.innerHTML = '';

            var transactionDetailDiv = document.createElement('div');
            transactionDetailDiv.classList.add('transaction-detail');

            var transactionTitle = document.createElement('h5');
            transactionTitle.textContent = 'Daftar Pesanan';
            transactionTitle.classList.add('mt-4');
            transactionDetailDiv.appendChild(transactionTitle);

            list.forEach(item => {
                var itemDiv = document.createElement('div');
                itemDiv.classList.add('transaction-item', 'd-flex', 'align-items-center', 'justify-content-start', 'mt-2', 'w-full', 'gap-4');
                transactionDetailDiv.appendChild(itemDiv);

                var menuImage = document.createElement('img');
                menuImage.src = `/uploads/images/menus/${item.picture}`;
                menuImage.alt = item.name;
                menuImage.classList.add('menu-image', 'rounded');
                menuImage.style.height = '60px';
                menuImage.style.width = '60px';
                menuImage.style.objectFit = 'cover';
                itemDiv.appendChild(menuImage);

                var infoDiv = document.createElement('div');
                infoDiv.classList.add('d-flex', 'flex-column', 'flex-grow-1');
                itemDiv.appendChild(infoDiv);

                var itemName = document.createElement('span');
                itemName.textContent = item.name;
                itemName.classList.add('text-truncate');
                itemName.style.maxWidth = '200px';
                infoDiv.appendChild(itemName);

                var itemQty = document.createElement('span');
                itemQty.textContent = `Qty: ${item.qty}`;
                infoDiv.appendChild(itemQty);

                var itemSubtotal = document.createElement('span');
                itemSubtotal.textContent = `Rp` + numberWithCommas(item.sub_total);
                infoDiv.appendChild(itemSubtotal);

                if (item.catatan && item.catatan.length > 0) {
                    var notesContainer = document.createElement('div');
                    notesContainer.classList.add('mt-1');
                    item.catatan.forEach(note => {
                        var noteSpan = document.createElement('span');
                        noteSpan.classList.add('badge', 'bg-label-primary', 'me-1', 'mb-1');
                        noteSpan.textContent = `${note.keterangan} (${note.jumlah}x)`;
                        notesContainer.appendChild(noteSpan);
                    });
                    infoDiv.appendChild(notesContainer);
                }

                var buttonDiv = document.createElement('div');
                buttonDiv.classList.add('d-flex', 'align-items-center', 'gap-1');
                itemDiv.appendChild(buttonDiv);

                var editButton = document.createElement('button');
                editButton.innerHTML = '<i class="bx bx-edit"></i>';
                editButton.classList.add('btn', 'btn-sm', 'btn-outline-primary');
                editButton.addEventListener('click', () => {
                    selectedMenuCart = item
                    renderIsiCatatan();
                    $('#notesModal').modal('show');
                });
                buttonDiv.appendChild(editButton);

                var minusButton = document.createElement('button');
                minusButton.textContent = '-';
                minusButton.classList.add('btn', 'btn-sm', 'btn-outline-primary');
                minusButton.addEventListener('click', () => {
                    listCart = listCart.map(menu => {
                        if (menu.id == item.id) {
                            menu.qty -= 1;
                            menu.sub_total = menu.price * menu.qty;
                        }
                        return menu;
                    }).filter(menu => menu.qty > 0);
                    renderDetail(listCart);
                });
                buttonDiv.appendChild(minusButton);

                var plusButton = document.createElement('button');
                plusButton.textContent = '+';
                plusButton.classList.add('btn', 'btn-sm', 'btn-outline-primary', 'ml-1');
                plusButton.addEventListener('click', () => {
                    const findCart = listCart.find(menu => menu.id == item.id);
                    if (findCart) {
                        if (findCart.qty + 1 > findCart.stock) {
                            Swal.fire({ icon: 'error', title: 'Stock Tidak Cukup', text: 'Jumlah melebihi stock yang tersedia', confirmButtonColor: '#d33', confirmButtonText: 'OK' });
                        } else {
                            findCart.qty += 1;
                            findCart.sub_total = findCart.price * findCart.qty;
                        }
                    }
                    renderDetail(listCart);
                });
                buttonDiv.appendChild(plusButton);
            });

            detailTransactionContainer.appendChild(transactionDetailDiv);

            let totalHargaInput = document.getElementById('total-harga');

            if (listCart.length === 0) {
                document.getElementById('total-kembalian').innerHTML = 'Rp.0';
                totalHargaInput.value = 0;
                return
            }

            totalHarga = list.reduce((acc, item) => acc + item.sub_total, 0);
            totalHarga += pengaturan.biaya_layanan + biayaBungkus;
            totalHargaSebelumDiskon = totalHarga;

            let tipeDiskon = document.getElementById('tipe_diskon').value;
            let nominalDiskon = document.getElementById('nominal_diskon').value;
            let nominalDiskonInt = parseInt(nominalDiskon.replaceAll(',', '')) || 0;

            if (document.getElementById('pembayaran').value !== 'bayar_nanti') {
                if (tipeDiskon === 'nominal') {
                    totalHarga -= nominalDiskonInt;
                } else if (tipeDiskon === 'persen') {
                    totalHarga -= (totalHarga * nominalDiskonInt) / 100;
                }
            }

            totalHargaInput.value = numberWithCommas(totalHarga);

            let totalBayar = document.getElementById('total-bayar').value;
            let totalBayarInt = parseInt(totalBayar.replaceAll(',', '')) || 0;
            let kembalian = totalBayarInt - totalHarga;
            document.getElementById('total-kembalian').innerHTML = 'Rp.' + numberWithCommas(kembalian);
        }

        const clickItem = (item) => {
            if (isUpdateTransaksi) {
                document.getElementById('nama-customer').value = '';
                document.getElementById('containerIdTransaksi').style.display = 'none';
            }

            isUpdateTransaksi = false;

            const selectItem = menus.find(menu => menu.id == item);
            const findCart = listCart.find(menu => menu.id == selectItem.id);

            if (findCart) {
                if (findCart.qty + 1 > findCart.stock) {
                    Swal.fire({ icon: 'error', title: 'Stock Tidak Cukup', text: 'Jumlah melebihi stock yang tersedia', confirmButtonColor: '#d33', confirmButtonText: 'OK' });
                } else {
                    findCart.qty += 1;
                    findCart.sub_total = findCart.price * findCart.qty;
                }
            } else {
                if (selectItem.stock <= 0) {
                    Swal.fire({ icon: 'error', title: 'Stock Tidak Cukup', text: 'Jumlah melebihi stock yang tersedia', confirmButtonColor: '#d33', confirmButtonText: 'OK' });
                } else {
                    listCart.push({
                        id: selectItem.id,
                        name: selectItem.name,
                        picture: selectItem.picture,
                        price: selectItem.harga_jual,
                        stock: selectItem.stock,
                        qty: 1,
                        sub_total: selectItem.harga_jual,
                        type: selectItem.type,
                        kategori: selectItem.category,
                        catatan: []
                    });
                }
            }

            renderDetail(listCart);
        }

        function displayOrderBeforeConvertToJson(transaction) {
            isUpdateTransaksi = true;
            let transactionJson = JSON.parse(transaction);
            transaction = transactionJson;
            displayOrder(transaction);
        }

        // ═══════════════════════════════════════════════════════════════
        //  FITUR SCAN QR PESANAN CUSTOMER
        // ═══════════════════════════════════════════════════════════════

        let html5QrCode = null;

        function tutupModalScan() {
            stopScan();
            $('#scanModal').modal('hide');
        }

        function openScanModal() {
            document.getElementById('scan-status').innerHTML =
                '<i class="bx bx-camera"></i> Arahkan kamera ke QR Code pesanan customer...';
            document.getElementById('manualTrxId').value = '';

            $('#scanModal').modal('show');

            $('#scanModal').off('shown.bs.modal').one('shown.bs.modal', function () {
                html5QrCode = new Html5Qrcode("qr-reader");
                html5QrCode.start(
                    { facingMode: "environment" },
                    { fps: 10, qrbox: { width: 250, height: 250 } },
                    (decodedText) => {
                        stopScan();
                        $('#scanModal').modal('hide');
                        prosesHasilScan(decodedText);
                    },
                    (errorMessage) => {}
                ).catch(err => {
                    document.getElementById('scan-status').innerHTML =
                        '<span class="text-danger"><i class="bx bx-error"></i> Kamera tidak dapat diakses. Gunakan input manual di bawah.</span>';
                });
            });
        }

        function stopScan() {
            if (html5QrCode) {
                try {
                    html5QrCode.stop().catch(() => {});
                    html5QrCode.clear();
                } catch(e) {}
                html5QrCode = null;
            }
        }

        $('#scanModal').on('hide.bs.modal', function () { stopScan(); });

        function cariManual() {
            const id = document.getElementById('manualTrxId').value.trim();
            if (!id) { alert('Masukkan ID Transaksi terlebih dahulu.'); return; }
            stopScan();
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
            $('#scanModal').modal('hide');
            $('#scanModal').css('display', 'none');
            setTimeout(function() { fetchTransaksiKasir(id); }, 100);
        }

        /**
         * Proses hasil scan QR — ekstrak transaction ID dari URL
         * Contoh URL: http://192.168.54.162:8000/order/detail/TRK2026031320181747
         */
        function prosesHasilScan(decodedText) {
            let transactionId = decodedText.trim();
            console.log('[SCAN] Raw decoded:', transactionId);

            if (transactionId.includes('/order/detail/')) {
                const parts = transactionId.split('/order/detail/');
                transactionId = parts[parts.length - 1].split('?')[0].trim();
            }

            console.log('[SCAN] Transaction ID:', transactionId);

            if (!transactionId) {
                Swal.fire({ icon: 'error', title: 'QR Tidak Valid', text: 'QR Code tidak dikenali.' });
                return;
            }

            // ══ FIX: gunakan setTimeout agar tidak race condition dengan event modal ══
            setTimeout(function() { fetchTransaksiKasir(transactionId); }, 350);
        }

        /**
         * Fetch detail transaksi dari backend, lalu load ke kasir
         */
        function fetchTransaksiKasir(transactionId) {
            console.log('[SCAN] Fetching:', transactionId);
            document.getElementById('scan-status').innerHTML =
                '<i class="bx bx-loader-alt bx-spin"></i> Memuat pesanan ' + transactionId + '...';

            $.ajax({
                type: 'GET',
                url: '/admin/kasir/transaksi/' + transactionId,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                success: function(data) {
                    console.log('[SCAN] Response:', data);
                    if (data.success) {
                        loadPesananKeKasir(data.data);
                    } else {
                        Swal.fire({ icon: 'error', title: 'Tidak Ditemukan', text: data.message || 'Transaksi tidak ada atau sudah selesai.', confirmButtonText: 'OK' });
                    }
                },
                error: function(xhr) {
                    console.error('[SCAN] Error:', xhr.status, xhr.responseText);
                    let msg = 'Gagal memuat data.';
                    try { let resp = JSON.parse(xhr.responseText); msg = resp.message || msg; } catch(e) {}
                    Swal.fire({ icon: 'error', title: 'Error ' + xhr.status, text: msg });
                }
            });
        }

        /**
         * Load data transaksi ke form kasir (cart + info customer)
         */
        function loadPesananKeKasir(transaksi) {
            // ══ Paksa tutup modal scan kalau masih terbuka ══
            stopScan();
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
            $('#scanModal').modal('hide');
            $('#scanModal').css('display', 'none');

            listCart = [];
            biayaBungkus = 0;

            // ══ FIX 1: tandai mode QR agar tombol Bayar kirim id_transaksi, bukan buat baru ══
            isUpdateTransaksi = true;

            document.getElementById('nama-customer').value = transaksi.customer_name || '';
            document.getElementById('nomeja').value = transaksi.nomeja || '';
            document.getElementById('containerIdTransaksi').style.display = 'block';
            document.getElementById('id-transaksi').value = transaksi.id;

            transaksi.detail_transaction.forEach(detail => {
                if (!detail.menu) return;
                const menu = detail.menu;
                const existing = listCart.find(c => c.id == menu.id);
                if (existing) {
                    existing.qty += parseInt(detail.qty);
                    existing.sub_total = existing.price * existing.qty;
                } else {
                    listCart.push({
                        id: menu.id,
                        name: menu.name,
                        picture: menu.picture,
                        price: parseFloat(menu.harga_jual),
                        stock: parseInt(menu.stock) + parseInt(detail.qty),
                        qty: parseInt(detail.qty),
                        sub_total: parseFloat(menu.harga_jual) * parseInt(detail.qty),
                        type: menu.type ?? '',
                        kategori: menu.category ?? '',
                        catatan: detail.catatan ? [{ keterangan: detail.catatan, jumlah: detail.qty }] : []
                    });
                }
            });

            renderDetail(listCart);

            Swal.fire({
                icon: 'success',
                title: 'Pesanan Dimuat!',
                html: `<b>${transaksi.customer_name}</b><br>${listCart.length} item pesanan berhasil dimuat ke kasir.`,
                timer: 2000,
                showConfirmButton: false
            });
        }
    </script>
@endsection
@endsection