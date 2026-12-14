<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

// Product name search shared by the shop page (?q=) and the header suggestions.
class ProductSearch
{
    public static function term(?string $raw): string
    {
        return mb_substr(trim((string) $raw), 0, 100);
    }

    // Case-insensitive match on the name (MariaDB default collation). An empty term matches everything.
    public static function query(string $term)
    {
        return DB::table('products')
            ->select('id', 'name', 'price', 'image')
            ->when($term !== '', fn ($query) => $query->where('name', 'like', '%'.addcslashes($term, '%_\\').'%'));
    }
}
