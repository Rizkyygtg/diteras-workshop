<?php

namespace App\Http\Controllers;

use App\Exceptions\WebException;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tables = Table::all();
        return view('management.table.index', compact('tables'));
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
        $request->validate([
            'number_table' => 'required|numeric'
        ]);

        $isExist = Table::where('number_table', $request->input('number_table'))->exists();
        if ($isExist) {
            throw new WebException('No meja sudah digunakan');
        }
        try {
            Table::create($request->all());
            return back()->with('success', 'berhasil menambahkan no meja');
        } catch (\Throwable $th) {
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
        $table = Table::findOrFail($id);
        return view('management.table.edit', ['table' => $table]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $table = Table::findOrFail($id);

        try {
            $table->update($request->all());
            return redirect('/admin/tables')->with('success', 'berhasil memperbarui meja');
        } catch (\Throwable $th) {
            throw new WebException($th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Table::findOrFail($id)->delete();
        return back()->with('success', 'berhasil menghapus no meja');
    }

    /**
     * Halaman QR Code per meja
     * Route: GET /admin/tables/qrcode
     */
    public function qrcode()
    {
        $tables = Table::orderBy('number_table')->get();
        return view('orderqr.qrcode', compact('tables'));
    }
}