@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-4 gap-5 max-[1000px]:grid-cols-2 max-[600px]:grid-cols-1">
        @foreach ([
            ['Orders', $totals->orders, 'admin.orders.index'],
            ['Revenue', 'Rp'.number_format($totals->revenue, 0, ',', '.'), 'admin.orders.index'],
            ['Products', $totals->products, 'admin.products.index'],
            ['Customers', $totals->customers, 'admin.users.index'],
        ] as [$label, $value, $route])
            <a class="rounded-lg border border-line bg-white p-6 no-underline hover:border-accent" href="{{ route($route) }}">
                <p class="m-0 text-xs font-medium uppercase tracking-[0.04em] text-muted">{{ $label }}</p>
                <p class="mt-2 mb-0 break-words text-2xl font-bold text-ink">{{ $value }}</p>
            </a>
        @endforeach
    </div>
@endsection
