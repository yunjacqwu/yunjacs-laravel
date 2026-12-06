<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    // Sizes offered on the product page
    private const SIZES = ['40', '41', '42', '43', '44'];

    public function index(Request $request): View
    {
        $items = DB::table('cart as c')
            ->leftJoin('products as p', 'p.id', '=', 'c.product_id')
            ->where('c.user_id', $request->user()->id)
            ->orderBy('c.id')
            ->get(['c.id', 'c.image', 'c.product_name', 'c.product_size', 'c.quantity', 'c.price', 'c.subtotal', 'p.quantity as stock']);

        return view('cart', [
            'items' => $items,
            'total' => $items->sum(fn ($item) => (float) $item->subtotal),
        ]);
    }

    public function add(Request $request): Response|JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'size' => ['required', 'string', Rule::in(self::SIZES)],
        ]);

        // Name, image and price come from the database, never from the browser
        $product = DB::table('products')->where('id', $data['product_id'])->first(['id', 'name', 'price', 'image', 'quantity']);
        if (! $product) {
            return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
        }

        if ($data['quantity'] > (int) $product->quantity) {
            return response()->json(['message' => 'Stok tidak cukup.'], 422);
        }

        // Prices are stored as text with dots, e.g. "6.499.000"
        $price = (float) str_replace(['Rp', '.', ','], '', $product->price);

        DB::table('cart')->insert([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'image' => $product->image,
            'product_name' => $product->name,
            'product_size' => $data['size'],
            'quantity' => $data['quantity'],
            'price' => $price,
            'subtotal' => $price * $data['quantity'],
        ]);

        return response()->noContent();
    }

    public function remove(Request $request): Response
    {
        $data = $request->validate(['cart_id' => ['required', 'integer']]);

        // Only rows that belong to the logged-in user
        DB::table('cart')
            ->where('id', $data['cart_id'])
            ->where('user_id', $request->user()->id)
            ->delete();

        return response()->noContent();
    }

    public function updateQuantity(Request $request): Response
    {
        $data = $request->validate([
            'cart_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $row = DB::table('cart as c')
            ->leftJoin('products as p', 'p.id', '=', 'c.product_id')
            ->where('c.id', $data['cart_id'])
            ->where('c.user_id', $request->user()->id)
            ->first(['c.price', 'p.quantity as stock']);

        if (! $row) {
            abort(404);
        }

        // Never above the stock left (at least 1, so the row stays valid); price comes from the stored row
        $quantity = min($data['quantity'], max(1, (int) $row->stock));

        DB::table('cart')
            ->where('id', $data['cart_id'])
            ->where('user_id', $request->user()->id)
            ->update([
                'quantity' => $quantity,
                'subtotal' => (float) $row->price * $quantity,
            ]);

        return response()->noContent();
    }
}
