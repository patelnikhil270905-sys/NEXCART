<?php
// ajax_otp.php
require_once 'config/init.php';
require_once 'app/helpers/otp_helper.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = trim($_POST['email'] ?? '');
        
        if (empty($email)) {
            echo json_encode(['status' => 'error', 'message' => 'Email is required.']);
            exit;
        }

        // Check if user exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            echo json_encode(['status' => 'error', 'message' => 'No account found with this email.']);
            exit;
        }

        $otp = generate_otp();
        if (save_otp($pdo, $email, $otp)) {
            if (send_otp_mail($email, $otp)) {
                echo json_encode(['status' => 'success', 'message' => 'OTP has been sent to your email address.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to transmit security code. Please check mail configuration.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database synchronization error.']);
        }
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'System interface error: ' . $e->getMessage()]);
}
?>
