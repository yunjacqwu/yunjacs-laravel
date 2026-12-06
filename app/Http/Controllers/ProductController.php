<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function show(Request $request)
    {
        // Product is looked up by name, as in the old product-detail.php. Unknown name goes back to the shop.
        $name = $request->query('name');
        $product = is_string($name)
            ? DB::table('products')->where('name', $name)->first()
            : null;

        if (! $product) {
            return redirect()->route('shop');
        }

        // Featured: the next 4 products after this one, wrapping around to the start
        $columns = ['id', 'name', 'price', 'image'];
        $featured = DB::table('products')->select($columns)
            ->where('id', '>', $product->id)
            ->orderBy('id')
            ->limit(4)
            ->get();

        if ($featured->count() < 4) {
            $featured = $featured->concat(
                DB::table('products')->select($columns)
                    ->where('id', '<', $product->id)
                    ->orderBy('id')
                    ->limit(4 - $featured->count())
                    ->get()
            );
        }

        return view('product-detail', ['product' => $product, 'featured' => $featured]);
    }
}
