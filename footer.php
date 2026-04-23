<?php
// footer.php — Reusable footer component
?>

    <!-- ==================== FOOTER ==================== -->
    <footer class="footer pt-5 pb-0" id="contact">
        <div class="container">
            <div class="row g-4 mb-5">

                <!-- Brand Column -->
                <div class="col-lg-4 col-md-6">
                    <span class="footer__tagline d-block mb-2">Mumbai's Trusted IT Partner</span>
                    <span class="footer__brand-name d-block mb-3">Octave<span>Infosys</span></span>
                    <p class="footer__description">
                        A Mumbai-based IT consultancy specializing in custom software development,
                        digital marketing, and strategic technology solutions. We partner with
                        businesses to drive growth through innovation, reliability, and measurable results.
                    </p>
                    <div class="d-flex gap-2 mt-3">
                        <a class="footer__social-btn" href="#" aria-label="LinkedIn">in</a>
                        <a class="footer__social-btn" href="#" aria-label="Twitter">𝕏</a>
                        <a class="footer__social-btn" href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a class="footer__social-btn" href="#" aria-label="Facebook">f</a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h4 class="footer__col-title">Quick Links</h4>
                    <nav class="footer__links d-flex flex-column gap-2">
                        <a href="index.php#hero">Home</a>
                        <a href="index.php#services">Services</a>
                        <a href="index.php#gallery">Gallery</a>
                        <a href="index.php#testimonials">Testimonials</a>
                        <a href="contact.php">Contact Us</a>
                        <a href="#">About Us</a>
                        <a href="#">Careers</a>
                        <a href="#">Privacy Policy</a>
                    </nav>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h4 class="footer__col-title">Get in Touch</h4>
                    <ul class="list-unstyled footer__contact-list">
                        <li class="footer__contact-item d-flex gap-3 align-items-start mb-3">
                            <div class="footer__contact-icon flex-shrink-0">📍</div>
                            <div class="footer__contact-text">
                                <strong>Address</strong>
                                Shop No. 8, Zaver Road,<br>Mulund West, Mumbai — 400080
                            </div>
                        </li>
                        <li class="footer__contact-item d-flex gap-3 align-items-start mb-3">
                            <div class="footer__contact-icon flex-shrink-0">📞</div>
                            <div class="footer__contact-text">
                                <strong>Phone</strong>
                                +91 22 2560 0000
                            </div>
                        </li>
                        <li class="footer__contact-item d-flex gap-3 align-items-start mb-3">
                            <div class="footer__contact-icon flex-shrink-0">✉️</div>
                            <div class="footer__contact-text">
                                <strong>Email</strong>
                                info@octaveinfosys.com
                            </div>
                        </li>
                        <li class="footer__contact-item d-flex gap-3 align-items-start">
                            <div class="footer__contact-icon flex-shrink-0">🕐</div>
                            <div class="footer__contact-text">
                                <strong>Hours</strong>
                                Mon – Sat: 10:00 AM – 7:00 PM
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Map -->
                <div class="col-lg-3 col-md-6">
                    <h4 class="footer__col-title">Our Location</h4>
                    <div class="footer__map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3768.123!2d72.951!3d19.172!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b8f9e!2sMulund%20West%2C%20Mumbai!5e0!3m2!1sen!2sin!4v1"
                            width="100%" height="160"
                            style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Octave Infosys Office Location">
                        </iframe>
                    </div>
                </div>

            </div><!-- /row -->

            <div class="footer__bottom d-flex flex-column flex-sm-row align-items-center justify-content-between py-3 gap-3">
                <p class="mb-0">&copy; <?= date('Y') ?> Octave Infosys. All rights reserved. &nbsp;·&nbsp; Crafted with precision in Mumbai.</p>
                <div class="d-flex gap-2 flex-wrap justify-content-center">
                    <span class="footer__badge">ISO Certified</span>
                    <span class="footer__badge">MSME Registered</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top FAB -->
    <button class="fab-top" id="fabTop" aria-label="Scroll to top">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M12 19V5M5 12l7-7 7 7"/>
        </svg>
    </button>

    <!-- ==================== CHATBOT ==================== -->
    <div id="chatBotWrap">
        <button id="chatToggle" aria-label="Open chat">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            <svg id="chatCloseIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:none"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div id="chatBox">
            <div id="chatHead">
                <div style="display:flex;align-items:center;gap:10px">
                    <div id="chatAvatar">O</div>
                    <div>
                        <div style="font-family:'Sora',sans-serif;font-size:13px;font-weight:600;color:#f3f4f6">Octave Assistant</div>
                        <div style="font-size:11px;color:#34d399;display:flex;align-items:center;gap:4px;margin-top:1px"><span style="width:5px;height:5px;border-radius:50%;background:#34d399"></span>Online</div>
                    </div>
                </div>
            </div>
            <div id="chatMsgs"></div>
            <div id="chatQuickReplies">
                <button class="qr-btn" data-q="What services do you offer?">Services</button>
                <button class="qr-btn" data-q="How can I contact you?">Contact</button>
                <button class="qr-btn" data-q="Tell me about pricing">Pricing</button>
            </div>
            <div id="chatInputRow">
                <input type="text" id="chatIn" placeholder="Type a message..." autocomplete="off">
                <button id="chatSendBtn" aria-label="Send">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="js/script.js"></script>
</body>
</html>
