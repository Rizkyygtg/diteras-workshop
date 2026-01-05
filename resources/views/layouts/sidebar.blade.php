<style>
    a {
        text-decoration: none
    }
</style>
<aside style="z-index: 12;" id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a style="width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; justify-items: center"
            href="#" class="app-brand-link d-flex align-items-center justify-content">
            <span style="" class="app-brand-logo demo w-full">
                <img src="{{ asset('assets/img/logoo.png') }}" height="70px" alt="">

            </span>
            {{-- <span class="app-brand-text demo menu-text fw-bolder ms-2">D-Teras</span> --}}
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>
    <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Menu Cepat</span>
    </li>
    <ul class="menu-inner py-1">
        <!-- Dashboard -->

        <li class="menu-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <li class="menu-item {{ Request::is('admin/kasir') ? 'active' : '' }}">
            <a href="{{ route('kasir') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cart"></i>
                <div data-i18n="kasir">Kasir</div>
            </a>
        </li>

        <li class="menu-item {{ Request::is('admin/konfirmasi-pesanan') ? 'active' : '' }}">
            <a href="{{ route('konfirmasi-pesanan') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-transfer"></i>
                <div data-i18n="konfirmasi-pesanan">Konfirmasi Pesanan</div>
                <span id="badgeKonfirmasiPesanan"
                    class="badge bg-danger rounded-pill ms-auto">{{ $count_konfirmasi_pesanan == 0 ? '' : $count_konfirmasi_pesanan }}</span>
            </a>
        </li>

        <li class="menu-item {{ Request::is('admin/dapur') || Request::is('admin/peminjaman/dapur') ? 'active' : '' }}">
            <a href="{{ route('dapur') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-restaurant"></i>
                <div data-i18n="dapur">Open Bill</div>

                <span id="badgeDapur"
                    class="badge bg-danger rounded-pill ms-auto">{{ $count_dapur == 0 ? '' : $count_dapur }}</span>
            </a>
        </li>

        <li class="menu-item {{ Request::is('admin/peminjaman') ? 'active' : '' }}">
            <a href="{{ route('peminjaman.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-calendar-event"></i>
                <div data-i18n="penyewaan">Peminjaman Ruangan</div>
            </a>
        </li>

        @if (auth()->user()->role == 'cashier')
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Keuangan</span>
            </li>
            <li class="menu-item {{ Request::is('admin/transactions') ? 'active' : '' }}">
                <a href="{{ route('transactions.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-dollar-circle"></i>
                    <div data-i18n="Basic">Transaksi</div>
                </a>
            </li>
        @endif


        @if (auth()->user()->role == 'admin')
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Management</span>
            </li>
            <li class="menu-item {{ Request::is('admin/gedung') ? 'active' : '' }}">
                <a href="{{ url('/admin/gedung') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-building"></i>
                    <div data-i18n="Basic">Gedung</div>
                </a>
            </li>
            <li class="menu-item {{ Request::is('admin/menus') ? 'active' : '' }}">
                <a href="{{ url('/admin/menus') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-food-menu"></i>
                    <div data-i18n="Basic">Menu</div>
                </a>
            </li>
            {{-- <li class="menu-item {{ Request::is('admin/tables') ? 'active' : '' }}">
                <a href="{{ route('tables.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-table"></i>
                    <div data-i18n="Basic">No Meja</div>
                </a>
            </li> --}}
            <li class="menu-item {{ Request::is('admin/users') ? 'active' : '' }}">
                <a href="{{ route('users.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user-circle"></i>
                    <div data-i18n="Basic">User</div>
                </a>
            </li>
            {{-- <li class="menu-item">
                <a href="{{ route('raws.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bxl-product-hunt"></i>
                    <div data-i18n="Basic">Bahan Baku</div>
                </a>
            </li> --}}


            {{-- <li class="menu-item {{ Request::is('admin/spendings') ? 'active' : '' }}">
                <a href="{{ route('spendings.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-export"></i>
                    <div data-i18n="Basic">Pengeluaran</div>
                </a>
            </li> --}}

            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Keuangan</span>
            </li>
            <li class="menu-item {{ Request::is('admin/transactions') ? 'active' : '' }}">
                <a href="{{ route('transactions.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-dollar-circle"></i>
                    <div data-i18n="Basic">Transaksi</div>
                </a>
            </li>

            {{-- nota --}}
            <li class="menu-item {{ Request::is('admin/nota') ? 'active' : '' }}">
                <a href="{{ route('nota.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-file"></i>
                    <div data-i18n="Basic">Nota</div>
                </a>
            </li>

            <li class="menu-item {{ Request::is('admin/reports') ? 'active' : '' }}">
                <a href="{{ route('reports.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-dots-vertical"></i>
                    <div data-i18n="Basic">Laporan</div>
                </a>
            </li>

            <li class="menu-item {{ Request::is('admin/grafik') ? 'active' : '' }}">
                <a href="{{ route('grafik.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-line-chart"></i>
                    <div data-i18n="Basic">Grafik</div>
                </a>
            </li>

            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Pengaturan</span>
            </li>
            <li class="menu-item {{ Request::is('admin/setting') ? 'active' : '' }}">
                <a href="{{ route('setting') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-cog"></i>
                    <div data-i18n="Basic">Pengaturan</div>
                </a>
            </li>
        @endif


        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Authentikasi</span>
        </li>
        <li class="menu-item {{ Request::is('admin/spendings') ? 'active' : '' }}">
            <a href="{{ route('logout') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-log-out"></i>
                <div data-i18n="Basic">Logout</div>
            </a>
        </li>
    </ul>
</aside>
