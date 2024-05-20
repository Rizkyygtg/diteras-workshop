<?php

namespace App\Http\Controllers;

use App\Exceptions\WebException;
use App\Models\Raw;
use Illuminate\Http\Request;

class RawMaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $raws = Raw::get();
        return view('management.raw.index', ['raws' => $raws]);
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
        $request->validate([
            'name' => 'required',
            'picture' => 'required'
        ], []);

        $folderPath = "dikasir/images/raw";
        $images = $request->file('picture');
        if (isset($images)) {
            // Generate nama unik untuk file gambar
            $imageName = uniqid() . '.' . $images->getClientOriginalExtension();

            // Pindahkan file gambar ke folder yang ditentukan
            $images->move(public_path($folderPath), $imageName);
            $data = $request->all();
            unset($data['picture']);
            $data['picture'] = $imageName;
            try {
                //code...
                Raw::create($data);
                return back()->with('success', 'Berhasil Menambahkan Bahan Baku');
            } catch (\Throwable $th) {
                //throw $th;
                throw new WebException($th->getMessage());
            }
        } else {
            throw new WebException('Picture not found');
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
        $raw = Raw::findOrFail($id);
        return view('management.raw.edit', ['raw' => $raw]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $image = $request->file('picture');
        $folderPath = "dikasir/images/raw";
        try {
            //code...
            $raw = Raw::findOrFail($id);
            if (isset($image)) {
                $this->validate($request, [
                    'name' => 'required',
                    'picture' => 'required|file|max:2048',
                ]);
                $pictureOldName = $raw->picture;
                $oldPicturePath = 'dikasir/images/raw/' . $pictureOldName;
                $imageName = uniqid() . '.' . $image->getClientOriginalExtension();

                // Pindahkan file gambar ke folder yang ditentukan
                $image->move(public_path($folderPath), $imageName);
                $data = $request->all();
                unset($data['picture']);
                $data['picture'] = $imageName;
                if (file_exists(public_path($oldPicturePath))) {
                    unlink(public_path($oldPicturePath));
                }
                $raw->update($data);
                return redirect('admin/raws')->with('success', 'berhasil memperbarui bahan baku');
            } else {
                $this->validate($request, [
                    'name' => 'required',
                ]);
                $data = $request->all();
                unset($data['picture']);
                $raw->update($data);
                return redirect('admin/raws')->with('success', 'berhasil memperbarui Bahan Baku');
            }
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
        $raw = Raw::findOrFail($id);
        try {
            $raw->delete();
            return redirect('admin/raws')->with('success', 'berhasil menghapus data bahan baku');
        } catch (\Throwable $th) {
            //throw $th;
            throw new WebException($th->getMessage());
        }
    }
}
