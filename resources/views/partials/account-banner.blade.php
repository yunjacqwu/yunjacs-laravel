{{-- Banner of the account pages. Set $title and $text before including. --}}
<section class="flex h-[250px] flex-col items-center justify-center bg-cover bg-center px-5 text-center max-[600px]:h-[180px]" id="page-header" style="background-image: url({{ asset('img/account-banner.jpg') }})">
    <h2 class="m-0 mb-1.5 text-[56px] font-extrabold leading-[1.1] text-white max-[600px]:text-4xl">{{ $title }}</h2>
    <p class="m-0 text-lg leading-[1.22] font-bold text-white max-[600px]:text-sm">{{ $text }}</p>
</section>
