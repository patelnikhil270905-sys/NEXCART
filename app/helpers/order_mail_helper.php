<?php
// app/helpers/order_mail_helper.php

/**
 * Helper class for sending Order related emails with PDF invoices
 */
class OrderMailHelper {
    
    public static function sendOrderInvoice($pdo, $order_id) {
        try {
            $log_file = __DIR__ . '/../../logs/mail_debug.log';
            if (!is_dir(dirname($log_file))) mkdir(dirname($log_file), 0777, true);

            // 1. Fetch Order Details
            $stmt = $pdo->prepare("SELECT o.*, u.full_name as customer_name, u.email as customer_email 
                                  FROM orders o 
                                  JOIN users u ON o.user_id = u.id 
                                  WHERE o.id = ?");
            $stmt->execute([$order_id]);
            $order = $stmt->fetch();

            if (!$order) {
                file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] Error: Order #$order_id not found in database.\n", FILE_APPEND);
                return false;
            }

            file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] Processing Order #$order_id for {$order['customer_email']}\n", FILE_APPEND);

            // 2. Fetch Order Items
            $stmt = $pdo->prepare("SELECT oi.*, p.name as product_name 
                                  FROM order_items oi 
                                  JOIN products p ON oi.product_id = p.id 
                                  WHERE oi.order_id = ?");
            $stmt->execute([$order_id]);
            $items = $stmt->fetchAll();

            // 3. Generate HTML Content
            $html = self::generateInvoiceHTML($order, $items);

            // 4. Generate PDF using Dompdf (if available)
            $pdf_content = null;
            if (file_exists(__DIR__ . '/../libs/dompdf/vendor/autoload.php')) {
                require_once __DIR__ . '/../libs/dompdf/vendor/autoload.php';
                $dompdf = new \Dompdf\Dompdf();
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $pdf_content = $dompdf->output();
            }

            // 5. Send Email
            $mailConfig = require __DIR__ . '/../../config/mail.php';
            require_once __DIR__ . '/SMTPClient.php';

            $smtp = new SMTPClient();
            $smtp->setServer($mailConfig['SMTP_HOST'], $mailConfig['SMTP_PORT'], $mailConfig['SMTP_SEC']);
            $smtp->setSender($mailConfig['FROM_EMAIL'], $mailConfig['SMTP_USER'], $mailConfig['SMTP_PASS'], $mailConfig['FROM_NAME']);
            
            $subject = "Order Confirmed - #" . $order_id . " | NexCart";
            
            // Normalize line endings to CRLF for SMTP compatibility
            $html = str_replace(["\r\n", "\r", "\n"], "\r\n", $html);
            
            $smtp->setMail($order['customer_email'], $subject, $html, "text/html");
            
            if ($pdf_content) {
                $smtp->addRawAttachment($pdf_content, "Invoice_" . $order_id . ".pdf", "application/pdf");
                file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] PDF attachment added.\n", FILE_APPEND);
            }

            file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] Connecting to SMTP: {$mailConfig['SMTP_HOST']}:{$mailConfig['SMTP_PORT']} (Security: {$mailConfig['SMTP_SEC']})\n", FILE_APPEND);

            $status = $smtp->sendMail();
            
            if (!$status) {
                file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] SMTP FAILURE: " . $smtp->error . "\n", FILE_APPEND);
            }

            $log_msg = "[" . date('Y-m-d H:i:s') . "] Order #$order_id | To: {$order['customer_email']} | Status: " . ($status ? "Sent" : "Failed") . "\n";
            file_put_contents($log_file, $log_msg, FILE_APPEND);

            return $status;

        } catch (Exception $e) {
            $log_err = "[" . date('Y-m-d H:i:s') . "] Order #$order_id | Error: " . $e->getMessage() . "\n";
            file_put_contents(__DIR__ . '/../../logs/mail_debug.log', $log_err, FILE_APPEND);
            error_log("Order Mail Error: " . $e->getMessage());
            return false;
        }
    }

    private static function generateInvoiceHTML($order, $items) {
        $store_name = "NexCart";
        $order_date = date('d M, Y', strtotime($order['created_at']));
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        // Items Table Rows
        $items_html = "";
        foreach ($items as $item) {
            $item_total = $item['price'] * $item['quantity'];
            $items_html .= "
                <tr>
                    <td style='padding: 12px; border-bottom: 1px solid #eee; text-align: left;'>{$item['product_name']}</td>
                    <td style='padding: 12px; border-bottom: 1px solid #eee; text-align: center;'>{$item['quantity']}</td>
                    <td style='padding: 12px; border-bottom: 1px solid #eee; text-align: right;'>$" . format_price($item['price']) . "</td>
                    <td style='padding: 12px; border-bottom: 1px solid #eee; text-align: right;'>$" . format_price($item_total) . "</td>
                </tr>";
        }

        $tax = $subtotal * 0.05; // 5% tax example
        $grand_total = $order['total_amount'];

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.6; margin: 0; padding: 0; }
                .container { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; }
                .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #6366f1; padding-bottom: 20px; }
                .header h1 { color: #6366f1; margin: 0; font-size: 28px; }
                .info-grid { display: flex; justify-content: space-between; margin-bottom: 30px; }
                .info-col { width: 48%; }
                .info-col h3 { font-size: 14px; color: #888; text-transform: uppercase; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
                .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
                .table th { background: #f9fafb; padding: 12px; text-align: left; font-size: 14px; border-bottom: 1px solid #eee; }
                .totals { float: right; width: 250px; }
                .totals-row { display: flex; justify-content: space-between; padding: 5px 0; }
                .footer { margin-top: 50px; text-align: center; font-size: 13px; color: #888; border-top: 1px solid #eee; padding-top: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>{$store_name}</h1>
                    <p style='margin: 5px 0; color: #888;'>Premium E-Commerce Experience</p>
                </div>

                <div style='margin-bottom: 30px;'>
                    <table width='100%'>
                        <tr>
                            <td valign='top' width='50%'>
                                <h3 style='font-size: 12px; color: #888; text-transform: uppercase; margin-bottom: 5px;'>Billed To:</h3>
                                <div style='font-weight: bold; font-size: 16px;'>{$order['customer_name']}</div>
                                <div style='font-size: 14px; color: #555;'>{$order['shipping_address']}</div>
                            </td>
                            <td valign='top' align='right' width='50%'>
                                <h3 style='font-size: 12px; color: #888; text-transform: uppercase; margin-bottom: 5px;'>Order Details:</h3>
                                <div style='font-size: 14px;'><strong>Order ID:</strong> #{$order_id}</div>
                                <div style='font-size: 14px;'><strong>Date:</strong> {$order_date}</div>
                                <div style='font-size: 14px;'><strong>Status:</strong> " . strtoupper($order['status']) . "</div>
                            </td>
                        </tr>
                    </table>
                </div>

                <table class='table'>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th style='text-align: center;'>Qty</th>
                            <th style='text-align: right;'>Price</th>
                            <th style='text-align: right;'>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        {$items_html}
                    </tbody>
                </table>

                <table width='100%'>
                    <tr>
                        <td width='60%'></td>
                        <td width='40%'>
                            <table width='100%'>
                                <tr>
                                    <td style='padding: 5px 0; color: #888;'>Subtotal:</td>
                                    <td style='padding: 5px 0; text-align: right;'>$" . format_price($subtotal) . "</td>
                                </tr>
                                " . ($order['discount'] > 0 ? "
                                <tr>
                                    <td style='padding: 5px 0; color: #10b981;'>Discount:</td>
                                    <td style='padding: 5px 0; text-align: right; color: #10b981;'>-$" . format_price($order['discount']) . "</td>
                                </tr>" : "") . "
                                <tr>
                                    <td style='padding: 5px 0; font-weight: bold; font-size: 18px; border-top: 2px solid #6366f1; padding-top: 10px;'>Grand Total:</td>
                                    <td style='padding: 5px 0; font-weight: bold; font-size: 18px; border-top: 2px solid #6366f1; padding-top: 10px; text-align: right; color: #6366f1;'>$" . format_price($grand_total) . "</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <div class='footer'>
                    <p style='font-weight: bold; color: #333;'>Thank you for shopping with NexCart!</p>
                    <p>If you have any questions about this invoice, please contact us at support@nexcart.com</p>
                    <p>&copy; " . date('Y') . " {$store_name}. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";
    }
}
