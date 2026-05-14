<?php
// admin/products.php
require_once '../config/init.php'; // Ensure pdo is available for early logic

// Deletion logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: products.php');
    exit;
}

// Bulk deletion logic
if (isset($_POST['delete_all'])) {
    try {
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
        $pdo->exec("TRUNCATE TABLE products");
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
        $_SESSION['admin_msg'] = "All products have been removed successfully.";
    } catch (Exception $e) {
        $_SESSION['admin_msg'] = "Error: " . $e->getMessage();
    }
    header('Location: products.php');
    exit;
}

require_once 'header.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
?>

<div class="admin-header">
    <div>
        <h1 style="margin:0;">Product <span style="color:var(--primary-color);">Management</span></h1>
        <p style="color:var(--text-muted); margin-top:5px;">Manage your store's product inventory.</p>
    </div>
    <div style="display: flex; gap: 15px; align-items: center;">
        <?php if (count($products) > 0): ?>
            <form method="POST" onsubmit="return confirm('WARNING: Are you sure you want to PERMANENTLY delete ALL products? This action cannot be undone.')">
                <button type="submit" name="delete_all" class="btn-admin btn-admin-del" style="padding: 12px 25px; border: none; cursor: pointer; font-size: 0.85rem; font-weight: 700;">
                    <i class="fa-solid fa-trash-sweep"></i> REMOVE ALL PRODUCTS
                </button>
            </form>
        <?php endif; ?>
        <a href="add_product.php" class="btn-admin btn-admin-add" style="padding: 12px 25px;"><i class="fa-solid fa-plus"></i> ADD PRODUCT</a>
    </div>
</div>

<?php if (isset($_SESSION['admin_msg'])): ?>
    <div style="padding: 15px; background: rgba(16, 185, 129, 0.05); border-left: 4px solid #10b981; color: #34d399; margin-bottom: 25px; border-radius: 12px; font-weight: 600;">
        <i class="fa-solid fa-circle-check" style="margin-right: 10px;"></i>
        <?php echo $_SESSION['admin_msg']; unset($_SESSION['admin_msg']); ?>
    </div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td style="font-weight: 800; color: var(--text-muted);">#<?php echo $product['id']; ?></td>
                    <td>
                        <div style="width: 60px; height: 60px; background: #f8fafc; border-radius: 12px; padding: 5px; border: 1px solid var(--border-color); display: flex; align-items: center; justify-content: center;">
                            <img src="<?php echo get_product_image($product['image'], '../'); ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 800; color: var(--text-color);"><?php echo $product['name']; ?></div>
                        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px; font-weight: 700;  letter-spacing: 0.5px;"><?php echo $product['gender'] ?? 'Unisex'; ?> Collection</div>
                    </td>
                    <td><span class="badge" style="background: rgba(99, 102, 241, 0.05); color: var(--primary-color); border: 1px solid rgba(99, 102, 241, 0.1);"><?php echo $product['category'] ?? 'General'; ?></span></td>
                    <td style="font-weight: 800; font-size: 1.1rem;">$<?php echo format_price($product['price']); ?></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 8px; height: 8px; border-radius: 50%; background: <?php echo $product['stock'] < 5 ? '#ef4444' : '#10b981'; ?>;"></div>
                            <span style="font-weight: 700; color: <?php echo $product['stock'] < 5 ? '#ef4444' : 'var(--text-color)'; ?>;"><?php echo $product['stock']; ?> units</span>
                        </div>
                    </td>
                    <td style="text-align: right;">
                        <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn-admin btn-admin-edit"><i class="fa-solid fa-pen-to-square"></i></a>
                        <a href="products.php?delete=<?php echo $product['id']; ?>" class="btn-admin btn-admin-del" onclick="return confirm('Are you sure you want to delete this product?')"><i class="fa-solid fa-trash-can"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

    </div> <!-- Closing admin-main div from header.php -->
</body>
</html>
