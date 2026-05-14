<?php
// compare.php
require_once 'config/init.php';

if (empty($_SESSION['compare'])) {
    header("Location: products.php");
    exit;
}

include 'includes/header.php';

$ids = $_SESSION['compare'];
$placeholders = str_repeat('?,', count($ids) - 1) . '?';
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$products = $stmt->fetchAll();

// Re-order products based on session order for consistency
$ordered_products = [];
foreach ($ids as $id) {
    foreach ($products as $p) {
        if ($p['id'] == $id) {
            $ordered_products[] = $p;
            break;
        }
    }
}
?>

<div class="container" style="padding: 80px 0;">
    <div class="page-header" style="margin-bottom: 60px;">
        <div>
            <h1 class="page-title">Product <span class="gradient-text">Comparison</span></h1>
            <p style="color: var(--text-muted); margin-top: 10px; font-size: 1.1rem; font-weight: 600;">Juxtaposing excellence to find your perfect match.</p>
        </div>
        <button onclick="clearCompare()" class="btn btn-outline" style="width: auto; padding: 12px 30px;">DISSOLVE COMPARISON</button>
    </div>

    <div style="background: var(--glass-bg); backdrop-filter: blur(15px); border: 1px solid var(--glass-border); border-radius: var(--border-radius-lg); overflow: hidden; box-shadow: var(--shadow-xl);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0; min-width: 800px;">
                <thead>
                    <tr>
                        <th style="width: 240px; padding: 40px; background: rgba(99, 102, 241, 0.03); border-bottom: 1px solid var(--border-color);">
                            <div style="font-size: 0.75rem; font-weight: 850;  letter-spacing: 2px; color: var(--text-muted);">Specifications</div>
                        </th>
                        <?php foreach ($ordered_products as $p): ?>
                            <th style="padding: 40px; border-bottom: 1px solid var(--border-color); text-align: center; border-left: 1px solid var(--border-color);">
                                <div style="background: var(--bg-color); border-radius: 20px; padding: 25px; margin-bottom: 25px; display: inline-flex; align-items: center; justify-content: center; width: 180px; height: 180px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                                    <img src="<?php echo get_product_image($p['image']); ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                </div>
                                <div style="font-size: 1.1rem; font-weight: 850; color: var(--text-color);"><?php echo $p['name']; ?></div>
                                <div style="font-size: 0.8rem; color: var(--primary-color); font-weight: 850;  letter-spacing: 1px; margin-top: 8px;"><?php echo $p['category']; ?></div>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 30px 40px; background: rgba(99, 102, 241, 0.03); font-weight: 850; font-size: 0.85rem; color: var(--text-color);  letter-spacing: 1px; border-bottom: 1px solid var(--border-color);">Valuation</td>
                        <?php foreach ($ordered_products as $p): ?>
                            <td style="padding: 30px; text-align: center; border-bottom: 1px solid var(--border-color); border-left: 1px solid var(--border-color); font-size: 1.8rem; font-weight: 850; color: var(--text-color); letter-spacing: -1px;">$<?php echo format_price($p['price']); ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td style="padding: 30px 40px; background: rgba(99, 102, 241, 0.03); font-weight: 850; font-size: 0.85rem; color: var(--text-color);  letter-spacing: 1px; border-bottom: 1px solid var(--border-color);">Accessibility</td>
                        <?php foreach ($ordered_products as $p): ?>
                            <td style="padding: 30px; text-align: center; border-bottom: 1px solid var(--border-color); border-left: 1px solid var(--border-color);">
                                <span style="font-size: 0.85rem; font-weight: 800; color: <?php echo $p['stock'] > 0 ? '#10b981' : '#ef4444'; ?>; display: inline-flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid <?php echo $p['stock'] > 0 ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
                                    <?php echo $p['stock'] > 0 ? 'AVAILABLE (' . $p['stock'] . ')' : 'EXHAUSTED'; ?>
                                </span>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td style="padding: 30px 40px; background: rgba(99, 102, 241, 0.03); font-weight: 850; font-size: 0.85rem; color: var(--text-color);  letter-spacing: 1px; border-bottom: 1px solid var(--border-color);">Narrative</td>
                        <?php foreach ($ordered_products as $p): ?>
                            <td style="padding: 40px; text-align: center; border-bottom: 1px solid var(--border-color); border-left: 1px solid var(--border-color); font-size: 0.95rem; color: var(--text-muted); line-height: 1.8; font-weight: 600;"><?php echo $p['description']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td style="padding: 30px 40px; background: rgba(99, 102, 241, 0.03); border-bottom: 1px padding: 25px;"></td>
                        <?php foreach ($ordered_products as $p): ?>
                            <td style="padding: 40px; text-align: center; border-left: 1px solid var(--border-color);">
                                <?php if ($p['stock'] > 0): ?>
                                    <button onclick="addToCart(<?php echo $p['id']; ?>)" class="btn btn-primary" style="padding: 18px 30px; border-radius: 12px; font-size: 0.85rem; width: 100%;">ADD TO BAG</button>
                                <?php else: ?>
                                    <button class="btn btn-outline" disabled style="width: 100%; opacity: 0.5;">NOT IN STOCK</button>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
