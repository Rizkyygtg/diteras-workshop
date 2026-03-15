<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detail Pesanan — Diteras</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <style>
        :root {
            --primary:#1A6FA8;--primary-dark:#134F7A;--primary-light:#EAF4FB;
            --primary-mid:#B3D9F0;--bg:#F4F8FC;--white:#FFFFFF;
            --border:#DCEAF4;--text:#0D2D4F;--muted:#6B8BA4;
            --danger:#EF4444;--warning:#F59E0B;--success:#22C55E;
            --radius:14px;--shadow:0 2px 12px rgba(0,0,0,.06);
        }
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100dvh}

        /* HEADER */
        header{background:var(--white);border-bottom:1px solid var(--border);padding:0 16px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:var(--shadow)}
        .logo-wrap{display:flex;align-items:center;gap:10px;text-decoration:none}
        .logo-img{height:36px;border-radius:8px}
        .logo-text .brand{font-size:.95rem;font-weight:800;color:var(--text);display:block}
        .logo-text .sub{font-size:.65rem;color:var(--muted)}
        .status-badge{display:flex;align-items:center;gap:5px;font-weight:700;font-size:.75rem;padding:5px 12px;border-radius:999px;border:1.5px solid}

        /* MAIN */
        .main{padding:16px 16px 40px;max-width:480px;margin:0 auto}

        /* TOP INFO */
        .top-banner{background:linear-gradient(135deg,#0D2D4F,#1A6FA8);border-radius:16px;padding:18px 20px;margin-bottom:16px;color:#fff;display:flex;align-items:center;justify-content:space-between}
        .top-banner .left h3{font-size:1rem;font-weight:800;margin-bottom:2px}
        .top-banner .left p{font-size:.75rem;color:rgba(255,255,255,.65)}
        .top-banner .icon-wrap{width:46px;height:46px;background:rgba(255,255,255,.12);border:1.5px solid rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.3rem;color:rgba(255,255,255,.85)}

        /* CARD */
        .card{background:var(--white);border-radius:var(--radius);border:1.5px solid var(--border);padding:18px;margin-bottom:14px;box-shadow:var(--shadow)}
        .card-title{font-size:.8rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px;display:flex;align-items:center;gap:6px}
        .card-title i{color:var(--primary)}

        /* INFO ROWS */
        .info-row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--border)}
        .info-row:last-child{border-bottom:none}
        .info-row .label{font-size:.8rem;color:var(--muted);font-weight:500}
        .info-row .value{font-size:.85rem;font-weight:700;color:var(--text)}
        .info-row .value.primary{color:var(--primary)}
        .meja-chip{background:var(--primary-light);color:var(--primary);font-weight:800;font-size:.82rem;padding:4px 12px;border-radius:999px;border:1.5px solid var(--primary-mid)}

        /* ITEMS */
        .order-item{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)}
        .order-item:last-child{border-bottom:none}
        .order-item img{width:48px;height:48px;border-radius:10px;object-fit:cover;flex-shrink:0;border:1px solid var(--border)}
        .oi-info{flex:1;min-width:0}
        .oi-name{font-size:.85rem;font-weight:700;margin-bottom:3px}
        .oi-price{font-size:.78rem;color:var(--muted)}
        .oi-qty{font-size:.78rem;font-weight:700;background:var(--primary-light);color:var(--primary);padding:3px 10px;border-radius:999px;flex-shrink:0}
        .oi-sub{font-size:.85rem;font-weight:800;color:var(--primary);text-align:right;min-width:70px}

        /* TOTAL */
        .total-card{background:linear-gradient(135deg,#0D2D4F,#1A6FA8);border-radius:var(--radius);padding:16px 18px;display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
        .total-card .lbl{font-size:.75rem;color:rgba(255,255,255,.65);margin-bottom:2px}
        .total-card .amt{font-size:1.3rem;font-weight:800;color:#fff}
        .total-card .items-count{font-size:.72rem;color:rgba(255,255,255,.55)}
        .total-icon{width:44px;height:44px;background:rgba(255,255,255,.12);border:1.5px solid rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:rgba(255,255,255,.85)}

        /* STATUS COLORS */
        .st-menunggu{background:#FEF3C7;color:#D97706;border-color:#FDE68A}
        .st-diproses{background:#DBEAFE;color:#1D4ED8;border-color:#BFDBFE}
        .st-selesai{background:#D1FAE5;color:#059669;border-color:#A7F3D0}
        .st-cancelled{background:#FEE2E2;color:#DC2626;border-color:#FECACA}

        /* TRX BOX */
        .trx-box{background:var(--primary-light);border:1.5px solid var(--primary-mid);border-radius:10px;padding:10px 14px}
        .trx-box .lbl{font-size:.65rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px}
        .trx-box .code{font-size:.88rem;font-weight:800;color:var(--primary);word-break:break-all}

        /* KASIR NOTE */
        .kasir-note{background:#FFF7ED;border:1.5px solid #FED7AA;border-radius:10px;padding:12px 14px;display:flex;gap:10px;align-items:flex-start;margin-top:4px}
        .kasir-note i{color:#F59E0B;font-size:1.1rem;margin-top:1px;flex-shrink:0}
        .kasir-note p{font-size:.78rem;color:#92400E;line-height:1.5;font-weight:500}

        .img-placeholder{width:48px;height:48px;border-radius:10px;background:#F3F4F6;display:flex;align-items:center;justify-content:center;color:#9CA3AF;font-size:.65rem;text-align:center;border:1px solid var(--border);flex-shrink:0}
    </style>
</head>
<body>

<header>
    <a class="logo-wrap" href="#">
        <img class="logo-img" src="{{ asset('/assets/img/logoo.png') }}" alt="Logo" />
        <div class="logo-text">
            <span class="brand">Diteras</span>
            <span class="sub">Detail Pesanan</span>
        </div>
    </a>
    @php
        $stClass = match($transaction->status) {
            'menunggu'  => 'st-menunggu',
            'diproses'  => 'st-diproses',
            'selesai'   => 'st-selesai',
            'cancelled' => 'st-cancelled',
            default     => 'st-menunggu',
        };
        $stLabel = match($transaction->status) {
            'menunggu'  => 'Menunggu',
            'diproses'  => 'Diproses',
            'selesai'   => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default     => ucfirst($transaction->status),
        };
    @endphp
    <span class="status-badge {{ $stClass }}">
        <i class="bi bi-circle-fill" style="font-size:.45rem"></i>
        {{ $stLabel }}
    </span>
</header>

<div class="main">

    {{-- BANNER --}}
    <div class="top-banner">
        <div class="left">
            <h3>{{ $transaction->customer_name }}</h3>
            <p>{{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y · H:i') }} WIB</p>
        </div>
        <div class="icon-wrap"><i class="bi bi-receipt"></i></div>
    </div>

    {{-- INFO TRANSAKSI --}}
    <div class="card">
        <div class="card-title"><i class="bi bi-info-circle"></i> Informasi Pesanan</div>
        <div class="info-row">
            <span class="label">No Meja</span>
            <span class="meja-chip">Meja {{ $transaction->nomeja }}</span>
        </div>
        <div class="info-row">
            <span class="label">Tipe Pesanan</span>
            <span class="value">{{ ucfirst($transaction->tipe_pesanan ?? 'ditempat') }}</span>
        </div>
        <div class="info-row">
            <span class="label">Waktu Pesan</span>
            <span class="value">{{ \Carbon\Carbon::parse($transaction->created_at)->format('H:i') }} WIB</span>
        </div>
        <div class="trx-box" style="margin-top:10px">
            <div class="lbl">Kode Transaksi</div>
            <div class="code">{{ $transaction->id }}</div>
        </div>
    </div>

    {{-- ITEM PESANAN --}}
    <div class="card">
        <div class="card-title"><i class="bi bi-bag"></i> Item Pesanan ({{ $details->count() }} item)</div>
        @foreach($details as $detail)
        <div class="order-item">
            @if($detail->menu && $detail->menu->picture)
                <img src="{{ asset('uploads/images/menus/'.$detail->menu->picture) }}"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"
                     alt="{{ $detail->menu->name ?? '-' }}" />
                <div class="img-placeholder" style="display:none"><span>No<br>Img</span></div>
            @else
                <div class="img-placeholder"><span>No<br>Img</span></div>
            @endif
            <div class="oi-info">
                <div class="oi-name">{{ $detail->menu->name ?? 'Menu tidak tersedia' }}</div>
                <div class="oi-price">Rp {{ number_format($detail->menu->harga_jual ?? 0, 0, ',', '.') }} / item</div>
            </div>
            <span class="oi-qty">x{{ $detail->qty }}</span>
            <div class="oi-sub">Rp {{ number_format($detail->sub_total, 0, ',', '.') }}</div>
        </div>
        @endforeach
    </div>

    {{-- TOTAL --}}
    <div class="total-card">
        <div>
            <div class="lbl">Total Pembayaran</div>
            <div class="amt">Rp {{ number_format($transaction->total_price_final, 0, ',', '.') }}</div>
            <div class="items-count">{{ $details->sum('qty') }} item · Meja {{ $transaction->nomeja }}</div>
        </div>
        <div class="total-icon"><i class="bi bi-cash-stack"></i></div>
    </div>

    {{-- KASIR NOTE --}}
    <div class="kasir-note">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <p>Tunjukkan halaman ini atau QR Code kepada kasir untuk proses pembayaran. Pembayaran dilakukan di kasir.</p>
    </div>

</div>

</body>
</html>