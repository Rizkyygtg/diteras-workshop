<?php

namespace App\Http\Controllers;

use App\Exceptions\WebException;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $users = User::where('id', '!=', auth()->user()->id)->get();
        return view('management.users.index', ['users' => $users]);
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
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required',
            'profile_picture' => 'required|file|max:2048',
            'password' => 'required'
        ]);
        try {
            //code...
            $folderPath = "dikasir/images/users";
            $image = $request->file('profile_picture');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path($folderPath), $imageName);
            $data = $request->all();
            unset($data['profile_picture']);
            $data['profile_picture'] = $imageName;
            $data['password'] = bcrypt($data['password']);
            User::create($data);
            return back()->with('success', 'berhasil menambahkan user');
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
            $user = User::findOrFail($id);
            return view('management.users.edit', ['user' => $user]);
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
        $image = $request->file('profile_picture');
        $folderPath = "dikasir/images/users";
        
        try {
            //code...
            $user = User::findOrFail($id);
            
            // Validasi dasar
            $rules = [
                'name' => 'required',
                'email' => 'required|email',
                'role' => 'required',
            ];
            
            // Tambah validasi untuk gambar jika ada
            if (isset($image)) {
                $rules['profile_picture'] = 'required|file|max:2048';
            }
            
            // Tambah validasi untuk password jika diisi
            if ($request->filled('new_password')) {
                $rules['new_password'] = 'required|min:6';
                $rules['confirm_password'] = 'required|same:new_password';
            }
            
            $this->validate($request, $rules, [
                'new_password.min' => 'Password minimal 6 karakter',
                'confirm_password.same' => 'Konfirmasi password tidak cocok'
            ]);
            
            $data = $request->all();
            
            // Handle gambar jika ada
            if (isset($image)) {
                $pictureOldName = $user->profile_picture;
                $oldPicturePath = 'dikasir/images/users/' . $pictureOldName;
                $imageName = uniqid() . '.' . $image->getClientOriginalExtension();

                // Pindahkan file gambar ke folder yang ditentukan
                $image->move(public_path($folderPath), $imageName);
                unset($data['profile_picture']);
                $data['profile_picture'] = $imageName;

                if (file_exists(public_path($oldPicturePath)) && $pictureOldName != 'default.png') {
                    unlink(public_path($oldPicturePath));
                }
            } else {
                unset($data['profile_picture']);
            }
            
            // Handle password jika diisi
            if ($request->filled('new_password')) {
                $data['password'] = bcrypt($request->new_password);
            }
            
            // Hapus field yang tidak perlu
            unset($data['new_password']);
            unset($data['confirm_password']);
            unset($data['picture']);
            
            $user->update($data);
            return redirect('admin/users')->with('success', 'berhasil memperbarui user');
            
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
            $user = User::findOrFail($id);
            $user->delete();
            return back()->with('success', 'berhasil menghapus user');
        } catch (\Throwable $th) {
            throw new WebException($th->getMessage());
        }
    }
}