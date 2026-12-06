@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    @include('partials.account-banner', ['title' => '#Profile', 'text' => 'Set your profile for detail identity'])

    @php($hasAddress = filled($user->address))
    @php($place = trim($user->city.', '.$user->province.' '.$user->postal_code, ', '))

    <main class="grid grid-cols-[312px_minmax(0,1fr)] items-start gap-6 px-[4.1667%] pt-12 pb-16 max-[1000px]:grid-cols-1 max-[1000px]:px-5 max-[1000px]:pt-8">
        @include('partials.account-nav', ['active' => 'profile'])

        <div class="grid min-w-0 grid-cols-[minmax(0,1fr)] gap-5">
            <div class="grid grid-cols-[536fr_422fr] items-stretch gap-[25px] max-[700px]:grid-cols-[minmax(0,1fr)]">
                <section class="flex min-h-[278px] flex-col items-center rounded-lg border border-line bg-white px-6 pt-[31px] pb-8 text-center" aria-label="Profile">
                    @if (filled($user->avatar))
                        <img class="h-[120px] w-[120px] rounded-full object-cover" src="{{ asset('uploads/avatars/'.$user->avatar) }}" alt="">
                    @else
                        <span class="inline-flex h-[120px] w-[120px] items-center justify-center rounded-full bg-accent text-[52px] font-bold text-white" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    @endif
                    <h2 class="mt-2.5 mb-[3px] break-words text-[22px] font-medium leading-[27px]">{{ $user->name }}</h2>
                    <p class="mb-[11px] text-sm leading-5 text-[#858585]">{{ $user->role === 'admin' ? 'Admin' : 'Customer' }}</p>
                    <a class="mt-auto text-[17px] font-semibold text-accent no-underline hover:text-accent-dark hover:underline" href="{{ route('settings') }}">Edit Profile</a>
                </section>

                <section class="flex min-h-[278px] flex-col rounded-lg border border-line bg-white px-[31px] pt-[30px] pb-8" aria-label="Billing address">
                    <p class="text-xs leading-[15px] uppercase tracking-[0.04em] text-[#8f8f8f]">Billing Address</p>
                    <h2 class="mt-[17px] mb-[7px] break-words text-xl font-medium leading-7">{{ $billName }}</h2>
                    @if ($hasAddress)
                        <p class="mb-[9px] text-sm leading-[21px] text-[#777]">{{ $user->address }}@if ($place !== '')<br>{{ $place }}@endif</p>
                    @else
                        <p class="mb-[9px] text-sm leading-[21px] text-[#777]">No billing address saved yet.</p>
                    @endif
                    <p class="mb-1.5 break-words text-[17px] leading-6 text-[#2a2a2a]">{{ $billEmail }}</p>
                    <p class="mb-1.5 break-words text-[17px] leading-6 text-[#2a2a2a]">{{ $billPhone }}</p>
                    <a class="mt-auto self-start text-[17px] font-semibold text-accent no-underline hover:text-accent-dark hover:underline" href="{{ route('settings') }}#billing">{{ $hasAddress ? 'Edit Address' : 'Add Address' }}</a>
                </section>
            </div>

            <section class="rounded-lg border border-line bg-white" aria-labelledby="recent-title">
                <header class="flex items-center justify-between pr-6">
                    <h2 class="px-6 pt-4 pb-[18px] text-[19.5px] font-medium leading-[27px]" id="recent-title">Recet Order History</h2>
                    <a class="font-bold text-accent no-underline hover:text-accent-dark hover:underline" href="{{ route('orders') }}">View All</a>
                </header>
                @include('partials.order-table', ['orders' => $orders])
            </section>
        </div>
    </main>
@endsection
