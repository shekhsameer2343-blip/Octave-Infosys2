/* ========================================
   CART ENGINE — localStorage
   ======================================== */
var CART_KEY = 'octave_cart';
var FEE_PCT = 2;
var DISCOUNT_PCT = 5;

/* Helpers */
function getCart() {
    try { var d = localStorage.getItem(CART_KEY); return d ? JSON.parse(d) : []; }
    catch(e) { return []; }
}
function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
    updateBadge();
}
function findCourse(id) {
    return (window.ALL_COURSES || []).find(function(c){ return c.id === id; }) || null;
}
function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
function numFmt(n) { return n.toLocaleString('en-IN'); }

/* ---- Add to cart ---- */
function addToCart(id) {
    var cart = getCart();
    if (cart.find(function(i){ return i.id === id; })) {
        showToast('Already in Cart', 'This course is already in your cart.', 'info');
        return;
    }
    var c = findCourse(id);
    if (!c) { showToast('Error', 'Course not found. Refresh the page.', 'error'); return; }

    cart.push({ id:c.id, title:c.title, category:c.category, price:c.price, duration:c.duration, level:c.level });
    saveCart(cart);
    showToast('Added to Cart!', c.title + ' has been added.', 'success');

    /* Button feedback */
    var btn = document.querySelector('[data-course-id="'+id+'"]');
    if (btn) {
        btn.classList.add('added');
        btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Added';
        setTimeout(function(){
            btn.classList.remove('added');
            btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg> Add to Cart';
        }, 2000);
    }
}

/* ---- Remove from cart ---- */
function removeFromCart(id) {
    saveCart(getCart().filter(function(i){ return i.id !== id; }));
    renderCartPage();
    showToast('Removed', 'Course removed from your cart.', 'info');
}

/* ---- Update badge — desktop + mobile dono ---- */
function updateBadge() {
    var badges = document.querySelectorAll('.cart-badge');
    var n = getCart().length;

    badges.forEach(function(b) {
        if (n > 0) {
            b.style.display = 'flex';
            b.textContent = n > 9 ? '9+' : n;
            /* Animation re-trigger — remove class, force reflow, add back */
            b.style.animation = 'none';
            b.offsetHeight; /* force reflow */
            b.style.animation = '';
        } else {
            b.style.display = 'none';
        }
    });
}
/* ---- Render cart page ---- */
function renderCartPage() {
    var box     = document.getElementById('cartItemsContainer');
    var emptyEl = document.getElementById('cartEmpty');
    var summary = document.getElementById('cartSummary');
    if (!box) return;

    var cart = getCart();
    /* Remove old items */
    box.querySelectorAll('.cart-item-row').forEach(function(el){ el.remove(); });

    if (cart.length === 0) {
        if (emptyEl) emptyEl.style.display = 'block';
        if (summary) summary.style.display = 'none';
        return;
    }
    if (emptyEl) emptyEl.style.display = 'none';
    if (summary) summary.style.display = 'block';

    var colors = { 'Web Development':'#7c3aed', 'Data Science':'#0ea5e9', 'Mobile Development':'#34d399', 'Cloud & DevOps':'#f97316', 'Digital Marketing':'#ec4899', 'Design':'#22d3ee' };
    var emojis = { 'Web Development':'💻', 'Data Science':'📊', 'Mobile Development':'📱', 'Cloud & DevOps':'☁️', 'Digital Marketing':'📈', 'Design':'🎨' };
    var sub = 0;

    cart.forEach(function(item) {
        sub += item.price;
        var col = colors[item.category] || '#7c3aed';
        var emo = emojis[item.category] || '📚';
        var div = document.createElement('div');
        div.className = 'cart-item-row d-flex align-items-center gap-3 p-3 mb-3';
        div.innerHTML =
            '<div class="cart-item-icon" style="background:'+col+'20;color:'+col+';">'+emo+'</div>'+
            '<div class="flex-grow-1" style="min-width:0;">'+
                '<div class="fw-semibold text-truncate" style="font-size:15px;color:#f3f4f6;">'+esc(item.title)+'</div>'+
                '<div style="font-size:12px;color:#6b7280;">'+esc(item.category)+' · '+esc(item.duration)+' · '+esc(item.level)+'</div>'+
            '</div>'+
            '<div style="flex-shrink:0;font-family:\'Sora\',sans-serif;font-size:16px;font-weight:700;color:#f3f4f6;">₹'+numFmt(item.price)+'</div>'+
            '<button class="cart-remove-btn" onclick="removeFromCart('+item.id+')" title="Remove">'+
                '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>'+
            '</button>';
        box.appendChild(div);
    });

    var fee = Math.round(sub * FEE_PCT / 100);
    var disc = cart.length >= 2 ? Math.round(sub * DISCOUNT_PCT / 100) : 0;
    var total = sub + fee - disc;

    var el = function(id){ return document.getElementById(id); };
    if (el('summaryCount'))    el('summaryCount').textContent    = cart.length;
    if (el('summarySubtotal')) el('summarySubtotal').textContent = '₹'+numFmt(sub);
    if (el('summaryFee'))      el('summaryFee').textContent      = '₹'+numFmt(fee);
    if (el('summaryDiscount')) el('summaryDiscount').textContent = '-₹'+numFmt(disc);
    if (el('summaryTotal'))    el('summaryTotal').textContent    = '₹'+numFmt(total);
}

/* ---- Toast ---- */
function showToast(title, msg, type) {
    document.querySelectorAll('.cart-toast').forEach(function(t){ t.remove(); });
    var ic = { success:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
                error:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
                info:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>' };
    var bc = { success:'#4ade80', error:'#f87171', info:'#60a5fa' };
    var t = document.createElement('div');
    t.className = 'cart-toast';
    t.style.borderColor = bc[type] || bc.info;
    t.innerHTML = '<div class="d-flex align-items-start gap-3"><div class="flex-shrink-0 mt-0.5">'+(ic[type]||ic.info)+'</div><div><div style="font-size:13px;font-weight:600;color:#f3f4f6;margin-bottom:2px;">'+esc(title)+'</div><div style="font-size:12px;color:#9ca3af;">'+esc(msg)+'</div></div></div>';
    document.body.appendChild(t);
    setTimeout(function(){ t.classList.add('show'); }, 10);
    setTimeout(function(){ t.classList.remove('show'); setTimeout(function(){ t.remove(); }, 400); }, 3000);
}

/* Init badge on page load */
updateBadge();