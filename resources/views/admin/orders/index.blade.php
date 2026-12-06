@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
    <div class="overflow-x-auto rounded-lg border border-line bg-white">
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-[#f1f1f1] text-left text-[11px] font-medium uppercase tracking-[0.04em] text-muted">
                    <th class="px-4 py-3 font-medium">ID</th>
                    <th class="px-4 py-3 font-medium">Date</th>
                    <th class="px-4 py-3 font-medium">Customer</th>
                    <th class="px-4 py-3 font-medium">Phone</th>
                    <th class="px-4 py-3 font-medium">Email</th>
                    <th class="px-4 py-3 font-medium">Address</th>
                    <th class="px-4 py-3 font-medium">Product</th>
                    <th class="px-4 py-3 font-medium">Qty</th>
                    <th class="px-4 py-3 font-medium">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-b border-line align-top">
                        <td class="px-4 py-3">{{ $order->id }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $order->created_at }}</td>
                        <td class="px-4 py-3">{{ $order->name }}</td>
                        <td class="px-4 py-3">{{ $order->phone }}</td>
                        <td class="px-4 py-3">{{ $order->email }}</td>
                        <td class="px-4 py-3">{{ $order->address }}</td>
                        <td class="px-4 py-3">{{ $order->product_name ?? '(deleted product)' }}</td>
                        <td class="px-4 py-3">{{ $order->quantity }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-10 text-center text-muted" colspan="9">No Record Found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
