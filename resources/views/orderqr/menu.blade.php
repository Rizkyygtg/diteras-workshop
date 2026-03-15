<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Order Menu — Diteras</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- ✅ FIX: Ganti library QR ke qrcodejs (davidshimjs) — memang untuk browser --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>
        :root {
            --primary: #1A6FA8; --primary-dark: #134F7A; --primary-light: #EAF4FB;
            --primary-mid: #B3D9F0; --bg: #F4F8FC; --white: #FFFFFF;
            --border: #DCEAF4; --text: #0D2D4F; --muted: #6B8BA4;
            --danger: #EF4444; --warning: #F59E0B; --success: #22C55E;
            --radius: 14px; --shadow: 0 2px 12px rgba(0,0,0,.06);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100dvh; overflow-x: hidden; }

        /* ── HEADER ─────────────────────────────────────────────────── */
        header {
            background: var(--white); border-bottom: 1px solid var(--border);
            padding: 0 16px; height: 60px; display: flex; align-items: center;
            justify-content: space-between; position: sticky; top: 0; z-index: 100; box-shadow: var(--shadow);
        }
        .logo-wrap { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .logo-img  { height: 36px; border-radius: 8px; }
        .logo-text .brand { font-size: .95rem; font-weight: 800; color: var(--text); display: block; }
        .logo-text .sub   { font-size: .65rem; color: var(--muted); }
        .meja-badge {
            display: flex; align-items: center; gap: 5px;
            background: var(--primary-light); color: var(--primary);
            font-weight: 700; font-size: .78rem; padding: 5px 12px;
            border-radius: 999px; border: 1.5px solid var(--primary-mid);
        }
        .meja-badge i { font-size: .8rem; }

        /* ── HERO ───────────────────────────────────────────────────── */
        .hero { background: linear-gradient(135deg, #0D2D4F 0%, #1A6FA8 60%, #29B6D6 100%); padding: 22px 16px; }
        .hero h1 { font-size: 1.2rem; font-weight: 800; color: #fff; margin-bottom: 4px; }
        .hero p  { font-size: .78rem; color: rgba(255,255,255,.65); }

        /* ── SEARCH ─────────────────────────────────────────────────── */
        .search-wrap { padding: 14px 16px 0; }
        .search-inner { position: relative; }
        .search-inner i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--muted); }
        .search-inner input {
            width: 100%; padding: 11px 14px 11px 40px;
            border: 1.5px solid var(--border); border-radius: 999px;
            font-family: inherit; font-size: .875rem; color: var(--text);
            background: var(--white); outline: none; box-shadow: var(--shadow); transition: border-color .2s;
        }
        .search-inner input:focus { border-color: var(--primary); }

        /* ── TABS ───────────────────────────────────────────────────── */
        .tabs-wrap { padding: 12px 16px 0; display: flex; gap: 7px; overflow-x: auto; scrollbar-width: none; }
        .tabs-wrap::-webkit-scrollbar { display: none; }
        .tab-btn {
            white-space: nowrap; padding: 7px 16px; border-radius: 999px;
            border: 1.5px solid var(--border); background: var(--white);
            font-family: inherit; font-size: .78rem; font-weight: 600;
            color: var(--muted); cursor: pointer; transition: all .18s; flex-shrink: 0;
        }
        .tab-btn:hover  { border-color: var(--primary); color: var(--primary); }
        .tab-btn.active { background: var(--primary); border-color: var(--primary); color: var(--white); }

        /* ── LAYOUT ─────────────────────────────────────────────────── */
        .layout { padding: 14px 16px 120px; }
        @media (min-width: 1024px) {
            .layout { display: grid; grid-template-columns: 1fr 380px; gap: 20px; padding: 16px 24px 40px; }
        }

        /* ── MENU GRID ──────────────────────────────────────────────── */
        .menu-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
        @media (min-width: 640px)  { .menu-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (min-width: 1024px) { .menu-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); } }

        .menu-card {
            background: var(--white); border-radius: var(--radius);
            overflow: hidden; border: 1.5px solid var(--border); cursor: pointer;
            transition: border-color .18s, box-shadow .18s, transform .15s; position: relative;
        }
        .menu-card:active { transform: scale(.97); }
        .menu-card:hover  { border-color: var(--primary); box-shadow: 0 6px 24px rgba(26,111,168,.18); }
        .menu-card.out-of-stock { opacity: .5; cursor: not-allowed; }
        .menu-card.out-of-stock:hover { border-color: var(--border); box-shadow: none; transform: none; }
        .menu-card img { width: 100%; height: 120px; object-fit: cover; display: block; }
        .menu-card-body { padding: 10px 10px 11px; }
        .menu-card-body h3 { font-size: .82rem; font-weight: 700; margin-bottom: 4px; line-height: 1.3; }
        .stock-txt      { font-size: .68rem; color: var(--muted); margin-bottom: 5px; }
        .stock-txt.low  { color: var(--warning); font-weight: 600; }
        .stock-txt.sold { color: var(--danger);  font-weight: 600; }
        .price-txt { font-size: .85rem; font-weight: 800; color: var(--primary); }
        .add-badge {
            position: absolute; bottom: 10px; right: 10px;
            width: 26px; height: 26px; background: var(--primary); color: #fff;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 1rem; font-weight: 700; opacity: 0; transform: scale(.8);
            transition: opacity .15s, transform .15s; pointer-events: none;
        }
        .menu-card:hover .add-badge { opacity: 1; transform: scale(1); }
        .menu-empty { grid-column: 1/-1; text-align: center; padding: 50px 20px; color: var(--muted); }

        /* ── SKELETON ───────────────────────────────────────────────── */
        .skeleton-card { background: var(--white); border-radius: var(--radius); border: 1.5px solid var(--border); overflow: hidden; }
        .skeleton-img  { width: 100%; height: 120px; background: linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%); background-size: 200% 100%; animation: shimmer 1.2s infinite; }
        .skeleton-body { padding: 10px; }
        .skeleton-line { height: 10px; border-radius: 5px; background: linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%); background-size: 200% 100%; animation: shimmer 1.2s infinite; margin-bottom: 7px; }
        .skeleton-line.short { width: 60%; }
        @keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }

        /* ── PAGINATION ─────────────────────────────────────────────── */
        .pagination-wrap { grid-column: 1/-1; display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: 16px; flex-wrap: wrap; }
        .page-btn {
            min-width: 36px; height: 36px; padding: 0 10px;
            border: 1.5px solid var(--border); background: var(--white);
            border-radius: 8px; font-family: inherit; font-size: .8rem; font-weight: 600;
            color: var(--muted); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all .15s;
        }
        .page-btn:hover:not(:disabled) { border-color: var(--primary); color: var(--primary); }
        .page-btn.active { background: var(--primary); border-color: var(--primary); color: #fff; }
        .page-btn:disabled { opacity: .4; cursor: not-allowed; }
        .page-info { font-size: .75rem; color: var(--muted); padding: 0 8px; }

        /* ── CART PANEL (desktop) ───────────────────────────────────── */
        .cart-panel {
            background: var(--white); border-radius: var(--radius);
            border: 1.5px solid var(--border); padding: 20px;
            position: sticky; top: 76px; height: fit-content; display: none;
        }
        @media (min-width: 1024px) { .cart-panel { display: block; } }

        .cart-head { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; padding-bottom: 14px; border-bottom: 1px solid var(--border); }
        .cart-head h2 { font-size: .95rem; font-weight: 700; }
        .date-badge { margin-left: auto; background: var(--primary-light); color: var(--primary); font-size: .7rem; font-weight: 700; padding: 3px 10px; border-radius: 999px; }

        .form-row { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .form-row label { min-width: 90px; font-size: .78rem; font-weight: 600; color: var(--muted); }
        .form-row input {
            flex: 1; padding: 8px 12px; border: 1.5px solid var(--border);
            border-radius: 8px; font-family: inherit; font-size: .83rem;
            color: var(--text); outline: none; background: var(--white); transition: border-color .2s;
        }
        .form-row input:focus    { border-color: var(--primary); }
        .form-row input:disabled { background: #F9FAFB; color: var(--muted); cursor: not-allowed; }

        .meja-locked {
            flex: 1; padding: 8px 12px; border: 1.5px solid var(--primary-mid);
            border-radius: 8px; font-family: inherit; font-size: .83rem;
            font-weight: 700; color: var(--primary); background: var(--primary-light);
            display: flex; align-items: center; gap: 6px;
        }
        .lock-icon { display: none; }

        /* ── CART ITEMS ─────────────────────────────────────────────── */
        .cart-items { max-height: 260px; overflow-y: auto; margin: 12px 0; display: flex; flex-direction: column; gap: 8px; }
        .cart-empty-msg { text-align: center; padding: 24px 0; color: #CBD5E0; font-size: .83rem; }
        .cart-empty-msg i { font-size: 2rem; display: block; margin-bottom: 6px; }

        .cart-item { display: flex; align-items: center; gap: 8px; padding: 8px 10px; border-radius: 10px; background: var(--bg); border: 1px solid var(--border); }
        .cart-item img { width: 42px; height: 42px; border-radius: 8px; object-fit: cover; flex-shrink: 0; }
        .ci-info { flex: 1; min-width: 0; }
        .ci-name { font-size: .8rem; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .ci-sub  { font-size: .78rem; color: var(--primary); font-weight: 800; margin-top: 2px; }
        .ci-warn { font-size: .66rem; color: var(--warning); font-weight: 600; }
        .ci-actions { display: flex; align-items: center; gap: 4px; flex-shrink: 0; }

        .qty-ctrl { display: flex; align-items: center; border: 1.5px solid var(--border); border-radius: 8px; overflow: hidden; background: var(--white); }
        .qty-btn {
            width: 26px; height: 26px; border: none; background: transparent;
            font-size: .9rem; font-weight: 700; cursor: pointer; color: var(--text);
            display: flex; align-items: center; justify-content: center; transition: background .15s, color .15s;
        }
        .qty-btn:hover:not(:disabled)       { background: var(--primary); color: #fff; }
        .qty-btn.minus:hover:not(:disabled) { background: var(--danger);  color: #fff; }
        .qty-btn:disabled { color: #D1D5DB; cursor: not-allowed; }
        .qty-num { min-width: 26px; text-align: center; line-height: 26px; font-size: .8rem; font-weight: 700; border-left: 1px solid var(--border); border-right: 1px solid var(--border); }

        .btn-del {
            width: 26px; height: 26px; border-radius: 6px; border: 1.5px solid #FEE2E2;
            background: #FEF2F2; color: var(--danger); font-size: .75rem; cursor: pointer;
            display: flex; align-items: center; justify-content: center; transition: all .15s;
        }
        .btn-del:hover { background: var(--danger); color: #fff; border-color: var(--danger); }

        .divider { border: none; border-top: 1px dashed var(--border); margin: 12px 0; }
        .total-row { display: flex; justify-content: space-between; align-items: center; background: var(--primary-light); border-radius: 8px; padding: 10px 14px; margin-bottom: 14px; border: 1.5px solid var(--primary-mid); }
        .total-row .lbl { font-size: .8rem; font-weight: 600; color: var(--primary); }
        .total-row .amt { font-size: 1rem; font-weight: 800; color: var(--primary); }

        .btn-order {
            width: 100%; padding: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white); border: none; border-radius: 10px;
            font-family: inherit; font-size: .9rem; font-weight: 700;
            cursor: pointer; transition: all .18s; box-shadow: 0 4px 16px rgba(26,111,168,.35);
        }
        .btn-order:hover    { transform: translateY(-1px); }
        .btn-order:disabled { background: #D1D5DB; cursor: not-allowed; transform: none; box-shadow: none; }

        /* ── BOTTOM SHEET ───────────────────────────────────────────── */
        .sheet-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 200; backdrop-filter: blur(2px); }
        .sheet-overlay.show { display: block; }
        .bottom-sheet {
            position: fixed; bottom: 0; left: 0; right: 0;
            background: var(--white); border-radius: 22px 22px 0 0; z-index: 210;
            max-height: 92dvh; overflow-y: auto;
            transform: translateY(100%); transition: transform .35s cubic-bezier(.32,1.2,.5,1);
        }
        .bottom-sheet.show { transform: translateY(0); }
        .sheet-handle-wrap { display: flex; justify-content: center; padding: 14px 0 4px; position: sticky; top: 0; background: var(--white); z-index: 1; border-bottom: 1px solid var(--border); }
        .sheet-handle { width: 40px; height: 4px; background: var(--border); border-radius: 99px; }
        .sheet-header { display: flex; align-items: center; justify-content: space-between; padding: 12px 20px 10px; }
        .sheet-header h2 { font-size: 1rem; font-weight: 800; }
        .sheet-close { width: 30px; height: 30px; border-radius: 50%; background: var(--bg); border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--muted); }
        .sheet-body { padding: 0 20px 24px; }
        .sheet-form { background: var(--bg); border-radius: var(--radius); padding: 14px; margin-bottom: 14px; }
        .sheet-items { display: flex; flex-direction: column; gap: 8px; margin-bottom: 14px; }
        .sheet-total { background: linear-gradient(135deg, #0D2D4F, #1A6FA8); border-radius: var(--radius); padding: 14px 16px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .sheet-total .lbl { font-size: .75rem; color: rgba(255,255,255,.6); margin-bottom: 2px; }
        .sheet-total .amt { font-size: 1.2rem; font-weight: 800; color: #fff; }
        .sheet-total-icon { width: 42px; height: 42px; background: rgba(255,255,255,.12); border: 1.5px solid rgba(255,255,255,.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; color: rgba(255,255,255,.85); }

        /* ── FAB ────────────────────────────────────────────────────── */
        .cart-fab {
            position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
            background: linear-gradient(135deg, #0D2D4F, #1A6FA8); color: var(--white);
            border: none; border-radius: 999px; padding: 10px 18px 10px 10px;
            font-family: inherit; font-weight: 700; font-size: .85rem; cursor: pointer;
            box-shadow: 0 6px 28px rgba(13,45,79,.5); z-index: 190;
            display: flex; align-items: center; gap: 10px; min-width: 210px; justify-content: center;
        }
        .fab-icon { width: 36px; height: 36px; background: rgba(255,255,255,.15); border: 1.5px solid rgba(255,255,255,.25); border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .fab-info { display: flex; flex-direction: column; align-items: flex-start; line-height: 1.2; }
        .fab-total { font-size: .88rem; font-weight: 800; }
        .fab-sub   { font-size: .68rem; color: rgba(255,255,255,.65); }
        .fab-badge { background: #29B6D6; color: #fff; font-size: .7rem; font-weight: 800; min-width: 22px; height: 22px; border-radius: 11px; display: flex; align-items: center; justify-content: center; padding: 0 6px; }
        .fab-hidden { display: none !important; }
        @media (min-width: 1024px) { .cart-fab { display: none !important; } }

        /* ── SUCCESS SCREEN ─────────────────────────────────────────── */
        #success-screen {
            display: none; flex-direction: column; align-items: center; justify-content: center;
            min-height: 100dvh; text-align: center; padding: 32px 20px; background: var(--bg);
        }
        .s-icon { width: 68px; height: 68px; background: linear-gradient(135deg, #D1FAE5, #A7F3D0); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: var(--success); margin-bottom: 14px; }
        .success-pill { background: var(--primary-light); color: var(--primary); font-weight: 700; font-size: .75rem; padding: 4px 14px; border-radius: 999px; display: inline-block; margin-bottom: 10px; }
        #success-screen h2 { font-size: 1.35rem; font-weight: 800; margin-bottom: 6px; }
        #success-screen .hint { color: var(--muted); font-size: .82rem; margin-bottom: 24px; line-height: 1.5; }

        /* QR CARD */
        .qr-card {
            background: var(--white); border-radius: 20px; padding: 22px 24px;
            border: 1.5px solid var(--border); box-shadow: var(--shadow);
            display: flex; flex-direction: column; align-items: center; gap: 14px;
            width: 100%; max-width: 300px; margin-bottom: 20px;
        }
        /* ✅ qrcodejs menghasilkan <div><img/></div> — style-kan wrapper-nya */
        #qrContainer { line-height: 0; border-radius: 10px; overflow: hidden; }
        #qrContainer img { display: block !important; width: 200px !important; height: 200px !important; }

        .trx-box { background: var(--primary-light); border: 1.5px solid var(--primary-mid); border-radius: 10px; padding: 10px 16px; width: 100%; text-align: left; }
        .trx-box .lbl { font-size: .65rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 4px; }
        .trx-box .code { font-size: .88rem; font-weight: 800; color: var(--primary); word-break: break-all; }
        .scan-hint { font-size: .72rem; color: var(--muted); display: flex; align-items: center; gap: 5px; }
        .scan-hint i { color: var(--primary); }

        .btn-reset { padding: 13px 32px; background: var(--primary); color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; font-size: .9rem; font-family: inherit; box-shadow: 0 4px 16px rgba(26,111,168,.3); }
    </style>
</head>
<body>

{{-- ── KONTEN UTAMA ─────────────────────────────────────────────────── --}}
<div id="mainContent">

    <header>
        <a class="logo-wrap" href="#">
            <img class="logo-img" src="{{ asset('/assets/img/logoo.png') }}" alt="Logo" />
            <div class="logo-text">
                <span class="brand">Diteras</span>
                <span class="sub">Scan &amp; Order</span>
            </div>
        </a>
        <div class="meja-badge">
            <i class="bi bi-geo-alt-fill"></i>
            Meja <span id="mejaBadgeNum">-</span>
        </div>
    </header>

    <div class="hero">
        <h1>Pilih Menu Favoritmu</h1>
        <p>Pesan langsung dari meja Anda dengan mudah</p>
    </div>

    <div class="search-wrap">
        <div class="search-inner">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" placeholder="Cari menu..." />
        </div>
    </div>

    <div class="tabs-wrap" id="tabsWrap">
        <button class="tab-btn active" onclick="setTab('semua', this)">Semua</button>
        @foreach($categories as $kat)
            <button class="tab-btn" onclick="setTab('{{ strtolower($kat) }}', this)">{{ ucfirst($kat) }}</button>
        @endforeach
    </div>

    <div class="layout">
        <div>
            <div id="menuGrid" class="menu-grid"></div>
            <div class="pagination-wrap" id="paginationWrap"></div>
        </div>

        {{-- CART PANEL DESKTOP --}}
        <div class="cart-panel" id="cartPanel">
            <div class="cart-head">
                <h2>Pesanan</h2>
                <span class="date-badge">{{ \Carbon\Carbon::now()->format('d M Y') }}</span>
            </div>
            <div class="form-row">
                <label>Nama</label>
                <input type="text" id="customerNameDesk" placeholder="Nama Anda..." autocomplete="off" />
            </div>
            <div class="form-row">
                <label>No Meja</label>
                <div class="meja-locked">
                    <i class="bi bi-lock-fill lock-icon"></i>
                    Meja <span id="mejaLabelDesk">-</span>
                </div>
            </div>
            <div class="form-row">
                <label>Total</label>
                <input type="text" id="totalHargaDesk" value="Rp 0" disabled />
            </div>
            <div class="cart-items" id="cartItemsDesk">
                <div class="cart-empty-msg"><i class="bi bi-bag"></i>Keranjang kosong</div>
            </div>
            <hr class="divider" />
            <div class="total-row">
                <span class="lbl"><i class="bi bi-cart3"></i> Total Pembayaran</span>
                <span class="amt" id="totalPriceDesk">Rp 0</span>
            </div>
            <button class="btn-order" id="btnOrderDesk" onclick="submitOrder('desk')" disabled>Kirim Pesanan</button>
        </div>
    </div>

</div>{{-- end #mainContent --}}

{{-- ── SUCCESS SCREEN ───────────────────────────────────────────────── --}}
<div id="success-screen">
    <h2>Pesanan Berhasil!</h2>
    <p class="hint">Tunjukkan QR Code ini ke kasir<br>untuk proses pembayaran</p>

    <div class="qr-card">
        {{-- ✅ FIX: qrcodejs butuh <div> kosong sebagai container, bukan <canvas> --}}
        <div id="qrContainer"></div>
        <div class="trx-box">
            <div class="lbl">Kode Transaksi</div>
            <div class="code" id="trxCodeDisplay">-</div>
        </div>
        <div class="scan-hint"><i class="bi bi-qr-code-scan"></i> Scan untuk lihat detail pesanan</div>
    </div>

    <button class="btn-reset" onclick="resetAll()">Pesan Lagi</button>
</div>

{{-- ── FAB ───────────────────────────────────────────────────────────── --}}
<button class="cart-fab fab-hidden" id="cartFab" onclick="openSheet()">
    <span class="fab-icon"><i class="bi bi-cart3"></i></span>
    <span class="fab-info">
        <span class="fab-total" id="fabLabel">Rp 0</span>
        <span class="fab-sub">Lihat Pesanan</span>
    </span>
    <span class="fab-badge" id="fabBadge">0</span>
</button>

{{-- ── BOTTOM SHEET (mobile) ───────────────────────────────────────── --}}
<div class="sheet-overlay" id="sheetOverlay" onclick="closeSheet()"></div>
<div class="bottom-sheet" id="bottomSheet">
    <div class="sheet-handle-wrap"><div class="sheet-handle"></div></div>
    <div class="sheet-header">
        <h2>Pesanan Anda</h2>
        <button class="sheet-close" onclick="closeSheet()"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="sheet-body">
        <div class="sheet-form">
            <div class="form-row">
                <label>Nama</label>
                <input type="text" id="customerNameMob" placeholder="Nama Anda..." autocomplete="off" />
            </div>
            <div class="form-row" style="margin-bottom:0">
                <label>No Meja</label>
                <div class="meja-locked">
                    <i class="bi bi-lock-fill lock-icon"></i>
                    Meja <span id="mejaLabelMob">-</span>
                </div>
            </div>
        </div>
        <div class="sheet-items" id="cartItemsMob">
            <div class="cart-empty-msg"><i class="bi bi-bag"></i>Keranjang kosong</div>
        </div>
        <div class="sheet-total">
            <div>
                <div class="lbl">Total Pembayaran</div>
                <div class="amt" id="totalPriceMob">Rp 0</div>
            </div>
            <div class="sheet-total-icon"><i class="bi bi-cart3"></i></div>
        </div>
        <button class="btn-order" id="btnOrderMob" onclick="submitOrder('mob')" disabled>Kirim Pesanan</button>
    </div>
</div>

<script>
    // ── NOMOR MEJA DARI URL ───────────────────────────────────────────
    var urlParams = new URLSearchParams(window.location.search);
    var NO_MEJA   = parseInt(urlParams.get('meja'));

    if (NO_MEJA && !isNaN(NO_MEJA)) {
        document.getElementById('mejaBadgeNum').textContent  = NO_MEJA;
        document.getElementById('mejaLabelDesk').textContent = NO_MEJA;
        document.getElementById('mejaLabelMob').textContent  = NO_MEJA;
    }

    // ── VARIABEL GLOBAL ───────────────────────────────────────────────
    var cart        = [], activeTab = 'semua';
    var currentPage = 1,  lastPage  = 1,  searchTimer = null;
    var IMG_BASE    = "{{ asset('uploads/images/menus') }}";
    var IMG_PH      = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='140'%3E%3Crect fill='%23F3F4F6' width='300' height='140'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%239CA3AF' font-size='13'%3ETidak ada gambar%3C/text%3E%3C/svg%3E";
    var MENU_API    = "{{ route('order.menus') }}";
    var DETAIL_URL  = "{{ url('/order/detail') }}";

    function fmt(n) { return Math.round(n||0).toString().replace(/\B(?=(\d{3})+(?!\d))/g,'.'); }

    // ── FETCH MENU ────────────────────────────────────────────────────
    function fetchMenus(page) {
        page = page || 1;
        currentPage = page;
        var search = document.getElementById('searchInput').value.trim();
        var params = new URLSearchParams({ page: page, category: activeTab, search: search });
        showSkeleton();
        fetch(MENU_API + '?' + params.toString())
            .then(function(r) { return r.json(); })
            .then(function(data) {
                lastPage = data.last_page;
                renderMenu(data.data);
                renderPagination(data.current_page, data.last_page, data.total);
            })
            .catch(function() {
                document.getElementById('menuGrid').innerHTML = '<div class="menu-empty"><i class="bi bi-wifi-off" style="font-size:2rem;display:block;margin-bottom:10px"></i>Gagal memuat menu</div>';
                document.getElementById('paginationWrap').innerHTML = '';
            });
    }

    function showSkeleton() {
        var g = document.getElementById('menuGrid');
        g.innerHTML = '';
        for (var i = 0; i < 8; i++) {
            g.innerHTML += '<div class="skeleton-card"><div class="skeleton-img"></div><div class="skeleton-body"><div class="skeleton-line"></div><div class="skeleton-line short"></div></div></div>';
        }
        document.getElementById('paginationWrap').innerHTML = '';
    }

    // ── RENDER MENU ───────────────────────────────────────────────────
    function renderMenu(list) {
        var g = document.getElementById('menuGrid');
        g.innerHTML = '';
        if (!list.length) {
            g.innerHTML = '<div class="menu-empty"><i class="bi bi-search" style="font-size:2rem;display:block;margin-bottom:10px"></i>Menu tidak tersedia</div>';
            return;
        }
        list.forEach(function(item) {
            var sold = item.stock <= 0, low = !sold && item.stock <= 5;
            var stk  = sold ? '<div class="stock-txt sold"><i class="bi bi-x-circle"></i> Stok Habis</div>'
                     : low  ? '<div class="stock-txt low"><i class="bi bi-exclamation-triangle"></i> Sisa '+item.stock+'</div>'
                            : '<div class="stock-txt">Stok: '+item.stock+'</div>';
            var el = document.createElement('div');
            el.className = 'menu-card' + (sold ? ' out-of-stock' : '');
            el.innerHTML = '<img src="'+IMG_BASE+'/'+item.picture+'" onerror="this.src=\''+IMG_PH+'\'" alt="'+item.name+'" loading="lazy">'
                + '<div class="menu-card-body"><h3>'+item.name+'</h3>'+stk+'<div class="price-txt">Rp '+fmt(item.harga_jual)+'</div></div>'
                + (!sold ? '<div class="add-badge">+</div>' : '');
            if (!sold) el.onclick = (function(i) { return function() { addItem(i); }; })(item);
            g.appendChild(el);
        });
    }

    // ── PAGINATION ────────────────────────────────────────────────────
    function renderPagination(current, last, total) {
        var wrap = document.getElementById('paginationWrap');
        wrap.innerHTML = '';
        if (last <= 1) return;
        var info = document.createElement('span'); info.className = 'page-info'; info.textContent = total + ' menu'; wrap.appendChild(info);
        var prev = document.createElement('button'); prev.className = 'page-btn'; prev.innerHTML = '<i class="bi bi-chevron-left"></i>'; prev.disabled = current <= 1;
        prev.onclick = function() { fetchMenus(current - 1); window.scrollTo(0,0); }; wrap.appendChild(prev);
        buildPageRange(current, last).forEach(function(p) {
            if (p === '...') { var dots = document.createElement('span'); dots.className = 'page-info'; dots.textContent = '···'; wrap.appendChild(dots); }
            else { var btn = document.createElement('button'); btn.className = 'page-btn' + (p === current ? ' active' : ''); btn.textContent = p; btn.onclick = (function(pg) { return function() { fetchMenus(pg); window.scrollTo(0,0); }; })(p); wrap.appendChild(btn); }
        });
        var next = document.createElement('button'); next.className = 'page-btn'; next.innerHTML = '<i class="bi bi-chevron-right"></i>'; next.disabled = current >= last;
        next.onclick = function() { fetchMenus(current + 1); window.scrollTo(0,0); }; wrap.appendChild(next);
    }

    function buildPageRange(current, last) {
        if (last <= 7) { var r=[]; for(var i=1;i<=last;i++) r.push(i); return r; }
        var pages = [1];
        if (current > 3) pages.push('...');
        for (var p = Math.max(2,current-1); p <= Math.min(last-1,current+1); p++) pages.push(p);
        if (current < last-2) pages.push('...');
        pages.push(last);
        return pages;
    }

    // ── TAB & SEARCH ──────────────────────────────────────────────────
    function setTab(tab, btn) {
        activeTab = tab;
        document.querySelectorAll('.tab-btn').forEach(function(b) { b.classList.remove('active'); });
        btn.classList.add('active');
        document.getElementById('searchInput').value = '';
        fetchMenus(1);
    }

    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() { fetchMenus(1); }, 350);
    });

    // ── CART ──────────────────────────────────────────────────────────
    function addItem(item) {
        var found = null;
        cart.forEach(function(c) { if (c.id === item.id) found = c; });
        if (found) {
            if (found.qty >= item.stock) { Swal.fire({ icon:'warning', title:'Stok tidak cukup', text:'Maksimal '+item.stock+' item', confirmButtonColor:'#1A6FA8', timer:2000, showConfirmButton:false }); return; }
            found.qty++; found.sub = found.price * found.qty;
        } else {
            cart.push({ id:item.id, name:item.name, picture:item.picture, price:item.harga_jual, stock:item.stock, qty:1, sub:item.harga_jual });
        }
        renderCart();
    }

    function addQty(idx) {
        var c = cart[idx];
        if (c.qty >= c.stock) { Swal.fire({ icon:'warning', title:'Stok tidak cukup', text:'Stok tersedia: '+c.stock, confirmButtonColor:'#1A6FA8', timer:2000, showConfirmButton:false }); return; }
        c.qty++; c.sub = c.price * c.qty; renderCart();
    }

    function subQty(idx) { var c = cart[idx]; if (c.qty<=1) { delItem(idx); return; } c.qty--; c.sub = c.price*c.qty; renderCart(); }

    function delItem(idx) {
        Swal.fire({ icon:'question', title:'Hapus item?', text:'Hapus "'+cart[idx].name+'" dari keranjang?', showCancelButton:true, confirmButtonColor:'#EF4444', cancelButtonColor:'#9CA3AF', confirmButtonText:'Hapus', cancelButtonText:'Batal' })
        .then(function(r) { if (r.isConfirmed) { cart.splice(idx,1); renderCart(); } });
    }

    function buildCartItemEl(c, idx) {
        var atMax = c.qty >= c.stock;
        var el = document.createElement('div'); el.className = 'cart-item';
        var img = document.createElement('img'); img.src = IMG_BASE+'/'+c.picture; img.onerror=function(){this.src=IMG_PH;}; img.alt=c.name;
        var info = document.createElement('div'); info.className = 'ci-info';
        info.innerHTML = '<div class="ci-name" title="'+c.name+'">'+c.name+'</div>'
            +'<div class="ci-sub">Rp '+fmt(c.sub)+'</div>'
            +(atMax?'<div class="ci-warn"><i class="bi bi-exclamation-triangle"></i> Stok maks</div>':'');
        var actions = document.createElement('div'); actions.className='ci-actions';
        var qtyWrap = document.createElement('div'); qtyWrap.className='qty-ctrl';
        var btnMinus = document.createElement('button'); btnMinus.className='qty-btn minus'; btnMinus.innerHTML='−'; btnMinus.onclick=(function(i){return function(){subQty(i);};})(idx);
        var qtyNum = document.createElement('span'); qtyNum.className='qty-num'; qtyNum.textContent=c.qty;
        var btnPlus = document.createElement('button'); btnPlus.className='qty-btn'; btnPlus.innerHTML='+'; btnPlus.disabled=atMax; btnPlus.onclick=(function(i){return function(){addQty(i);};})(idx);
        var btnDel = document.createElement('button'); btnDel.className='btn-del'; btnDel.innerHTML='<i class="bi bi-trash3"></i>'; btnDel.onclick=(function(i){return function(){delItem(i);};})(idx);
        qtyWrap.appendChild(btnMinus); qtyWrap.appendChild(qtyNum); qtyWrap.appendChild(btnPlus);
        actions.appendChild(qtyWrap); actions.appendChild(btnDel);
        el.appendChild(img); el.appendChild(info); el.appendChild(actions);
        return el;
    }

    function renderCart() {
        var total=0, totalQty=0;
        cart.forEach(function(c){total+=c.sub; totalQty+=c.qty;});
        var fmtTotal='Rp '+fmt(total), hasCart=cart.length>0;

        ['Desk','Mob'].forEach(function(s) {
            var wrap = document.getElementById('cartItems'+s);
            wrap.innerHTML = '';
            if (hasCart) cart.forEach(function(c,i){wrap.appendChild(buildCartItemEl(c,i));});
            else wrap.innerHTML = '<div class="cart-empty-msg"><i class="bi bi-bag"></i>Keranjang kosong</div>';
        });

        document.getElementById('totalHargaDesk').value         = fmtTotal;
        document.getElementById('totalPriceDesk').textContent   = fmtTotal;
        document.getElementById('totalPriceMob').textContent    = fmtTotal;
        document.getElementById('btnOrderDesk').disabled        = !hasCart;
        document.getElementById('btnOrderMob').disabled         = !hasCart;

        var fab = document.getElementById('cartFab');
        if (hasCart) { fab.classList.remove('fab-hidden'); document.getElementById('fabBadge').textContent=totalQty; document.getElementById('fabLabel').textContent='Rp '+fmt(total); }
        else fab.classList.add('fab-hidden');
    }

    function openSheet()  { document.getElementById('sheetOverlay').classList.add('show'); document.getElementById('bottomSheet').classList.add('show'); document.body.style.overflow='hidden'; }
    function closeSheet() { document.getElementById('sheetOverlay').classList.remove('show'); document.getElementById('bottomSheet').classList.remove('show'); document.body.style.overflow=''; }

    // ── SUBMIT ORDER ──────────────────────────────────────────────────
    function submitOrder(src) {
        var name = document.getElementById(src==='mob'?'customerNameMob':'customerNameDesk').value.trim();
        if (!name)        { Swal.fire({ icon:'warning', title:'Nama belum diisi', confirmButtonColor:'#1A6FA8' }); return; }
        if (!cart.length) { Swal.fire({ icon:'warning', title:'Keranjang kosong', confirmButtonColor:'#1A6FA8' }); return; }

        var total = document.getElementById(src==='mob'?'totalPriceMob':'totalPriceDesk').textContent;
        Swal.fire({
            title:'Konfirmasi Pesanan',
            html:'<b>'+name+'</b> — Meja <b>'+NO_MEJA+'</b><br>Total: <b>'+total+'</b>',
            icon:'question', showCancelButton:true,
            confirmButtonColor:'#1A6FA8', cancelButtonColor:'#9CA3AF',
            confirmButtonText:'Kirim Pesanan', cancelButtonText:'Cek Lagi'
        })
        .then(function(res) {
            if (!res.isConfirmed) return;
            var btnD=document.getElementById('btnOrderDesk'), btnM=document.getElementById('btnOrderMob');
            btnD.disabled=btnM.disabled=true;
            btnD.innerHTML=btnM.innerHTML='Kirim Pesanan';

            fetch('{{ route("order.store") }}', {
                method:'POST',
                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,
                    'Accept':'application/json'
                },
                body: JSON.stringify({
                    customer_name:  name,
                    no_meja:        NO_MEJA,
                    payment_method: null,
                    items: cart.map(function(c){ return { menu_id:c.id, qty:c.qty }; })
                })
            })
            // ✅ FIX: Langsung .json() — error 422 dari Laravel masuk .then(), bukan .catch()
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) {
                    closeSheet();
                    cart = [];
                    document.getElementById('cartFab').classList.add('fab-hidden');
                    showSuccessWithQR(data.transaction_id);
                } else {
                    Swal.fire({ icon:'warning', title:'Pesanan Gagal', text: data.message||'Terjadi kesalahan, coba lagi.', confirmButtonColor:'#1A6FA8' });
                    btnD.disabled=btnM.disabled=false;
                    btnD.innerHTML=btnM.innerHTML='Kirim Pesanan';
                }
            })
            // ✅ FIX: .catch() hanya untuk network error sungguhan (offline, timeout)
            .catch(function(err) {
                console.error('Network error:', err);
                Swal.fire({ icon:'error', title:'Tidak Ada Koneksi', text:'Periksa jaringan internet Anda.', confirmButtonColor:'#1A6FA8' });
                btnD.disabled=btnM.disabled=false;
                btnD.innerHTML=btnM.innerHTML='Kirim Pesanan';
            });
        });
    }

    // ── SUCCESS + QR CODE ─────────────────────────────────────────────
    function showSuccessWithQR(trxId) {
        document.getElementById('mainContent').style.display    = 'none';
        document.getElementById('success-screen').style.display = 'flex';
        document.getElementById('trxCodeDisplay').textContent   = trxId;

        // ✅ FIX UTAMA: Bersihkan container lama lalu buat instance QRCode baru
        // qrcodejs API: new QRCode(element, { text, width, height, colorDark, colorLight })
        // BUKAN QRCode.toCanvas() — itu API Node.js, tidak bekerja di browser!
        var container = document.getElementById('qrContainer');
        container.innerHTML = '';

        setTimeout(function() {
            new QRCode(container, {
                text:         DETAIL_URL + '/' + trxId,
                width:        200,
                height:       200,
                colorDark:    '#0D2D4F',
                colorLight:   '#FFFFFF',
                correctLevel: QRCode.CorrectLevel.H
            });
        }, 100);
    }

    // ── RESET ─────────────────────────────────────────────────────────
    function resetAll() {
        cart=[]; activeTab='semua';
        ['customerNameDesk','customerNameMob'].forEach(function(id){var el=document.getElementById(id);if(el)el.value='';});
        document.getElementById('searchInput').value='';
        document.querySelectorAll('.tab-btn').forEach(function(b){b.classList.remove('active');});
        document.querySelector('#tabsWrap .tab-btn').classList.add('active');
        document.getElementById('mainContent').style.display='block';
        document.getElementById('success-screen').style.display='none';
        document.getElementById('qrContainer').innerHTML = '';
        renderCart(); fetchMenus(1);
    }

    // ── INIT ──────────────────────────────────────────────────────────
    fetchMenus(1);
    renderCart();
</script>
</body>
</html>