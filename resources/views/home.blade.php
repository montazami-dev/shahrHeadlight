@extends('app.document')

@section('title', 'فروشگاه شهر هدلایت')

@section('content')
<script>window.footerPhone = @json($setting['footerPhone'] ?? '');</script>
    <link rel="stylesheet" href="{{ asset('css/storyStyles.css') }}">

    @session('clearStorage')
        <script>
            localStorage.clear();
        </script>
    @endsession

    <div id="messageBox"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-[#f4e5da]
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           invisible opacity-0 -translate-y-4">
        {{-- <div
            class="w-10 h-10 shrink-0 rounded-xl bg-[#f4e5da]
                flex items-center justify-center text-[#ff8205]">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div> --}}

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-[#0a1220] text-center" id="messageTitle"></p>
        </div>

        <button type="button"
            onclick="this.closest('#messageBox').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-[#0a1220]/50 hover:bg-[#f4e5da] hover:text-[#0a1220] transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="contactMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-[#f4e5da]
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('contactMessage')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-[#f4e5da]
                flex items-center justify-center text-[#ff8205]">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-[#0a1220]">
                {{ session('contactMessage') }}
            </p>
           
        </div>

        <button type="button"
            onclick="this.closest('#contactMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-[#0a1220]/50 hover:bg-[#f4e5da] hover:text-[#0a1220] transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="setOrderMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-[#f4e5da]
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('clearStorage')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-[#f4e5da]
                flex items-center justify-center text-[#ff8205]">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-[#0a1220]">
                سفارش با موفقیت ثبت شد
            </p>
            <p class="text-xs text-[#0a1220]/60 mt-1">
                سفارش شما با موفقیت در سیستم ثبت گردید.
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#setOrderMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-[#0a1220]/50 hover:bg-[#f4e5da] hover:text-[#0a1220] transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div id="passwordUpdate"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-[#f4e5da]
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('success')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-[#f4e5da]
                flex items-center justify-center text-[#ff8205]">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-[#0a1220]">
                عملیات موفقیت‌آمیز بود
            </p>

            <p class="text-xs text-[#0a1220]/60 mt-1">
                {{ session('success') }}
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#passwordUpdate').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-[#0a1220]/50 hover:bg-[#f4e5da] hover:text-[#0a1220] transition">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>


    <main class="hh-home shh-shop w-full overflow-x-clip">

        {{-- HERO SLIDER: طراحی شهر هدلایت؛ منطق از اسکریپت #slider پایین صفحه --}}
        
    <style>
    /* افکت‌های حرکتی اسلایدر؛ چیدمان و ابعاد با کلاس‌های Tailwind کنترل می‌شوند. */
    #slider .slide > img { transition: scale 6s ease-out; }
    #slider .slide[data-active] > img { scale: 1.045; }

    #slider .slide[data-active] .slide-text > * {
        animation: hh-slider-rise .8s cubic-bezier(.2,.8,.2,1) both;
    }
    #slider .slide[data-active] .slide-text > :nth-child(2) { animation-delay: .15s; }
    #slider .slide[data-active] .slide-text > :nth-child(3) { animation-delay: .3s; }

    @keyframes hh-slider-rise {
        from { opacity: 0; transform: translateY(14px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (prefers-reduced-motion: reduce) {
        #slider *, #slider *::before, #slider *::after {
            animation: none !important;
            transition: none !important;
            scale: none !important;
        }
    }
    </style>
    <div class="mx-auto max-w-[1280px] px-2.5 pt-0 ">
        <section
            id="slider"
            aria-roledescription="carousel"
            aria-label="معرفی فروشگاه"
            class="group relative isolate touch-pan-y overflow-hidden rounded-2xl bg-[#030f1c] text-white shadow-sm
                h-[clamp(390px,105vw,460px)]
                min-[480px]:h-[420px]
                min-[640px]:h-[390px]
                min-[800px]:h-[clamp(270px,34vw,340px)]
                min-[1024px]:h-[clamp(300px,29vw,370px)]
                min-[1280px]:h-[360px]"
        >
            <!-- ================= SLIDE 1 ================= -->
            <article
            data-slide
            aria-label="اسلاید ۱ از ۳"
            class="slide invisible absolute inset-0 opacity-0
                    transition-[opacity,visibility] duration-700
                    data-[active]:visible data-[active]:opacity-100"
            >
            <img
                src="{{ asset('img/banner/headlightSlider1.webp') }}"
                alt="لامپ هدلایت و خودرو"
                class="absolute inset-x-0 bottom-0 h-[56%] w-full object-cover object-[62%_center]
                    min-[640px]:h-[62%] min-[800px]:inset-0 min-[800px]:h-full min-[800px]:object-[70%_center]
                    min-[1024px]:object-[72%_center]"
            />
            <!-- گرادیان موبایل -->
            <div
                class="absolute inset-0 min-[800px]:hidden
                    bg-[linear-gradient(to_bottom,#030f1c_0%,#030f1c_34%,rgba(3,15,28,.96)_43%,rgba(3,15,28,.35)_65%,transparent_78%)]"
                aria-hidden="true"
            ></div>

            <div class="slide-text absolute inset-x-0 top-5 z-[2] px-8 text-center
                        min-[480px]:top-6 min-[480px]:px-12
                        min-[640px]:top-6 min-[640px]:px-16
                        min-[800px]:inset-x-auto min-[800px]:left-[6%] min-[800px]:top-1/2
                        min-[800px]:w-[39%] min-[800px]:-translate-y-1/2 min-[800px]:px-0 min-[800px]:text-left
                        min-[1024px]:w-[36%] min-[1280px]:w-[34%]">
                <h1 class="text-[clamp(1.35rem,5.8vw,1.8rem)] font-black leading-[1.45] min-[480px]:text-3xl min-[640px]:text-[2rem] min-[800px]:text-[1.65rem] min-[1024px]:text-[2rem] min-[1280px]:text-[2.25rem]">
                درخشش بی‌نظیر،<br />
                <span class="text-[#ff8205]">رانندگی ایمن‌تر</span>
                </h1>
                <p class="mb-3 mt-1 text-xs leading-6 min-[480px]:text-sm min-[800px]:text-[13px] min-[1024px]:text-sm min-[1280px]:text-base">
                جدیدترین هدلایت و هالایت خودرو
                </p>
                <a
                href="{{ route('product.index') }}"
                class="inline-flex min-h-9 items-center justify-center gap-2 rounded-full
                        bg-[#ff8205] px-4 py-2 text-xs font-bold text-[#0a1220]
                        shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-lg active:scale-95
                        min-[480px]:px-5 min-[480px]:text-sm min-[800px]:min-h-10 min-[800px]:px-4 min-[800px]:text-xs
                        min-[1024px]:px-5 min-[1024px]:text-sm"
                >
                <svg class="size-4"><use href="#hh-cart-shopping" /></svg>
                مشاهده محصولات
                </a>
            </div>
            </article>

            <!-- ================= SLIDE 2 ================= -->
            <article
            data-slide
            aria-label="اسلاید ۲ از ۳"
            class="slide invisible absolute inset-0 opacity-0
                    transition-[opacity,visibility] duration-700
                    data-[active]:visible data-[active]:opacity-100"
            >
            <img
                src="{{ asset('img/banner/headlightSlider2.webp') }}"
                alt="لامپ هدلایت و خودرو"
                class="absolute inset-x-0 bottom-0 h-[56%] w-full object-cover object-[62%_center]
                    min-[640px]:h-[62%] min-[800px]:inset-0 min-[800px]:h-full min-[800px]:object-[70%_center]
                    min-[1024px]:object-[72%_center]"
            />
            <div
                class="absolute inset-0 min-[800px]:hidden
                    bg-[linear-gradient(to_bottom,#030f1c_0%,#030f1c_34%,rgba(3,15,28,.96)_43%,rgba(3,15,28,.35)_65%,transparent_78%)]"
                aria-hidden="true"
            ></div>

            <div class="slide-text absolute inset-x-0 top-5 z-[2] px-8 text-center
                        min-[480px]:top-6 min-[480px]:px-12
                        min-[640px]:top-6 min-[640px]:px-16
                        min-[800px]:inset-x-auto min-[800px]:left-[6%] min-[800px]:top-1/2
                        min-[800px]:w-[39%] min-[800px]:-translate-y-1/2 min-[800px]:px-0 min-[800px]:text-left
                        min-[1024px]:w-[36%] min-[1280px]:w-[34%]">
                <h1 class="text-[clamp(1.35rem,5.8vw,1.8rem)] font-black leading-[1.45] min-[480px]:text-3xl min-[640px]:text-[2rem] min-[800px]:text-[1.65rem] min-[1024px]:text-[2rem] min-[1280px]:text-[2.25rem]">
                پک‌های ویژه<br />
                <span class="text-[#ff8205]">شهر هدلایت</span>
                </h1>
                <p class="mb-3 mt-1 text-xs leading-6 min-[480px]:text-sm min-[800px]:text-[13px] min-[1024px]:text-sm min-[1280px]:text-base">
                انتخاب هوشمندانه با بهترین قیمت
                </p>
                <a
                href="{{ route('product.index') }}"
                class="inline-flex min-h-9 items-center justify-center gap-2 rounded-full
                        bg-[#ff8205] px-4 py-2 text-xs font-bold text-[#0a1220]
                        shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-lg active:scale-95
                        min-[480px]:px-5 min-[480px]:text-sm min-[800px]:min-h-10 min-[800px]:px-4 min-[800px]:text-xs
                        min-[1024px]:px-5 min-[1024px]:text-sm"
                >
                <svg class="size-4"><use href="#hh-cart-shopping" /></svg>
                مشاهده محصولات
                </a>
            </div>
            </article>

            <!-- ================= SLIDE 3 ================= -->
            <article
            data-slide
            aria-label="اسلاید ۳ از ۳"
            class="slide invisible absolute inset-0 opacity-0
                    transition-[opacity,visibility] duration-700
                    data-[active]:visible data-[active]:opacity-100"
            >
            <img
                src="{{ asset('img/banner/headlightSlider3.webp') }}"
                alt="لامپ هدلایت و خودرو"
                class="absolute inset-x-0 bottom-0 h-[56%] w-full object-cover object-[62%_center]
                    min-[640px]:h-[62%] min-[800px]:inset-0 min-[800px]:h-full min-[800px]:object-[70%_center]
                    min-[1024px]:object-[72%_center]"
            />
            <div
                class="absolute inset-0 min-[800px]:hidden
                    bg-[linear-gradient(to_bottom,#030f1c_0%,#030f1c_34%,rgba(3,15,28,.96)_43%,rgba(3,15,28,.35)_65%,transparent_78%)]"
                aria-hidden="true"
            ></div>

            <div class="slide-text absolute inset-x-0 top-5 z-[2] px-8 text-center
                        min-[480px]:top-6 min-[480px]:px-12
                        min-[640px]:top-6 min-[640px]:px-16
                        min-[800px]:inset-x-auto min-[800px]:left-[6%] min-[800px]:top-1/2
                        min-[800px]:w-[39%] min-[800px]:-translate-y-1/2 min-[800px]:px-0 min-[800px]:text-left
                        min-[1024px]:w-[36%] min-[1280px]:w-[34%]">
                <h1 class="text-[clamp(1.35rem,5.8vw,1.8rem)] font-black leading-[1.45] min-[480px]:text-3xl min-[640px]:text-[2rem] min-[800px]:text-[1.65rem] min-[1024px]:text-[2rem] min-[1280px]:text-[2.25rem]">
                رانندگی ایمن‌تر با<br />
                <span class="text-[#ff8205]">شهر هدلایت</span>
                </h1>
                <p class="mb-3 mt-1 text-xs leading-6 min-[480px]:text-sm min-[800px]:text-[13px] min-[1024px]:text-sm min-[1280px]:text-base">
                کیفیت، اعتماد، ماندگاری
                </p>
                <a
                href="{{ route('product.index') }}"
                class="inline-flex min-h-9 items-center justify-center gap-2 rounded-full
                        bg-[#ff8205] px-4 py-2 text-xs font-bold text-[#0a1220]
                        shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-lg active:scale-95
                        min-[480px]:px-5 min-[480px]:text-sm min-[800px]:min-h-10 min-[800px]:px-4 min-[800px]:text-xs
                        min-[1024px]:px-5 min-[1024px]:text-sm"
                >
                <svg class="size-4"><use href="#hh-cart-shopping" /></svg>
                مشاهده محصولات
                </a>
            </div>
            </article>

            <!-- ================= CONTROLS ================= -->
            <button
            type="button"
            data-prev
            aria-label="اسلاید قبلی"
            class="absolute top-1/2 z-10 grid size-8 -translate-y-1/2 place-items-center
                    rounded-full border border-white/50 bg-[#030f1c]/70 shadow-sm transition
                    hover:bg-[#ff8205] active:scale-90
                    right-2 min-[480px]:right-3 min-[800px]:right-4 min-[800px]:size-9"
            >
            <svg class="size-4"><use href="#hh-chevron-right" /></svg>
            </button>

            <button
            type="button"
            data-next
            aria-label="اسلاید بعدی"
            class="absolute top-1/2 z-10 grid size-8 -translate-y-1/2 place-items-center
                    rounded-full border border-white/50 bg-[#030f1c]/70 shadow-sm transition
                    hover:bg-[#ff8205] active:scale-90
                    left-2 min-[480px]:left-3 min-[800px]:left-4 min-[800px]:size-9"
            >
            <svg class="size-4"><use href="#hh-chevron-left" /></svg>
            </button>

            <!-- dots -->
            <div
            data-dots
            class="absolute inset-x-0 bottom-3 z-10 flex justify-center gap-2 min-[800px]:bottom-4"
            ></div>
        </section>
    </div>
        <svg xmlns="http://www.w3.org/2000/svg" class="hidden" aria-hidden="true">
            <symbol id="hh-cart-shopping" viewBox="0 0 640 512"><path fill="currentColor" d="M24-16C10.7-16 0-5.3 0 8S10.7 32 24 32l45.3 0c3.9 0 7.2 2.8 7.9 6.6l52.1 286.3c6.2 34.2 36 59.1 70.8 59.1L456 384c13.3 0 24-10.7 24-24s-10.7-24-24-24l-255.9 0c-11.6 0-21.5-8.3-23.6-19.7l-5.1-28.3 303.6 0c30.8 0 57.2-21.9 62.9-52.2L568.9 69.9C572.6 50.2 557.5 32 537.4 32l-412.7 0-.4-2c-4.8-26.6-28-46-55.1-46L24-16zM208 512a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm224 0a48 48 0 1 0 0-96 48 48 0 1 0 0 96z"/></symbol>
            <symbol id="hh-chevron-right" viewBox="0 0 320 512"><path fill="currentColor" d="M311.1 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L243.2 256 73.9 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></symbol>
            <symbol id="hh-chevron-left" viewBox="0 0 320 512"><path fill="currentColor" d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></symbol>
            <symbol id="hh-arrow-left" viewBox="0 0 512 512"><path fill="currentColor" d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 288 480 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-370.7 0 105.4-105.4c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z"/></symbol>
        </svg>

        <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800;900&display=swap" rel="stylesheet">
        {{-- استایل‌های طراحی شهر هدلایت (همه زیر .hh-home) --}}
        <style>
            .hh-home { background: #fcf4ee; color: #0a1220; font-family: Vazirmatn, Tahoma, sans-serif; padding-bottom: 1rem; }
            .hh-home :focus-visible { outline: 2px solid #ff8205; outline-offset: 2px; }
            .hh-wrap { max-width: 1280px; margin: 1rem auto 0; padding-inline: .75rem; }
            .hh-title { position: relative; display: inline-block; margin-bottom: .75rem; padding-bottom: .375rem; font-size: 1.25rem; font-weight: 800; }
            .hh-title::after { content: ""; position: absolute; bottom: 0; right: 0; width: 2.5rem; height: 2px; border-radius: 99px; background: #ff8205; transition: width .5s; }
            .hh-title:hover::after { width: 100%; }

            .hh-track { display: flex; min-width: 0; flex: 1; overflow-x: auto; scroll-snap-type: x proximity; scroll-behavior: smooth; scrollbar-width: none; }
            .hh-track > * { flex-shrink: 0; scroll-snap-align: start; }
            .hh-arrow { display: grid; place-items: center; width: 2.25rem; height: 2.25rem; flex-shrink: 0; border-radius: 99px; border: 1px solid #f4e5da; background: #fff; box-shadow: 0 1px 4px rgb(0 0 0 / .1); cursor: pointer; transition: .2s; }
            .hh-arrow:hover { background: #ff8205; color: #fff; }
            .hh-arrow:active { transform: scale(.9); }
            .hh-arrow[hidden] { display: none; }

            @media (min-width: 768px) { .hh-services > * + * { border-inline-start: 1px solid rgb(10 18 32 / .2); } }

            /* استوری */
            .hh-home .project-stories .main_story-card { display: flex; flex-direction: column; align-items: center; gap: .375rem; cursor: pointer; font-size: .75rem; font-weight: 700; }
            .hh-home .project-stories .main_story-ring { position: relative; width: 92px; height: 92px; padding: 4px; border: 2px solid #ff8205; border-radius: 99px; background: transparent; box-shadow: 0 4px 10px rgb(0 0 0 / .1); transition: scale .3s, box-shadow .3s; }
            .hh-home .project-stories .main_story-ring img { width: 100%; height: 100%; border-radius: 99px; object-fit: cover; }
            .hh-home .project-stories .main_story-ring::before { content: ""; position: absolute; inset: -7px; border-radius: 99px; background: conic-gradient(#ff8205, transparent 30%, #ff8205 55%, transparent 80%, #ff8205); -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2px)); mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2px)); opacity: 0; pointer-events: none; }
            .hh-home .project-stories .main_story-card:hover .main_story-ring { scale: 1.05; box-shadow: 0 6px 16px rgb(255 130 5 / .4); }
            .hh-home .project-stories .main_story-card:hover .main_story-ring::before { opacity: 1; animation: hh-spin 2s linear infinite; }
            @media (min-width: 768px) { .hh-home .project-stories .main_story-ring { width: 108px; height: 108px; } }

            /* دسته‌بندی */
            .hh-cats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; }
            .hh-cats > a:last-child:nth-child(odd) { grid-column: span 2; }
            @media (min-width: 768px) { .hh-cats { grid-template-columns: repeat(5, minmax(0, 1fr)); } .hh-cats > a:last-child:nth-child(odd) { grid-column: auto; } }

            /* ردیف کارت‌ها: اسکرول در موبایل، گرید در دسکتاپ */
            .hh-row { display: flex; min-width: 0; gap: .75rem; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; padding: .5rem .75rem 1rem; margin-inline: -.75rem; scroll-padding-inline: .75rem; }
            .hh-row > * { width: 68%; max-width: 16rem; flex-shrink: 0; scroll-snap-align: start; }
            @media (min-width: 640px) { .hh-row > * { width: 42%; } }
            @media (min-width: 1024px) {
                .hh-row { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); overflow: visible; margin-inline: 0; padding-inline: 0; padding-bottom: 0; }
                .hh-row > * { width: auto; max-width: none; }
                .hh-row.hh-packs { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            }
            .hh-card { border: 1px solid #f4e5da; border-radius: 1rem; background: #fcf4ee; padding: .75rem; box-shadow: 0 1px 3px rgb(0 0 0 / .06); transition: translate .3s, box-shadow .3s, border-color .3s; }
            .hh-card:hover { translate: 0 -6px; border-color: rgb(255 130 5 / .5); box-shadow: 0 16px 28px rgb(0 0 0 / .1); }

            /* دکمه خرید */
            .hh-cta-add { position: relative; overflow: hidden; background: linear-gradient(to left, #ff8205, #fbbf24); box-shadow: 0 4px 10px rgb(255 130 5 / .3); transition: box-shadow .3s, scale .2s; }
            .hh-cta-add::after { content: ""; position: absolute; inset-block: 0; left: -40%; width: 30%; transform: skewX(-20deg); background: linear-gradient(90deg, transparent, rgb(255 255 255 / .7), transparent); transition: left .6s; }
            .hh-cta-add:hover { box-shadow: 0 8px 18px rgb(255 130 5 / .5); }
            .hh-cta-add:hover::after { left: 120%; }
            .hh-cta-add:active { scale: .95; }

            /* ظاهر شدن هنگام اسکرول (فقط وقتی JS فعال است) */
            .hh-wait { opacity: 0; transform: translateY(24px); }
            .hh-reveal { transition: opacity .7s, transform .7s; }
            @keyframes hh-spin { to { rotate: 360deg; } }
            @keyframes rise { from { opacity: 0; transform: translateY(22px); } }
            @media (prefers-reduced-motion: reduce) { .hh-home *, .hh-home *::before, .hh-home *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; } }
        </style>

        {{-- STORIES --}}
        <span id="stories" class="block scroll-mt-20"></span>
        @if(count($main_stories)>0)
            <div class="hh-wrap">
                <h2 class="hh-title">استوری‌های ما</h2>
                <div class="flex items-center gap-2">
                    <button type="button" class="hh-arrow" data-hh-scroll="hh-storyTrack" data-hh-dir="1" aria-label="قبلی"><svg class="size-4"><use href="#hh-chevron-right"/></svg></button>
                    <div id="hh-storyTrack" class="hh-track gap-10 py-2" >
                @foreach($main_stories as $main_story)
                @if(count($main_story->story) >= 1)
                    <section class="project-stories">
                        <div class="main_story-card" onclick="openStory({{$main_story->id}})">
                            <div class="main_story-ring">
                                <img src="{{ asset('/storage/main_story/' . $main_story->img) }}" alt=" ">
                            </div>
                            <span >{{$main_story->title}}</span>
                        </div>
                    </section>
                    
                    <!-- Story Viewer -->
                    <div class="main_story-modal" id="storyModal">
                        
                        <div class="main_story-container">

                            <div class="main_story-progress" id="storyProgress"></div>

                        <div class="main_story-header">
                            <div class="main_story-user">
                                <img src="{{ asset('/storage/main_story/' . $main_story->img) }}" alt="لوگو">
                                <div>
                                    <strong id="storyTitle"> هنوان سایت </strong>
                                    <small id="storyTime">{{$main_story->summry}}</small>
                                </div>
                            </div>

                            <button class="main_story-close" onclick="closeStory()">×</button>
                        </div>

                        <div class="main_story-content">
                            <div class="main_story-background" id="storyBackground"></div>

                            <img id="storyImage" src="" alt=" ">
                                <video
                                    id="storyVideo"
                                    playsinline
                                    preload="auto"
                                    style="display:none; position:absolute; inset:0; width:100%; height:100%; object-fit:cover; z-index:1;">
                                </video>
                            <div class="main_story-caption">
                                <h3 id="storyCaption"></h3>
                                <p id="storyDescription"></p>
                            </div>
                            
                            <button class="main_story-prev" onclick="prevStory({{$main_story->id}})"></button>
                            <button class="main_story-next" onclick="nextStory({{$main_story->id}})"></button>
                        </div>
                        
                    </div>
                </div>
                    @endif
                @endforeach

                    </div>
                    <button type="button" class="hh-arrow" data-hh-scroll="hh-storyTrack" data-hh-dir="-1" aria-label="بعدی"><svg class="size-4"><use href="#hh-chevron-left"/></svg></button>
                </div>
            </div>
        @endif

        {{-- SERVICES --}}
        <div class="hh-wrap">
            <section id="خدمات" data-hh-reveal class="hh-services grid grid-cols-2 gap-y-5 rounded-2xl bg-[#f4e5da] py-4 text-center md:grid-cols-4">
                @for ($i = 1; $i <= 4; $i++)
                    <div class="group flex min-w-0 flex-col items-center gap-2 px-3">
                        <img src="{{ asset('storage/'.$setting['serviceImage'.$i]) }}" alt="" loading="lazy" class="size-15 object-contain transition duration-300 group-hover:-translate-y-1 group-hover:scale-110">
                        <h3 class="text-sm font-bold">{{ $setting['serviceTitle'.$i] }}</h3>
                        <p class="text-xs leading-5 text-[#0a1220]/60">{{ $setting['serviceSubTitle'.$i] }}</p>
                    </div>
                @endfor
            </section>
        </div>

        {{-- CATEGORIES --}}
        @if(count($categories) > 0)
            <div class="hh-wrap">
                <section id="category" data-hh-reveal class="scroll-mt-20">
                    <h2 class="hh-title">دسته بندی محصولات</h2>
                    <div class="hh-cats">
                        @foreach ($categories as $cat)
                            @if ($cat->title != 'بدون دسته بندی' && $cat->show_in_home==1)
                                <a href="{{ route('category.relatedProducts', $cat->id) }}"
                                    class="group relative block aspect-[321/170] overflow-hidden rounded-xl bg-[#030f1c] text-white transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                                    <img src="{{ asset('storage/' . ($cat->image ?? 'default.png')) }}" alt="{{ $cat->title }}" loading="lazy"
                                        class="size-full object-cover transition duration-700 group-hover:scale-110">
                                    <span class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-[#030f1c]/90 to-transparent"></span>
                                    <h3 class="absolute inset-x-9 bottom-2 truncate text-center text-sm font-bold">{{ $cat->title }}</h3>
                                    <span class="absolute bottom-2 left-2 grid size-7 place-items-center rounded-full bg-[#ff8205] text-[#0a1220] transition group-hover:-translate-x-1"><svg class="size-4"><use href="#hh-arrow-left"/></svg></span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </section>
            </div>
        @endif

        {{-- PACKS --}}
        <span id="packs" class="block scroll-mt-20"></span>
        @if(count($packs) > 0)
            <div class="hh-wrap">
                <section data-hh-reveal>
                    <h2 class="hh-title">پک‌های محصول</h2>
                    <div class="grid grid-cols-[minmax(0,1fr)] gap-1 lg:grid-cols-3 lg:gap-3">
                        <div id="hh-packGrid"
                            class="flex min-w-0 w-full gap-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none] py-2 px-3 pb-4 -mx-3 [scroll-padding-inline:.75rem] lg:col-span-2">

                            @foreach ($packs as $pack)
                                @if ($pack->show_in_home == 1)
                                    <a href="{{ route('pack.single', $pack->id) }}"
                                    class="hh-card group flex w-[68%] max-w-64 shrink-0 snap-start flex-col text-center sm:w-[42%]">

                                        <div class="aspect-square overflow-hidden rounded-xl bg-white">
                                            <img src="{{ asset('storage/' . ($pack->image ?? 'default.png')) }}"
                                                alt="{{ $pack->title }}"
                                                loading="lazy"
                                                class="size-full object-cover transition duration-500 group-hover:scale-110">
                                        </div>

                                        <h3 class="mt-2 truncate text-sm font-bold">{{ $pack->title }}</h3>

                                        <span class="mx-auto mt-2 grid size-7 place-items-center rounded-full bg-[#ff8205] transition group-hover:-translate-x-1">
                                            <svg class="size-4">
                                                <use href="#hh-arrow-left"/>
                                            </svg>
                                        </span>
                                    </a>
                                @endif
                            @endforeach

                        </div>
                        <div class="group relative min-h-52 overflow-hidden rounded-2xl bg-[#030f1c] text-white lg:my-2 lg:col-span-1">
                            <img src="{{ asset('img/shahr-headlight/promo-packs.jpg') }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover object-right transition duration-700 group-hover:scale-105">
                            <div class="relative mr-auto flex h-full min-h-52 w-[60%] flex-col items-center justify-center gap-3 p-3 text-center">
                                <h3 class="text-xl font-black xl:text-2xl">پک‌های ویژه <span class="text-[#ff8205]">شهر هدلایت</span></h3>
                                <p class="text-xs">انتخاب هوشمندانه با بهترین قیمت</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        @endif

        {{-- MIDDLE BANNER --}}
        <div class="hh-wrap !mt-8">
            <section data-reveal data-hh-reveal class="group relative overflow-hidden rounded-2xl bg-[#030f1c] text-white">
                <img src="{{ asset('img/shahr-headlight/banner-safe.jpg') }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover object-left opacity-40 transition duration-700 group-hover:scale-105 md:opacity-100">
                <div class="relative flex min-h-[104px] flex-col items-center justify-center gap-3 p-4 text-center md:block">
                    <div class="md:absolute md:left-[40%] md:top-1/2 md:w-[32%] md:-translate-y-1/2">
                        <h2 class="text-2xl font-black">رانندگی ایمن‌تر با <span class="text-[#ff8205]">شهر هدلایت</span></h2>
                        <p class="text-sm">کیفیت، اعتماد، ماندگاری</p>
                    </div>
                    <a href="{{ route('aboutUs.clientList') }}" class="inline-flex items-center gap-2 rounded-full bg-[#ff8205] px-5 py-2 text-sm font-bold text-[#0a1220] transition hover:shadow-lg md:absolute md:left-[75%] md:top-[calc(50%-18px)]">مشاهده راهنمای خرید<svg class="size-3"><use href="#hh-chevron-left"/></svg></a>
                </div>
            </section>
        </div>

        {{-- PRODUCTS --}}
        @if(count($newProducts) > 0)
            <div class="hh-wrap">
                <section id="products" data-hh-reveal class="scroll-mt-20">
                    <h2 class="hh-title">محصولات محبوب</h2>
                    <div class="hh-row">
                    @foreach ($newProducts as $product)
                        @php
                            $defaultValueIds = $product->default_value_ids ?? [];

                            $defaultFeatureValueId = !empty($defaultValueIds) ? end($defaultValueIds) : null;

                            // قیمت‌ها و موجودی (برای محصول ساده: خود محصول)
                            $displayPrimaryPrice = $product->primary_price;
                            $displaySpecialPrice = $product->secondary_price;
                            $displayThirdPrice = $product->third_price;
                            $displayCount = $product->count;

                            // محصول متغیر: قیمت و موجودی از خود ترکیب پیش‌فرض خوانده می‌شود
                            $featureTree = json_decode(json_encode($product->product_features ?? []), true) ?: [];
                            $defaultLeaf = null;
                            $defaultSelectedFeatures = [];

                            // مسیر کامل ویژگی‌های ترکیب پیش‌فرض را دقیقاً با ساختار سینگل می‌سازیم.
                            // cart.js این آرایه را از data-selected-features می‌خواند.
                            if (!empty($featureTree) && $defaultFeatureValueId) {
                                $findLeafWithPath = function ($features, $selectedPath = []) use (&$findLeafWithPath, $defaultFeatureValueId) {
                                    foreach ($features as $feature) {
                                        foreach (($feature['values'] ?? []) as $value) {
                                            $currentPath = $selectedPath;
                                            $currentPath[] = [
                                                'feature' => $feature['name'] ?? $feature['title'] ?? '',
                                                'value' => $value['name'] ?? $value['title'] ?? '',
                                                'id' => $value['id'] ?? null,
                                            ];

                                            $children = $value['children'] ?? [];

                                            if (empty($children)) {
                                                if ((string) ($value['id'] ?? '') === (string) $defaultFeatureValueId) {
                                                    return [
                                                        'leaf' => $value,
                                                        'path' => $currentPath,
                                                    ];
                                                }
                                            } else {
                                                $found = $findLeafWithPath($children, $currentPath);
                                                if ($found) return $found;
                                            }
                                        }
                                    }

                                    return null;
                                };

                                $defaultResult = $findLeafWithPath($featureTree);
                                if ($defaultResult) {
                                    $defaultLeaf = $defaultResult['leaf'];
                                    $defaultSelectedFeatures = $defaultResult['path'];
                                }
                            }

                            if ($defaultLeaf) {
                                $displayPrimaryPrice = $defaultLeaf['original_price'] ?? null;
                                $displaySpecialPrice = $defaultLeaf['special_price'] ?? null;
                                $displayThirdPrice = $defaultLeaf['third_price'] ?? null;
                                $displayCount = $defaultLeaf['count'] ?? 0;
                            }

                            // محصول متغیر بدون ترکیب پیش‌فرض: قیمتش مشخص نیست و مستقیم قابل خرید نیست
                            $needsSelection = !empty($featureTree) && !$defaultLeaf;

                            // قیمت نهایی قابل پرداخت
                            $hasThirdPrice = $displayThirdPrice !== null && $displayThirdPrice !== '';
                            $isFreeByThirdPrice = $hasThirdPrice && (float) $displayThirdPrice === 0.0;
                            $displayFinalPrice = $hasThirdPrice
                                ? (float) $displayThirdPrice
                                : (((float) $displaySpecialPrice > 0) ? $displaySpecialPrice : $displayPrimaryPrice);
                            $needsPriceInquiry = !$hasThirdPrice && (float) $displayFinalPrice <= 0;
                            // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) کمتر از آن باشد خط می‌خورد
                            $hasDiscountedPrice = !$needsPriceInquiry && (float) $displayPrimaryPrice > 0 && (float) $displayFinalPrice < (float) $displayPrimaryPrice;
                        @endphp

                        <div class="products hh-card group relative flex flex-col h-full text-center"
                            data-product-id="{{ $product->id }}">

                            <div class="relative">
                                @if ($hasDiscountedPrice)
                                    <span class="absolute top-0 right-0 z-10 rounded-bl-xl rounded-tr-xl bg-[#ff8205] px-3 py-0.5 text-xs font-bold text-white">
                                        @if ($hasThirdPrice) تخفیف ویژه @endif
                                        ٪{{ round((($displayPrimaryPrice - $displayFinalPrice) / $displayPrimaryPrice) * 100) }}
                                    </span>
                                @endif
                                <a href="{{ route('product.show', $product->id) }}">
                                    <div class="overflow-hidden rounded-xl bg-white">
                                        <img src="{{ asset('storage/' . ($product->image ?? 'default.png')) }}" alt="{{ $product->title }}"
                                            loading="lazy"
                                            class="hh-product-img w-full aspect-square object-cover group-hover:scale-110 transition duration-500">
                                    </div>
                                </a>

                                    @php
                                        $isFavorite = in_array(
                                            (int) $product->id,
                                            array_map('intval', $favoriteProductIds ?? []),
                                            true
                                        );
                                    @endphp

                                    <button type="button"
                                        class="favorite-btn absolute top-2 left-2 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-[#f4e5da] text-[#16306c]/60 shadow-md transition-all duration-200 hover:scale-110 disabled:cursor-wait disabled:opacity-60 active:scale-75"
                                        data-product-id="{{ $product->id }}"
                                        data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                                        data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                                        data-favorited="{{ $isFavorite ? '1' : '0' }}"
                                        aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">

                                        <svg class="favorite-icon h-5 w-5 transition-colors duration-200 {{ $isFavorite ? 'text-red-500' : 'text-[#16306c]/60' }}"
                                            viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                        </svg>
                                    </button>
                            </div>

                            <a href="{{ route('product.show', $product->id) }}">
                                <h3 class="mt-2 text-sm font-bold line-clamp-1">{{ $product->title }}</h3>
                                <h4 class="mt-1 text-xs leading-6 text-[#0a1220]/60 line-clamp-2 min-h-[48px]">{{ $product->summary }}</h4>
                            </a>

                            <div class="flex flex-wrap justify-center items-center gap-x-3 my-2 min-h-8">
                                @if ($isFreeByThirdPrice)
                                    @if ($hasDiscountedPrice)
                                        <del class="text-xs text-[#0a1220]/50">{{ number_format($displayPrimaryPrice) }}</del>
                                    @endif
                                    <span class="font-black text-emerald-700 text-sm">رایگان</span>
                                @elseif ($needsPriceInquiry)
                                    {{-- متن «جهت استعلام قیمت» فقط یک بار و روی دکمه نمایش داده می‌شود --}}
                                @elseif ($hasDiscountedPrice)
                                    <del class="text-xs text-[#0a1220]/50">{{ number_format($displayPrimaryPrice) }}</del>
                                    <span class="shh-price font-black text-[#ff8205] text-sm">
                                        {{ number_format($displayFinalPrice) }} <span class="text-xs">تومان</span>
                                    </span>
                                @else
                                    <span class="shh-price font-black text-[#ff8205] text-sm">
                                        {{ number_format($displayFinalPrice) }} <span class="text-xs">تومان</span>
                                    </span>
                                @endif

                            </div>

                            <div class="addToCartBtns mt-auto h-11 shrink-0" data-product-id="{{ $product->id }}"
                                data-count="{{ $displayCount }}" data-value-ids='@json($defaultValueIds)'
                                data-feature-value-id="{{ $defaultFeatureValueId }}"
                                data-selected-features='@json($defaultSelectedFeatures)'
                                data-original-price="{{ $displayPrimaryPrice }}"
                                data-special-price="{{ $displaySpecialPrice }}"
                                data-third-price="{{ $displayThirdPrice }}">

                                @if ($needsSelection)
                                    {{-- محصول متغیر بدون ترکیب پیش‌فرض: قیمت و موجودی بعد از انتخاب ویژگی مشخص می‌شود --}}
                                    <a href="{{ route('product.show', $product->id) }}"
                                        class="flex w-full h-full items-center justify-center rounded-full bg-[#f4e5da] text-xs font-bold text-[#0a1220]/80">
                                        انتخاب ویژگی
                                    </a>
                                @elseif ($needsPriceInquiry)
                                    <a href="tel:{{ $setting['footerPhone'] ?? '' }}"
                                        class="flex w-full h-full items-center justify-center rounded-full bg-[#f4e5da] text-xs font-bold text-[#0a1220]/80">
                                        استعلام قیمت
                                    </a>
                                @elseif ((int) $displayCount < 1)
                                    <button type="button" disabled
                                        class="flex w-full h-full items-center justify-center rounded-full bg-[#f4e5da] text-xs font-bold text-[#0a1220]/50 cursor-not-allowed">
                                        ناموجود
                                    </button>
                                @else
                                    <button type="button" onclick="addToCart(this)"
                                        class="hh-cta-add w-full h-full flex items-center justify-center gap-2 text-xs cursor-pointer rounded-full text-[#0a1220] font-bold">

                                        <svg class="size-4" aria-hidden="true"><use href="#hh-cart-shopping"/></svg>
                                        <span class="font-bold">افزودن به سبد خرید</span>

                                        {{-- <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7"
                                            viewBox="0 0 24 24">

                                            <path d="M3 3h2l2.5 12.5a2 2 0 002 1.5h8.8a2 2 0 002-1.6L22 8H6" />

                                        </svg> --}}

                                    </button>
                                @endif

                            </div>

                        </div>
                    @endforeach
                    </div>
                </section>
            </div>
        @endif

        {{-- BRANDS --}}
        @if(count($brands) > 0)
            <div class="hh-wrap">
                <section id="brands" data-hh-reveal>
                    <h2 class="hh-title">برندهای فروشگاه</h2>
                    <div class="flex items-center gap-2 rounded-2xl border border-[#f4e5da] p-2">
                        <button type="button" class="hh-arrow" data-hh-scroll="hh-brandTrack" data-hh-dir="1" aria-label="قبلی"><svg class="size-4"><use href="#hh-chevron-right"/></svg></button>
                        <div id="hh-brandTrack" class="hh-track gap-2 py-1">
                            @foreach ($brands as $brand)
                                @if ($brand->show_in_home == 1 && $brand->is_active == 1)
                                    <a href="{{ route('brand.relatedProducts',['brand'=>$brand->id]) }}" title="{{ $brand->title }}"
                                        class="group grid h-20 w-36 place-items-center rounded-xl border border-[#f4e5da] bg-white p-2 transition hover:border-[#ff8205] hover:shadow-md md:w-52">
                                        @if(!empty($brand->logo_path))
                                            <img src="{{ asset('storage/' . $brand->logo_path) }}" alt="{{ $brand->title }}" loading="lazy"
                                                class="h-8 max-w-full object-contain transition group-hover:scale-110">
                                        @else
                                            <span class="text-sm font-black">{{ $brand->title }}</span>
                                        @endif
                                    </a>
                                @endif
                            @endforeach
                        </div>
                        <button type="button" class="hh-arrow" data-hh-scroll="hh-brandTrack" data-hh-dir="-1" aria-label="بعدی"><svg class="size-4"><use href="#hh-chevron-left"/></svg></button>
                    </div>
                </section>
            </div>
        @endif

        {{-- CUSTOMER REVIEWS --}}
        @if(count($staticUsers) > 0)
            <div class="hh-wrap">
                <section id="reviews" data-hh-reveal>
                    <h2 class="hh-title">رضایت مشتریان</h2>
                    <div class="hh-track gap-3 pb-1">
                        @foreach ($staticUsers as $staticUser)
                            <figure class="w-64 rounded-xl border border-[#f4e5da] p-3 text-center transition hover:border-[#ff8205]/50 hover:shadow-md">
                                <div class="flex items-start gap-2 text-right">
                                    <img src="{{ asset('img/user.png') }}" alt="{{ $staticUser->name }}" loading="lazy" class="size-8 rounded-full object-cover">
                                    <blockquote class="min-h-12 text-xs leading-6 line-clamp-4">{{ $staticUser->message }}</blockquote>
                                </div>
                                <figcaption class="mt-2 text-xs font-bold">{{ $staticUser->name }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                </section>
            </div>
        @endif

        {{-- ABOUT BANNER --}}
        {{-- <section id="about" class="pb-8 sm:pb-10">

    <div class="relative mx-auto min-h-[150px] sm:min-h-[165px] w-[92%] max-w-[1440px] overflow-hidden rounded-2xl bg-[#fde6f1]">

        <img
            src="{{ asset('storage/'.$setting['secondBanner']) }}"
            alt="درباره شهرهدلایت"
            loading="lazy"
            class="absolute inset-0 h-full w-full object-cover object-left"
        >

        <div class="absolute inset-0 bg-gradient-to-l from-[#fde6f1] via-[#fde6f1]/95 to-transparent"></div>

        <div class="absolute right-0 top-0 z-10 flex h-full w-[52%] flex-col items-start justify-center gap-2 px-4 sm:px-8 text-right">

            <span class="text-xs font-bold text-[#16306c]/60">
                درباره شهرهدلایت
            </span>

            <h2 class="text-lg sm:text-2xl font-black leading-relaxed text-[#16306c]">
                {{ $setting['secondBannerTitle'] }}
            </h2>

            <p class="line-clamp-2 text-[10px] sm:text-xs leading-6 text-[#16306c]">
                {{ $setting['secondBannerSubtitle'] }}
            </p>

            <a href="{{ route('aboutUs.list') }}"
            class="mt-1 inline-flex items-center gap-2 rounded-lg bg-[#16306c] px-4 py-2 text-[10px] sm:text-xs font-bold text-white transition hover:bg-[#ec4899]">

                {{ $setting['secondBannerButton'] }}

                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>

            </a>
        </div>

    </div>
</section> --}}

    </main>
    <script>
        const contactMessage = document.getElementById('contactMessage')
        let timeout

        if (contactMessage && !contactMessage.classList.contains('invisible')) {
            setTimeout(() => {
                contactMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        
        const setOrderMessage = document.getElementById('setOrderMessage')

        function showMessage(content){
            document.getElementById('messageBox').classList.remove('invisible', 'opacity-0', '-translate-y-4')
            document.getElementById('messageTitle').innerText = content
            clearTimeout(timeout)
            timeout = setTimeout(()=>{
                document.getElementById('messageBox').classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }

        if (setOrderMessage && !setOrderMessage.classList.contains('invisible')) {
            setTimeout(() => {
                setOrderMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        // Favorite products: add / remove with AJAX
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.favorite-btn');

            if (!button || button.disabled) return;

            const isFavorite = button.dataset.favorited === '1';
            const url = isFavorite ? button.dataset.removeUrl : button.dataset.addUrl;
            const icon = button.querySelector('.favorite-icon');
            const previousIcon = icon.innerHTML;

            button.disabled = true;

            // نمایش لودر روی قلب
            icon.innerHTML = `
                <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" opacity=".25"></circle>
                <path d="M21 12a9 9 0 0 0-9-9" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"></path>
            `;
            icon.classList.add('animate-spin');

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',

                success: function (response) {
                    if (response.success) {
                        const newState = !isFavorite;

                        button.dataset.favorited = newState ? '1' : '0';
                        button.setAttribute('aria-pressed', newState ? 'true' : 'false');
                        button.setAttribute(
                            'aria-label',
                            newState ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول'
                        );

                        icon.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        `;

                        icon.setAttribute('fill', newState ? 'currentColor' : 'none');
                        icon.classList.toggle('text-red-500', newState);
                        icon.classList.toggle('text-[#16306c]/60', !newState);
                    } else {
                        icon.innerHTML = previousIcon;
                        // alert(response.message || 'عملیات انجام نشد.');
                        showMessage(response.message || 'عملیات انجام نشد.');
                    }
                },

                error: function (xhr) {
                    icon.innerHTML = previousIcon;
                    // alert(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                    showMessage(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                },

                complete: function () {
                    icon.classList.remove('animate-spin');
                    button.disabled = false;
                }
            });
        });

        const passwordUpdate = document.getElementById('passwordUpdate')

        if (passwordUpdate && !passwordUpdate.classList.contains('invisible')) {
            setTimeout(() => {
                passwordUpdate.classList.add(
                    'invisible',
                    'opacity-0',
                    '-translate-y-4'
                )
            }, 3000)
        }







    //////////////////////////////////////////        story section \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
        let datas 
        let id_main_story
        let currentStory = 0;
        let animationFrame;
        let startTime = 0;
        let elapsed = 0;
        let paused = false;
        const duration = 5000;
        const modal = document.getElementById("storyModal");
        const image = document.getElementById("storyImage");
        const video = document.getElementById("storyVideo");
        const background = document.getElementById("storyBackground");
        const progress = document.getElementById("storyProgress");

        function openStory(id) {
            $.ajax({
                url: "{{route('main_story.add_store')}}",
                type: "POST",
                dataType: "json",
                data: {'_token' : "{{csrf_token()}}" , 'id' : id},
                success: function(data){
                    datas = data
                    id_main_story = id
                    currentStory = 0;
                    modal.classList.add("active");
                    document.body.style.overflow = "hidden";
                    console.log(datas)
                    console.log(id_main_story)
                    showStory(data);
                }
            })
        }
        function closeStory() {
            cancelAnimationFrame(animationFrame);

            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;

            modal.classList.remove("active");
            document.body.style.overflow = "";
        }
        function showStory(data) {
            cancelAnimationFrame(animationFrame);
            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;
            paused = false;
            elapsed = 0;
            const story = data[currentStory];
            document.getElementById("storyTitle").textContent = story.title;
            document.getElementById("storyCaption").textContent = story.title;
            document.getElementById("storyDescription").textContent = story.summry;
            background.style.backgroundImage = `bg-[url("asset('storage/story/')")]` + story.path;
            console.log(background)
            progress.innerHTML = "";
            data.forEach((item, index) => {
                const bar = document.createElement("div");
                bar.className = "progress-item";

                const fill = document.createElement("div");
                fill.className = "progress-fill";

                if (index < currentStory) {
                    fill.style.width = "100%";
                }

                bar.appendChild(fill);
                progress.appendChild(bar);
            });
            if (story.format === "mp4") {
                image.style.display = "none";
                video.style.display = "block";
                video.controls = false;
                video.muted = false;
                video.src = `{{asset('storage/story')}}`+ '/' + story.path;
                video.load();
                // console.log(video.src)
                video.onloadedmetadata = () => {
                    if (!modal.classList.contains("active")) return;

                    video.play().then(() => {
                        startProgress(data);
                    }).catch(() => {
                        // اگر مرورگر پخش خودکار با صدا را مسدود کرد
                        video.controls = true;
                    });
                };

                video.onended = () => {
                    nextStory(data);
                };

            } else {
                console.log("img")
                video.style.display = "none";
                video.removeAttribute("src");
                video.load();

                image.style.display = "block";
                image.src = `{{asset('/storage/story')}}`+ '/' + story.path;
                console.log(image.src)
                startProgress(data);
            }
        }
        function startProgress(data) {
            paused = false;
            startTime = performance.now() - elapsed;

            function update(now) {
                if (paused || !modal.classList.contains("active")) return;

                let percentage;

                if (data[currentStory].format === "mp4") {
                    if (!video.duration || !isFinite(video.duration)) {
                        animationFrame = requestAnimationFrame(update);
                        return;
                    }

                    percentage = (video.currentTime / video.duration) * 100;

                } else {
                    elapsed = now - startTime;
                    percentage = (elapsed / duration) * 100;
                }

                const fill = progress.children[currentStory]
                    .querySelector(".progress-fill");

                fill.style.width = Math.min(percentage, 100) + "%";

                if (
                    data[currentStory].format !== "mp4" &&
                    elapsed >= duration
                ) {
                    nextStory();
                    return;
                }

                animationFrame = requestAnimationFrame(update);
            }

            animationFrame = requestAnimationFrame(update);
        }
        function nextStory() {

            if (currentStory < datas.length - 1) {
                currentStory++;
                showStory(datas);
            } else {
                closeStory();
            }

        }
        function prevStory() {

            if (currentStory > 0) {
                currentStory--;
                showStory(datas);
            }

        }
        function pauseStory() {

            if (paused) return;

            paused = true;
            cancelAnimationFrame(animationFrame);

            if (datas[currentStory].format === "mp4") {
                video.pause();
            } else {
                elapsed = performance.now() - startTime;
            }

        }
        function resumeStory() {

            if (!paused) return;

            if (datas[currentStory].format === "mp4") {

                video.play().then(() => {
                    startProgress(datas);
                }).catch(() => {});

            } else {

                paused = false;
                startProgress(datas);

            }

        }
        if(modal !== null){
            modal.addEventListener("mouseenter", () => {
                pauseStory()
            });
            modal.addEventListener("mouseleave", () => {
                resumeStory();
            });
        }

        document.addEventListener("keydown", (e) => {
            if (modal !== null && !modal.classList.contains("active")) return;

            if (e.key === "ArrowRight") prevStory(id_main_story);
            if (e.key === "ArrowLeft") nextStory(id_main_story);
            if (e.key === "Escape") closeStory();
        });

        // اتصال توابع به دکمه‌های HTML
        window.openStory = openStory;
        window.closeStory = closeStory;
        window.nextStory = nextStory;
        window.prevStory = prevStory;

        // اسلایدر قدیمی (.slides / .slide) حذف شد؛ ساختار فعلی صفحه با #slider و [data-slide] کنترل می‌شود.
        // حذف کد قدیمی از خطای null و توقف اجرای اسکریپت‌های بعدی جلوگیری می‌کند.
        // اسلایدر صفحه اصلی: منطق مستقل؛ سایر اسکریپت‌های پروژه بدون تغییر
        (() => {
            const slider = document.querySelector('#slider');
            if (!slider) return;

            const slides = [...slider.querySelectorAll('[data-slide]')];
            const dotsBox = slider.querySelector('[data-dots]');
            const nextButton = slider.querySelector('[data-next]');
            const prevButton = slider.querySelector('[data-prev]');
            if (!slides.length || !dotsBox || !nextButton || !prevButton) return;

            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let current = 0;
            let timer;

            const dots = slides.map((slide, index) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'h-2.5 w-2.5 rounded-full bg-white/60 shadow transition-all duration-300';
                button.setAttribute('aria-label', 'اسلاید ' + (index + 1));
                button.addEventListener('click', () => go(index));
                dotsBox.appendChild(button);
                return button;
            });

            function stop() {
                window.clearTimeout(timer);
            }

            function play() {
                stop();
                if (!reducedMotion && !document.hidden) {
                    timer = window.setTimeout(() => go(current + 1), 5500);
                }
            }

            function go(index) {
                current = (index + slides.length) % slides.length;

                slides.forEach((slide, slideIndex) => {
                    const active = slideIndex === current;
                    slide.toggleAttribute('data-active', active);
                    slide.inert = !active;
                });

                dots.forEach((dot, dotIndex) => {
                    const active = dotIndex === current;
                    dot.setAttribute('aria-current', active ? 'true' : 'false');
                    dot.classList.toggle('w-6', active);
                    dot.classList.toggle('bg-[#ff8205]', active);
                    dot.classList.toggle('bg-white/60', !active);
                });

                play();
            }

            nextButton.addEventListener('click', () => go(current + 1));
            prevButton.addEventListener('click', () => go(current - 1));
            slider.addEventListener('mouseenter', stop);
            slider.addEventListener('mouseleave', play);
            document.addEventListener('visibilitychange', () => document.hidden ? stop() : play());

            let startX = null;
            slider.addEventListener('pointerdown', event => {
                startX = event.clientX;
            });
            slider.addEventListener('pointerup', event => {
                if (startX === null) return;
                const distance = event.clientX - startX;
                if (Math.abs(distance) > 50) go(current + (distance > 0 ? 1 : -1));
                startX = null;
            });
            slider.addEventListener('pointercancel', () => {
                startX = null;
            });
            slider.addEventListener('keydown', event => {
                if (event.key === 'ArrowLeft') go(current + 1);
                if (event.key === 'ArrowRight') go(current - 1);
            });

            slider.querySelectorAll('img').forEach(image => {
                image.draggable = false;
            });

            go(0);
        })();

    </script>

    {{-- اسکریپت مستقل طراحی جدید؛ به اسکریپت بالا وابسته نیست و آن را تغییر نمی‌دهد --}}
    <script>
        (() => {
            const root = document.querySelector('.hh-home');
            if (!root) return;
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // فلش‌های استوری و برند: فقط اسکرول (ترتیب عناصر عوض نمی‌شود)
            const buttons = [...root.querySelectorAll('[data-hh-scroll]')];
            buttons.forEach(button => button.addEventListener('click', () => {
                const track = document.getElementById(button.dataset.hhScroll);
                const dir = Number(button.dataset.hhDir);
                const max = track.scrollWidth - track.clientWidth;
                const pos = Math.abs(track.scrollLeft);
                if (dir < 0 && pos >= max - 2) track.scrollTo({ left: 0 });
                else if (dir > 0 && pos <= 2) track.scrollTo({ left: -max });
                else track.scrollBy({ left: dir * track.clientWidth * 0.6 });
            }));
            const updateArrows = () => buttons.forEach(button => {
                const track = document.getElementById(button.dataset.hhScroll);
                button.hidden = track.scrollWidth - track.clientWidth <= 2;
            });
            updateArrows();
            window.addEventListener('load', updateArrows);
            window.addEventListener('resize', updateArrows);

            // ظاهر شدن سکشن‌ها هنگام اسکرول
            if (!reduced && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver(entries => entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.remove('hh-wait');
                    observer.unobserve(entry.target);
                }), { threshold: 0.05 });
                root.querySelectorAll('[data-hh-reveal]').forEach(section => {
                    section.classList.add('hh-reveal', 'hh-wait');
                    observer.observe(section);
                });
            }

            // پرواز عکس محصول به سمت دکمه سبد خرید هدر (#orderBasket)
            root.addEventListener('click', event => {
                const button = event.target.closest('.hh-cta-add, .addToCartBtns > [onclick^="addToCart"]');
                const target = document.getElementById('orderBasket');
                const image = button?.closest('.products')?.querySelector('.hh-product-img');
                if (reduced || !button || button.disabled || !target || !image) return;
                const from = image.getBoundingClientRect();
                const to = target.getBoundingClientRect();
                const ghost = image.cloneNode();
                ghost.removeAttribute('class');
                Object.assign(ghost.style, { position: 'fixed', left: from.left + 'px', top: from.top + 'px', width: from.width + 'px', height: from.height + 'px', zIndex: 80, pointerEvents: 'none', borderRadius: '12px' });
                document.body.append(ghost);
                const dx = to.left + to.width / 2 - (from.left + from.width / 2);
                const dy = to.top + to.height / 2 - (from.top + from.height / 2);
                ghost.animate([
                    { transform: 'none', opacity: 1 },
                    { transform: `translate(${dx}px, ${dy}px) scale(.08)`, opacity: .3 },
                ], { duration: 800, easing: 'cubic-bezier(.4,0,.2,1)' }).onfinish = () => ghost.remove();
            }, true);
        })();
    </script>
@endsection
