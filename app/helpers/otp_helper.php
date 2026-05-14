<?php
// app/helpers/otp_helper.php

/**
 * Generate a 6-digit OTP
 */
function generate_otp() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

/**
 * "Send" OTP via Email (Integrated with User Credentials)
 */
function send_otp_mail($email, $otp) {
    $mailConfig = require __DIR__ . '/../../config/mail.php';
    $subject = "Your NexCart Access Code";
    $message = "Your one-time passcode for NexCart is: $otp. It will expire in 10 minutes.";
    
    // Always log for local reference
    $log_dir = __DIR__ . '/../../logs';
    if (!is_dir($log_dir)) mkdir($log_dir, 0777, true);
    $log_message = "[" . date('Y-m-d H:i:s') . "] To: $email | OTP: $otp | Method: " . $mailConfig['METHOD'] . "\n";
    file_put_contents($log_dir . '/otp.log', $log_message, FILE_APPEND);

    if ($mailConfig['METHOD'] === 'SMTP') {
        require_once __DIR__ . '/SMTPClient.php';
        $smtp = new SMTPClient();
        $smtp->setServer($mailConfig['SMTP_HOST'], $mailConfig['SMTP_PORT'], $mailConfig['SMTP_SEC']);
        $smtp->setSender($mailConfig['FROM_EMAIL'], $mailConfig['SMTP_USER'], $mailConfig['SMTP_PASS']);
        $smtp->setMail($email, $subject, $message);
        return $smtp->sendMail();
    } elseif ($mailConfig['METHOD'] === 'MAIL') {
        $headers = "From: " . $mailConfig['FROM_NAME'] . " <" . $mailConfig['FROM_EMAIL'] . ">\r\n";
        $headers .= "Reply-To: " . $mailConfig['FROM_EMAIL'] . "\r\n";
        $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
        return mail($email, $subject, $message, $headers);
    }
    
    return true; 
}

/**
 * Save OTP to database
 */
function save_otp($pdo, $email, $otp) {
    // Relying on MySQL's internal clock prevents PHP/SQL timezone mismatch errors
    $stmt = $pdo->prepare("UPDATE users SET otp_code = ?, otp_expires_at = DATE_ADD(NOW(), INTERVAL 10 MINUTE) WHERE email = ?");
    return $stmt->execute([$otp, $email]);
}

/**
 * Verify OTP
 */
function verify_otp($pdo, $email, $otp) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND otp_code = ? AND otp_expires_at > NOW()");
    $stmt->execute([$email, $otp]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Clear OTP after use
        $pdo->prepare("UPDATE users SET otp_code = NULL, otp_expires_at = NULL WHERE id = ?")->execute([$user['id']]);
        return $user;
    }
    return false;
}
?>
