@extends('app.document')
@section('title')
شهر هدلایت | {{ $pack->title }}
@endsection
@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/shh-single.css') }}">
    <script src="{{ asset('js/shh-single.js') }}" defer></script>
    <div class="shh-single" dir="rtl">
    <div class="shh-progress"></div>
@php
    $packPrimary = (float) ($pack->primary_price ?? 0);
    $packSecondary = (float) ($pack->secondary_price ?? 0);
    $packHasThird = $pack->third_price !== null && $pack->third_price !== '';
    $packThird = $packHasThird ? (float) $pack->third_price : 0;
    // اولویت قیمت: قیمت سوم ← قیمت دوم ← قیمت اصلی؛ قیمت نهایی صفر یعنی استعلام قیمت
    $packFinal = $packHasThird ? $packThird : ($packSecondary > 0 ? $packSecondary : $packPrimary);
    $packFree = $packHasThird && $packThird == 0.0;
    $packNeedsInquiry = $packFinal <= 0;
    $packShowOld = !$packNeedsInquiry && $packPrimary > 0 && $packFinal < $packPrimary;
    $packPercent = $packShowOld ? (int) round((1 - $packFinal / $packPrimary) * 100) : 0;
    $packStock = (int) ($stock ?? 0);
    $packSaving = $packNeedsInquiry ? 0 : max(0, (float) ($itemsTotal ?? 0) - $packFinal);
@endphp
<script>window.footerPhone = @json($setting['footerPhone'] ?? '');</script>
<style>
    .cart_shdow {
        box-shadow: 0 0 3px 2px rgba(22,48,108,0.10);
    }

    .transition_fast {
        transition: all 0.2s ease;
    }

    .transition_normal {
        transition: all 0.3s ease;
    }

    .transition_slow {
        transition: all 0.5s ease;
    }
</style>

<div class="shh-pack w-11/12 mx-auto flex max-lg:flex-col gap-5 justify-start p-3 mt-24 bg-white"
    >
    <div class="shh-info shh-reveal lg:w-1/2 w-full lg:h-full flex flex-col gap-4 justify-start items-start max-lg:order-2">
        {{-- <span class="px-2 py-1 text-[#16306c] rounded-full bg-[#fde6f1] max-lg:text-sm">پک اقتصادی</span> --}}
        <div class="w-full h-20 flex gap-5 justify-start items-start">

            <div class="flex flex-col lg:gap-4 gap-2 justify-start items-start pt-1 pr-3 lg:pr-5">
                <h4 class="shh-title lg:text-xl text-lg font-bold text-[#16306c]">{{ $pack->title }}</h4>
                <p class="lg:text-sm text-xs text-[#16306c]/70">{{ $pack->summary }}</p>
            </div>
        </div>
        @if ($pack->description)
        <div class="lg:w-10/12 w-full max-xl:text-sm max-lg:text-xs max-lg:text-center leading-7">
            @if (strip_tags($pack->description) !== $pack->description)
                {!! $pack->description !!}
            @else
                {!! nl2br(e($pack->description)) !!}
            @endif
        </div>
        @endif
        {{-- <div
                class="w-full bg-[#f8f3fa] p-3 flex max-lg:grid max-lg:gap-3 max-lg:grid-cols-2 max-lg:grid-rows-2 lg:justify-between justify-start items-center rounded-xl">
                <div
                    class="lg:w-31/100 w-full lg:h-full flex max-lg:flex-col lg:gap-5 gap-3 justify-start items-center max-lg:col-span-2">
                    <div class="size-8 bg-[#16306c]"></div>
                    <div class="flex flex-col gap-2 justify-start lg:items-start items-center xl:text-sm text-xs font-bold">
                        <span>مناسب برای دانش آموزان</span>
                        <span>تمام مقاطع</span>
                    </div>
                </div>
                <span class="w-0.5 h-7/12 bg-[#fde6f1] max-lg:hidden"></span>
                <div class="lg:w-31/100 w-full lg:h-full flex max-lg:flex-col lg:gap-5 gap-3 justify-start items-center">
                    <div class="size-8 bg-[#16306c]"></div>
                    <div class="flex flex-col gap-2 justify-start lg:items-start items-center xl:text-sm text-xs font-bold">
                        <span>تضمین کیفیت</span>
                        <span>مخصولات</span>
                    </div>
                </div>
                <span class="w-0.5 h-7/12 bg-[#fde6f1] max-lg:hidden"></span>
                <div class="lg:w-31/100 w-full lg:h-full flex max-lg:flex-col lg:gap-5 gap-3 justify-start items-center">
                    <div class="size-8 bg-[#16306c]"></div>
                    <div class="flex flex-col gap-2 justify-start lg:items-start items-center xl:text-sm text-xs font-bold">
                        <span>تضمین کیفیت</span>
                        <span>مخصولات</span>
                    </div>
                </div>

            </div> --}}
        {{-- مشخصات کلی پک --}}
        <div class="w-full grid grid-cols-3 gap-3 text-center text-xs lg:text-sm">
            <div class="shh-stat bg-[#f8f3fa] rounded-xl p-3 flex flex-col gap-1">
                <span class="text-[#16306c]/70">تعداد اقلام</span>
                <span class="font-bold in-fa">{{ $totalQuantity }} عدد</span>
            </div>
            <div class="shh-stat bg-[#f8f3fa] rounded-xl p-3 flex flex-col gap-1">
                <span class="text-[#16306c]/70">وزن پک</span>
                <span class="font-bold in-fa">{{ $weightLabel }} کیلوگرم</span>
            </div>
            <div class="shh-stat bg-[#f8f3fa] rounded-xl p-3 flex flex-col gap-1">
                <span class="text-[#16306c]/70">ارزش اقلام جداگانه</span>
                <span class="font-bold in-fa">{{ number_format($itemsTotal) }} تومان</span>
            </div>
        </div>

        @if ($packSaving > 0)
        <div class="w-full bg-[#fde6f1] text-[#16306c] rounded-xl p-3 text-sm font-bold text-center">
            با خرید این پک
            <span class="in-fa">{{ number_format($packSaving) }}</span>
            تومان نسبت به خرید جداگانه صرفه‌جویی می‌کنید
        </div>
        @endif

        {{-- اقلام داخل پک --}}
        <div class="w-full flex flex-col gap-4 justify-start items-start">
            <div class="w-full flex gap-2 justify-start items-center">
                <h6 class="font-bold">اقلام همراه</h6>
                <span class="text-xs text-[#16306c]/70">(<span class="in-fa">{{ count($items) }}</span> قلم)</span>
            </div>

            <div class="w-full flex flex-col gap-3">
                @foreach ($items as $item)
                <div class="shh-item shh-reveal w-full flex items-center gap-3 bg-white rounded-xl p-2 lg:p-3"
            >

                    {{-- تصویر + تعداد --}}
                    <div class="relative w-16 h-16 lg:w-20 lg:h-20 shrink-0 flex justify-center items-center bg-[#eae6f4] rounded-lg">
                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['title'] }}"
                            class="max-w-full max-h-full rounded-lg">
                        <span class="absolute -top-2 -right-2 min-w-6 h-6 px-1.5 flex justify-center items-center rounded-full bg-[#16306c] text-white text-xs font-bold in-fa">
                            {{ $item['quantity'] }}×
                        </span>
                    </div>

                    {{-- عنوان و ویژگی‌ها --}}
                    <div class="flex-1 min-w-0 flex flex-col gap-1 text-sm max-lg:text-xs">
                        <span class="font-bold truncate">{{ $item['title'] }}</span>

                        @foreach ($item['attributes'] as $attribute)
                        <span class="flex items-center gap-1.5 text-[#16306c]/70 text-xs">
                            <span>{{ $attribute['feature'] }}:</span>
                            @if ($attribute['feature'] === 'رنگ' && preg_match('/^#[0-9a-fA-F]{3,8}$/', $attribute['value']))
                            <span class="inline-block w-4 h-4 rounded-full border border-[#fdb4d0]"
                                style="background-color: {{ $attribute['value'] }}"></span>
                            @else
                            <span class="font-medium">{{ $attribute['value'] }}</span>
                            @endif
                        </span>
                        @endforeach

                        <span class="text-xs text-[#16306c]/70">
                            تعداد در پک: <b class="in-fa">{{ $item['quantity'] }}</b> عدد
                            @if ($item['unit_weight'] > 0)
                            · وزن هر عدد: <b class="in-fa">{{ rtrim(rtrim(number_format($item['unit_weight'], 3, '.', ''), '0'), '.') }}</b> کیلوگرم
                            @endif
                        </span>
                    </div>

                    {{-- قیمت --}}
                    <div class="shrink-0 flex flex-col gap-1 items-end text-xs">
                        @if ($item['unit_price'] > 0)
                        <span class="text-[#16306c]/70">
                            قیمت واحد: <span class="in-fa">{{ number_format($item['unit_price']) }}</span> تومان
                        </span>
                        <span class="font-bold text-[#16306c] text-sm">
                            <span class="in-fa">{{ number_format($item['line_total']) }}</span> تومان
                        </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="w-full flex flex-col gap-5 justify-between items-center">
            <div class="w-full flex flex-col gap-2 justify-center items-end max-lg:order-1">
                @if ($packNeedsInquiry)
                    {{-- متن «جهت استعلام قیمت» فقط یک بار و روی دکمه نمایش داده می‌شود --}}
                @else
                    @if ($packShowOld)
                    <div class="flex gap-1 justify-start items-center">
                        <del class="flex gap-1 justify-start items-start text-xs text-[#16306c]/40">
                            <span class="in-fa">{{ number_format($packPrimary) }}</span>
                            <span>تومان</span>
                        </del>
                        <div class="flex gap-1 justify-start items-start bg-[#fde6f1] text-xs text-[#16306c] font-bold p-1 rounded-full">
                            <span class="in-fa">{{ $packPercent }} %</span>
                        </div>
                    </div>
                    @endif
                    @if ($packFree)
                    <div class="flex gap-1 justify-start items-start text-emerald-700 font-bold">
                        <span>رایگان</span>
                    </div>
                    @else
                    <div class="flex gap-1 justify-start items-start text-[#16306c] font-bold">
                        <span class="in-fa">{{ number_format($packFinal) }}</span>
                        <span>تومان</span>
                    </div>
                    @endif
                @endif
            </div>

            {{-- @if ($cart)
                <div class="w-full">
                    <div class="w-full px-2 h-full group cursor-pointer flex gap-2 justify-center items-center py-2.5 rounded-full bg-[#fdb4d0] text-[#16306c] font-bold transition-all duration-300 hover:bg-[#ec4899] hover:text-white disabled:hover:bg-[#fdb4d0] disabled:hover:text-[#16306c]" data-pack-id="{{ $pack->id }}}">
            <button onclick="setPackCount(this)" class="size-8 shrink-0 flex justify-center items-center rounded-full text-lg font-bold transition active:scale-75 bg-[#ec4899] text-white cursor-pointer" data-state="+">+</button>
            <input type="number" class="flex-1 min-w-0 bg-transparent text-sm text-center font-extrabold text-[#16306c] outline-none in-fa" readonly value="{{ $cart->quantity }}">
            <button onclick="setPackCount(this)" class="size-8 shrink-0 flex justify-center items-center rounded-full text-lg font-bold transition active:scale-75 bg-white text-[#ec4899] cursor-pointer" data-state="-">-</button>
        </div>
    </div>
    @else --}}
    <div class="w-full h-12 addPackToCartBtn" data-pack-id="{{ $pack->id }}" data-count="{{ $packStock }}" data-price="{{ (int) $packFinal }}"
        data-original-price="{{ $pack->primary_price ?? 0 }}"
        data-special-price="{{ $pack->secondary_price ?? '' }}"
        data-third-price="{{ $pack->third_price ?? '' }}">
        @if ($packNeedsInquiry)
        <a href="tel:{{ $setting['footerPhone'] ?? '' }}"
            class="w-full px-2 h-12 flex gap-2 justify-center items-center text-xs lg:text-sm rounded-full bg-[#fdb4d0] text-[#16306c] font-bold transition-all duration-300 hover:bg-[#ec4899] hover:text-white disabled:hover:bg-[#fdb4d0] disabled:hover:text-[#16306c]">
            استعلام قیمت
        </a>
        @elseif ($packStock < 1)
        <button type="button" disabled
            class="w-full px-2 h-12 flex justify-center items-center opacity-50 cursor-not-allowed text-xs lg:text-sm rounded-full bg-[#fdb4d0] text-[#16306c] font-bold transition-all duration-300 hover:bg-[#ec4899] hover:text-white disabled:hover:bg-[#fdb4d0] disabled:hover:text-[#16306c]">
            ناموجود
        </button>
        @else
        <button onclick="addPackToCart(this)" class="w-full px-2 h-12 cursor-pointer group flex gap-2 justify-center items-center rounded-full bg-[#fdb4d0] text-[#16306c] font-bold transition-all duration-300 hover:bg-[#ec4899] hover:text-white disabled:hover:bg-[#fdb4d0] disabled:hover:text-[#16306c]" data-pack-id="{{ $pack->id }}">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                    class="lg:size-4 size-3 fill-[#16306c] transition-all duration-300 group-hover:fill-white">
                    <path
                        d="M16 0H0V32H16 67.2l77.2 339.5 2.8 12.5H160 496h16V352H496 172.8l-14.5-64H496L566 64l10-32H542.5 100L95.6 12.5 92.8 0H80 16zm91.3 64H532.5l-60 192H151L107.3 64zM184 432a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm0 80a56 56 0 1 0 0-112 56 56 0 1 0 0 112zm248-56a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm80 0a56 56 0 1 0 -112 0 56 56 0 1 0 112 0z">
                    </path>
                </svg>
            </div>
            <span class="lg:text-sm text-[10px] text-[#16306c] font-bold transition-all duration-300 group-hover:text-white">افزودن به سبد خرید</span>
        </button>
        @endif
    </div>
    {{-- @endif --}}

</div>
</div>
<div class="shh-gallery shh-reveal lg:w-1/2 w-full lg:min-h-full flex flex-col lg:gap-10 gap-4 justify-start items-center max-lg:order-1">
    <div class="w-full flex flex-col lg:gap-4 gap-2 justify-start items-center">
        <div class="w-full xl:h-100 lg:h-80 h-55 bg-[#eae6f4] rounded-xl flex justify-center items-center"
            id="gallery_pack_single_primary_img">
            <img src="{{ asset('storage/'.($pack->image ?? 'default.png')) }}" alt=""
                class="min-w-6/12 max-w-full min-h-6/12 max-h-full rounded-xl">
        </div>
        @if (count($pack->gallery))
        <div
            class="w-full lg:h-24 h-17 flex gap-2 justify-start items-center overflow-x-auto py-2 [&::-webkit-scrollbar]:h-1.5  [&::-webkit-scrollbar-thumb]:bg-[#eae6f4]  [&::-webkit-scrollbar-thumb]:rounded-full">
            @foreach ($pack->gallery as $gallery)
            <div
                class="lg:min-w-20 lg:w-20 min-w-13 w-13 h-full bg-white rounded-xl flex justify-center items-center gallery_pack_single">
                <img src="{{ asset('storage/'.($gallery->image ?? 'default.png')) }}" alt="" class="w-full max-h-full rounded-xl">
            </div>
            @endforeach
        </div>
        @endif
    </div>
    {{-- <div class="w-full xl:h-35 lg:h-30 h-25 bg-[#eae6f4] rounded-xl flex justify-center items-center relative">
                <div class="absolute lg:top-5 top-2 lg:left-3 left-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                        class="lg:size-5 size-3 fill-[#16306c]">
                        <path
                            d="M149.6 234.4c20.9-6.7 43.2-10.4 66.4-10.4h80c13.3 0 24 10.7 24 24s-10.7 24-24 24H216c-25.4 0-49.5 5.6-71 15.7C152.7 351 206.6 400 271.9 400h.1l.8 0 .1 0C370.2 399.5 464 299.7 464 156.6c0-12.8-.8-25.3-2.3-37.5C437 134.9 407.6 144 376 144l-104 0c-57.6 0-106.3 38.1-122.4 90.4zM96.4 260.1C102.5 168.5 178.8 96 272 96l104 0c28.7 0 54.8-10.8 74.6-28.5c.7-.6 1.4-1.3 2.1-1.9c6.6-6.2 12.5-13.2 17.4-20.9c1.6-2.5 3.2-5.1 4.6-7.8c3.5-6.5 13.6-6.8 16.2 .1c1.3 3.5 2.5 7 3.7 10.6c2.9 8.9 5.5 17.9 7.8 27.2c.5 1.9 .9 3.8 1.3 5.6c5.4 24.3 8.3 49.8 8.3 76.2C512 317.1 405.1 447.3 273 448l-1 0c-81.7 0-150.4-55.7-170.2-131.2C68.7 347.5 48 391.3 48 440v16c0 13.3-10.7 24-24 24s-24-10.7-24-24V440c0-75.1 38.3-141.2 96.4-179.9z" />
                    </svg>
                </div>
                <p class="font-bold xl:text-xl lg:text-lg text-sm text-center text-[#16306c]">"هر کتاب ، بک قدم به سوی
                    آینده ای روشن تر است"</p>
            </div> --}}
</div>
</div>




<script>
    let gallery_pack_single_primary_img = document.getElementById('gallery_pack_single_primary_img')
    let gallery_pack_single = document.querySelectorAll('.gallery_pack_single')
    gallery_pack_single.forEach((item) => {
        item.addEventListener('click', function() {
            let src = item.children[0].getAttribute('src')
            gallery_pack_single_primary_img.children[0].setAttribute('src', src)
        })
    })
    let packId = "{{ $pack->id }}"
</script>
<script src="{{ asset('js/singlePack.js') }}"></script>
    </div>
@endsection