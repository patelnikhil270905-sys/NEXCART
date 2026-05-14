<?php
// faq.php
require_once 'config/init.php';
include 'includes/header.php';
?>

<div class="auth-page-container" style="flex-direction: column; gap: 60px;">
    <div class="container" style="text-align: center;">
        <div class="section-tag-premium">SYSTEM KNOWLEDGE</div>
        <h1 class="hero-title">Common <span class="gradient-text">Inquiries</span></h1>
        <p class="hero-description" style="margin: 0 auto 60px;">
            Everything you need to know about navigating the NexCart ecosystem.
        </p>

        <div style="max-width: 800px; margin: 0 auto; text-align: left; display: flex; flex-direction: column; gap: 20px;">
            
            <div class="faq-item">
                <div class="faq-question">How is authenticity verified?</div>
                <div class="faq-answer">Every product passes through our 5-stage verification portal, where master craftsmen and tech specialists inspect every detail from serial numbers to material composition.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">What is "Concierge Delivery"?</div>
                <div class="faq-answer">Unlike standard post, our concierge delivery involves white-glove handling, secure GPS tracking, and coordination with local elite couriers for a precise arrival.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Do you offer international acquisition?</div>
                <div class="faq-answer">Yes, we operate globally. Customs coordination and international insurance are handled by our dedicated logistics team for all cross-border orders.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">How does the loyalty tier work?</div>
                <div class="faq-answer">Your loyalty is tracked via "points" gained from acquisitions. Tiers like "Silver", "Gold", and "Obsidian" unlock exclusive drops, private events, and personal account managers.</div>
            </div>

        </div>
    </div>
</div>

<style>
.faq-item {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    padding: 30px;
    transition: 0.3s;
}
.faq-item:hover {
    transform: translateY(-5px);
    border-color: var(--primary-color);
}
.faq-question {
    font-size: 1.2rem;
    font-weight: 850;
    color: var(--text-color);
    margin-bottom: 15px;
    letter-spacing: -0.5px;
}
.faq-answer {
    color: var(--text-muted);
    line-height: 1.7;
    font-size: 1rem;
    font-weight: 500;
}
</style>

<?php include 'includes/footer.php'; ?>
