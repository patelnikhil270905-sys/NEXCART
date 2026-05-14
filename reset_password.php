<?php
// reset_password.php
require_once 'config/init.php';
require_once 'app/helpers/otp_helper.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$email = $_GET['email'] ?? '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $otp = trim($_POST['otp']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($otp) || empty($new_password)) {
        $error = "All fields are required.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Verify OTP and get user
        $user = verify_otp($pdo, $email, $otp);
        if ($user) {
            // Update password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$hashed_password, $user['id']])) {
                $success = "Password successfully reset. You can now login.";
                header('Refresh: 3; URL=login.php');
            } else {
                $error = "Failed to update password. Please try again.";
            }
        } else {
            $error = "Invalid or expired security code.";
        }
    }
}

include 'includes/header.php';
?>

<div class="auth-page-container">
    <div class="auth-card">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; margin: 0;">Reset <span class="gradient-text">Passcode</span></h1>
            <p style="color: var(--text-muted); margin-top: 10px; font-weight: 600; font-size: 1.1rem;">Define your new secure access credentials.</p>
        </div>

        <?php if ($error): ?>
            <div style="background: rgba(239, 68, 68, 0.05); border-left: 4px solid #ef4444; color: #ef4444; padding: 18px; margin-bottom: 30px; border-radius: 12px; font-size: 0.95rem; font-weight: 600;">
                <i class="fa-solid fa-triangle-exclamation" style="margin-right: 12px;"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div style="background: rgba(16, 185, 129, 0.05); border-left: 4px solid #10b981; color: #10b981; padding: 18px; margin-bottom: 30px; border-radius: 12px; font-size: 0.95rem; font-weight: 600;">
                <i class="fa-solid fa-circle-check" style="margin-right: 12px;"></i>
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form action="reset_password.php?email=<?php echo h($email); ?>" method="POST">
            <input type="hidden" name="email" value="<?php echo h($email); ?>">
            
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); margin-bottom: 10px;  letter-spacing: 1px;">Security Code (OTP)</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-shield-halved" style="position: absolute; left: 18px; top: 18px; color: var(--primary-color); opacity: 0.5;"></i>
                    <input type="text" name="otp" required maxlength="6" placeholder="Enter 6-digit code" style="width: 100%; padding: 16px 20px 16px 55px; border: 1.5px solid var(--border-color); border-radius: 15px; font-size: 1rem; color: var(--text-color); font-weight: 800; letter-spacing: 5px; outline: none; transition: 0.3s; background: var(--container-bg);">
                </div>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); margin-bottom: 10px;  letter-spacing: 1px;">New Passcode</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-lock" style="position: absolute; left: 18px; top: 18px; color: var(--primary-color); opacity: 0.5;"></i>
                    <input type="password" name="new_password" id="new_password" required placeholder="••••••••" style="width: 100%; padding: 16px 55px 16px 55px; border: 1.5px solid var(--border-color); border-radius: 15px; font-size: 1rem; color: var(--text-color); font-weight: 600; outline: none; transition: 0.3s; background: var(--container-bg);">
                    <i class="fa-solid fa-eye-slash" onclick="togglePass('new_password', this)" style="position: absolute; right: 18px; top: 18px; color: var(--text-muted); cursor: pointer; transition: 0.3s;"></i>
                </div>
            </div>

            <div style="margin-bottom: 40px;">
                <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); margin-bottom: 10px;  letter-spacing: 1px;">Verify Passcode</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-circle-check" style="position: absolute; left: 18px; top: 18px; color: var(--primary-color); opacity: 0.5;"></i>
                    <input type="password" name="confirm_password" id="confirm_password" required placeholder="••••••••" style="width: 100%; padding: 16px 55px 16px 55px; border: 1.5px solid var(--border-color); border-radius: 15px; font-size: 1rem; color: var(--text-color); font-weight: 600; outline: none; transition: 0.3s; background: var(--container-bg);">
                    <i class="fa-solid fa-eye-slash" onclick="togglePass('confirm_password', this)" style="position: absolute; right: 18px; top: 18px; color: var(--text-muted); cursor: pointer; transition: 0.3s;"></i>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="padding: 18px; width: 100%;">FINALIZE RESTORATION</button>
        </form>
        <?php endif; ?>

        <div style="margin-top: 40px; text-align: center; border-top: 1px solid var(--border-color); padding-top: 30px;">
            <p style="color: var(--text-muted); font-size: 1rem; font-weight: 600;">
                Access restored? <a href="login.php" style="color: var(--primary-color); text-decoration: none; font-weight: 800;">Log In Now</a>
            </p>
        </div>
    </div>
</div>

<script>
function togglePass(id, icon) {
    const input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
        icon.style.color = 'var(--primary-color)';
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
        icon.style.color = 'var(--text-muted)';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
