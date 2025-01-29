<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use Illuminate\Http\Request;

class GedungController extends Controller
{
    public function index()
    {
        $gedung = Gedung::latest()->get();
        return view('management.gedung.index', compact('gedung'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Gedung::create($request->all());
        return redirect()->route('gedung.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Gedung $gedung)
    {
        return view('management.gedung.edit', compact('gedung'));
    }

    public function update(Request $request, Gedung $gedung)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $gedung->update($request->all());
        return redirect()->route('gedung.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Gedung $gedung)
    {
        $gedung->delete();
        return redirect()->route('gedung.index')->with('success', 'Data berhasil dihapus');
    }
}
