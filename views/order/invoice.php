<?php
// Mock Invoice PDF View (For simulation, this prints a clean invoice)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $order['id'] ?></title>
    <style>
        body { font-family: sans-serif; padding: 40px; color: #333; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 24px; font-weight: bold; color: #2563eb; }
        .invoice-title { font-size: 30px; color: #999;  }
        .details { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .bill-to h3 { margin-top: 0; color: #666; font-size: 14px;  }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #f9fafb; text-align: left; padding: 12px; border-bottom: 1px solid #eee; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .total-section { float: right; width: 300px; }
        .total-row { display: flex; justify-content: space-between; padding: 5px 0; }
        .grand-total { font-weight: bold; font-size: 18px; color: #2563eb; border-top: 2px solid #eee; margin-top: 10px; padding-top: 10px; }
        .footer { margin-top: 100px; text-align: center; color: #999; font-size: 12px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="background: #fdf6e3; padding: 10px; text-align: center; margin-bottom: 20px; border-radius: 5px; border: 1px solid #eee;">
        This is a generated invoice. <button onclick="window.print()">Print / Save as PDF</button>
    </div>

    <div class="header">
        <div class="logo">E-Shop Plus</div>
        <div class="invoice-title">Invoice</div>
    </div>

    <div class="details">
        <div class="bill-to">
            <h3>Billed To:</h3>
            <strong><?= htmlspecialchars($order['user_name']) ?></strong><br>
            <?= nl2br(htmlspecialchars($order['shipping_address'])) ?><br>
            Email: <?= htmlspecialchars($order['user_email']) ?>
        </div>
        <div class="invoice-info" style="text-align: right;">
            <strong>Invoice #:</strong> <?= $order['id'] ?><br>
            <strong>Date:</strong> <?= date('M d, Y', strtotime($order['created_at'])) ?><br>
            <strong>Payment ID:</strong> <?= $order['payment_id'] ?><br>
            <strong>Status:</strong> <?= strtoupper($order['payment_status']) ?>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Price</th>
                <th>Quantity</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= format_price($item['price']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td style="text-align: right;"><?= format_price($item['price'] * $item['quantity']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span>Subtotal:</span>
            <span><?= format_price($order['total_amount'] / 1.18) ?></span>
        </div>
        <div class="total-row">
            <span>GST (18%):</span>
            <span><?= format_price($order['total_amount'] - ($order['total_amount'] / 1.18)) ?></span>
        </div>
        <div class="total-row grand-total">
            <span>Total:</span>
            <span><?= format_price($order['total_amount']) ?></span>
        </div>
    </div>

    <div style="clear: both;"></div>

    <div class="footer">
        Thank you for shopping with E-Shop Plus!<br>
        For any queries, contact support@eshop.com
    </div>
</body>
</html>
