<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OrderController extends Controller
{
    /**
     * Tampilkan halaman order menu (QR Code landing page)
     * Route: GET /order?meja={no_meja}
     */
    public function index(Request $request)
    {
        $pengaturan = DB::table('pengaturan')->first();

        // Ambil semua kategori untuk tab
        $categories = DB::table('menus')
            ->where('status', 'available')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('orderqr.menu', compact('pengaturan', 'categories'));
    }

    /**
     * API: Ambil menu dengan filter + pagination (backend)
     * Route: GET /order/menus?category=&search=&page=
     */
    public function getMenus(Request $request)
    {
        $query = DB::table('menus')
            ->where('status', 'available')
            ->select('id', 'name', 'category', 'harga_jual', 'stock', 'picture');

        // Filter kategori
        if ($request->filled('category') && $request->category !== 'semua') {
            $query->where('category', $request->category);
        }

        // Filter pencarian
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $perPage = 12;
        $menus   = $query->paginate($perPage);

        return response()->json([
            'data'          => $menus->items(),
            'current_page'  => $menus->currentPage(),
            'last_page'     => $menus->lastPage(),
            'total'         => $menus->total(),
            'per_page'      => $menus->perPage(),
        ]);
    }

    /**
     * Simpan pesanan ke MySQL
     * Route: POST /order/store
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'   => 'required|string|max:255',
            'no_meja'         => 'required|integer|min:1',
            'items'           => 'required|array|min:1',
            'items.*.menu_id' => 'required|string|exists:menus,id',
            'items.*.qty'     => 'required|integer|min:1',
            'items.*.catatan' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            // Cek stok semua item
            foreach ($validated['items'] as $item) {
                $menu = DB::table('menus')->where('id', $item['menu_id'])->first();

                if (!$menu) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Menu tidak ditemukan.'], 404);
                }

                if ($menu->stock < $item['qty']) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Stok '{$menu->name}' tidak cukup. Sisa: {$menu->stock}",
                    ], 422);
                }
            }

            // Hitung total
            $pengaturan   = DB::table('pengaturan')->first();
            $biayaLayanan = $pengaturan ? (int)($pengaturan->biaya_layanan ?? 0) : 0;

            $subtotal  = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $menu     = DB::table('menus')->where('id', $item['menu_id'])->first();
                $subTotal = (int)$menu->harga_jual * (int)$item['qty'];
                $subtotal += $subTotal;

                $itemsData[] = [
                    'menu'     => $menu,
                    'qty'      => $item['qty'],
                    'catatan'  => $item['catatan'] ?? '',
                    'subTotal' => $subTotal,
                ];
            }

            $totalBayar    = $subtotal + $biayaLayanan;
            $transactionId = 'TRK' . now()->format('YmdHis') . rand(10, 99);

            DB::table('transactions')->insert([
                'id'                => $transactionId,
                'customer_name'     => $validated['customer_name'],
                'nomeja'            => $validated['no_meja'],
                'total_price'       => $totalBayar,
                'total_pay'         => 0,
                'total_return'      => 0,
                'biaya_layanan'     => $biayaLayanan,
                'biaya_kurir'       => 0,
                'biaya_takeaway'    => 0,
                'total_price_final' => $totalBayar,
                'tipe_pesanan'      => 'ditempat',
                'kategori'          => 'biasa',
                'payment_type'      => null,      // ← fix: null bukan string 'null'
                'bayar_nanti'       => 'tidak',
                'status'            => 'menunggu',
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now(),
            ]);

            foreach ($itemsData as $item) {
                DB::table('detail_transaction')->insert([
                    'id'             => Str::uuid()->toString(),
                    'menu_id'        => $item['menu']->id,
                    'transaction_id' => $transactionId,
                    'qty'            => $item['qty'],
                    'sub_total'      => $item['subTotal'],
                    'catatan'        => $item['catatan'] ?: null,
                    'status'         => 'diproses',
                    'created_at'     => Carbon::now(),
                    'updated_at'     => Carbon::now(),
                ]);

                DB::table('menus')
                    ->where('id', $item['menu']->id)
                    ->decrement('stock', $item['qty']);
            }

            DB::commit();

            return response()->json([
                'success'        => true,
                'message'        => 'Pesanan berhasil dikirim!',
                'transaction_id' => $transactionId,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Halaman detail pesanan (setelah scan QR)
     * Route: GET /order/detail/{id}
     */
    public function detail($id)
    {
        $transaction = DB::table('transactions')->where('id', $id)->first();

        if (!$transaction) {
            abort(404, 'Transaksi tidak ditemukan.');
        }

        $details = DB::table('detail_transaction')
            ->where('transaction_id', $id)
            ->get()
            ->map(function ($detail) {
                $detail->menu = DB::table('menus')->where('id', $detail->menu_id)->first();
                return $detail;
            });

        return view('orderqr.order-detail', compact('transaction', 'details'));
    }
}