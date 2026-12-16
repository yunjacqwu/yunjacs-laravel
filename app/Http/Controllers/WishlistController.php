<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $items = DB::table('wishlist as w')
            ->join('products as p', 'p.id', '=', 'w.product_id')
            ->where('w.user_id', $request->user()->id)
            ->orderByDesc('w.id')
            ->get(['p.id', 'p.name', 'p.price', 'p.image']);

        return view('wishlist', ['items' => $items]);
    }

    // Heart button: saves the product if it is not in the list yet, removes it if it is.
    public function toggle(Request $request)
    {
        $data = $request->validate(['product_id' => ['required', 'integer']]);
        $key = ['user_id' => $request->user()->id, 'product_id' => $data['product_id']];

        if (DB::table('wishlist')->where($key)->exists()) {
            DB::table('wishlist')->where($key)->delete();

            return response()->json(['saved' => false]);
        }

        if (! DB::table('products')->where('id', $data['product_id'])->exists()) {
            return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
        }

        // insertOrIgnore: a double click must not fail on the unique key
        DB::table('wishlist')->insertOrIgnore($key);

        return response()->json(['saved' => true]);
    }
}
