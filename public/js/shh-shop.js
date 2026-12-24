// افکت‌های ظاهری Home، Header، سبد خرید و Checkout
// هیچ عملیات افزودن/حذف/تغییر تعداد اینجا انجام نمی‌شود؛ آن‌ها در cart.js هستند.
(() => {
    if (window.shhShopReady) return;
    window.shhShopReady = true;

    const KEYS = ['headlightcityajabshirproducts', 'headlightcityajabshirpacks'];
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const basket = document.getElementById('orderBasket');
    const badge = basket?.querySelector('span');
    const list = document.querySelector('#mainHeader .parentHeaderCarts');

    const replay = (el, cls) => {
        el.classList.remove(cls);
        void el.offsetWidth;
        el.classList.add(cls);
    };

    // تغییرات بصری تعداد و حذف ردیف (فاز capture: قبل از اجرای cart.js)
    document.addEventListener('click', event => {
        const button = event.target.closest('button[data-state]');
        if (!button || button.disabled || reduce) return;

        const container = button.closest('.addToCartBtns, .addPackToCartBtn');
        const input = button.parentElement.querySelector('input');
        if (!container || !input) return;

        const before = Number(input.value);
        const row = button.closest('.cartPages, .parentItem');
        const scope = button.closest('.shh-cart, .cart-drawer');
        let ghost = null;
        let rect = null;

        if (button.dataset.state === '-' && before <= 1 && row && scope) {
            rect = row.getBoundingClientRect();
            ghost = row.cloneNode(true);
        }

        setTimeout(() => {
            if (ghost && !row.isConnected) {
                // کلاس‌هایی که cart.js با آن‌ها جستجو می‌کند از روح انیمیشن حذف می‌شوند
                [ghost, ...ghost.querySelectorAll('*')].forEach(el => {
                    el.classList.remove('cartPages', 'addToCartBtns', 'addPackToCartBtn', 'products');
                    el.removeAttribute('onclick');
                    el.removeAttribute('id');
                });
                ghost.classList.add('shh-ghost');
                ghost.inert = true;
                Object.assign(ghost.style, { left: rect.left + 'px', top: rect.top + 'px', width: rect.width + 'px', height: rect.height + 'px' });
                scope.append(ghost);
                setTimeout(() => ghost.remove(), 500);
                return;
            }

            const next = container.querySelector('input');
            if (next && Number(next.value) !== before) {
                replay(next, Number(next.value) > before ? 'shh-num-up' : 'shh-num-down');
            }
        }, 0);
    }, true);

    // انیمیشن تغییر قیمت
    ['totalPriceEl', 'discountEl', 'payablePrice', 'totalDiscountCheckout', 'shipping'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        new MutationObserver(() => replay(el, 'shh-pop')).observe(el, { childList: true, characterData: true, subtree: true });
    });

    // ضربه‌ی شمارنده‌ی سبد در هدر
    if (badge) {
        new MutationObserver(() => replay(badge, 'shh-bump')).observe(badge, { childList: true, characterData: true, subtree: true });
    }

    // وقتی آخرین قلم از داخل کشو حذف می‌شود
    if (list) {
        new MutationObserver(() => {
            if (list.childElementCount) return;
            list.innerHTML = '<p class="rounded-2xl border border-[#f4e5da] p-5 text-center font-bold">سبد خرید خالی است</p>';
            document.getElementById('cartLink')?.classList.add('hidden');
        }).observe(list, { childList: true });
    }

    // هماهنگی بین تب‌ها و دکمه‌ی «بازگشت» مرورگر
    const isSummaryPage = !!document.querySelector('.shh-cart, .shh-checkout');

    window.addEventListener('storage', event => {
        if (event.key !== null && !KEYS.includes(event.key)) return;
        if (isSummaryPage) return location.reload();

        const total = KEYS.reduce((sum, key) => {
            try {
                return sum + JSON.parse(localStorage.getItem(key) || '[]')
                    .reduce((s, item) => s + Number(item.quantity || 0), 0);
            } catch (error) {
                return sum;
            }
        }, 0);
        if (badge) badge.innerText = total;
    });

    window.addEventListener('pageshow', event => {
        if (event.persisted && (isSummaryPage || document.querySelector('.addToCartBtns'))) location.reload();
    });
})();
