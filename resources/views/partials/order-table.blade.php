{{-- Order list rows (one per checkout). Needs $orders. --}}
<div class="relative overflow-x-auto">
    <table class="w-full table-fixed border-collapse text-sm">
        <thead>
            <tr class="bg-[#f1f1f1] text-left text-[11px] font-medium uppercase tracking-[0.04em] text-muted">
                <th class="w-[18%] px-6 py-[11px] font-medium" scope="col">Order ID</th>
                <th class="w-[23%] px-6 py-[11px] font-medium" scope="col">Date</th>
                <th class="w-[27%] px-6 py-[11px] font-medium" scope="col">Total</th>
                <th class="px-6 py-[11px] font-medium" scope="col">Status</th>
                <th class="w-[14%] px-6 py-[11px] font-medium" scope="col"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr class="border-b border-line last:border-b-0">
                    <td class="px-6 py-[13px]">#{{ $order->order_code }}</td>
                    <td class="px-6 py-[13px]">{{ \Illuminate\Support\Carbon::parse($order->created_at)->format('j M, Y') }}</td>
                    <td class="px-6 py-[13px]">Rp{{ number_format($order->total, 0, ',', '.') }} ({{ $order->products }} {{ $order->products == 1 ? 'Product' : 'Products' }})</td>
                    <td class="px-6 py-[13px]">{{ \App\Support\OrderHistory::status($order->status)['label'] }}</td>
                    <td class="px-6 py-[13px] text-right">
                        <a class="whitespace-nowrap text-[13.5px] font-bold text-accent no-underline hover:text-accent-dark hover:underline" href="{{ route('order.details', ['code' => $order->order_code]) }}">View Details</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="px-6 py-12 text-center text-muted" colspan="5">You have no orders yet. <a class="font-bold text-accent" href="{{ route('shop') }}">Start shopping</a></td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
