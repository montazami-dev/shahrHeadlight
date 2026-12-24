@extends('app.document')
@section('title', 'شهر هدلایت | سبد خرید')
@section('content')
        <div class="shh-shop shh-cart">
        <nav class="shh-crumb max-w-5xl mx-auto px-4" aria-label="مسیر صفحه">
            <a href="{{ route('home') }}">صفحه اصلی</a><span aria-hidden="true">/</span><span>سبد خرید</span>
        </nav>

        <!-- Main -->
        <main class="max-w-5xl mx-auto px-4 py-4 lg:py-8">
            <h1 class="shh-title text-lg lg:text-2xl font-bold text-gray-800 mb-3 lg:mb-6">سبد خرید</h1>

            <div class="shh-cart-grid grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-3" id="cartItemsBlock">
                 
                </div>

                <!-- Summary -->
               
                <aside class="lg:col-span-1 hidden" id="totalBlock">
                    <div class="shh-panel shh-summary bg-white rounded-2xl p-5 shadow-sm border border-gray-100 lg:sticky lg:top-24">
                        <h2 class="font-bold text-gray-800 mb-4">خلاصه سفارش</h2>

                        <div class="space-y-2.5 text-sm discountBlock hidden">
                           
                                <div class="flex justify-between text-emerald-600">
                                    <span>تخفیف</span>
                                    <span class="in-fa" id="discountEl">0</span>
                                </div>
                          
                        </div>

                        <div class="border-t border-dashed border-gray-200 my-4"></div>

                        <div class="flex justify-between items-center mb-5">
                            <span class="font-bold text-gray-700">مبلغ قابل پرداخت</span>
                            <div class="text-left">
                                <p class="font-bold text-lg text-gray-900 in-fa" id="totalPriceEl">0</p>
                                <p class="text-xs text-gray-400">تومان</p>
                            </div>
                        </div>
                        
                        <a href="{{ route('checkout') }}"
                            class="shh-cta w-full block text-center bg-gray-900 hover:bg-gray-800 text-white font-medium py-3 rounded-xl transition">
                            تکمیل خرید
                        </a>
                       
                    </div>
                </aside>
            

            </div>
        </main>
        </div>
        <script>
                window.currentPage = 'cart'
                window.footerPhone = @json($setting['footerPhone'] ?? '');
        </script>
<script src="{{ asset('js/cartPage.js') }}"></script>
@endsection
        