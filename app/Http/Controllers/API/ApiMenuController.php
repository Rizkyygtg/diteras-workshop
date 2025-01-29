<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Models\Menu;

class ApiMenuController extends Controller
{
    public function __construct()
    {
        $this->middleware(ApiKeyMiddleware::class);
    }

    public function product(Request $request)
    {
        $segment5 = $request->segment(5);
        $segment6 = $request->segment(6);

        if ($segment5 == 'semua') {
            $query = Menu::select('id', 'name', 'harga_jual', 'picture', 'status', 'category', 'created_at', 'updated_at')
                ->where('status', 'available');
        } else {
            $query = Menu::select('id', 'name', 'harga_jual', 'picture', 'status', 'category', 'created_at', 'updated_at')
                ->where('status', 'available')
                ->where('category', $segment5);
        }

        if ($segment6) {
            $query->where('name', $segment6);
        }

        $product = $query->get()->toArray();

        shuffle($product);
        return $this->sendMassage($product, 200, true);
    }

    public function searchProduct(Request $request)
    {
        $product = Menu::select('id', 'name', 'harga_jual', 'picture', 'status', 'category', 'created_at', 'updated_at')->where('status', 'available')
            ->where('status', 'available')
            ->get()
            ->toArray();

        shuffle($product);
        return $this->sendMassage($product, 200, true);
    }

    public function product_food(Request $request)
    {
        $menu_food = Menu::select('id', 'name', 'price', 'picture', 'status', 'category', 'created_at', 'updated_at')->where('type', 'siap saji')
            ->where('status', 'available')
            ->where('category', 'food')
            ->get()->toArray();

        shuffle($menu_food);
        return $this->sendMassage($menu_food, 200, true);
    }

    public function product_drink(Request $request)
    {
        $menu_drink = Menu::select('id', 'name', 'price', 'picture', 'status', 'category', 'created_at', 'updated_at')->where('type', 'siap saji')
            ->where('status', 'available')
            ->where('category', 'drink')
            ->get()->toArray();

        shuffle($menu_drink);
        return $this->sendMassage($menu_drink, 200, true);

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
