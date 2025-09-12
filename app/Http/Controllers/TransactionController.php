<?php

namespace App\Http\Controllers;

use App\Exceptions\WebException;
use App\Exports\TransactionExport;
use App\Models\DetailTransaction;
use App\Models\Menu;
use App\Models\NoMeja;
use App\Models\Pengaturan;
use App\Models\Transaction;
use App\Models\User;
use App\Utils\Helper;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Kreait\Firebase\Messaging\Notification;
use Maatwebsite\Excel\Facades\Excel;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $from = $request->input('from') ? Carbon::parse($request->input('from'))->startOfDay() : null;
        $to = $request->input('to') ? Carbon::parse($request->input('to'))->endOfDay() : null;
        $paymentType = $request->input('payment_type');
        // Build the base query
        $transactionsQuery = Transaction::where('status', 'selesai')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id', 'like', '%' . $search . '%')
                        ->orWhere('customer_name', 'like', '%' . $search . '%')
                        ->orWhere('total_price_final', 'like', '%' . $search . '%')
                        ->orWhere('total_pay', 'like', '%' . $search . '%')
                        ->orWhere('total_return', 'like', '%' . $search . '%')
                        ->orWhere('kategori', 'like', '%' . $search . '%')
                        ->orWhere('payment_type', 'like', '%' . $search . '%')
                        ->orWhere('created_at', 'like', '%' . $search . '%');
                });
            })
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to)
                    ->where('status', 'selesai');
            })
            ->when($paymentType && $paymentType != 'all', function ($query) use ($paymentType) {
                $query->where('payment_type', $paymentType)
                    ->where('status', 'selesai');
            });

        // Get the sum before pagination
        $totalPriceFinalSum = $transactionsQuery->sum('total_price_final');
        $totalBiayaLayananSum = $transactionsQuery->sum('biaya_layanan');

        // Paginate the results
        $transactions = $transactionsQuery->orderBy('updated_at', 'desc')->paginate(10);

        $pengaturan = Pengaturan::first();

        return view('financials.transaction.index', [
            'transactions' => $transactions,
            'pengaturan' => $pengaturan,
            'paymentType' => $paymentType,
            'totalPriceFinalSum' => $totalPriceFinalSum,
            'totalBiayaLayananSum' => $totalBiayaLayananSum
        ]);
    }

    public function kasir()
    {
        // $detailTransactions = DetailTransaction::with('transaction', 'menu', 'transaction.table')->get();
        // $transactions = Transaction::with('table', 'detailTransaction', 'detailTransaction.menu')
        //     ->get();

        $menus = Menu::where('status', 'available')->get();

        // tampilkan no meja yang ready
        $nomeja = NoMeja::where('status', 'ready')->get();

        $pengaturan = Pengaturan::first();


        return view('fast-menu.kasir', [
            // 'detailTransactions' => $detailTransactions,
            // 'transactions' => $transactions,
            'menus' => $menus,
            'noMeja' => $nomeja,
            'pengaturan' => $pengaturan
        ]);
    }



    public function printRecipt($transactionId)
    {
        $transaction = Transaction::where('id', $transactionId)->with([
            'detailTransaction' => function ($q) use ($transactionId) {
                $q->with('menu', 'detailCatatanMenu')->where('transaction_id', $transactionId);
            },
            'peminjaman' => function ($q) use ($transactionId) {
                $q->where('transaction_id', $transactionId);
            }
        ])->first();

        if (!isset($transaction)) {
            throw new WebException('Transaction with' . $transactionId . " Not found");
        }


        return view('receipt', ['transaction' => $transaction]);
    }

    public function remind(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);
        $users = User::where('role', 'chef')->get();
        foreach ($users as $key => $value) {
            # code...
            // haii tolong selesaikan pesanan ini / silahkan cepat disajikan
            Helper::sendNotif($value->fcm_token, Notification::create('Ada Pesanan', 'Hai tolong segera selesaikan pesanan'), [
                'data' => $request->input('id')
            ]);
        }
        return back()->with('success', 'berhasil mengirim notifikasi');
    }


    public function exportPDF(Request $request)
    {
        $request->validate([
            'from' => 'required',
            'to' => 'required'
        ], [
            'from.required' => 'Tolong masukan tanggal dari kapan',
            'to.required' => 'Tolong masukan tanggal sampai kapan'
        ]);
        $from = Carbon::parse($request->input('from'));
        $to = Carbon::parse($request->input('to'))->addSeconds(10);
        $transactions = Transaction::whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->where('status', 'selesai')
            ->get();

        if (sizeof($transactions) == 0) {
            throw new WebException('ops tidak ada transaksi pada tanggal tersebut');
        }

        $total = 0;
        foreach ($transactions as $key => $value) {
            # code...
            $total += $value->total_price;
        }
        $pdf = Pdf::loadView('exports.transactions', [
            'transactions' => $transactions,
            'from' => $from,
            'to' => $to,
            'total' => $total
        ]);
        return $pdf->download('transactions.pdf');
    }


    public function exportEXCEL(Request $request)
    {
        $request->validate([
            'from' => 'required',
            'to' => 'required'
        ], [
            'from.required' => 'Tolong masukan tanggal dari kapan',
            'to.required' => 'Tolong masukan tanggal sampai kapan'
        ]);
        $from = Carbon::parse($request->input('from'));
        $to = Carbon::parse($request->input('to'))->addSeconds(10);
        return Excel::download(new TransactionExport($from, $to), 'transactions.xlsx');
    }

    public function filterByDate(Request $request)
    {
        $request->validate([
            'from' => 'required',
            'to' => 'required',
            'payment_type'
        ], []);

        $from = Carbon::parse($request->input('from'));
        $to = Carbon::parse($request->input('to'))->addSeconds(10);
        $paymentType = $request->input('payment_type');
        $transactions = Transaction::whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->where('status', 'selesai');

        if ($paymentType !== 'all') {
            $transactions->where('payment_type', $paymentType);
        }
        $transactions = $transactions->latest()->paginate(10);
        $fromDate = $from->format('Y-m-d');
        $toDate = $to->format('Y-m-d');

        $pengaturan = Pengaturan::first();
        return view('financials.transaction.index', ['transactions' => $transactions, 'from' => $fromDate, 'to' => $toDate, 'pengaturan' => $pengaturan]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $transaction = Transaction::where('id', $id)->where('status', 'selesai')->with([
            'detailTransaction' => function ($q) use ($id) {
                $q->with('menu')->where('transaction_id', $id);
            },
            'peminjaman' => function ($q) use ($id) {
                $q->where('transaction_id', $id);
            }
        ])->firstOrFail();

        return view('financials.transaction.detail', ['transaction' => $transaction]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
