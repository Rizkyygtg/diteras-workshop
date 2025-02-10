<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();
        return view('setting.index', ['pengaturan' => $pengaturan]);
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'biaya_layanan' => 'required|numeric',
            // 'keuntungan_diteras' => 'required|numeric',
            // 'keuntungan_jtinova' => 'required|numeric',
            'biaya_kurir_1' => 'required|numeric',
            'biaya_kurir_3' => 'required|numeric',
            'biaya_kurir_5' => 'required|numeric',
            'biaya_kurir_10' => 'required|numeric',
        ]);

        $pengaturan = Pengaturan::first();
        $pengaturan->update($request->all());
        return redirect()->back()->with('success', 'Berhasil memperbarui pengaturan');
    }
}
