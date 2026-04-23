/* ========================================
   CUSTOM CURSOR
   ======================================== */
const cursor    = document.getElementById('cursor');
const cursorRing = document.getElementById('cursorRing');
let mx = 0, my = 0, rx = 0, ry = 0;

if (cursor && cursorRing) {
    document.addEventListener('mousemove', e => {
        mx = e.clientX; my = e.clientY;
        cursor.style.transform = `translate(${mx - 6}px, ${my - 6}px)`;
    });

    function animateRing() {
        rx += (mx - rx) * 0.15;
        ry += (my - ry) * 0.15;
        cursorRing.style.transform = `translate(${rx - 18}px, ${ry - 18}px)`;
        requestAnimationFrame(animateRing);
    }
    animateRing();

    document.querySelectorAll('a, button, .service-card, .gallery-card, .testimonial-card').forEach(el => {
        el.addEventListener('mouseenter', () => {
            cursor.style.transform += ' scale(1.8)';
            cursorRing.style.transform += ' scale(1.5)';
        });
        el.addEventListener('mouseleave', () => {});
    });
}

/* ========================================
   BOOTSTRAP NAVBAR — Scroll shadow
   ======================================== */
const mainNavbar = document.getElementById('mainNavbar');
if (mainNavbar) {
    window.addEventListener('scroll', () => {
        mainNavbar.classList.toggle('scrolled', window.scrollY > 20);
    });
}

/* ========================================
   SCROLL REVEAL
   ======================================== */
const revealEls = document.querySelectorAll('.reveal');
const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.classList.add('active');
            revealObserver.unobserve(e.target);
        }
    });
}, { threshold: 0.12 });
revealEls.forEach(el => revealObserver.observe(el));

/* ========================================
   SMOOTH ANCHOR LINKS
   ======================================== */
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

/* ========================================
   OFFER MODAL
   ======================================== */
const offerModal = document.getElementById('offerModal');
const modalClose = document.getElementById('modalClose');
const modalSkip  = document.getElementById('modalSkip');
const modalCta   = document.getElementById('modalCta');

if (offerModal) {
    function openModal()  { offerModal.classList.add('active');    document.body.style.overflow = 'hidden'; }
    function closeModal() { offerModal.classList.remove('active'); document.body.style.overflow = ''; }

    // Open after 1 second
    setTimeout(openModal, 1000);

    modalClose && modalClose.addEventListener('click', closeModal);
    modalSkip  && modalSkip.addEventListener('click', closeModal);
    modalCta   && modalCta.addEventListener('click', () => {
        closeModal();
        const contact = document.querySelector('#contact');
        if (contact) contact.scrollIntoView({ behavior: 'smooth' });
        else window.location.href = 'contact.php';
    });
    offerModal.addEventListener('click', e => { if (e.target === offerModal) closeModal(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    /* Countdown — 23:59:00 */
    (function() {
        let total = 23 * 3600 + 59 * 60;
        const hEl = document.getElementById('cd-hours');
        const mEl = document.getElementById('cd-mins');
        const sEl = document.getElementById('cd-secs');
        if (!hEl || !mEl || !sEl) return;
        function tick() {
            if (total <= 0) return;
            hEl.textContent = String(Math.floor(total / 3600)).padStart(2,'0');
            mEl.textContent = String(Math.floor((total % 3600) / 60)).padStart(2,'0');
            sEl.textContent = String(total % 60).padStart(2,'0');
            total--;
        }
        tick();
        setInterval(tick, 1000);
    })();
}

/* ========================================
   SCROLL TO TOP FAB
   ======================================== */
const fabTop = document.getElementById('fabTop');
if (fabTop) {
    window.addEventListener('scroll', () => {
        fabTop.classList.toggle('visible', window.scrollY > 400);
    });
    fabTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/* ========================================
   CHATBOT — Groq API
   ======================================== */
var CB_API   = 'https://api.groq.com/openai/v1/chat/completions';
var CB_KEY   = 'MY_API_KEY';
var CB_MODEL = 'llama-3.3-70b-versatile';

var CB_SYSTEM = 'You are a friendly AI assistant for Octave Infosys, a premier IT consultancy in Mumbai, India. Answer ONLY from this knowledge base:\n\nCOMPANY: Octave Infosys\nADDRESS: Shop No. 8, Zaver Road, Mulund West, Mumbai — 400080\nPHONE: +91 22 2560 0000\nEMAIL: info@octaveinfosys.com\nWEBSITE: https://octaveinfosys.com\nHOURS: Mon–Sat 10:00 AM – 7:00 PM\nCERTS: ISO Certified, MSME Registered\nEXPERIENCE: 8+ years, 200+ projects, 98% satisfaction\n\nSERVICES:\n1. Software Development — Custom web apps, mobile apps, enterprise software, APIs, SaaS using React, Node.js, Python, .NET, Java, Flutter.\n2. Digital Marketing — SEO, SEM, Social Media Marketing, Google Ads, Content Marketing, Email Marketing.\n3. IT Consultancy — Technology roadmaps, infrastructure audits, cloud migration, cybersecurity assessments.\n4. Web Development — Responsive websites, e-commerce (Shopify, WooCommerce), CMS (WordPress), PWAs.\n5. Mobile App Development — Native iOS/Android, cross-platform (React Native, Flutter).\n6. Cloud Solutions — AWS, Azure, Google Cloud, DevOps, Docker, Kubernetes.\n\nPRICING: Custom quotes, flexible models (Fixed Price, Time & Material, Dedicated Team), free consultation.\n\nRULES: Be warm and concise (2-3 paragraphs). Use bullets for lists. For pricing, suggest contacting for custom quote. If asked something outside this info, say you don\'t have that info and suggest contacting info@octaveinfosys.com or +91 22 2560 0000. Never make up facts.';

var cbHistory = [{ role: 'system', content: CB_SYSTEM }];
var cbBusy = false;

var cbWrap     = document.getElementById('chatBotWrap');
var cbToggle   = document.getElementById('chatToggle');
var cbCloseIco = document.getElementById('chatCloseIcon');
var cbMsgs     = document.getElementById('chatMsgs');
var cbIn       = document.getElementById('chatIn');
var cbSendBtn  = document.getElementById('chatSendBtn');
var cbQuick    = document.getElementById('chatQuickReplies');

if (cbToggle) {
    cbToggle.addEventListener('click', function () {
        var isOpen = cbWrap.classList.toggle('open');
        cbCloseIco.style.display = isOpen ? 'block' : 'none';
        cbToggle.children[0].style.display = isOpen ? 'none' : 'block';
        if (isOpen && cbIn) cbIn.focus();
    });
}

function cbScroll() { if (cbMsgs) cbMsgs.scrollTop = cbMsgs.scrollHeight; }
function cbEsc(s)   { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

function cbAdd(text, who) {
    if (!cbMsgs) return null;
    var av  = who === 'bot' ? 'O' : 'U';
    var div = document.createElement('div');
    div.className = 'cb-msg cb-msg--' + who;
    div.innerHTML = '<div class="cb-av">' + av + '</div><div class="cb-bubble">' + cbEsc(text) + '</div>';
    cbMsgs.appendChild(div);
    cbScroll();
    return div;
}

function cbShowTyping() {
    if (!cbMsgs) return;
    var d = document.createElement('div');
    d.className = 'cb-msg cb-msg--bot'; d.id = 'cbTyping';
    d.innerHTML = '<div class="cb-av">O</div><div class="cb-bubble"><div class="cb-typing"><span></span><span></span><span></span></div></div>';
    cbMsgs.appendChild(d);
    cbScroll();
}
function cbHideTyping() { var e = document.getElementById('cbTyping'); if (e) e.remove(); }

function cbLock(v) {
    cbBusy = v;
    if (cbSendBtn) cbSendBtn.disabled = v;
    if (cbIn)      cbIn.disabled = v;
    document.querySelectorAll('.qr-btn').forEach(b => b.disabled = v);
}

function cbSend(text) {
    if (!text || !text.trim() || cbBusy) return;
    text = text.trim();
    if (cbQuick) cbQuick.style.display = 'none';
    cbAdd(text, 'user');
    cbHistory.push({ role: 'user', content: text });
    cbLock(true);
    cbShowTyping();

    fetch(CB_API, {
        method: 'POST',
        headers: { 'Authorization': 'Bearer ' + CB_KEY, 'Content-Type': 'application/json' },
        body: JSON.stringify({ model: CB_MODEL, messages: cbHistory, temperature: 0.7, max_tokens: 700 })
    })
    .then(r => { if (!r.ok) throw new Error('API ' + r.status); return r.json(); })
    .then(data => {
        var reply = data.choices[0].message.content.trim();
        cbHideTyping();
        cbAdd(reply, 'bot');
        cbHistory.push({ role: 'assistant', content: reply });
        if (cbHistory.length > 21) cbHistory = [cbHistory[0]].concat(cbHistory.slice(-20));
    })
    .catch(err => {
        cbHideTyping();
        var el = cbAdd('Sorry, something went wrong. Please try again or contact us at info@octaveinfosys.com', 'bot');
        if (el) el.querySelector('.cb-bubble').classList.add('cb-bubble--err');
        console.error('Chatbot error:', err);
    })
    .then(() => cbLock(false));
}

if (cbSendBtn) {
    cbSendBtn.addEventListener('click', () => { var t = cbIn.value; cbIn.value = ''; cbSend(t); });
}
if (cbIn) {
    cbIn.addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); var t = cbIn.value; cbIn.value = ''; cbSend(t); }
    });
}

document.querySelectorAll('.qr-btn').forEach(btn => {
    btn.addEventListener('click', function() { cbSend(this.getAttribute('data-q')); });
});

// Welcome message
setTimeout(() => {
    cbAdd("Hi! 👋 I'm the Octave Infosys assistant. Ask me about our services, pricing, or how to reach us.", 'bot');
}, 500);
