<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totals = DB::selectOne(
            "SELECT (SELECT COUNT(*) FROM orders) AS orders,
                    (SELECT COALESCE(SUM(subtotal), 0) FROM orders) AS revenue,
                    (SELECT COUNT(*) FROM products) AS products,
                    (SELECT COUNT(*) FROM users WHERE role = 'user') AS customers"
        );

        return view('admin.dashboard', ['totals' => $totals]);
    }
}
