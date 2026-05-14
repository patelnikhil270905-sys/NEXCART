<?php
// contact.php
require_once 'config/init.php';
include 'includes/header.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Backend validation & "Sending" logic placeholder
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $text = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($text)) {
        $message = "Please authorize all required fields.";
    } else {
        // In a real app, send mail or store in DB
        $message = "Your request has been coordinated. Our concierge will contact you shortly.";
    }
}
?>

<div class="auth-page-container">
    <div class="container" style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 80px; align-items: start; text-align: left;">
        
        <div>
            <div class="section-tag-premium">CONCIERGE SERVICES</div>
            <h1 class="hero-title" style="font-size: 3.5rem;">Communicate <span class="gradient-text">Directly</span></h1>
            <p class="hero-description" style="margin-bottom: 60px;">
                Have a bespoke request or a question regarding an acquisition? Our elite support team is ready to assist you.
            </p>

            <div style="display: flex; flex-direction: column; gap: 35px;">
                <div style="display: flex; gap: 25px; align-items: center;">
                    <div style="width: 60px; height: 60px; background: white; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; color: var(--primary-color); box-shadow: var(--shadow-md);">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; font-weight: 850; color: var(--text-dim);  letter-spacing: 2px;">Electronic Mail</div>
                        <div style="font-size: 1.1rem; font-weight: 700;">concierge@nexcart.luxury</div>
                    </div>
                </div>

                <div style="display: flex; gap: 25px; align-items: center;">
                    <div style="width: 60px; height: 60px; background: white; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; color: var(--primary-color); box-shadow: var(--shadow-md);">
                        <i class="fa-solid fa-phone-volume"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; font-weight: 850; color: var(--text-dim);  letter-spacing: 2px;">Direct Line</div>
                        <div style="font-size: 1.1rem; font-weight: 700;">+1 (888) NEX-CART</div>
                    </div>
                </div>

                <div style="display: flex; gap: 25px; align-items: center;">
                    <div style="width: 60px; height: 60px; background: white; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; color: var(--primary-color); box-shadow: var(--shadow-md);">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; font-weight: 850; color: var(--text-dim);  letter-spacing: 2px;">HQ Portal</div>
                        <div style="font-size: 1.1rem; font-weight: 700;">5th Ave, Manhattan, NY 10001</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="auth-card" style="margin: 0;">
            <?php if ($message): ?>
                <div style="background: rgba(16, 185, 129, 0.05); border-left: 4px solid #10b981; color: #10b981; padding: 20px; border-radius: 12px; margin-bottom: 30px; font-weight: 700;">
                    <i class="fa-solid fa-circle-check" style="margin-right: 12px;"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
                    <div class="modern-input-group">
                        <label>Your Name</label>
                        <input type="text" name="name" placeholder="Johnathan Doe" required>
                    </div>
                    <div class="modern-input-group">
                        <label>Electronic Address</label>
                        <input type="email" name="email" placeholder="john@domain.com" required>
                    </div>
                </div>
                <div class="modern-input-group" style="margin-bottom: 25px;">
                    <label>Inquiry Subject</label>
                    <input type="text" name="subject" placeholder="Assistance with acquisition" required>
                </div>
                <div class="modern-input-group" style="margin-bottom: 40px;">
                    <label>Coordinates / Details</label>
                    <textarea name="message" placeholder="How can we assist your journey?" required style="height: 150px; padding: 20px;"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 20px;">TRANSMIT REQUEST</button>
            </form>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
