<?php
// includes/email_helper.php

function send_order_confirmation($order_id, $customer_email, $total_amount) {
    /**
     * In production, use PHPMailer or a service like SendGrid/Mailgun.
     * Example: https://github.com/PHPMailer/PHPMailer
     */
    
    $subject = "Order Confirmation - E-Shop #$order_id";
    $message = "Hi there,\n\nYour order #$order_id for $$total_amount has been placed successfully. Thank you for shopping with us!\n\nBest,\nE-Shop Team";
    $headers = "From: no-reply@eshop.com";

    // MOCK: Log to a file instead of sending
    file_put_contents('mail_log.txt', "[".date('Y-m-d H:i:s')."] To: $customer_email | Sub: $subject | Body: $message\n", FILE_APPEND);
    
    return true;
}
?>
