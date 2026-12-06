<?php

namespace App\Http\Controllers;

use App\Support\OrderHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private const PER_PAGE = 12;

    public function index(Request $request): View
    {
        $userId = $request->user()->id;
        $total = OrderHistory::count($userId);
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min($pages, max(1, $request->integer('page', 1)));

        return view('orders', [
            'orders' => OrderHistory::page($userId, self::PER_PAGE, ($page - 1) * self::PER_PAGE),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    /** Only the owner of the order can open it; anyone else goes back to the list. */
    public function show(Request $request): View|RedirectResponse
    {
        $code = $request->query('code');
        if (! is_string($code) || $code === '') {
            return redirect()->route('orders');
        }

        $lines = DB::table('orders as o')
            ->leftJoin('products as p', 'p.id', '=', 'o.product_id')
            ->where('o.order_code', $code)
            ->where('o.user_id', $request->user()->id)
            ->orderBy('o.id')
            ->get(['o.*', 'p.name as product_name', 'p.image as product_image']);

        if ($lines->isEmpty()) {
            return redirect()->route('orders');
        }

        $first = $lines->first();
        $place = fn ($street, $city, $province, $postal) => $street.', '.trim($city.', '.$province.' '.$postal, ', ');

        return view('order-details', [
            'lines' => $lines,
            'first' => $first,
            'total' => $lines->sum(fn ($line) => (float) $line->subtotal),
            'status' => OrderHistory::status($first->status),
            'method' => OrderHistory::PAYMENT_METHODS[$first->payment_method] ?? $first->payment_method,
            'shippingAddress' => $place($first->address, $first->city, $first->province, $first->postal_code),
            // Orders placed before the billing address was saved show their shipping address in both cards
            'billingAddress' => ($first->billing_address ?? '') !== ''
                ? $place($first->billing_address, $first->billing_city, $first->billing_province, $first->billing_postal_code)
                : $place($first->address, $first->city, $first->province, $first->postal_code),
        ]);
    }
}
