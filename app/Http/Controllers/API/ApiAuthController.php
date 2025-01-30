<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\VersionMobile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifMail;
use Illuminate\Support\Str;
use App\Models\User;

class ApiAuthController extends Controller
{
    private VerifMail $verifMail;
    // private NotificationService $service;
    // Required apikey mobile
    public function __construct()
    {
        $this->verifMail = new VerifMail();
        // $this->service = new NotificationService();
    }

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
            $User = User::where('email', $dataEmail)->first();
            if ($User) {
                if ($User->email_verified == true) {
                    if (Hash::check($request->password, $User->password)) {
                        $token = Str::random(200);
                        User::where('email', $dataEmail)->update([
                            'token' => $token,
                            'fcm_token' => $dataTokenFcm,
                        ]);
                        $dataWaiter = User::where('email', $dataEmail)->first();
                        return $this->sendMassage($dataWaiter, 200, true);
                    }
                    return $this->sendMassage('Password salah', 400, false);
                }
                return $this->sendMassage('Akun anda belum terverifikasi', 400, false);
            }
            return $this->sendMassage('Username tidak ditemukan', 400, false);
        }
    }

    public function registerUser(Request $request)
    {
        $validadte = Validator::make($request->all(), [
            'nama' => 'required',
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $RandomNumber = rand(10000, 99999);

        if ($validadte->fails()) {
            return $this->sendMassage($validadte->errors()->first(), 400, false);
        } else {

            $dataEmail = $request->input('email');
            $customer = User::where('email', $dataEmail)->first();
            if ($customer) {
                return $this->sendMassage('Akun yang anda gunakan telah terdapat pada list, lakukan aktifasi terlebih dahulu', 400, false);
            } else {
                $isRegister = User::create([
                    // 'id' => "CUST" . $RandomNumber,
                    'name' => $request->input('nama'),
                    'nohp' => $request->input('no_telepon'),
                    'alamat' => $request->input('alamat'),
                    'email' => $request->input('email'),
                    'password' => Hash::make($request->input('password')),
                ]);
                if (isset($isRegister)) {
                    $dataUser = [
                        'email' => $dataEmail,
                        'kode' => null
                    ];
                    $this->verifMail->dataUser = $dataUser;
                    Mail::to($request->input('email'))->send($this->verifMail);
                    return response()->json([
                        'data' => "Selamat anda berhasil registrasi, Silahkan Cek Email Anda untuk aktivasi akun",
                        'code' => 200,
                        'status' => true
                    ], 200);
                }
            }

        }

    }

    public function getToken(Request $request)
    {
        $idCustomer = $request->input('id_customer');
        // dd($idCustomer);

        if (!isset($idCustomer)) {
            return $this->sendMassage("ID Customer tidak sesuai", 401, false);
        }

        $dataCustomer = User::where('id', $idCustomer)->first();

        if (!$dataCustomer) {
            return $this->sendMassage("Data Customer tidak ditemukan", 404, false);
        }

        return $this->sendMassage($dataCustomer, 200, true);

    }

    public function editCustomer(Request $request)
    {
        // Mencari user dari token yang didapatkan dari request
        $token = $request->bearerToken();
        $user = user::where('token', $token)->first();

        try {
            //code...
            if ($user) {
                // Periksa apakah ada perubahan nilai sebelum menyimpan
                $nama = $request->input('nama');
                $email = $request->input('email');
                $no_telepon = $request->input('no_telepon');
                $alamat = $request->input('alamat');
                $longitude = $request->input('longitude');
                $latitude = $request->input('latitude');
                $keterangan = $request->input('keterangan');

                if (!empty($keterangan)) {
                    $user->keterangan = $keterangan;
                }

                if (!empty($nama)) {
                    $user->name = $nama;
                }

                if (!empty($email)) {
                    $user->email = $email;
                }

                if (!empty($no_telepon)) {
                    $user->nohp = $no_telepon;
                }

                if (!empty($alamat)) {
                    $user->alamat = $alamat;
                }

                if (!empty($longitude)) {
                    $user->longitude = $longitude;
                }

                if (!empty($latitude)) {
                    $user->latitude = $latitude;
                }

                if (!empty($keterangan)) {
                    $user->keterangan = $keterangan;
                }

                // Simpan hanya jika ada perubahan nilai
                if ($user->isDirty()) {
                    $user->save();
                    return $this->sendMassage('Data terupdate', 200, true);
                } else {
                    return $this->sendMassage('Tidak ada perubahan data', 200, true);
                }
            } else {
                return $this->sendMassage('Pelanggan tidak ditemukan', 400, false);
            }
        } catch (\Throwable $th) {
            //throw $th;
            return $this->sendMassage($th->getMessage(), 500, false);
        }
    }


    public function verifKode(Request $request)
    {
        $validadte = Validator::make($request->all(), [
            'email' => 'required|email',
            'kode' => 'required',
        ]);

        $emailData = $request->email;

        if ($validadte->fails()) {
            return $this->sendMassage($validadte->errors()->first(), 400, false);
        } else {

            $editCustomer = User::select('kode_verified')->where('email', $emailData)->first();

            if ($editCustomer->kode_verified === $request->kode) {
                User::where('email', $emailData)->update([
                    'kode_verified' => null
                ]);
                return $this->sendMassage('validasi perubahan password anda berhasil', 200, true);
            }
            return $this->sendMassage('Kode yang anda masukkan salah', 400, false);
        }
    }

    public function verified($id)
    {

        $editCustomer = User::where("email", $id)->first()->update([
            'email_verified' => true
        ]);

        if ($editCustomer) {
            $hasil = User::where("email", $id)->first();
            return view('email.notifikasiEmail', compact('hasil'))->with([
                'data' => $hasil->email_verified,
                'code' => 200,
                'status' => true
            ]);
            // return view('email.notifikasiEmail', compact('hasil'));
            // return response()->json([
            //     'data' => $hasil->email_verified,
            //     'code' => 200,
            //     'status' => true
            // ], 200);
        } else {
            $hasil = "Kesalahan akun";
            return view('email.notifikasiEmail')->with([
                'data' => 'salah',
                'code' => 400,
                'status' => false
            ]);
            // return view('email.notifikasiEmail', compact('hasil'));
            // return response()->json([
            //     'data' => 'salah',
            //     'code' => 400,
            //     'status' => false
            // ], 400);
        }
    }

    public function getLastVersion()
    {
        $version = VersionMobile::get()->last();
        return $this->sendMassage($version, 200, true);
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
