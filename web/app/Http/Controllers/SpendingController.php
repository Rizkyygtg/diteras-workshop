<?php

namespace App\Http\Controllers;

use App\Exceptions\WebException;
use App\Exports\SpendingExport;
use App\Models\Spending;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SpendingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $spendings = Spending::orderBy('date')->get();

        return view('financials.spending.index', compact('spendings'));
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
        $this->validate($request, [
            'total' => 'required|numeric',
            'description' => 'required|max:500',
            'date' => 'required'
        ]);
        $data = $request->all();
        try {
            unset($data['_token']);
            Spending::create($data);
            return back()->with('success', 'Sukses Menambahkan Pengeluaran');
        } catch (\Throwable $th) {
            //throw $th;
            throw new WebException($th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        try {
            //code...
            $spending = Spending::findOrFail($id);
            return view('financials.spending.edit', ['spending' => $spending]);
        } catch (\Throwable $th) {
            //throw $th;
            throw new WebException($th->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $this->validate($request, [
            'total' => 'required|numeric',
            'description' => 'required|max:500',
            'date' => 'required'
        ]);
        $data = $request->all();
        try {
            //code...

            $spending = Spending::findOrFail($id);
            $spending->description = $data['description'];
            $spending->total = $data['total'];
            $spending->date = $data['date'];

            $spending->save();
            return redirect('admin/spendings')->with('success', 'berhasil memperbarui data pengeluaran');

        } catch (\Throwable $th) {
            //throw $th;
            throw new WebException($th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        try {
            $spending = Spending::findOrFail($id);
            $spending->delete();
            return back()->with('success', 'Berhasil menghapus data pengeluaran');
        } catch (\Throwable $th) {
            //throw $th;
            throw new WebException($th->getMessage());
        }
    }


    public function exportPdf()
    {

    }

    public function exportExcel(Request $request)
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
        return Excel::download(new SpendingExport($from, $to), 'riwayatpengeluaran.xlsx');
    }


}


