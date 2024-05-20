<?php

namespace App\Http\Controllers;

use App\Exceptions\WebException;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    public function index()
    {
        return view('auth.login');
    }

    public function loginPost(Request $request)
    {
        // Validasi request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = [
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ];


        if (auth()->attempt($credentials)) {
            $user = auth()->user();
            if ($user->role != 'admin' && $user->role != 'cashier') {
                auth()->logout();
                throw new WebException('Kamu tidak boleh mengakses halaman ini');
            }
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('login.get')->withErrors('Invalid credentials. Please try again.');
        }
    }


    public function logout()
    {
        auth()->logout();
        return redirect('login');
    }

}
