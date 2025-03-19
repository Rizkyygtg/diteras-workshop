@extends('layouts.app')
@section('title')
    Dashboard
@endsection


@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Dashboard</span>
@endsection

@section('content')
    <div class="content-wrapper">
        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-lg-12 mb-4 order-0">
                    <div class="card">
                        <div class="d-flex align-items-end row">
                            <div class="col-sm-7">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">Pendapatan Hari ini 🎉</h5>
                                    <p class="mb-4">
                                        Kamu memiliki pendapatan <span
                                            class="fw-bold">Rp.{{ number_format($total_price_today) }}</span>
                                        untuk melihat detail pendapatan silahkan klik tombol dibawah
                                    </p>
                                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-primary">Lihat
                                        Pendapatan</a>
                                </div>
                            </div>
                            <div class="col-sm-5 text-center text-sm-left">
                                <div class="card-body pb-0 px-0 px-md-4">
                                    <img src="../assets/img/illustrations/man-with-laptop-light.png" height="140"
                                        alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                        data-app-light-img="illustrations/man-with-laptop-light.png" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-12 ">
                    {{-- <div class="col-lg-12 col-md-12 col-12 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="../assets/img/icons/unicons/chart-success.png" alt="chart success"
                                            class="rounded" />
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                            <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                            <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                        </div>
                                    </div>
                                </div>
                                <span class="fw-semibold d-block mb-1">Total Keseluruhan</span>
                                <h3 class="card-title mb-2">Rp.{{ number_format($totalPrice) }}</h3>
                            </div>
                        </div>
                    </div> --}}
                    <div class="row col-12">
                        <div class="col-6 col-lg-4 mb-4">
                            <div class="card">
                                <div class="card-body" style="height: 190px;">
                                    <div class="card-title d-flex align-items-start justify-content-between">
                                        <div class="avatar flex-shrink-0">
                                            <img src="../assets/img/icons/unicons/paypal.png" alt="Credit Card"
                                                class="rounded" />
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn p-0" type="button" id="cardOpt4" data-bs-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt4">
                                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="d-block mb-1">Cash Hari ini</span>
                                    <h3 class="card-title text-nowrap mb-2">Rp{{ number_format($totalCash) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-4 mb-4">
                            <div class="card">
                                <div class="card-body" style="height: 190px;">
                                    <div class="card-title d-flex align-items-start justify-content-between">
                                        <div class="avatar flex-shrink-0">
                                            <img src="../assets/img/icons/unicons/cc-primary.png" alt="Credit Card"
                                                class="rounded" />
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="cardOpt1">
                                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="fw-semibold d-block mb-1">Qris Hari Ini</span>
                                    <h3 class="card-title mb-2">Rp.{{ number_format($totalQris) }}</h3>
                                </div>
                            </div>
                        </div>


                        @if (auth()->user()->email == 'tefa@gmail.com')
                            <div class="col-6 col-lg-4 mb-4">
                                <div class="card">
                                    <div class="card-body" style="height: 190px;">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <img src="../assets/img/icons/unicons/chart.png" alt="Keuntungan"
                                                    class="rounded" />
                                            </div>
                                            <div class="dropdown">
                                                <button class="btn p-0" type="button" id="cardOpt4"
                                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt4">
                                                    <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                                    <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Keuntungan Tefa</span>
                                        <p>Cash hari ini</p>
                                        <h3 class="card-title text-nowrap mb-2">
                                            Rp{{ number_format($keuntungan_tefa_today_cash) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-4 mb-4">
                                <div class="card">
                                    <div class="card-body" style="height: 190px;">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <img src="../assets/img/icons/unicons/cc-warning.png" alt="Credit Card"
                                                    class="rounded" />
                                            </div>
                                            <div class="dropdown">
                                                <button class="btn p-0" type="button" id="cardOpt1"
                                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="cardOpt1">
                                                    <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                                    <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Keuntungan Teras</span>
                                        <p>Cash hari ini</p>
                                        <h3 class="card-title mb-2">Rp.{{ number_format($keuntungan_teras_today_cash) }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-4 mb-4">
                                <div class="card">
                                    <div class="card-body" style="height: 190px;">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <img src="../assets/img/icons/unicons/chart.png" alt="Keuntungan"
                                                    class="rounded" />
                                            </div>
                                            <div class="dropdown">
                                                <button class="btn p-0" type="button" id="cardOpt4"
                                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt4">
                                                    <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                                    <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Keuntungan Tefa</span>
                                        <p>QRIS hari ini</p>
                                        <h3 class="card-title text-nowrap mb-2">
                                            Rp{{ number_format($keuntungan_tefa_today_qris) }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-4 mb-4">
                                <div class="card">
                                    <div class="card-body" style="height: 190px;">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <img src="../assets/img/icons/unicons/cc-warning.png" alt="Credit Card"
                                                    class="rounded" />
                                            </div>
                                            <div class="dropdown">
                                                <button class="btn p-0" type="button" id="cardOpt1"
                                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="cardOpt1">
                                                    <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                                    <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Keuntungan Teras</span>
                                        <p>QRIS hari ini</p>
                                        <h3 class="card-title mb-2">Rp.{{ number_format($keuntungan_teras_today_qris) }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="col-6 col-lg-4 mb-4">
                            <div class="card">
                                <div class="card-body" style="height: 190px;">
                                    <div class="card-title d-flex align-items-start justify-content-between">
                                        <div class="avatar flex-shrink-0">
                                            <img src="../assets/img/icons/unicons/wallet-info.png" alt="Credit Card"
                                                class="rounded" />
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn p-0" type="button" id="cardOpt1"
                                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="cardOpt1">
                                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="fw-semibold d-block mb-1">Peminjaman Hari Ini</span>
                                    <h3 class="card-title mb-2">Rp.{{ number_format($total_peminjaman) }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-lg-12 col-md-12 order-1">
                    <div class="row">
                        

                        
                        <div class="col-lg-6 col-md-12 col-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title d-flex align-items-start justify-content-between">
                                        <div class="avatar flex-shrink-0">
                                            <img src="../assets/img/icons/unicons/wallet-info.png" alt="Credit Card"
                                                class="rounded" />
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn p-0" type="button" id="cardOpt6" data-bs-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                    <span>Pengeluaran Hari ini</span>
                                    <h3 class="mb-0">Rp.{{ number_format($totalSpend) }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <!-- Total Revenue -->
                <div class="col-12 order-2 order-md-3 order-lg-2 mb-4">
                    <div class="card">
                        <div class="row row-bordered g-0">
                            <div class="col-md-12">
                                <h5 class="card-header m-0 me-2 pb-3">Total Pendapatan Perbulan</h5>
                                <canvas id="myChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 order-2 order-md-3 order-lg-2 mb-4">
                    <div class="card">
                        <div class="row row-bordered g-0">
                            <div class="col-md-12">
                                <h5 class="card-header m-0 me-2 pb-3">Total Biaya Layanan Perbulan</h5>
                                <canvas id="chartKeuntungan"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 order-2 order-md-3 order-lg-2 mb-4">
                    <div class="card">
                        <div class="row row-bordered g-0">
                            <div class="col-md-12">
                                <h5 class="card-header m-0 me-2 pb-3">Peminjaman Ruangan</h5>
                                <div class="p-4">
                                    <div id="calendar"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--/ Total Revenue -->



            </div>

            <div class="row">

                <!-- Order Statistics -->

                <!--/ Order Statistics -->

                <!-- Expense Overview -->

                <!--/ Expense Overview -->

                <!-- Transactions -->
                <!--/ Transactions -->
            </div>
        </div>
        <!-- / Content -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>

        @php
            $data = json_decode($chartDataJson);
            $result = json_encode($data->datasets[0]->data);

            // dd($result); ,

        @endphp
        <script>
            const listEvent = @json($calender);

            document.addEventListener('DOMContentLoaded', function() {
                var calendarEl = document.getElementById('calendar');

                var calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    slotMinTime: '07:00:00',
                    slotMaxTime: '18:00:00',
                    eventTimeFormat: {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    },
                    eventDisplay: 'block',
                    displayEventTime: true,
                    eventColor: '#378006',
                    eventDidMount: function(info) {
                        // Add tooltip showing event title and time
                        const startTime = info.event.start.toLocaleTimeString('en-US', {
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: false
                        });
                        const endTime = info.event.end.toLocaleTimeString('en-US', {
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: false
                        });
                        $(info.el).tooltip({
                            title: `${info.event.title}\nTime: ${startTime} - ${endTime}`,
                            placement: 'top',
                            trigger: 'hover',
                            container: 'body'
                        });
                    },
                    events: listEvent.map(item => {
                        return {
                            title: `${item["nama Ruangan"]} (${item['Tipe ruangan']})`,
                            start: item.start_time,
                            end: item.end_time,
                            backgroundColor: '#0d6efd',
                            borderColor: '#0d6efd'
                        }
                    })
                });

                calendar.render();
            });
            // Data contoh untuk grafik
            var keuntunganTefaMontly = @json($keuntungan_tefa_monthly);
            var keuntunganTerasMontly = @json($keuntungan_teras_monthly);

            const keuntunganPerBulan = @json($keuntungan_per_bulan);
            


            var dataKeuntungan = {
                labels: keuntunganPerBulan.map(item => item.bulan),
                datasets: [{
                    label: 'JTI Nova',
                    data: keuntunganPerBulan.map(item => item.keuntungan_tefa),
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }, {
                    label: 'Teras',
                    data: keuntunganPerBulan.map(item => item.keuntungan_teras),
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            };

            var ctx = document.getElementById('chartKeuntungan').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'bar', // Jenis grafik (bar, line, pie, dll.)
                data: dataKeuntungan,
                options: options
            });

            var inputString = "{{ $result }}";
            var cleanString = inputString.replace(/\[|\]/g, '');

            // Memecah string menjadi array berdasarkan koma ","
            var dataArray = cleanString.split(',');

            // Mengonversi setiap elemen array menjadi integer
            var intArray = dataArray.map(function(item) {
                return parseInt(item, 10);
            });

            var data = {
                labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October',
                    'November', 'December'
                ],
                datasets: [{
                    label: 'Total Pendapatan',
                    data: intArray,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            };

            // Konfigurasi opsi grafik
            var options = {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            };

            // Inisialisasi grafik
            var ctx = document.getElementById('myChart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'bar', // Jenis grafik (bar, line, pie, dll.)
                data: data,
                options: options
            });
        </script>
    @endsection
