<?php
// about.php
require_once 'config/init.php';
include 'includes/header.php';
?>

<div class="auth-page-container" style="flex-direction: column; gap: 40px; text-align: center;">
    <div class="container">
        <div class="section-tag-premium">OUR STORY</div>
        <h1 class="hero-title">Redefining <span class="gradient-text">Excellence</span></h1>
        <p class="hero-description" style="margin: 0 auto 60px;">
            Founded on the principles of curation, quality, and legacy, NexCart is more than an establishment. It is a commitment to the world's most refined artifacts.
        </p>

        <div class="product-grid-premium" style="text-align: left;">
            <div class="luxury-stat-card" style="flex-direction: column; text-align: center; padding: 50px;">
                <div class="icon" style="background: rgba(99, 102, 241, 0.1); color: var(--primary-color); width: 80px; height: 80px; font-size: 2rem; margin-bottom: 25px;"><i class="fa-solid fa-gem"></i></div>
                <h3 style="margin-bottom: 15px;">Pure Authenticity</h3>
                <p style="color: var(--text-muted); line-height: 1.7;">Every item in our collection is rigorously inspected by experts to ensure it meets our heritage standards.</p>
            </div>
            <div class="luxury-stat-card" style="flex-direction: column; text-align: center; padding: 50px;">
                <div class="icon" style="background: rgba(168, 85, 247, 0.1); color: #a855f7; width: 80px; height: 80px; font-size: 2rem; margin-bottom: 25px;"><i class="fa-solid fa-earth-americas"></i></div>
                <h3 style="margin-bottom: 15px;">Global Reach</h3>
                <p style="color: var(--text-muted); line-height: 1.7;">Operating in 40+ countries, we coordinate the transit of luxury from the source directly to your doorstep.</p>
            </div>
            <div class="luxury-stat-card" style="flex-direction: column; text-align: center; padding: 50px;">
                <div class="icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981; width: 80px; height: 80px; font-size: 2rem; margin-bottom: 25px;"><i class="fa-solid fa-leaf"></i></div>
                <h3 style="margin-bottom: 15px;">Sustainable Legacy</h3>
                <p style="color: var(--text-muted); line-height: 1.7;">We prioritize artisans who respect the environment, ensuring luxury does not come at the cost of the future.</p>
            </div>
        </div>
    </div>

    <div class="container" style="margin-top: 100px;">
        <div style="background: var(--glass-bg); padding: 80px; border-radius: var(--border-radius-lg); border: 1px solid var(--glass-border);">
            <h2 style="font-size: 2.5rem; margin-bottom: 30px;">The <span class="gradient-text">Curation</span> Philosophy</h2>
            <p style="color: var(--text-muted); font-size: 1.1rem; line-height: 2; max-width: 800px; margin: 0 auto;">
                At NexCart, we believe that objects are stories. Whether it's a mechanical timepiece that hums with the rhythm of history or a piece of bespoke tailoring that fits like a second skin, we select items that resonate with the soul. Our curators travel the globe to find the intersection of modern technology and timeless craft.
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
