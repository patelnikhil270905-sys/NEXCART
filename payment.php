<?php
// payment.php
include 'includes/header.php';

if (!isset($_GET['order_id'])) {
    header('Location: index.php');
    exit;
}

$order_id = $_GET['order_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}
?>

<div class="container" style="padding: 120px 0; display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 200px);">
    <div id="paymentBox" style="max-width: 500px; width: 100%; background: var(--glass-bg); backdrop-filter: blur(25px); border: 1px solid var(--glass-border); padding: 60px; border-radius: var(--border-radius-lg); box-shadow: var(--shadow-xl); position: relative; overflow: hidden; text-align: center;">
        
        <!-- Main Interface -->
        <div id="ui-main">
            <div style="display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 40px; opacity: 0.8;">
                <img src="https://razorpay.com/assets/razorpay-glyph.svg" width="40" style="filter: drop-shadow(0 0 10px rgba(51,153,204,0.3));">
                <span style="font-size: 1.8rem; font-weight: 850; color: #3399cc; letter-spacing: -1px;">SecurePortal</span>
            </div>
            
            <div style="background: rgba(99, 102, 241, 0.03); padding: 40px; border-radius: 25px; margin-bottom: 40px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <p style="color: var(--text-muted); margin-bottom: 8px; font-size: 0.85rem; font-weight: 850;  letter-spacing: 2px;">Investment Value</p>
                <p style="font-size: 3.2rem; font-weight: 850; color: var(--text-color); margin: 0; letter-spacing: -2px;">$<?php echo format_price($order['total_amount']); ?></p>
                <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 15px; font-weight: 700;">TRANSACTION ID: #<?php echo $order_id; ?></div>
            </div>

            <div style="text-align: left; margin-bottom: 45px;">
                <p style="font-weight: 850; font-size: 0.75rem; color: var(--text-muted);  letter-spacing: 2px; margin-bottom: 20px;">Authenticated Method</p>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php 
                    $icon = 'fa-credit-card';
                    $label = 'Premium Card Acquisition';
                    if ($order['payment_method'] == 'Net Banking') {
                        $icon = 'fa-building-columns';
                        $label = 'Institutional Transfer';
                    } elseif ($order['payment_method'] == 'UPI') {
                        $icon = 'fa-mobile-screen-button';
                        $label = 'Unified Interface (UPI)';
                    }
                    ?>
                    <div style="display: flex; align-items: center; gap: 20px; padding: 20px; border: 1.5px solid #3399cc; border-radius: 15px; background: rgba(51,153,204,0.05);">
                        <div style="width: 45px; height: 45px; background: #3399cc; color: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                            <i class="fa-solid <?php echo $icon; ?>"></i>
                        </div>
                        <div style="flex: 1;">
                            <span style="font-weight: 850; font-size: 1rem; color: var(--text-color);"><?php echo $label; ?></span>
                            <div style="font-size: 0.75rem; color: #3399cc; font-weight: 700;  margin-top: 2px;">Verified Security</div>
                        </div>
                        <i class="fa-solid fa-circle-check" style="color: #3399cc; font-size: 1.4rem;"></i>
                    </div>
                </div>
            </div>

            <form id="paymentForm" action="payment_process.php" method="POST">
                <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="pay_now" value="1">
                <button type="button" onclick="startSimulation()" class="btn btn-primary" style="padding: 22px; width: 100%; border-radius: 20px; font-weight: 850; font-size: 1.1rem; box-shadow: 0 15px 35px rgba(51,153,204,0.25);">
                    AUTHORIZE DISBURSEMENT
                </button>
            </form>
            <p style="margin-top: 25px; color: var(--text-muted); font-size: 0.8rem; font-weight: 700;">By proceeding, you authorize this transaction under global security standards.</p>
        </div>

        <!-- Processing State -->
        <div id="ui-processing" style="display: none; padding: 60px 0;">
            <div class="premium-spinner"></div>
            <h2 style="margin-top: 40px; font-weight: 850; color: var(--text-color); font-size: 2rem; letter-spacing: -1px;">Synchronizing...</h2>
            <p style="color: var(--text-muted); margin-top: 15px; font-size: 1.1rem; font-weight: 600;">Verifying credentials with the network.</p>
        </div>

        <!-- Success State -->
        <div id="ui-success" style="display: none; padding: 60px 0;">
            <div style="width: 120px; height: 120px; background: #10b981; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; font-size: 4rem; box-shadow: 0 20px 40px rgba(16,185,129,0.3); animation: successAnim 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);">
                <i class="fa-solid fa-check"></i>
            </div>
            <h2 style="margin-top: 40px; font-weight: 850; color: var(--text-color); font-size: 2.2rem; letter-spacing: -1px;">Transaction Secured</h2>
            <p style="color: var(--text-muted); margin-top: 15px; font-size: 1.1rem; font-weight: 600;">Finalizing your order placement.</p>
        </div>

    </div>
</div>

<style>
.premium-spinner {
    width: 100px;
    height: 100px;
    border: 8px solid rgba(99, 102, 241, 0.05);
    border-top: 8px solid #3399cc;
    border-radius: 50%;
    margin: 0 auto;
    animation: spin-luxury 1s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    position: relative;
}
.premium-spinner::after {
    content: ''; position: absolute; inset: 15px; border: 4px solid transparent; border-bottom: 4px solid #10b981; border-radius: 50%; animation: spin-luxury 1.5s linear infinite reverse;
}

@keyframes spin-luxury { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
@keyframes successAnim { 0% { transform: scale(0.6); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }

#paymentBox { transition: 0.5s ease; }
</style>

<script>
function startSimulation() {
    const main = document.getElementById('ui-main');
    const proc = document.getElementById('ui-processing');
    const succ = document.getElementById('ui-success');
    
    // Switch to processing
    main.style.opacity = '0';
    setTimeout(() => {
        main.style.display = 'none';
        proc.style.display = 'block';
        proc.style.opacity = '1';
        
        // Simulate thinking/bank communication
        setTimeout(() => {
            proc.style.opacity = '0';
            setTimeout(() => {
                proc.style.display = 'none';
                succ.style.display = 'block';
                succ.style.opacity = '1';
                
                // Final Redirection
                setTimeout(() => {
                    document.getElementById('paymentForm').submit();
                }, 2000);
            }, 300);
        }, 3500);
    }, 300);
}
</script>

<?php include 'includes/footer.php'; ?>
