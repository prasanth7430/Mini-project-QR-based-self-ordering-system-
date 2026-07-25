// DATA
const menuData = [
    {id:1, name:'Paneer Butter Masala', desc:'Creamy paneer in rich gravy', price:220, cat:'all', emoji:'🍛', badge:'Bestseller', rating:4.8, popular:true},
    {id:2, name:'Chicken Biryani', desc:'Fragrant basmati with chicken', price:280, cat:'rice', emoji:'🍚', badge:'Hot', rating:4.9, popular:true},
    {id:3, name:'Veg Burger', desc:'Crispy patty with veggies', price:120, cat:'fastfood', emoji:'🍔', badge:'', rating:4.5, popular:false},
    {id:4, name:'Caesar Salad', desc:'Crisp romaine & croutons', price:160, cat:'salad', emoji:'🥗', badge:'Healthy', rating:4.4, popular:false},
    {id:5, name:'Chocolate Brownie', desc:'Warm brownie with ice cream', price:140, cat:'dessert', emoji:'🍫', badge:'', rating:4.7, popular:false},
    {id:6, name:'Mango Lassi', desc:'Chilled mango yogurt drink', price:90, cat:'drinks', emoji:'🥭', badge:'', rating:4.5, popular:false},
    {id:7, name:'Dal Makhani', desc:'Slow-cooked lentils', price:180, cat:'all', emoji:'🫕', badge:'', rating:4.6, popular:false},
    {id:8, name:'Fish Fry', desc:'Crispy coastal style fish', price:260, cat:'all', emoji:'🐟', badge:'', rating:4.5, popular:true},
];

let cart = {};
let currentFilter = 'all';

// INIT
window.onload = () => {
    renderPopular();
    renderList(menuData);
};

// NAVIGATION
function goPage(id) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    if (id === 'page-cart') renderCart();
    window.scrollTo(0,0);
}

function navTo(id, btn) {
    document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
    btn.classList.add('active');
    goPage(id);
}

// RENDER POPULAR
function renderPopular() {
    const pop = menuData.filter(f=>f.popular);
    const el = document.getElementById('popular-scroll');
    el.innerHTML = pop.map(f=>`
        <div class="food-card" onclick="addToCart(${f.id})">
            <div class="food-card-img">
                ${f.emoji}
                ${f.badge?`<div class="food-badge ${f.badge==='Hot'?'hot':''}">${f.badge}</div>`:''}
            </div>
            <div class="food-card-body">
                <div class="food-name">${f.name}</div>
                <div class="food-desc">${f.desc}</div>
                <div class="food-bottom">
                    <div class="food-price">₹${f.price}</div>
                    <button class="add-btn" onclick="event.stopPropagation();addToCart(${f.id})">+</button>
                </div>
            </div>
        </div>
    `).join('');
}

// RENDER LIST
function renderList(data) {
    const el = document.getElementById('food-list');
    el.innerHTML = data.map(f=>{
        const qty = cart[f.id]||0;
        return `
        <div class="food-list-card" onclick="addToCart(${f.id})">
            <div class="food-list-img">${f.emoji}</div>
            <div class="food-list-info">
                <div>
                    <div class="food-list-name">${f.name}</div>
                    <div class="food-list-desc">${f.desc}</div>
                </div>
                <div class="food-list-bottom">
                    <div>
                        <div style="font-size:15px;font-weight:900;color:var(--primary)">₹${f.price}</div>
                        <div class="rating"><i class="fas fa-star"></i> ${f.rating}</div>
                    </div>
                    <div class="qty-ctrl">
                        ${qty>0?`<button class="qty-btn minus" onclick="event.stopPropagation();changeQty(${f.id},-1)">−</button><div class="qty-num" id="qty-${f.id}">${qty}</div>`:''}
                        <button class="qty-btn plus" onclick="event.stopPropagation();addToCart(${f.id})">+</button>
                    </div>
                </div>
            </div>
        </div>`;
    }).join('');
}

// FILTER
function filterCat(cat, el) {
    currentFilter = cat;
    document.querySelectorAll('.cat-chip').forEach(c=>c.classList.remove('active'));
    el.classList.add('active');
    const filtered = cat==='all' ? menuData : menuData.filter(f=>f.cat===cat||f.cat==='all');
    renderList(filtered);
}

function filterFood() {
    const q = document.getElementById('search-input').value.toLowerCase();
    const base = currentFilter==='all' ? menuData : menuData.filter(f=>f.cat===currentFilter||f.cat==='all');
    renderList(base.filter(f=>f.name.toLowerCase().includes(q)));
}

// CART
function addToCart(id) {
    cart[id] = (cart[id]||0)+1;
    updateBadge();
    showToast('✅ Added to cart!');
    refreshQty(id);
}

function changeQty(id, delta) {
    cart[id] = Math.max(0, (cart[id]||0)+delta);
    if(cart[id]===0) delete cart[id];
    updateBadge();
    refreshQty(id);
}

function refreshQty(id) {
    const base = currentFilter==='all' ? menuData : menuData.filter(f=>f.cat===currentFilter||f.cat==='all');
    renderList(base);
}

function updateBadge() {
    const total = Object.values(cart).reduce((a,b)=>a+b,0);
    document.getElementById('nav-badge').textContent = total;
    document.getElementById('cart-count-badge').textContent = total+' item'+(total!==1?'s':'');
}

// CART RENDER
function renderCart() {
    const keys = Object.keys(cart).map(Number);
    const body = document.getElementById('cart-body');

    if(keys.length===0){
        body.innerHTML = `
            <div class="empty-cart">
                <div class="empty-emoji">🛒</div>
                <h3>Your cart is empty</h3>
                <p>Add some delicious food!</p>
                <button class="go-menu-btn" onclick="goPage('page-home')">Browse Menu</button>
            </div>`;
        return;
    }

    const items = keys.map(id=>({...menuData.find(f=>f.id===id), qty:cart[id]}));
    const subtotal = items.reduce((s,i)=>s+i.price*i.qty, 0);
    const tax = Math.round(subtotal*0.05);
    const total = subtotal+tax+30;

    body.innerHTML = `
        <div class="cart-items-list">
            ${items.map(i=>`
                <div class="cart-item">
                    <div class="cart-item-img">${i.emoji}</div>
                    <div class="cart-item-info">
                        <div class="cart-item-name">${i.name}</div>
                        <div class="cart-item-price">₹${i.price} × ${i.qty}</div>
                    </div>
                    <div class="cart-item-right">
                        <button class="remove-btn" onclick="removeItem(${i.id})"><i class="fas fa-trash"></i></button>
                        <div class="qty-ctrl">
                            <button class="qty-btn minus" onclick="cartChange(${i.id},-1)">−</button>
                            <div class="qty-num">${i.qty}</div>
                            <button class="qty-btn plus" onclick="cartChange(${i.id},1)">+</button>
                        </div>
                    </div>
                </div>
            `).join('')}
        </div>
        <div class="summary-card">
            <div class="summary-row"><span>Subtotal</span><span>₹${subtotal}</span></div>
            <div class="summary-row"><span>Tax (5%)</span><span>₹${tax}</span></div>
            <div class="summary-row"><span>Service Charge</span><span>₹30</span></div>
            <div class="summary-row total"><span>Total</span><span>₹${total}</span></div>
        </div>
        <div class="instr-wrap">
            <textarea rows="2" placeholder="Special instructions (optional)..." id="special-instr"></textarea>
        </div>
        <button class="place-order-btn" onclick="placeOrder()">
            <i class="fas fa-check-circle"></i> Place Order · ₹${total}
        </button>
        <div style="height:80px"></div>
    `;
}

function removeItem(id) {
    delete cart[id];
    updateBadge();
    renderCart();
}

function cartChange(id, delta) {
    cart[id] = Math.max(1, (cart[id]||1)+delta);
    updateBadge();
    renderCart();
}

function placeOrder() {
    if(Object.keys(cart).length===0) return;
    showToast('🎉 Order placed successfully!');
    cart = {};
    updateBadge();
    setTimeout(()=>{ goPage('page-home'); }, 1000);
}

// TOAST
function showToast(msg) {
    const old = document.querySelector('.toast');
    if(old) old.remove();
    const t = document.createElement('div');
    t.className = 'toast';
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(()=>t.remove(), 2200);
}