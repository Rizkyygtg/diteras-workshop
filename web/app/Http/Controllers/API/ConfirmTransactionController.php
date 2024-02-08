<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Middleware\ApiKeyMiddleware;

class ConfirmTransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware(ApiKeyMiddleware::class);
    }

    public function listTransaction(Request $request)
    {

    }
}
