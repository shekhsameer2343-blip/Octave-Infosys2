<?php
 $pageTitle = 'Cart — Octave Infosys';
include 'header.php';
?>
<main>
    <section style="padding:140px 0 80px;position:relative;z-index:1;">
        <div class="container">
            <div class="text-center mb-5">
                <p><span class="section-label">Your Selection</span></p>
                <h2 class="section-title">Shopping Cart</h2>
            </div>

            <div class="row g-5 justify-content-center">
                <!-- Items -->
                <div class="col-lg-8">
                    <div id="cartItemsContainer">
                        <div class="text-center py-5" id="cartEmpty" style="color:#6b7280;display:none;">
                            <p style="font-size:56px;margin-bottom:12px;">🛒</p>
                            <p style="font-size:16px;margin-bottom:4px;">Your cart is empty</p>
                            <p style="font-size:13px;">Browse our courses and add the ones you like.</p>
                            <a href="courses.php" class="btn--primary mt-3" style="display:inline-flex;">
                                Browse Courses
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="col-lg-4">
                    <div class="cart-summary p-4" id="cartSummary" style="display:none;">
                        <h4 style="font-family:'Sora',sans-serif;font-size:16px;font-weight:600;color:#f3f4f6;margin-bottom:20px;">Order Summary</h4>
                        <div class="d-flex justify-content-between mb-2" style="font-size:14px;color:#9ca3af;">
                            <span>Subtotal (<span id="summaryCount">0</span> courses)</span>
                            <span id="summarySubtotal">₹0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" style="font-size:14px;color:#9ca3af;">
                            <span>Platform Fee</span>
                            <span id="summaryFee">₹0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3" style="font-size:14px;color:#34d399;">
                            <span>Discount</span>
                            <span id="summaryDiscount">-₹0</span>
                        </div>
                        <hr style="border-color:rgba(255,255,255,0.08);margin:0 0 16px;">
                        <div class="d-flex justify-content-between mb-4" style="font-size:20px;font-weight:700;color:#f3f4f6;">
                            <span>Total</span>
                            <span id="summaryTotal">₹0</span>
                        </div>
                        <button class="btn--primary w-100 justify-content-center mb-3" onclick="alert('Checkout coming soon! This is a demo.')">
                            Proceed to Checkout
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </button>
                        <a href="courses.php" class="btn--outline w-100 justify-content-center" style="font-size:14px;">Continue Shopping</a>
                        <div class="d-flex justify-content-center gap-4 mt-4" style="font-size:11px;color:#6b7280;">
                            <span class="d-flex align-items-center gap-1">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                Secure Payment
                            </span>
                            <span class="d-flex align-items-center gap-1">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                Money-Back Guarantee
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
window.ALL_COURSES = [];
fetch('courses.json').then(function(r){return r.json();}).then(function(d){window.ALL_COURSES=d;renderCartPage();}).catch(function(){renderCartPage();});
</script>
<script src="js/cart.js"></script>
<?php include 'footer.php'; ?>