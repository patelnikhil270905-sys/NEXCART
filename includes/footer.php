<footer class="footer-premium">
    <div class="container">
        <div class="footer-main-grid">
            <div class="footer-brand-column">
                <a href="index.php" class="logo-premium">
                    <span class="logo-light">NEX</span><span class="logo-accent">CART</span>
                </a>
                <p class="footer-tagline">
                    Experience luxury redefined. Discover our exclusive curation of world-class artifacts, handcrafted for the modern era.
                </p>
                <div class="footer-socials">
                    <a href="#" class="social-link"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" class="social-link"><i class="fa-brands fa-facebook-f"></i></a>
                </div>
            </div>
            
            <div class="footer-links-column">
                <h4 class="footer-title">Collections</h4>
                <ul class="footer-nav">
                    <li><a href="products.php?category=Shoes">Footwear</a></li>
                    <li><a href="products.php?category=Clothes">Fashion</a></li>
                    <li><a href="products.php?category=Watches">Timepieces</a></li>
                    <li><a href="products.php?category=Electronics">Elite Tech</a></li>
                </ul>
            </div>
            
            <div class="footer-links-column">
                <h4 class="footer-title">Concierge</h4>
                <ul class="footer-nav">
                    <li><a href="about.php">Our Story</a></li>
                    <li><a href="contact.php">Contact Hub</a></li>
                    <li><a href="faq.php">Inquiry System</a></li>
                    <li><a href="privacy.php">Privacy Protocol</a></li>
                </ul>
            </div>
            
            <div class="footer-newsletter-column">
                <h4 class="footer-title">Exclusive Access</h4>
                <p class="newsletter-sub">Join our inner circle for early access and bespoke offers.</p>
                <form class="footer-newsletter-form">
                    <input type="email" placeholder="Your electronic address">
                    <button type="submit">JOIN</button>
                </form>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-copyright">
                &copy; <?php echo date("Y"); ?> NEXCART. DISTRIBUTING EXCELLENCE GLOBALLY.
            </div>
            <div class="footer-payment-icons">
                <i class="fa-brands fa-cc-visa"></i>
                <i class="fa-brands fa-cc-mastercard"></i>
                <i class="fa-brands fa-cc-apple-pay"></i>
                <i class="fa-brands fa-cc-amex"></i>
            </div>
        </div>
    </div>
</footer>

<style>
.footer-premium {
    background: #0f172a;
    padding: 100px 0 50px;
    color: #f1f5f9;
    position: relative;
    z-index: 10;
}

body.dark-mode .footer-premium {
    background: #09090b;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}

.footer-main-grid {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr 0.8fr 1.2fr;
    gap: 60px;
    margin-bottom: 80px;
}

.logo-premium {
    text-decoration: none;
    font-size: 2rem;
    font-weight: 850;
    letter-spacing: -2px;
    margin-bottom: 30px;
    display: block;
}

.logo-light { color: white; }
.logo-accent { color: var(--primary-color); font-weight: 400; }

.footer-tagline {
    color: #94a3b8;
    font-size: 1rem;
    line-height: 1.8;
    margin-bottom: 35px;
    max-width: 320px;
}

.footer-socials {
    display: flex;
    gap: 15px;
}

.social-link {
    width: 45px;
    height: 45px;
    background: rgba(255,255,255,0.05);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: var(--transition);
}

.social-link:hover {
    background: var(--primary-color);
    transform: translateY(-5px);
}

.footer-title {
    font-size: 0.85rem;
    font-weight: 850;
    
    letter-spacing: 3px;
    color: white;
    margin-bottom: 35px;
}

.footer-nav {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.footer-nav a {
    text-decoration: none;
    color: #94a3b8;
    font-size: 0.95rem;
    font-weight: 600;
    transition: 0.3s;
}

.footer-nav a:hover {
    color: var(--primary-color);
    padding-left: 8px;
}

.newsletter-sub {
    color: #94a3b8;
    font-size: 0.95rem;
    margin-bottom: 25px;
}

.footer-newsletter-form {
    display: flex;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 14px;
    padding: 6px;
    overflow: hidden;
}

.footer-newsletter-form input {
    flex: 1;
    background: transparent;
    border: none;
    padding: 12px 18px;
    color: white;
    outline: none;
    font-size: 0.9rem;
    font-weight: 600;
}

.footer-newsletter-form button {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 0 25px;
    border-radius: 10px;
    font-weight: 850;
    cursor: pointer;
    transition: 0.3s;
}

.footer-newsletter-form button:hover {
    background: #4f46e5;
}

.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.05);
    padding-top: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.footer-copyright {
    color: #64748b;
    font-size: 0.8rem;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.footer-payment-icons {
    display: flex;
    gap: 25px;
    font-size: 1.8rem;
    color: #334155;
}

@media (max-width: 1200px) {
    .footer-main-grid { grid-template-columns: 1fr 1fr; gap: 60px; }
}

@media (max-width: 600px) {
    .footer-main-grid { grid-template-columns: 1fr; gap: 50px; }
    .footer-bottom { flex-direction: column; gap: 30px; text-align: center; }
}
</style>
</body>
</html>
