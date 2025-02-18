<?php

namespace App\Http\Controllers;

use App\Exceptions\WebException;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $menus = Menu::all();
        return view('management.menu.index', ['menus' => $menus]);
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
        $this->validate($request, [
            'name' => 'required',
            'harga_jual' => 'required|numeric',
            // 'harga_beli' => 'required|numeric',
            'stock' => 'required|numeric',
            'category' => 'required',
            'picture' => 'required|file|max:8196', // Max size in kilobytes (2 MB = 2048 KB)
        ]);

        $folderPath = "uploads/images/menus";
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
                Menu::create($data);
                return back()->with('success', 'Berhasil Menambahkan Menu');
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
        $menu = Menu::find($id);
        if (isset($menu)) {
            return view('management.menu.edit', ['menu' => $menu]);
        }
        throw new WebException('Menu with id ' . $id . " not found");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $image = $request->file('picture');
        $folderPath = "uploads/images/menus";
        try {
            //code...
            $menu = Menu::findOrFail($id);
            if (isset($image)) {
                $this->validate($request, [
                    'name' => 'required',
                    'harga_jual' => 'required|numeric',
                    'category' => 'required',
                    'picture' => 'required|file|max:8196',
                    'stock' => 'required|numeric',
                ]);
                $pictureOldName = $menu->picture;
                $oldPicturePath = 'uploads/images/menus/' . $pictureOldName;
                $imageName = uniqid() . '.' . $image->getClientOriginalExtension();

                // Pindahkan file gambar ke folder yang ditentukan
                $image->move(public_path($folderPath), $imageName);
                $data = $request->all();
                unset($data['picture']);
                $data['picture'] = $imageName;
                if (file_exists(public_path($oldPicturePath))) {
                    unlink(public_path($oldPicturePath));
                }
                $menu->update($data);
                return redirect('admin/menus')->with('success', 'berhasil memperbarui menu');
            } else {
                $this->validate($request, [
                    'name' => 'required',
                    'harga_jual' => 'required|numeric',
                    // 'harga_beli' => 'required|numeric',
                    'category' => 'required',
                    'stock' => 'required|numeric',
                ]);
                $data = $request->all();
                unset($data['picture']);
                $menu->update($data);
                return redirect('admin/menus')->with('success', 'berhasil memperbarui menu');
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
        try {
            //code...
            $menu = Menu::findOrFail($id);
            $menu->delete();
            return back()->with('success', 'Berhasil Menghapus menu');
        } catch (\Throwable $th) {
            //throw $th;
            throw new WebException($th->getMessage());
        }
    }
}
