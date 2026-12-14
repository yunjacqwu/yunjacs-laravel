<?php

namespace App\Http\Controllers;

use App\Support\ProductSearch;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // Search box in the header sends ?q=.
        $search = ProductSearch::term($request->query('q'));

        // 16 products per page (4 x 4, as in the Figma). Page number comes from ?page=, as in the old shop.php.
        $products = ProductSearch::query($search)
            ->orderBy('id')
            ->paginate(16)
            ->withQueryString();

        return view('shop', ['products' => $products, 'search' => $search]);
    }

    // Suggestions under the header search box: up to 6 matches as JSON.
    public function suggest(Request $request)
    {
        $search = ProductSearch::term($request->query('q'));

        if ($search === '') {
            return response()->json([]);
        }

        $items = ProductSearch::query($search)
            ->orderBy('id')
            ->limit(6)
            ->get()
            ->map(fn ($product) => [
                'name' => $product->name,
                'price' => 'Rp'.$product->price,
                'image' => asset('uploads/product/'.$product->image),
                'url' => url('/product-detail?name='.rawurlencode($product->name)),
            ]);

        return response()->json($items);
    }
}
