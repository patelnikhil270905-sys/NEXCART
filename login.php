<?php
// login.php
require_once 'config/init.php';
require_once 'app/helpers/otp_helper.php';

// If already logged in, redirect to index
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$login_mode = $_POST['login_mode'] ?? 'password'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login_action'])) {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = "Security validation failed. Please refresh.";
    } else {
        $email = trim($_POST['email']);
        $remember = isset($_POST['remember_me']);

        $user = null;
        if ($login_mode === 'password') {
            $password = $_POST['password'];
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $found_user = $stmt->fetch();
            if ($found_user && password_verify($password, $found_user['password'])) {
                $user = $found_user;
            } else {
                $error = "Invalid credentials. Please verify your access details.";
            }
        } else if ($login_mode === 'otp') {
            $otp = trim($_POST['otp']);
            $user = verify_otp($pdo, $email, $otp);
            if (!$user) {
                $error = "Invalid or expired security code.";
            }
        }

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            if ($remember) set_remember_me($pdo, $user['id']);
            if (function_exists('sync_cart')) sync_cart($pdo, $user['id']);
            
            if ($user['role'] == 'admin') {
                redirect_with('admin/index.php', "Executive access granted. Welcome back.", 'success');
            } else {
                redirect_with('index.php', "Welcome back to NexCart, " . $user['full_name'], 'success');
            }
            exit;
        }
    }
}

include 'includes/header.php';
?>

<div class="auth-page-container">
    <div class="auth-card" id="loginCard">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; margin: 0;">Access <span class="gradient-text">Portal</span></h1>
            <p style="color: var(--text-muted); margin-top: 10px; font-weight: 600; font-size: 1.1rem;" id="loginSubtitle">Elite entry for refined acquisition.</p>
        </div>
        
        <?php if ($error): ?>
            <div style="background: rgba(239, 68, 68, 0.05); border-left: 4px solid #ef4444; color: #ef4444; padding: 18px; margin-bottom: 30px; border-radius: 12px; font-size: 0.95rem; font-weight: 600;">
                <i class="fa-solid fa-triangle-exclamation" style="margin-right: 12px;"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" id="loginForm">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="login_mode" id="loginMode" value="<?php echo h($login_mode); ?>">
            <input type="hidden" name="login_action" value="1">
            
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); margin-bottom: 10px;  letter-spacing: 1px;">Identifier</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-envelope-open" style="position: absolute; left: 18px; top: 18px; color: var(--primary-color); opacity: 0.5;"></i>
                    <input type="email" name="email" id="emailInput" required value="<?php echo isset($_POST['email']) ? h($_POST['email']) : ''; ?>" placeholder="name@domain.luxury" style="width: 100%; padding: 16px 20px 16px 55px; border: 1.5px solid var(--border-color); border-radius: 15px; font-size: 1rem; color: var(--text-color); font-weight: 600; outline: none; transition: 0.3s; background: var(--container-bg);">
                </div>
            </div>

            <!-- Password Field -->
            <div id="passwordArea" style="<?php echo $login_mode === 'otp' ? 'display:none;' : ''; ?>; margin-bottom: 25px;">
                <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); margin-bottom: 10px;  letter-spacing: 1px;">Passcode</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-key" style="position: absolute; left: 18px; top: 18px; color: var(--primary-color); opacity: 0.5;"></i>
                    <input type="password" name="password" id="passwordInput" placeholder="••••••••" style="width: 100%; padding: 16px 55px 16px 55px; border: 1.5px solid var(--border-color); border-radius: 15px; font-size: 1rem; color: var(--text-color); font-weight: 600; outline: none; transition: 0.3s; background: var(--container-bg);">
                    <i class="fa-solid fa-eye-slash" onclick="togglePass('passwordInput', this)" style="position: absolute; right: 18px; top: 18px; color: var(--text-muted); cursor: pointer; transition: 0.3s;"></i>
                </div>
            </div>

            <!-- OTP Field -->
            <div id="otpArea" style="<?php echo $login_mode === 'otp' ? '' : 'display:none;'; ?>; margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted);  letter-spacing: 1px;">Security Code</label>
                    <button type="button" onclick="requestOTP()" id="otpTimerBtn" style="background: none; border: none; color: var(--primary-color); font-size: 0.75rem; font-weight: 850; cursor: pointer;  letter-spacing: 1px;">GET CODE</button>
                </div>
                <div style="position: relative;">
                    <i class="fa-solid fa-shield-halved" style="position: absolute; left: 18px; top: 18px; color: var(--primary-color); opacity: 0.5;"></i>
                    <input type="text" name="otp" id="otpInput" placeholder="6-digit code" maxlength="6" style="width: 100%; padding: 16px 20px 16px 55px; border: 1.5px solid var(--border-color); border-radius: 15px; font-size: 1rem; color: var(--text-color); font-weight: 800; letter-spacing: 8px; outline: none; transition: 0.3s; background: var(--container-bg);">
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 0.9rem; font-weight: 700; color: var(--text-color);">
                    <input type="checkbox" name="remember_me" style="width: 18px; height: 18px; border-radius: 6px; accent-color: var(--primary-color);">
                    Persistent Access
                </label>
                <a href="forgot_password.php" style="font-size: 0.85rem; color: var(--text-muted); text-decoration: none; font-weight: 700;  letter-spacing: 0.5px;">Recover Key</a>
            </div>

            <div style="margin-bottom: 40px; text-align: center;">
                <a href="javascript:void(0)" onclick="toggleMode()" id="modeSwitchBtn" style="font-size: 0.9rem; color: var(--primary-color); text-decoration: none; font-weight: 800;  letter-spacing: 0.5px;">
                    <?php echo $login_mode === 'otp' ? 'Use Passcode' : 'Login via OTP'; ?>
                </a>
            </div>

            <button type="submit" class="btn btn-primary" style="padding: 18px; width: 100%;">GRANT ACCESS</button>
        </form>

        <div style="margin-top: 40px; text-align: center; border-top: 1px solid var(--border-color); padding-top: 30px;">
            <p style="color: var(--text-muted); font-size: 1rem; font-weight: 600;">
                New to the collection? <a href="register.php" style="color: var(--primary-color); text-decoration: none; font-weight: 800;">Initiate Membership</a>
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

function toggleMode() {
    const mode = document.getElementById('loginMode');
    const pwdArea = document.getElementById('passwordArea');
    const otpArea = document.getElementById('otpArea');
    const switchBtn = document.getElementById('modeSwitchBtn');
    const subtitle = document.getElementById('loginSubtitle');

    if (mode.value === 'password') {
        mode.value = 'otp';
        pwdArea.style.display = 'none';
        otpArea.style.display = 'block';
        switchBtn.innerText = 'Use Passcode';
        subtitle.innerText = 'One-time authentication for secure entry.';
    } else {
        mode.value = 'password';
        pwdArea.style.display = 'block';
        otpArea.style.display = 'none';
        switchBtn.innerText = 'Login via OTP';
        subtitle.innerText = 'Elite entry for refined acquisition.';
    }
}

function requestOTP() {
    const email = document.getElementById('emailInput').value;
    if (!email) {
        showToast('Please enter your email first.', 'error');
        return;
    }
    const btn = document.getElementById('otpTimerBtn');
    btn.disabled = true;
    btn.innerText = 'SENDING...';
    const formData = new FormData();
    formData.append('email', email);
    fetch('ajax_otp.php', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success') {
            showToast(data.message, 'success');
            startTimer(60);
        } else {
            showToast(data.message, 'error');
            btn.disabled = false;
            btn.innerText = 'GET CODE';
        }
    })
    .catch(err => {
        showToast('System error. Check connection.', 'error');
        btn.disabled = false;
        btn.innerText = 'GET CODE';
    });
}

function startTimer(seconds) {
    const btn = document.getElementById('otpTimerBtn');
    let timer = seconds;
    const interval = setInterval(() => {
        btn.innerText = `RESEND IN ${timer}S`;
        timer--;
        if (timer < 0) {
            clearInterval(interval);
            btn.disabled = false;
            btn.innerText = 'GET CODE';
        }
    }, 1000);
}
</script>

<?php include 'includes/footer.php'; ?>
