
// افکت‌های ظاهری سینگل محصول و پک
// بدون تغییر منطق افزودن به سبد خرید
(() => {
    const root = document.querySelector('.shh-single');

    if (!root || root.dataset.shhReady) return;

    root.dataset.shhReady = '1';

    const reduce = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    // اجرای مجدد انیمیشن
    const replay = (el, cls) => {
        el.classList.remove(cls);
        void el.offsetWidth;
        el.classList.add(cls);
    };

    // =========================================
    // ظاهر شدن المان‌ها هنگام اسکرول
    // =========================================
    if (!reduce && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;

                entry.target.classList.remove('shh-wait');
                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.05
        });

        root.querySelectorAll('.shh-reveal').forEach(el => {
            el.classList.add('shh-wait');
            observer.observe(el);
        });
    }

    // =========================================
    // گالری تصاویر محصول و پک
    // =========================================
    const thumbs = root.querySelectorAll(
        '.gallery, .shh-pack .gallery_pack_single'
    );

    const main = root.querySelector(
        '#mainImage, #gallery_pack_single_primary_img img'
    );

    thumbs.forEach(thumb => {
        thumb.addEventListener('click', () => {

            thumbs.forEach(t => {
                t.classList.toggle(
                    'shh-thumb-active',
                    t === thumb
                );
            });

            if (main && !reduce) {
                main.classList.add('shh-swap');

                setTimeout(() => {
                    main.classList.remove('shh-swap');
                }, 140);
            }
        });
    });

    thumbs[0]?.classList.add('shh-thumb-active');

    // =========================================
    // انیمیشن تغییر قیمت
    // =========================================
    root.querySelectorAll('.mainPrice').forEach(price => {

        new MutationObserver(() => {
            replay(price, 'shh-pop');
        }).observe(price, {
            childList: true,
            characterData: true,
            subtree: true
        });

    });

    // =========================================
    // پرواز تصویر به گوشه بالای سمت چپ صفحه
    // بدون وابستگی به سبد خرید یا ID خاص
    // =========================================
    root.addEventListener('click', event => {

        const button = event.target.closest(
            '[onclick^="addToCart"], [onclick^="addPackToCart"]'
        );

        if (!button || button.disabled || !main || reduce) return;

        const from = main.getBoundingClientRect();

        if (!from.width || !from.height) return;

        const ghost = main.cloneNode(true);

        ghost.removeAttribute('id');

        Object.assign(ghost.style, {
            position: 'fixed',
            left: `${from.left}px`,
            top: `${from.top}px`,
            width: `${from.width}px`,
            height: `${from.height}px`,
            maxWidth: 'none',
            maxHeight: 'none',
            objectFit: 'contain',
            zIndex: '999999',
            pointerEvents: 'none',
            margin: '0',
            borderRadius: '12px',
            transform: 'translate3d(0, 0, 0)',
            willChange: 'transform, opacity'
        });

        document.body.appendChild(ghost);

        // مقصد ثابت: 20 پیکسل از بالا و چپ صفحه
        // مقصد: گوشه بالای سمت چپ محدوده 11/12 سایت
        const siteWidth = document.documentElement.clientWidth * (10 / 12);
        const siteLeft = (document.documentElement.clientWidth - siteWidth) / 2;

        const targetX = siteLeft + 20;
        const targetY = 50;

        const startX = from.left + from.width / 2;
        const startY = from.top + from.height / 2;

        const dx = targetX - startX;
        const dy = targetY - startY;

        const animation = ghost.animate([
            {
                transform: 'translate3d(0, 0, 0) scale(1)',
                opacity: 1
            },
            {
                transform: `translate3d(${dx}px, ${dy}px, 0) scale(0.08)`,
                opacity: 0.3
            }
        ], {
            duration: 800,
            easing: 'cubic-bezier(.4, 0, .2, 1)',
            fill: 'forwards'
        });

        animation.onfinish = () => ghost.remove();
        animation.oncancel = () => ghost.remove();

    }, true);

    // =========================================
    // نوار پیشرفت اسکرول صفحه
    // =========================================
    const bar = root.querySelector('.shh-progress');

    if (bar) {
        window.addEventListener('scroll', () => {

            const max =
                document.documentElement.scrollHeight -
                window.innerHeight;

            bar.style.transform =
                `scaleX(${max > 0 ? window.scrollY / max : 0})`;

        }, {
            passive: true
        });
    }

})();
