<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // Search box in the header sends ?q=. Matches product names only, case-insensitive (MariaDB default collation).
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        // 16 products per page (4 x 4, as in the Figma). Page number comes from ?page=, as in the old shop.php.
        $products = DB::table('products')
            ->select('id', 'name', 'price', 'image')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->orderBy('id')
            ->paginate(16)
            ->withQueryString();

        return view('shop', ['products' => $products, 'search' => $search]);
    }
}
