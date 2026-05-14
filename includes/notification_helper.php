<?php
// includes/notification_helper.php

function notifyUsersForProduct($pdo, $product_id) {
    try {
        // Fetch users waiting for this product
        $stmt = $pdo->prepare("
            SELECT pn.id, u.email, u.full_name, p.name as product_name 
            FROM product_notifications pn
            JOIN users u ON pn.user_id = u.id
            JOIN products p ON pn.product_id = p.id
            WHERE pn.product_id = ? AND pn.status = 'pending'
        ");
        $stmt->execute([$product_id]);
        $notifications = $stmt->fetchAll();

        if (empty($notifications)) return;

        foreach ($notifications as $notif) {
            // Simulate sending email
            $to = $notif['email'];
            $subject = "Back in Stock: " . $notif['product_name'];
            $message = "Hello " . $notif['full_name'] . ",\n\nGood news! The product '" . $notif['product_name'] . "' you were interested in is back in stock. Shop now at E-Shop Plus!\n\nBest Regards,\nE-Shop Team";
            $headers = "From: no-reply@eshop.com";

            // Save to logs/mail_simulation.log since real mail() might not work in local XAMPP
            $logDir = __DIR__ . "/../logs/";
            if (!file_exists($logDir)) mkdir($logDir, 0777, true);
            $logMessage = "[" . date('Y-m-d H:i:s') . "] TO: $to | SUBJECT: $subject | MESSAGE: " . str_replace("\n", " ", $message) . PHP_EOL;
            file_put_contents($logDir . "mail_simulation.log", $logMessage, FILE_APPEND);

            // Update status to notified
            $upd = $pdo->prepare("UPDATE product_notifications SET status = 'notified' WHERE id = ?");
            $upd->execute([$notif['id']]);
        }
    } catch (Exception $e) {
        error_log("Notification Error: " . $e->getMessage());
    }
}
?>
