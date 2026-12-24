<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <script src="{{ asset('js/jquery.js') }}"></script>
    <link rel="shortcut icon" href="{{ asset('logo/faveicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <style>
        .ellipsis-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* ---------- طراحی شهر هدلایت ---------- */
        html { scroll-behavior: smooth; }
        body { font-family: "Vazirmatn", Tahoma, sans-serif; }
        @keyframes rise { from { opacity: 0; transform: translateY(22px); } }
        @keyframes drawer-in { from { clip-path: circle(0 at calc(100% - 44px) 62px); } to { clip-path: circle(160% at calc(100% - 44px) 62px); } }
        @keyframes item-in { from { opacity: 0; translate: 40px 0; } }

        /* بلور روی لایه‌ی جدا تا کشوی fixed داخل هدر به هم نریزد */
        #headerMenu { position: relative; }
        #headerMenu::before { content: ""; position: absolute; inset: 0; z-index: -1; background: rgb(252 244 238 / .95); backdrop-filter: blur(8px); transition: box-shadow .3s; }
        #mainHeader.scrolled #headerMenu::before { box-shadow: 0 10px 15px -3px rgb(0 0 0 / .1); }

        .nav-link { position: relative; padding-block: .5rem; transition: color .3s; }
        .nav-link::after { content: ""; position: absolute; inset-inline: 0; bottom: 0; height: 2px; border-radius: 99px; background: #ff8205; transform: scaleX(0); transform-origin: right; transition: transform .3s; }
        .nav-link:hover, .nav-link.current { color: #ff8205; }
        .nav-link:hover::after, .nav-link.current::after { transform: scaleX(1); }

        #account_pupup_item { transform-origin: top left; }
        #account_pupup_item.invisible:not(.group:hover > *) { transform: translateY(-8px) scale(.95); }

        #hamburgerMenu:not(.invisible) > div { animation: drawer-in .6s cubic-bezier(.7,0,.2,1) both; }
        #hamburgerMenu:not(.invisible) .drawer-item { animation: item-in .4s calc(var(--i) * 60ms + 150ms) both; }
        #hamburgerMenu summary::-webkit-details-marker { display: none; }

        /* سبد خرید کشویی */
        #mainHeader .cart-drawer { position: fixed; top: 0; bottom: 0; left: 0; width: 20rem; max-width: 100%; height: 100dvh; margin: 0; transform: translateX(-100%); transition: all .3s; z-index: 70; }
        #mainHeader .cart-drawer.open { transform: none; visibility: visible !important; opacity: 1 !important; }
        #orderBasket > span:empty { display: none; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/shh-shop.css') }}">
    <title>@yield('title')</title>
    <script>
        let url = "{{ url('/') }}/"
        let api = "{{ url('api/') }}/"
        let imgPath = "{{ asset('storage/') }}/"
        let flag = "{{ Auth::check() }}"
        let userId = null;
        let user = null
        let routeIsCart = "{{ Route::is('cart.list') }}"
        let orderBasket = document.getElementById('orderBasket')
        let localProducts = JSON.parse(localStorage.getItem('headlightcityajabshirproducts') || '[]')
        let localPacks = JSON.parse(localStorage.getItem('headlightcityajabshirpacks') || '[]')
        if (flag) {
            userId = "{{ Auth::id() }}"
            user = "{{ Auth::user() }}"
        }
    </script>
</head>

<body class="select-none {{ Route::is('home') ? 'bg-[#fcf4ee] text-[#0a1220] antialiased' : '' }}">
    <div id="progress" class="fixed inset-x-0 top-0 z-[10000] h-[3px] origin-right bg-gradient-to-l from-[#ff8205] to-amber-300" style="scale: 0 1"></div>
    <svg xmlns="http://www.w3.org/2000/svg" class="hidden">
<symbol id="truck-fast" viewBox="0 0 640 512"><path fill="currentColor" d="M64 96c0-35.3 28.7-64 64-64l288 0c35.3 0 64 28.7 64 64l0 32 50.7 0c17 0 33.3 6.7 45.3 18.7L621.3 192c12 12 18.7 28.3 18.7 45.3L640 384c0 35.3-28.7 64-64 64l-3.3 0c-10.4 36.9-44.4 64-84.7 64s-74.2-27.1-84.7-64l-102.6 0c-10.4 36.9-44.4 64-84.7 64s-74.2-27.1-84.7-64l-3.3 0c-35.3 0-64-28.7-64-64l0-48-40 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l112 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L24 240c-13.3 0-24-10.7-24-24s10.7-24 24-24l176 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L24 144c-13.3 0-24-10.7-24-24S10.7 96 24 96l40 0zM576 288l0-50.7-45.3-45.3-50.7 0 0 96 96 0zM256 424a40 40 0 1 0 -80 0 40 40 0 1 0 80 0zm232 40a40 40 0 1 0 0-80 40 40 0 1 0 0 80z"/></symbol>
<symbol id="shield-halved" viewBox="0 0 512 512"><path fill="currentColor" d="M256 0c4.6 0 9.2 1 13.4 2.9L457.8 82.8c22 9.3 38.4 31 38.3 57.2-.5 99.2-41.3 280.7-213.6 363.2-16.7 8-36.1 8-52.8 0-172.4-82.5-213.1-264-213.6-363.2-.1-26.2 16.3-47.9 38.3-57.2L242.7 2.9C246.9 1 251.4 0 256 0zm0 66.8l0 378.1c138-66.8 175.1-214.8 176-303.4l-176-74.6 0 0z"/></symbol>
<symbol id="headset" viewBox="0 0 448 512"><path fill="currentColor" d="M224 64c-79 0-144.7 57.3-157.7 132.7 9.3-3 19.3-4.7 29.7-4.7l16 0c26.5 0 48 21.5 48 48l0 96c0 26.5-21.5 48-48 48l-16 0c-53 0-96-43-96-96l0-64C0 100.3 100.3 0 224 0S448 100.3 448 224l0 168.1c0 66.3-53.8 120-120.1 120l-87.9-.1-32 0c-26.5 0-48-21.5-48-48s21.5-48 48-48l32 0c26.5 0 48 21.5 48 48l0 0 40 0c39.8 0 72-32.2 72-72l0-20.9c-14.1 8.2-30.5 12.8-48 12.8l-16 0c-26.5 0-48-21.5-48-48l0-96c0-26.5 21.5-48 48-48l16 0c10.4 0 20.3 1.6 29.7 4.7-13-75.3-78.6-132.7-157.7-132.7z"/></symbol>
<symbol id="chevron-down" viewBox="0 0 448 512"><path fill="currentColor" d="M201.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 338.7 54.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></symbol>
<symbol id="chevron-left" viewBox="0 0 320 512"><path fill="currentColor" d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></symbol>
<symbol id="chevron-right" viewBox="0 0 320 512"><path fill="currentColor" d="M311.1 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L243.2 256 73.9 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></symbol>
<symbol id="magnifying-glass" viewBox="0 0 512 512"><path fill="currentColor" d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376C296.3 401.1 253.9 416 208 416 93.1 416 0 322.9 0 208S93.1 0 208 0 416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/></symbol>
<symbol id="user" viewBox="0 0 448 512"><path fill="currentColor" d="M224 248a120 120 0 1 0 0-240 120 120 0 1 0 0 240zm-29.7 56C95.8 304 16 383.8 16 482.3 16 498.7 29.3 512 45.7 512l356.6 0c16.4 0 29.7-13.3 29.7-29.7 0-98.5-79.8-178.3-178.3-178.3l-59.4 0z"/></symbol>
<symbol id="cart-shopping" viewBox="0 0 640 512"><path fill="currentColor" d="M24-16C10.7-16 0-5.3 0 8S10.7 32 24 32l45.3 0c3.9 0 7.2 2.8 7.9 6.6l52.1 286.3c6.2 34.2 36 59.1 70.8 59.1L456 384c13.3 0 24-10.7 24-24s-10.7-24-24-24l-255.9 0c-11.6 0-21.5-8.3-23.6-19.7l-5.1-28.3 303.6 0c30.8 0 57.2-21.9 62.9-52.2L568.9 69.9C572.6 50.2 557.5 32 537.4 32l-412.7 0-.4-2c-4.8-26.6-28-46-55.1-46L24-16zM208 512a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm224 0a48 48 0 1 0 0-96 48 48 0 1 0 0 96z"/></symbol>
<symbol id="xmark" viewBox="0 0 384 512"><path fill="currentColor" d="M55.1 73.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L147.2 256 9.9 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192.5 301.3 329.9 438.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.8 256 375.1 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192.5 210.7 55.1 73.4z"/></symbol>
<symbol id="house" viewBox="0 0 512 512"><path fill="currentColor" d="M277.8 8.6c-12.3-11.4-31.3-11.4-43.5 0l-224 208c-9.6 9-12.8 22.9-8 35.1S18.8 272 32 272l16 0 0 176c0 35.3 28.7 64 64 64l288 0c35.3 0 64-28.7 64-64l0-176 16 0c13.2 0 25-8.1 29.8-20.3s1.6-26.2-8-35.1l-224-208zM240 320l32 0c26.5 0 48 21.5 48 48l0 96-128 0 0-96c0-26.5 21.5-48 48-48z"/></symbol>
<symbol id="lightbulb" viewBox="0 0 384 512"><path fill="currentColor" d="M292.9 384c7.3-22.3 21.9-42.5 38.4-59.9 32.7-34.4 52.7-80.9 52.7-132.1 0-106-86-192-192-192S0 86 0 192c0 51.2 20 97.7 52.7 132.1 16.5 17.4 31.2 37.6 38.4 59.9l201.7 0zM288 432l-192 0 0 16c0 44.2 35.8 80 80 80l32 0c44.2 0 80-35.8 80-80l0-16zM184 112c-39.8 0-72 32.2-72 72 0 13.3-10.7 24-24 24s-24-10.7-24-24c0-66.3 53.7-120 120-120 13.3 0 24 10.7 24 24s-10.7 24-24 24z"/></symbol>
<symbol id="table-cells-large" viewBox="0 0 448 512"><path fill="currentColor" d="M384 96l-128 0 0 128 128 0 0-128zm64 128l0 192c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96C0 60.7 28.7 32 64 32l320 0c35.3 0 64 28.7 64 64l0 128zM64 288l0 128 128 0 0-128-128 0zm128-64l0-128-128 0 0 128 128 0zm64 64l0 128 128 0 0-128-128 0z"/></symbol>
<symbol id="box-open" viewBox="0 0 640 512"><path fill="currentColor" d="M560.3 237.2c10.4 11.8 28.3 14.4 41.8 5.5 14.7-9.8 18.7-29.7 8.9-44.4l-48-72c-2.8-4.2-6.6-7.7-11.1-10.2L351.4 4.7c-19.3-10.7-42.8-10.7-62.2 0L88.8 116c-5.4 3-9.7 7.4-12.6 12.8L27.7 218.7c-12.6 23.4-3.8 52.5 19.6 65.1l33 17.7 0 53.3c0 23 12.4 44.3 32.4 55.7l176 99.7c19.6 11.1 43.5 11.1 63.1 0l176-99.7c20.1-11.4 32.4-32.6 32.4-55.7l0-117.5zm-240-9.8L170.2 144 320.3 60.6 470.4 144 320.3 227.4zm-41.5 50.2l-21.3 46.2-165.8-88.8 25.4-47.2 161.7 89.8z"/></symbol>
<symbol id="circle-play" viewBox="0 0 512 512"><path fill="currentColor" d="M0 256a256 256 0 1 1 512 0 256 256 0 1 1 -512 0zM188.3 147.1c-7.6 4.2-12.3 12.3-12.3 20.9l0 176c0 8.7 4.7 16.7 12.3 20.9s16.8 4.1 24.3-.5l144-88c7.1-4.4 11.5-12.1 11.5-20.5s-4.4-16.1-11.5-20.5l-144-88c-7.4-4.5-16.7-4.7-24.3-.5z"/></symbol>
<symbol id="id-badge" viewBox="0 0 384 512"><path fill="currentColor" d="M64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-384c0-35.3-28.7-64-64-64L64 0zm96 352l64 0c44.2 0 80 35.8 80 80 0 8.8-7.2 16-16 16L96 448c-8.8 0-16-7.2-16-16 0-44.2 35.8-80 80-80zm-24-96a56 56 0 1 1 112 0 56 56 0 1 1 -112 0zM152 64l80 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-80 0c-13.3 0-24-10.7-24-24s10.7-24 24-24z"/></symbol>
<symbol id="right-from-bracket" viewBox="0 0 512 512"><path fill="currentColor" d="M505 273c9.4-9.4 9.4-24.6 0-33.9L361 95c-6.9-6.9-17.2-8.9-26.2-5.2S320 102.3 320 112l0 80-112 0c-26.5 0-48 21.5-48 48l0 32c0 26.5 21.5 48 48 48l112 0 0 80c0 9.7 5.8 18.5 14.8 22.2s19.3 1.7 26.2-5.2L505 273zM160 96c17.7 0 32-14.3 32-32s-14.3-32-32-32L96 32C43 32 0 75 0 128L0 384c0 53 43 96 96 96l64 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-64 0c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32l64 0z"/></symbol>
</svg>

    <!-- نوار بالا -->
    <div class="bg-[#030f1c] text-xs text-white">
        <div class="mx-auto flex h-8 max-w-[1280px] items-center justify-between px-6">
            <p class="flex items-center gap-2"><svg class="size-4"><use href="#truck-fast"/></svg>ارسال سریع به سراسر کشور</p>
            <div class="hidden items-center gap-10 sm:flex">
                <p class="flex items-center gap-2"><svg class="size-4"><use href="#shield-halved"/></svg>ضمانت اصالت کالا</p>
                <span class="h-4 w-px bg-white/40"></span>
                <p class="flex items-center gap-2"><svg class="size-4"><use href="#headset"/></svg>پشتیبانی ۲۴ ساعته</p>
            </div>
        </div>
    </div>

    <header id="mainHeader" class="sticky top-0 z-[9999] {{ Route::is('home') ? '' : '-mb-20' }}">
        @if(!empty($setting['topBanner']))
            <a href="{{ $setting['topBannerLink'] ?? '#' }}" class="hidden w-full items-center justify-center lg:flex" id="topBanner">
                <img src="{{ asset('storage/' . ( isset($setting['topBanner']) ? $setting['topBanner'] : 'default.png' )) }}" class="w-full max-h-20 object-cover" alt="">
            </a>
        @endif

        <div id="headerMenu" class="w-full text-[#0a1220]">
            <section class="relative mx-auto flex {{ Route::is('home') ? 'h-[80px]' : 'h-20' }} max-w-[1280px] items-center gap-4 px-6">
                <button type="button" id="openHamburgerMenu" onclick="hamburger_menu('open')" aria-label="باز کردن منو" class="group grid size-10 shrink-0 place-items-center rounded-xl bg-[#030f1c] shadow-lg transition active:scale-90 lg:hidden">
                    <span class="flex w-5 flex-col items-start gap-1"><i class="h-0.5 w-5 rounded-full bg-white transition-all group-hover:w-3"></i><i class="h-0.5 w-3.5 rounded-full bg-[#ff8205] transition-all group-hover:w-5"></i><i class="h-0.5 w-5 rounded-full bg-white transition-all group-hover:w-2.5"></i></span>
                </button>

                <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-2 text-base md:text-lg"><img src="{{ !empty($setting['logo']) ? asset('storage/' . $setting['logo']) : asset('img/shahr-headlight/logo-mark.svg') }}" alt="شهر هدلایت" class="size-20 md:size-30 object-contain transition duration-500 group-hover:-rotate-6 group-hover:scale-110"></a>

                <nav id="desktopMenu" class="mx-auto hidden items-center gap-6 whitespace-nowrap text-sm font-bold lg:flex xl:gap-9">
                    <a href="{{ route('home') }}" class="nav-link {{ Route::is('home') ? 'current' : '' }}">صفحه اصلی</a>
                    <a href="{{ route('product.index') }}#products" class="nav-link">محصولات</a>
                    <a href="{{ route('category.index') }}#packs" class="nav-link">دسته‌بندی‌ها</a>
                    <a href="{{ route('brand.index') }}#packs" class="nav-link">برندها</a>
                    <a href="{{ route('contactUs.create') }}" class="nav-link {{ Route::is('contactUs.*') ? 'current' : '' }}">تماس با ما</a>
                    <a href="{{ route('aboutUs.clientList') }}" class="nav-link {{ Route::is('aboutUs.*') ? 'current' : '' }}">درباره ما</a>
                </nav>

                <div id="herobutton" class="mr-auto flex shrink-0 items-center gap-3 lg:mr-0">
                    <form action="{{ route('search.page') }}" method="GET" class="hidden h-9 w-48 items-center gap-2 rounded-full bg-[#f4e5da] px-4 transition-all focus-within:ring-2 focus-within:ring-[#ff8205] md:flex lg:w-40 xl:w-64">
                        <button type="submit" aria-label="جستجو"><svg class="size-4"><use href="#magnifying-glass"/></svg></button>
                        <input type="text" name="title" class="w-full min-w-0 bg-transparent text-sm outline-none" placeholder="جستجو در محصولات...">
                    </form>
                    <button type="button" class="grid size-9 place-items-center rounded-full transition hover:bg-[#f4e5da] md:hidden" onclick="search_pupup('open')" aria-label="جستجو"><svg class="size-5"><use href="#magnifying-glass"/></svg></button>

                    <div class="group relative block cursor-pointer" onclick="account_pupup('open')">
                    <span class="grid size-9 place-items-center rounded-full transition hover:bg-[#f4e5da] group-hover:bg-[#ff8205] group-hover:text-white"><svg class="size-5"><use href="#user"/></svg></span>
                    <div id="account_pupup_item" class="invisible absolute left-0 top-9 z-[60] w-52 rounded-2xl border border-[#f4e5da] bg-white p-2 text-sm font-bold text-[#0a1220] opacity-0 shadow-2xl transition-all duration-300 group-hover:visible group-hover:opacity-100">
                        <a @if (!Auth::check()) href="{{ route('login') }}" @else href="{{ route('user.profile') }}" @endif class="flex w-full items-center gap-3 rounded-xl p-2 transition-all hover:bg-[#fcf4ee] hover:pr-3">
                            <span class="grid size-8 place-items-center rounded-lg bg-[#f4e5da] text-[#ff8205]"><svg class="size-4"><use href="#id-badge"/></svg></span>
                            @if (!Auth::check()) ورود به حساب @else حساب کاربری @endif
                        </a>
                        @if (Auth::check())
                            <a href="{{ route('logout') }}" class="flex w-full items-center gap-3 rounded-xl p-2 transition-all hover:bg-[#fcf4ee] hover:pr-3 text-red-600">
                                <span class="grid size-8 place-items-center rounded-lg bg-red-50"><svg class="size-4"><use href="#right-from-bracket"/></svg></span>
                                خروج از حساب
                            </a>
                        @endif
                    </div>
                </div>

                    <div class="relative @if(Route::is('checkout')) hidden @endif">
                    <button type="button" class="relative block cursor-pointer" id="orderBasket" aria-label="سبد خرید">
                        <svg class="size-6"><use href="#cart-shopping"/></svg>
                        <span class="absolute -left-2 -top-2 flex size-5 items-center justify-center rounded-full bg-[#ff8205] text-[11px] font-bold text-white"></span>
                    </button>
                    <div class="cart-drawer invisible opacity-0 hover:visible hover:opacity-100">
                        <div class="flex h-full flex-col bg-[#fcf4ee] p-4 text-[#0a1220] shadow-2xl">
                            <div class="mb-3 flex items-center justify-between">
                                <h2 class="font-extrabold">سبد خرید</h2>
                                <button type="button" data-cart-close aria-label="بستن"><svg class="size-5"><use href="#xmark"/></svg></button>
                            </div>
                            <div class="parentHeaderCarts flex w-full flex-1 flex-col gap-2 overflow-y-auto pl-1" style="scrollbar-width: thin;"></div>
                            <div class="mt-3 hidden w-full text-center" id="cartLink">
                                <a href="{{ route('cart.list') }}" class="block w-full rounded-full bg-[#ff8205] px-5 py-2 text-sm font-bold text-[#0a1220] transition hover:shadow-lg">مشاهده سبد خرید</a>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </section>
        </div>

        <!-- منوی همبرگری موبایل -->
        <div id="hamburgerMenu" class="invisible fixed right-0 top-0 z-[70] h-dvh w-full bg-black/50 opacity-0 transition-all duration-300 lg:hidden" onclick="hamburger_menu('close')">
            <div class="relative flex h-dvh w-[86%] max-w-sm translate-x-full flex-col overflow-y-auto bg-[#030f1c] p-5 text-sm font-bold text-white transition-all duration-300 ease-in-out" onclick="event.stopPropagation()">
                <div class="mb-5 flex items-center justify-between">
                    <a href="{{ route('home') }}" class="group flex items-center gap-2 text-lg"><img src="{{ !empty($setting['logo']) ? asset('storage/' . $setting['logo']) : asset('img/shahr-headlight/logo-mark.svg') }}" alt="شهر هدلایت" class="size-11 object-contain transition duration-500 group-hover:-rotate-6 group-hover:scale-110"><span class="whitespace-nowrap font-black text-white">شهر <span class="text-[#ff8205]">هدلایت</span></span></a>
                    <button type="button" onclick="hamburger_menu('close')" class="grid size-10 place-items-center rounded-full bg-white/10 transition duration-300 hover:rotate-90 hover:bg-[#ff8205]" aria-label="بستن منو"><svg class="size-4"><use href="#xmark"/></svg></button>
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('home') }}" class="drawer-item flex items-center gap-3 rounded-2xl p-2 transition-colors hover:bg-white/10" style="--i:2" onclick="hamburger_menu('close')"><span class="grid size-10 place-items-center rounded-xl bg-white/10 text-[#ff8205]"><svg class="size-4"><use href="#house"/></svg></span>صفحه اصلی<svg class="mr-auto size-3 opacity-40"><use href="#chevron-left"/></svg></a>
                    <a href="{{ route('product.index') }}#packs" class="drawer-item flex items-center gap-3 rounded-2xl p-2 transition-colors hover:bg-white/10" style="--i:5" onclick="hamburger_menu('close')"><span class="grid size-10 place-items-center rounded-xl bg-white/10 text-[#ff8205]"><svg class="size-4"><use href="#box-open"/></svg></span>محصولات<svg class="mr-auto size-3 opacity-40"><use href="#chevron-left"/></svg></a>
                    <a href="{{ route('category.index') }}#packs" class="drawer-item flex items-center gap-3 rounded-2xl p-2 transition-colors hover:bg-white/10" style="--i:5" onclick="hamburger_menu('close')"><span class="grid size-10 place-items-center rounded-xl bg-white/10 text-[#ff8205]"><svg class="size-4"><use href="#box-open"/></svg></span>دسته بندی ها<svg class="mr-auto size-3 opacity-40"><use href="#chevron-left"/></svg></a>
                    <a href="{{ route('brand.index') }}#packs" class="drawer-item flex items-center gap-3 rounded-2xl p-2 transition-colors hover:bg-white/10" style="--i:5" onclick="hamburger_menu('close')"><span class="grid size-10 place-items-center rounded-xl bg-white/10 text-[#ff8205]"><svg class="size-4"><use href="#box-open"/></svg></span>برند ها<svg class="mr-auto size-3 opacity-40"><use href="#chevron-left"/></svg></a>
                    <a href="{{ route('contactUs.create') }}" class="drawer-item flex items-center gap-3 rounded-2xl p-2 transition-colors hover:bg-white/10" style="--i:7" onclick="hamburger_menu('close')"><span class="grid size-10 place-items-center rounded-xl bg-white/10 text-[#ff8205]"><svg class="size-4"><use href="#headset"/></svg></span>تماس با ما<svg class="mr-auto size-3 opacity-40"><use href="#chevron-left"/></svg></a>
                    <a href="{{ route('aboutUs.clientList') }}" class="drawer-item flex items-center gap-3 rounded-2xl p-2 transition-colors hover:bg-white/10" style="--i:8" onclick="hamburger_menu('close')"><span class="grid size-10 place-items-center rounded-xl bg-white/10 text-[#ff8205]"><svg class="size-4"><use href="#id-badge"/></svg></span>درباره ما<svg class="mr-auto size-3 opacity-40"><use href="#chevron-left"/></svg></a>
                </nav>
                <div class="drawer-item mt-auto rounded-2xl bg-gradient-to-l from-[#ff8205] to-amber-400 p-4 text-[#0a1220]" style="--i:9">
                    <p class="flex items-center gap-2"><svg class="size-5"><use href="#headset"/></svg>پشتیبانی ۲۴ ساعته</p>
                    <p class="mt-1 text-xs font-medium">برای انتخاب هدلایت مناسب کمک می‌گیرید؟</p>
                </div>
            </div>
        </div>

        <!-- Existing mobile search popup -->
        <div id="search_pupup_item_close" class="invisible fixed right-0 top-0 z-[80] h-dvh w-full bg-black/50 opacity-0 transition-all duration-300" onclick="search_pupup('close')"></div>
        <div id="search_pupup_item" class="fixed right-0 top-0 z-[90] flex h-0 w-full items-start justify-center overflow-y-hidden bg-[#fcf4ee] transition-all duration-300">
            <div class="flex w-11/12 items-center justify-between pt-6 max-sm:flex-col max-sm:items-start max-sm:gap-4">
                <button type="button" onclick="search_pupup('close')" class="cursor-pointer text-2xl text-gray-700" aria-label="بستن جستجو">×</button>
                <form action="{{ route('search.page') }}" method="GET" class="flex w-10/12 items-center justify-center max-sm:w-full">
                    @csrf
                    <div class="flex w-full items-center justify-between rounded-full bg-[#f4e5da] px-4 py-1 focus-within:ring-2 focus-within:ring-[#ff8205]">
                        <input type="text" name="title" class="h-full w-full bg-transparent text-sm outline-none" placeholder="جستجو">
                        <button type="submit" class="flex size-10 cursor-pointer items-center justify-center" aria-label="جستجو">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-4 fill-[#ff8205]"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 0 0 0 288z"/></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div id="account_pupup_close" class="invisible fixed right-0 top-0 z-[55] h-dvh w-full opacity-0 transition-all duration-300" onclick="account_pupup('close')"></div>
        <div id="cartOverlay" class="invisible fixed inset-0 z-[65] bg-black/50 opacity-0 transition-all"></div>
    </header>

<script>
(() => {
    const header = document.getElementById('mainHeader');
    const progress = document.getElementById('progress');
    const onScroll = () => {
        header.classList.toggle('scrolled', scrollY > 40);
        const max = document.documentElement.scrollHeight - innerHeight;
        progress.style.scale = `${max ? scrollY / max : 0} 1`;
    };
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    const button = document.getElementById('orderBasket');
    const drawer = button.nextElementSibling;
    const overlay = document.getElementById('cartOverlay');
    const setCart = (open) => {
        drawer.classList.toggle('open', open);
        // تا cart.js در باز شدن بعدی لیست را از LocalStorage دوباره بسازد
        if (!open) drawer.classList.add('invisible', 'opacity-0');
        overlay.classList.toggle('invisible', !open);
        overlay.classList.toggle('opacity-0', !open);
    };
    button.addEventListener('click', () => { if (!routeIsCart) setCart(true); });
    drawer.querySelector('[data-cart-close]').addEventListener('click', () => setCart(false));
    overlay.addEventListener('click', () => setCart(false));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && setCart(false));
})();
</script>
<script>
(() => {
    const overlay = document.getElementById('hamburgerMenu');
    if (!overlay) return;

    const drawer = overlay.firstElementChild;
    const openButton = document.getElementById('openHamburgerMenu');
    if (!drawer) return;

    let closeTimer = null;

    const openMenu = () => {
        if (closeTimer) {
            clearTimeout(closeTimer);
            closeTimer = null;
        }

        overlay.classList.remove('invisible');
        overlay.classList.remove('opacity-0');
        overlay.classList.add('opacity-100');
        drawer.classList.remove('translate-x-full');
        drawer.classList.add('translate-x-0');

        if (openButton) openButton.setAttribute('aria-expanded', 'true');
    };

    const closeMenu = () => {
        if (closeTimer) clearTimeout(closeTimer);

        drawer.classList.remove('translate-x-0');
        drawer.classList.add('translate-x-full');
        overlay.classList.remove('opacity-100');
        overlay.classList.add('opacity-0');

        if (openButton) openButton.setAttribute('aria-expanded', 'false');

        closeTimer = setTimeout(() => {
            overlay.classList.add('invisible');
            closeTimer = null;
        }, 300);
    };

    // سازگاری با onclickهای موجود در همین فایل
    window.hamburger_menu = (action) => {
        if (action === 'open') openMenu();
        if (action === 'close') closeMenu();
    };

    // کلیک داخل کشو نباید به لایه بیرونی منتقل شود
    drawer.addEventListener('click', (event) => event.stopPropagation());

    // بستن منو با کلید Escape
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !overlay.classList.contains('invisible')) {
            closeMenu();
        }
    });
})();
</script>
