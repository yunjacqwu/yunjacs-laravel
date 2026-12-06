@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
    @include('partials.account-banner', ['title' => '#OrderDetails', 'text' => 'View your order status'])

    @php($count = $lines->count())
    @php($steps = [1 => 'Order received', 2 => 'Processing', 3 => 'On the way', 4 => 'Delivered'])
    @php($step = $status['step'])
    @php($label = 'mb-0 block pt-2.5 text-[11px] uppercase tracking-[0.04em] text-muted')

    <main class="grid grid-cols-[312px_minmax(0,1fr)] items-start gap-6 px-[4.1667%] pt-12 pb-16 max-[1000px]:grid-cols-1 max-[1000px]:px-5 max-[1000px]:pt-8">
        @include('partials.account-nav', ['active' => 'orders'])

        <section class="min-w-0 rounded-lg border border-line bg-white" aria-labelledby="details-title">
            <header class="flex flex-wrap items-center gap-[11px] border-b border-line">
                <h2 class="py-4 pb-[18px] pl-6 text-[19.5px] font-medium leading-[27px]" id="details-title">Order Details</h2>
                <span class="text-sm text-muted before:mr-2.5 before:content-['•']">{{ \Illuminate\Support\Carbon::parse($first->created_at)->format('F j, Y') }}</span>
                <span class="text-sm text-muted before:mr-2.5 before:content-['•']">{{ $count }} {{ $count === 1 ? 'Product' : 'Products' }}</span>
                <a class="ml-auto pr-6 font-bold text-accent no-underline hover:text-accent-dark hover:underline max-[700px]:ml-0 max-[700px]:w-full max-[700px]:pb-4" href="{{ route('orders') }}">Back to List</a>
            </header>

            <div class="px-6 pt-6 pb-[99px] max-[700px]:pb-10">
                <div class="grid grid-cols-[2fr_1fr] items-start gap-6 max-[1000px]:grid-cols-1">
                    <div class="grid grid-cols-2 rounded-md border border-line max-[700px]:grid-cols-1 [&>section+section]:border-l [&>section+section]:border-line max-[700px]:[&>section+section]:border-t max-[700px]:[&>section+section]:border-l-0">
                        @foreach (['Billing Address' => $billingAddress, 'Shipping Address' => $shippingAddress] as $title => $address)
                            <section>
                                <h3 class="m-0 border-b border-line px-5 py-4 text-[13px] font-medium uppercase tracking-[0.04em] text-muted">{{ $title }}</h3>
                                <div class="p-5 text-sm">
                                    <p class="mb-2 text-[17px] break-words">{{ $first->name }}</p>
                                    <p class="mb-9 break-words text-muted">{{ $address }}</p>
                                    <span class="{{ $label }}">Email</span>
                                    <p class="break-words">{{ $first->email }}</p>
                                    <span class="{{ $label }}">Phone</span>
                                    <p class="break-words">{{ $first->phone }}</p>
                                </div>
                            </section>
                        @endforeach
                    </div>

                    <div class="rounded-md border border-line">
                        <div class="flex border-b border-line px-5 pt-[18px] pb-[21px] text-sm [&>div+div]:ml-3.5 [&>div+div]:border-l [&>div+div]:border-line [&>div+div]:pl-3.5">
                            <div class="shrink-0">
                                <span class="block text-[11px] uppercase tracking-[0.04em] text-muted">Order ID:</span>
                                <p class="m-0">#{{ $first->order_code }}</p>
                            </div>
                            <div class="shrink-0">
                                <span class="block text-[11px] uppercase tracking-[0.04em] text-muted">Payment Method:</span>
                                <p class="m-0">{{ $method }}</p>
                            </div>
                        </div>
                        <dl class="m-0 px-5 py-1">
                            <div class="flex justify-between gap-3 border-b border-line py-3.5 text-sm">
                                <dt class="text-muted">Subtotal:</dt>
                                <dd class="m-0 text-right">Rp{{ number_format($total, 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between gap-3 border-b border-line py-3.5 text-sm">
                                <dt class="text-muted">Discount</dt>
                                <dd class="m-0 text-right">No entry Voucer</dd>
                            </div>
                            <div class="flex justify-between gap-3 border-b border-line py-3.5 text-sm">
                                <dt class="text-muted">Shipping</dt>
                                <dd class="m-0 text-right">Free</dd>
                            </div>
                            <div class="flex justify-between gap-3 py-3.5 text-lg">
                                <dt>Total</dt>
                                <dd class="m-0 text-right font-bold text-accent">Rp{{ number_format($total, 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <ol class="relative left-1/2 my-10 mb-11 grid w-[min(1012px,calc(100%+78px))] -translate-x-1/2 list-none grid-cols-4 p-0 max-[700px]:left-0 max-[700px]:w-auto max-[700px]:translate-x-0 max-[700px]:text-xs" aria-label="Order progress">
                    @foreach ($steps as $n => $text)
                        @php($state = $n < $step ? 'done' : ($n === $step ? 'current' : 'todo'))
                        {{-- One colour class per state: utilities that set the same property must not be combined --}}
                        @php($stepLine = match ($state) { 'done' => 'before:bg-[#0aa800]', 'current' => 'before:bg-[linear-gradient(to_right,#0aa800_50%,#e8e8e8_50%)]', default => 'before:bg-[#e8e8e8]' })
                        @php($stepText = $state === 'todo' ? 'text-muted' : 'text-accent')
                        @php($stepDot = $state === 'todo' ? 'border-dashed bg-white text-accent' : 'border-solid bg-accent text-white')
                        <li class="relative flex flex-col items-center gap-2.5 text-[15px] before:absolute before:top-5 before:left-1/2 before:h-1 before:w-full before:content-[''] last:before:hidden {{ $stepLine }} {{ $stepText }}" @if ($state === 'current') aria-current="step" @endif>
                            <span class="relative z-10 inline-flex h-10 w-10 items-center justify-center rounded-full border border-accent text-sm {{ $stepDot }}">
                                @if ($state === 'done')
                                    <i class="fa-solid fa-check" aria-hidden="true"></i>
                                @else
                                    {{ sprintf('%02d', $n) }}
                                @endif
                            </span>
                            <span>{{ $text }}</span>
                        </li>
                    @endforeach
                </ol>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-[15px]">
                        <thead>
                            <tr class="bg-[#f1f1f1] text-left text-[11px] font-medium uppercase tracking-[0.04em] text-muted">
                                <th class="px-4 py-[11px] font-medium" scope="col">Product</th>
                                <th class="px-4 py-[11px] font-medium" scope="col">Price</th>
                                <th class="px-4 py-[11px] font-medium" scope="col">Quantity</th>
                                <th class="px-4 py-[11px] font-medium" scope="col">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lines as $line)
                                <tr class="h-[86px] border-b border-line">
                                    <td class="px-4">
                                        <div class="flex items-center gap-3">
                                            @if (filled($line->product_image))
                                                <img class="w-[70px] shrink-0" src="{{ asset('uploads/product/'.$line->product_image) }}" alt="">
                                            @endif
                                            <span>{{ $line->product_name ?? '(deleted product)' }}@if (filled($line->size))({{ $line->size }})@endif</span>
                                        </div>
                                    </td>
                                    <td class="px-4">Rp{{ number_format($line->subtotal / max(1, $line->quantity), 0, ',', '.') }}</td>
                                    <td class="px-4">x{{ (int) $line->quantity }}</td>
                                    <td class="px-4">Rp{{ number_format($line->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
@endsection
