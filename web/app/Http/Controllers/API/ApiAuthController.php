<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\User;

class ApiAuthController extends Controller
{
    public function loginUser(Request $request)
    {
        $validadte = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
            'token_fcm' => 'required',
        ]);

        $dataEmail = $request->email;
        $dataTokenFcm = $request->token_fcm;

        if ($validadte->fails()) {
            return $this->sendMassage($validadte->errors()->first(), 400, false);
        } else {
            $Waiter = User::where('email', $dataEmail)->first();
            if ($Waiter) {
                if (Hash::check($request->password, $Waiter->password)) {
                    $token = Str::random(200);
                    User::where('email', $dataEmail)->update([
                        'token' => $token,
                        // 'token_fcm' => $dataTokenFcm,
                    ]);
                    $dataWaiter = User::where('email', $dataEmail)->first();
                    return $this->sendMassage($dataWaiter, 200, true);
                }
                return $this->sendMassage('Password salah', 400, false);
            }
            return $this->sendMassage('Username tidak ditemukan', 400, false);
        }
    }

    public function getNoMeja(Request $request)
    {

    }


    public function sendMassage($text, $kode, $status)
    {
        return response()->json([
            'data' => $text,
            'code' => $kode,
            'status' => $status
        ], $kode);
    }
}
