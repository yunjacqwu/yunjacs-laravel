@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <section class="flex h-[250px] flex-col items-center justify-center bg-cover bg-center px-5 text-center max-[600px]:h-[180px]" style="background-image: url({{ asset('img/b1.jpg') }})">
        <h2 class="m-0 mb-1.5 text-[56px] font-extrabold leading-[1.1] text-white max-[600px]:text-4xl">#let’s_talk</h2>
        <p class="m-0 text-lg leading-[1.22] font-bold text-white max-[600px]:text-sm">LEAVE A MESSAGE. We love to hear from you!</p>
    </section>

    <main class="mx-auto w-[min(1170px,100%-40px)] pt-[78px] pb-20 max-[900px]:pt-[70px]">
        <section>
            <span class="block text-lg font-bold leading-6">get in touch</span>
            <h2 class="m-0 mt-[35px] max-w-[800px] text-[44px] font-extrabold leading-[49px] text-ink max-[900px]:text-[30px] max-[900px]:leading-[38px]">Visit one of our agency locations or contact us today</h2>
        </section>

        <h3 class="m-0 mt-[84px] text-xl font-bold leading-[26px] text-ink">Leave a message</h3>

        <section class="mt-[22px] box-border rounded-lg border border-line bg-white py-[39px] pl-[55px] pr-[45px] pt-[60px] shadow-[0_2px_6px_rgba(0,0,0,0.04)] max-[900px]:px-5 max-[900px]:pt-10 max-[900px]:pb-[30px]">
            <h2 class="m-0 text-[40px] font-extrabold leading-[48px] text-ink max-[900px]:text-[28px] max-[900px]:leading-9">We love to hear from you</h2>

            {{-- Belum ada penerima pesan. Sama seperti versi lama: pesan tidak disimpan atau dikirim. --}}
            <form class="mt-[27px]" method="post" action="" onsubmit="event.preventDefault()">
                <div class="h-[54px] border-b border-[#dcdcdc]"><input class="block h-[53px] w-full border-0 bg-transparent px-[35px] font-sans text-[17px] text-ink outline-none" type="text" placeholder="Your Name" aria-label="Your Name"></div>
                <div class="h-[54px] border-b border-[#dcdcdc]"><input class="block h-[53px] w-full border-0 bg-transparent px-[35px] font-sans text-[17px] text-ink outline-none" type="email" placeholder="E-mail" aria-label="E-mail"></div>
                <div class="h-[54px] border-b border-[#dcdcdc]"><input class="block h-[53px] w-full border-0 bg-transparent px-[35px] font-sans text-[17px] text-ink outline-none" type="text" placeholder="Subject" aria-label="Subject"></div>

                <div class="relative mt-[19px] -ml-[9px] box-border h-[213px] w-[1076px] max-w-[calc(100%+9px)] rounded-lg bg-white shadow-[0_0_10px_rgba(0,0,0,0.12)]">
                    <textarea class="block box-border h-full w-full resize-none rounded-lg border-0 bg-transparent px-[43px] py-5 font-sans text-[17px] text-ink outline-none" placeholder="Your Message" aria-label="Your Message"></textarea>
                    <button class="hover-btn absolute bottom-3.5 right-4 h-[50px] w-[137px] cursor-pointer rounded-md border-0 bg-accent font-sans text-[17px] font-bold text-white hover:bg-accent-dark max-[900px]:right-3" type="submit">Submit</button>
                </div>
            </form>
        </section>

        <section class="mt-[50px] flex items-start justify-between gap-10 max-[900px]:flex-col">
            <div class="box-border w-[520px] pt-[15px] max-[900px]:w-full">
                <h3 class="m-0 text-[22px] font-extrabold leading-7 text-ink">Head Office</h3>
                <ul class="m-0 mt-7 list-none p-0">
                    <li class="mb-[22px] flex items-start text-[17px] leading-6"><i class="fa-solid fa-location-dot box-border w-[49px] flex-none pl-2.5 text-xl leading-6" aria-hidden="true"></i><span>Jl. H. Alim No.59, RT.002/RW.002, Larangan Sel., Kec. Larangan, Kota Tangerang, Banten 15154</span></li>
                    <li class="mb-[22px] flex items-start text-[17px] leading-6"><i class="fa-solid fa-phone box-border w-[49px] flex-none pl-2.5 text-xl leading-6" aria-hidden="true"></i><span>+62 812-3456-7890</span></li>
                    <li class="mb-[22px] flex items-start text-[17px] leading-6"><i class="fa-solid fa-clock box-border w-[49px] flex-none pl-2.5 text-xl leading-6" aria-hidden="true"></i><span>Monday to Saturday: 9.00am to 16.00pm</span></li>
                </ul>
            </div>

            <div class="h-[300px] w-[600px] max-w-full flex-none overflow-hidden rounded-lg max-[900px]:w-full">
                <iframe class="block h-full w-full" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d991.5370156977594!2d106.72980850118005!3d-6.244210081199828!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f1e5451f4c11%3A0x6e6cf29270b0cc18!2srumah%20pepri!5e0!3m2!1sid!2sid!4v1719071465847!5m2!1sid!2sid" width="600" height="300" style="border: 0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map of our head office"></iframe>
            </div>
        </section>
    </main>
@endsection
