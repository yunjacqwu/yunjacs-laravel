<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Order status labels and the per-checkout order list, shared by Profile and Order History.
 */
final class OrderHistory
{
    public const PAYMENT_METHODS = ['cod' => 'Cash On Delivery', 'bank' => 'Bank', 'mbanking' => 'MBanking'];

    private const STATUSES = [
        'process' => ['label' => 'Processing', 'step' => 2],
        'onway' => ['label' => 'on the way', 'step' => 3],
        'completed' => ['label' => 'Completed', 'step' => 4],
    ];

    /** Label and tracker step (1-4) for a stored status; unknown statuses show as written. */
    public static function status(?string $status): array
    {
        return self::STATUSES[$status] ?? ['label' => ucfirst((string) $status), 'step' => 2];
    }

    /** One row per checkout (order_code), newest first. */
    public static function page(int $userId, int $limit, int $offset = 0): Collection
    {
        return DB::table('orders')
            ->where('user_id', $userId)
            ->groupBy('order_code')
            ->selectRaw('order_code, MIN(created_at) AS created_at, SUM(subtotal) AS total, COUNT(*) AS products, MIN(status) AS status')
            ->orderByRaw('MIN(created_at) DESC, MAX(id) DESC')
            ->limit($limit)
            ->offset($offset)
            ->get();
    }

    public static function count(int $userId): int
    {
        return DB::table('orders')->where('user_id', $userId)->distinct()->count('order_code');
    }
}
