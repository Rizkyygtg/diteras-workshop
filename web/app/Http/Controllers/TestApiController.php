<?php

namespace App\Http\Controllers;

use App\Events\TestEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;

class TestApiController extends Controller
{
    //
    public function test()
    {
        Broadcast(new TestEvent(['message' => 'halo ini test broadcast']));
        // echo phpinfo();
    }
}
