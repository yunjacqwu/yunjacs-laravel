<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index()
    {
        // 16 products per page (4 x 4, as in the Figma). Page number comes from ?page=, as in the old shop.php.
        $products = DB::table('products')
            ->select('id', 'name', 'price', 'image')
            ->orderBy('id')
            ->paginate(16);

        return view('shop', ['products' => $products]);
    }
}
