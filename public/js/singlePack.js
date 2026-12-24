
localPacks = JSON.parse(localStorage.getItem('headlightcityajabshirpacks') || '[]')
addPackToCartBtn = document.querySelector('.addPackToCartBtn')

if (addPackToCartBtn && Array.isArray(localPacks) && localPacks.length) {
    const cartItem = localPacks.find(item => String(item.id) === String(packId))

    if (cartItem) {
        if (typeof renderPackQuantityControl === 'function') {
            // همان کنترل + / تعداد / − مشترک با بقیه‌ی صفحات (cart.js)
            renderPackQuantityControl(addPackToCartBtn, cartItem)
        } else {
            addPackToCartBtn.innerHTML = `
            <div class="w-full h-full flex gap-2 group items-center justify-between rounded-full bg-[#fde6f1] p-1 text-[#16306c] transition-all duration-300" data-pack-id="${packId}">
                <button onclick="setPackCount(this)" class="size-8 shrink-0 flex justify-center items-center rounded-full text-lg font-bold transition active:scale-75 bg-[#ec4899] text-white cursor-pointer" data-state="+">+</button>
                <input type="number" class="flex-1 min-w-0 bg-transparent text-sm text-center font-extrabold text-[#16306c] outline-none in-fa" readonly value="${cartItem.quantity}">
                <button onclick="setPackCount(this)" class="size-8 shrink-0 flex justify-center items-center rounded-full text-lg font-bold transition active:scale-75 bg-white text-[#ec4899] cursor-pointer" data-state="-">-</button>
            </div>`
        }
    }
}
