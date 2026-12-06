<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /** Featured: the first eight products; New Arrivals: the next eight (as the old home page). */
    public function index(): View
    {
        $columns = ['id', 'name', 'price', 'image'];

        return view('home', [
            'featured' => DB::table('products')->orderBy('id')->limit(8)->get($columns),
            'newArrivals' => DB::table('products')->orderBy('id')->offset(8)->limit(8)->get($columns),
        ]);
    }
}
