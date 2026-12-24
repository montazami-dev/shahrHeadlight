
let addToCartBtns = document.querySelectorAll('.addToCartBtns')
localProducts = JSON.parse(localStorage.getItem('headlightcityajabshirproducts') || '[]')
localPacks = JSON.parse(localStorage.getItem('headlightcityajabshirpacks') || '[]')
orderBasket = document.getElementById('orderBasket')
let totalCartQuantity = 0
cartLink = document.getElementById('cartLink')
// در صفحه سبد، ردیف‌ها را cartPage.js خودش می‌سازد؛ این بخش فقط برای صفحات دیگر است
const isCartPage = window.currentPage === 'cart'
addToCartBtns.forEach(product => {
    if (isCartPage) return
    if (localProducts) {
        const wrap = product.closest('.products')
        const pid = wrap && wrap.dataset.productId
        const fvId = product.dataset.featureValueId
        const cardKey = product.dataset.cartKey || (fvId ? `${pid}:${fvId}` : `product:${pid}`)
        localProducts.forEach(cartPro => {
            if (getProductCartKey(cartPro) === cardKey) {
                product.innerHTML = `
                    <div class="w-full h-full flex gap-2 group items-center justify-between rounded-full bg-[#fde6f1] p-1 text-[#16306c] transition-all duration-300">
                        <button onclick="setCount(this)" class="size-8 shrink-0 flex justify-center items-center rounded-full text-lg font-bold transition active:scale-75 bg-[#ec4899] text-white ${cartPro.count == cartPro.quantity ? 'cursor-no-drop' : 'cursor-pointer'}" ${cartPro.count == cartPro.quantity ? 'disabled' : ''} data-state="+">+</button>
                        <input type="number" class="flex-1 min-w-0 bg-transparent text-sm text-center font-extrabold text-[#16306c] outline-none in-fa" readonly value="${cartPro.quantity}">
                        <button onclick="setCount(this)" class="size-8 shrink-0 flex justify-center items-center rounded-full text-lg font-bold transition active:scale-75 bg-white text-[#ec4899] cursor-pointer" data-state="-">-</button>
                    </div>`

                product.dataset.cartKey = getProductCartKey(cartPro)
                product.dataset.count = cartPro.count
                if (cartPro.count == 0) {
                    product.innerHTML = `
                    <button type="button" disabled class="w-full px-4 h-full flex justify-center items-center opacity-50 cursor-not-allowed rounded-full bg-[#fdb4d0] text-[#16306c] font-bold transition-all duration-300 hover:bg-[#ec4899] hover:text-white disabled:hover:bg-[#fdb4d0] disabled:hover:text-[#16306c]">
                        <span class="lg:text-sm text-[10px] text-white font-bold">ناموجود</span>
                    </button>`
                }
            }
        })
    }
})
if (localProducts.length) {
    localProducts.forEach(item => {
        totalCartQuantity += item.quantity
    })
    cartLink.classList.remove('hidden')
}
if (localPacks.length) {
    localPacks.forEach(item => {
        totalCartQuantity += item.quantity
    })
    cartLink.classList.remove('hidden')
}
orderBasket.children[1].innerText = totalCartQuantity

function getProductCartKey(product) {
    if (product.cart_key) return String(product.cart_key)
    if (product.feature_value_id) return `${product.id}:${product.feature_value_id}`
    return `product:${product.id}`
}