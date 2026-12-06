@extends('layouts.checkout')

@section('title', 'Order Success')

@section('content')
    <main class="mx-auto w-[min(345px,100%-40px)] pt-20 pb-12 text-center">
        <div class="inline-flex h-[72px] w-[72px] items-center justify-center rounded-full bg-[#e1f3ea]">
            <span class="inline-flex h-[34px] w-[34px] items-center justify-center rounded-full bg-[#26a269] text-base text-white"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
        </div>
        <h1 class="mt-7 mb-2 text-2xl font-semibold">Order Success!</h1>
        <p class="mb-8 text-sm text-[#444444]">Your order has been successfully done.</p>

        <section class="rounded-2xl bg-[#f6f7f9] p-5 text-left" aria-label="Ringkasan pesanan">
            <div class="mb-3.5 flex items-center justify-between gap-4 text-[13px]">
                <span class="text-[#444444]">Amount</span>
                <strong class="text-base font-extrabold">Rp{{ number_format($summary->amount, 0, ',', '.') }}</strong>
            </div>
            <div class="mb-3.5 flex items-center justify-between gap-4 text-[13px]">
                <span class="text-[#444444]">Payment Status</span>
                <span class="rounded-full bg-[#dcf0e5] px-3.5 py-1 text-[11px] font-semibold text-[#087443]">{{ $status }}</span>
            </div>
            <hr class="mt-1 mb-4.5 border-t border-[#dddddd]">
            <dl class="m-0">
                <div class="mb-3.5 flex items-center justify-between gap-4 text-[13px]">
                    <dt class="text-[#444444]">Ref Number</dt>
                    <dd class="m-0 text-right font-semibold">{{ $code }}</dd>
                </div>
                <div class="mb-3.5 flex items-center justify-between gap-4 text-[13px]">
                    <dt class="text-[#444444]">Payment Method</dt>
                    <dd class="m-0 text-right font-semibold">{{ $method }}</dd>
                </div>
                <div class="mb-3.5 flex items-center justify-between gap-4 text-[13px]">
                    <dt class="text-[#444444]">Payment Time</dt>
                    <dd class="m-0 text-right font-semibold">{{ $paidAt }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 text-[13px]">
                    <dt class="text-[#444444]">Sender</dt>
                    <dd class="m-0 text-right font-semibold">{{ $summary->sender }}</dd>
                </div>
            </dl>
        </section>

        {{-- The browser's print dialog can save the page as a PDF --}}
        <div class="mt-5 grid gap-4 print:hidden">
            <button class="inline-flex min-h-12 items-center justify-center gap-2.5 rounded-[10px] border border-accent bg-white text-sm font-semibold text-accent hover:-translate-y-0.5" type="button" onclick="window.print()"><i class="fa-solid fa-download" aria-hidden="true"></i> Get PDF Receipt</button>
            <a class="inline-flex min-h-12 items-center justify-center rounded-[10px] bg-accent text-sm font-semibold text-white no-underline hover:-translate-y-0.5 hover:bg-accent-dark hover:text-white" href="{{ url('/') }}">Done</a>
        </div>
    </main>
@endsection
