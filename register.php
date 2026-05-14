<?php
// register.php
require_once 'config/init.php';

// If already logged in, redirect to index
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$message = '';
$message_type = 'info';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Passwords do not match!";
        $message_type = 'error';
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters long.";
        $message_type = 'error';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $message = "This email is already registered!";
            $message_type = 'error';
        } else {
            // Hash password and insert
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$full_name, $email, $hashed_password])) {
                $message = "Registration successful! You can now login.";
                $message_type = 'success';
                // Optional: Auto redirect after few seconds or keep link
            } else {
                $message = "Something went wrong. Please try again.";
                $message_type = 'error';
            }
        }
    }
}

// Now include header after all potential logic
include 'includes/header.php';
?>

<div class="auth-page-container">
    <div class="auth-card">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; margin: 0;">Join <span class="gradient-text">NexCart</span></h1>
            <p style="color: var(--text-muted); margin-top: 10px; font-weight: 600; font-size: 1.1rem;">Begin your journey into the world of luxury.</p>
        </div>
        
        <?php if ($message): ?>
            <div style="background: <?php echo $message_type == 'error' ? 'rgba(239, 68, 68, 0.05)' : 'rgba(16, 185, 129, 0.05)'; ?>; border-left: 4px solid <?php echo $message_type == 'error' ? '#ef4444' : '#10b981'; ?>; color: <?php echo $message_type == 'error' ? '#ef4444' : '#10b981'; ?>; padding: 18px; margin-bottom: 30px; border-radius: 12px; font-size: 0.95rem; font-weight: 600;">
                <i class="fa-solid <?php echo $message_type == 'error' ? 'fa-triangle-exclamation' : 'fa-circle-check'; ?>" style="margin-right: 12px;"></i>
                <?php echo $message; ?>
                <?php if ($message_type == 'success'): ?>
                    <br><a href="login.php" style="color: inherit; text-decoration: underline; font-weight: 800; margin-top: 8px; display: inline-block;">Proceed to Portal</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); margin-bottom: 10px;  letter-spacing: 1px;">Full Legal Name</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-signature" style="position: absolute; left: 18px; top: 18px; color: var(--primary-color); opacity: 0.5;"></i>
                    <input type="text" name="full_name" required placeholder="John Doe" style="width: 100%; padding: 16px 20px 16px 55px; border: 1.5px solid var(--border-color); border-radius: 15px; font-size: 1rem; color: var(--text-color); font-weight: 600; outline: none; transition: 0.3s; background: var(--container-bg);">
                </div>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); margin-bottom: 10px;  letter-spacing: 1px;">Electronic Address</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-envelope-open" style="position: absolute; left: 18px; top: 18px; color: var(--primary-color); opacity: 0.5;"></i>
                    <input type="email" name="email" required placeholder="name@domain.luxury" style="width: 100%; padding: 16px 20px 16px 55px; border: 1.5px solid var(--border-color); border-radius: 15px; font-size: 1rem; color: var(--text-color); font-weight: 600; outline: none; transition: 0.3s; background: var(--container-bg);">
                </div>
            </div>

            <div class="reg-pass-group">
                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); margin-bottom: 10px;  letter-spacing: 1px;">Passcode</label>
                    <div style="position: relative;">
                        <input type="password" name="password" id="regPass" required placeholder="••••••••" style="width: 100%; padding: 16px 20px; border: 1.5px solid var(--border-color); border-radius: 15px; font-size: 1rem; color: var(--text-color); font-weight: 600; outline: none; transition: 0.3s; background: var(--container-bg);">
                    </div>
                </div>
                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); margin-bottom: 10px;  letter-spacing: 1px;">Confirm</label>
                    <div style="position: relative;">
                        <input type="password" name="confirm_password" id="confirmPass" required placeholder="••••••••" style="width: 100%; padding: 16px 20px; border: 1.5px solid var(--border-color); border-radius: 15px; font-size: 1rem; color: var(--text-color); font-weight: 600; outline: none; transition: 0.3s; background: var(--container-bg);">
                    </div>
                </div>
            </div>

<style>
.reg-pass-group {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 40px;
}
@media (min-width: 576px) {
    .reg-pass-group {
        grid-template-columns: 1fr 1fr;
    }
}
</style>

            <button type="submit" class="btn btn-primary" style="padding: 18px;">INITIATE MEMBERSHIP</button>
        </form>

        <div style="margin-top: 40px; text-align: center; border-top: 1px solid var(--border-color); padding-top: 30px;">
            <p style="color: var(--text-muted); font-size: 1rem; font-weight: 600;">
                Already part of the collection? <a href="login.php" style="color: var(--primary-color); text-decoration: none; font-weight: 800;">Portal Access</a>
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
