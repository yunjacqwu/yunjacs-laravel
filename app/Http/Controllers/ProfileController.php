<?php

namespace App\Http\Controllers;

use App\Support\OrderHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /** Dashboard: account card, billing card and the six latest orders. */
    public function show(Request $request): View
    {
        $user = $request->user();

        // Billing details start from the account's own until they are saved in Settings
        return view('profile', [
            'user' => $user,
            'billName' => $user->billing_name ?: $user->name,
            'billEmail' => $user->billing_email ?: $user->email,
            'billPhone' => $user->billing_phone ?: $user->phone,
            'orders' => OrderHistory::page($user->id, 6),
        ]);
    }
}
