<?php

namespace App\Http\Controllers\API;

use App\Exceptions\BadRequestException;
use App\Exceptions\WebException;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Utils\Helper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    //


    public function searchByCustomerName(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'customer_name' => 'required',
        ]);

        if ($validator->fails()) {
            throw new BadRequestException($validator->errors()->first());
        }

        $transactions = Transaction::where('customer_name', 'like', '%' . $request->input('customer_name') . '%')
            ->whereDate('created_at', Carbon::now()->toDateString())
            ->where('status', 'wait')
            ->with('detailTransaction', 'detailTransaction.menu', 'table')
            ->get();

        if (sizeof($transactions) > 0) {
            return Helper::successResponse($transactions, 'success fetch data', 200, true);
        }
        throw new BadRequestException("Ops transaksi tidak ditemukan");
    }




}
