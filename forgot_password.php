<?php
// forgot_password.php
require_once 'config/init.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

include 'includes/header.php';
?>

<div class="auth-page-container">
    <div class="auth-card">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; margin: 0;">Recover <span class="gradient-text">Key</span></h1>
            <p style="color: var(--text-muted); margin-top: 10px; font-weight: 600; font-size: 1.1rem;">Securely restore access to your account.</p>
        </div>

        <form id="forgotPasswordForm">
            <div style="margin-bottom: 30px;">
                <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); margin-bottom: 10px;  letter-spacing: 1px;">Registered Email</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-envelope-open" style="position: absolute; left: 18px; top: 18px; color: var(--primary-color); opacity: 0.5;"></i>
                    <input type="email" id="emailInput" required placeholder="name@domain.luxury" style="width: 100%; padding: 16px 20px 16px 55px; border: 1.5px solid var(--border-color); border-radius: 15px; font-size: 1rem; color: var(--text-color); font-weight: 600; outline: none; transition: 0.3s; background: var(--container-bg);">
                </div>
            </div>

            <button type="button" onclick="sendResetOTP()" id="submitBtn" class="btn btn-primary" style="padding: 18px; width: 100%;">REQUEST SECURITY CODE</button>
        </form>

        <div style="margin-top: 40px; text-align: center; border-top: 1px solid var(--border-color); padding-top: 30px;">
            <p style="color: var(--text-muted); font-size: 1rem; font-weight: 600;">
                Recalled your key? <a href="login.php" style="color: var(--primary-color); text-decoration: none; font-weight: 800;">Return to Login</a>
            </p>
        </div>
    </div>
</div>

<script>
function sendResetOTP() {
    const email = document.getElementById('emailInput').value;
    if (!email) {
        showToast('Please enter your email.', 'error');
        return;
    }

    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerText = 'PROCESSING...';

    const formData = new FormData();
    formData.append('email', email);

    fetch('ajax_otp.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success') {
            showToast('Security code sent! Redirecting...', 'success');
            setTimeout(() => {
                window.location.href = 'reset_password.php?email=' + encodeURIComponent(email);
            }, 1500);
        } else {
            showToast(data.message, 'error');
            btn.disabled = false;
            btn.innerText = 'REQUEST SECURITY CODE';
        }
    })
    .catch(err => {
        showToast('System error. Try again.', 'error');
        btn.disabled = false;
        btn.innerText = 'REQUEST SECURITY CODE';
    });
}
</script>

<?php include 'includes/footer.php'; ?>
