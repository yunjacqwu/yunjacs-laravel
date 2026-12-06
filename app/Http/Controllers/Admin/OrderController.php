<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /** Every order line, newest first (as the old admin list). */
    public function index(): View
    {
        $orders = DB::table('orders as o')
            ->leftJoin('products as p', 'p.id', '=', 'o.product_id')
            ->orderByDesc('o.created_at')
            ->orderByDesc('o.id')
            ->get(['o.id', 'o.created_at', 'o.name', 'o.phone', 'o.email', 'o.address', 'o.quantity', 'o.subtotal', 'p.name as product_name']);

        return view('admin.orders.index', ['orders' => $orders]);
    }
}
