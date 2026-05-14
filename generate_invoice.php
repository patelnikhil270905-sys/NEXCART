<?php
// generate_invoice.php
require_once 'includes/db_connect.php';
session_start();

if (!isset($_GET['order_id']) || !isset($_SESSION['user_id'])) {
    die("Access Denied");
}

$order_id = $_GET['order_id'];

// Authorization: Only owner or admin can see invoice
if ($_SESSION['role'] === 'admin') {
    $stmt = $pdo->prepare("SELECT o.*, u.full_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
    $stmt->execute([$order_id]);
} else {
    $stmt = $pdo->prepare("SELECT o.*, u.full_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
}

$order = $stmt->fetch();

if (!$order) {
    die("Order not found or access denied.");
}

$stmt_items = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll();

// QR Code URL (GoQR.me API)
$qr_data = "OID:" . $order_id . "|USER:" . $order['full_name'] . "|TOTAL:" . $order['total_amount'];
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=" . urlencode($qr_data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexCart Invoice #<?php echo $order_id; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #000000;
            --text-main: #111827;
            --text-muted: #6b7280;
            --text-light: #9ca3af;
            --border: #e5e7eb;
            --bg-light: #f9fafb;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            color: var(--text-main); 
            line-height: 1.5;
            background: #e5e5e5;
            padding: 40px 20px;
            -webkit-font-smoothing: antialiased;
        }

        .invoice-wrapper { 
            max-width: 900px; 
            margin: 0 auto; 
            background: #ffffff;
            padding: 80px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            position: relative;
        }

        /* Top Bar */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 60px;
        }

        .brand-logo {
            font-family: 'Outfit', sans-serif;
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -2px;
            color: var(--primary);
            line-height: 1;
        }

        .brand-logo span {
            font-weight: 400;
            color: var(--text-muted);
        }
        
        .brand-details {
            margin-top: 10px;
            font-size: 0.85rem;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--text-main);
            margin-bottom: 5px;
            line-height: 1;
            
        }

        .invoice-title p {
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-muted);
        }

        /* Meta Grid */
        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 60px;
            padding-top: 40px;
            border-top: 2px solid var(--primary);
        }

        .meta-col h3 {
            font-size: 0.75rem;
            font-weight: 700;
            
            letter-spacing: 2px;
            color: var(--text-light);
            margin-bottom: 12px;
        }

        .meta-col p {
            font-size: 1.05rem;
            font-weight: 500;
            color: var(--text-main);
            margin-bottom: 4px;
        }

        .meta-col .muted-text {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .meta-details-box {
            background: var(--bg-light);
            padding: 20px;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .meta-detail-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
        }

        .meta-detail-row span:first-child {
            color: var(--text-muted);
            font-weight: 600;
        }

        .meta-detail-row span:last-child {
            font-weight: 700;
            color: var(--text-main);
        }

        /* Items Table */
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 50px;
        }

        .invoice-table th {
            text-align: left;
            padding: 16px 0;
            font-size: 0.75rem;
            font-weight: 700;
            
            letter-spacing: 1.5px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }

        .invoice-table th.right-align {
            text-align: right;
        }

        .invoice-table td {
            padding: 20px 0;
            border-bottom: 1px solid var(--border);
            font-size: 1rem;
            vertical-align: top;
        }

        .invoice-table td.right-align {
            text-align: right;
        }

        .item-name {
            font-weight: 600;
            color: var(--text-main);
        }

        /* Totals Area */
        .bottom-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .qr-code-box {
            text-align: center;
        }

        .qr-code-box img {
            width: 100px;
            height: 100px;
            border: 1px solid var(--border);
            padding: 5px;
            background: white;
        }

        .qr-code-box p {
            font-size: 0.65rem;
            font-weight: 700;
            
            letter-spacing: 1px;
            color: var(--text-light);
            margin-top: 8px;
        }

        .totals-box {
            width: 350px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            font-size: 1rem;
        }

        .total-row.border-bottom {
            border-bottom: 1px solid var(--border);
        }

        .total-row span:first-child {
            color: var(--text-muted);
            font-weight: 500;
        }

        .total-row span:last-child {
            font-weight: 600;
        }

        .grand-total {
            margin-top: 10px;
            padding-top: 20px;
            border-top: 2px solid var(--primary);
            font-size: 1.5rem;
            font-weight: 800;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Footer */
        .invoice-footer {
            margin-top: 80px;
            padding-top: 40px;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .invoice-footer strong {
            color: var(--text-main);
            font-weight: 600;
        }

        /* Utilities */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 700;
            
            letter-spacing: 1px;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-completed { background: #dcfce7; color: #166534; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }

        .btn-print {
            padding: 14px 30px;
            background: var(--primary);
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 6px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-print:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .print-controls {
            text-align: center;
            margin-bottom: 40px;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .invoice-wrapper { box-shadow: none; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>

    <div class="print-controls no-print">
        <button onclick="window.print()" class="btn-print">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            PRINT OFFICIAL INVOICE
        </button>
    </div>

    <div class="invoice-wrapper">
        
        <div class="top-bar">
            <div>
                <div class="brand-logo">NEX<span>CART</span></div>
                <div class="brand-details">
                    123 Luxury Avenue, Suite 500<br>
                    New York, NY 10012<br>
                    concierge@nexcart.com
                </div>
            </div>
            <div class="invoice-title">
                <h1>INVOICE</h1>
                <p>#<?php echo str_pad($order_id, 6, "0", STR_PAD_LEFT); ?></p>
            </div>
        </div>

        <div class="meta-grid">
            <div class="meta-col">
                <h3>Billed To</h3>
                <p><?php echo htmlspecialchars($order['full_name']); ?></p>
                <div class="muted-text"><?php echo htmlspecialchars($order['email']); ?></div>
                <div class="muted-text" style="margin-top: 15px; line-height: 1.6;">
                    <strong>Delivery Destination:</strong><br>
                    <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                </div>
            </div>
            
            <div class="meta-col">
                <div class="meta-details-box">
                    <div class="meta-detail-row">
                        <span>Invoice Date</span>
                        <span><?php echo strtoupper(date('M d, Y', strtotime($order['created_at']))); ?></span>
                    </div>
                    <div class="meta-detail-row">
                        <span>Order Status</span>
                        <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                            <?php echo strtoupper($order['status']); ?>
                        </span>
                    </div>
                    <div class="meta-detail-row">
                        <span>Payment Method</span>
                        <span><?php echo strtoupper($order['payment_method']); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="right-align" style="width: 15%;">Unit Price</th>
                    <th class="right-align" style="width: 10%;">Qty</th>
                    <th class="right-align" style="width: 20%;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td class="item-name"><?php echo htmlspecialchars($item['name']); ?></td>
                    <td class="right-align">$<?php echo format_price($item['price']); ?></td>
                    <td class="right-align"><?php echo htmlspecialchars($item['quantity']); ?></td>
                    <td class="right-align">$<?php echo format_price($item['price'] * $item['quantity']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="bottom-section">
            <div class="qr-code-box">
                <img src="<?php echo $qr_url; ?>" alt="Verification QR Code">
                <p>Authenticity Check</p>
            </div>

            <div class="totals-box">
                <div class="total-row border-bottom">
                    <span>Subtotal</span>
                    <span>$<?php echo format_price($order['total_amount']); ?></span>
                </div>
                <div class="total-row">
                    <span>Tax & Duties</span>
                    <span>$0.00</span>
                </div>
                <div class="total-row">
                    <span>Priority Shipping</span>
                    <span style="color: #166534; font-weight: 700;">COMPLIMENTARY</span>
                </div>
                
                <div class="grand-total">
                    <span>Total Due</span>
                    <span>$<?php echo format_price($order['total_amount']); ?></span>
                </div>
            </div>
        </div>

        <div class="invoice-footer">
            <p><strong>NEXCART COLLECTIONS</strong> — Thank you for your business.</p>
            <p style="margin-top: 5px;">If you have any questions regarding this invoice, please contact our concierge service.</p>
            <p style="margin-top: 15px; font-size: 0.75rem; color: var(--text-light);  letter-spacing: 1px;">Page 1 of 1</p>
        </div>

    </div>

</body>
</html>
