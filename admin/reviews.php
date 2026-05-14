<?php
// admin/reviews.php
require_once 'header.php';
require_once '../includes/db_connect.php';

// Deletion logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: reviews.php');
    exit;
}

$stmt = $pdo->query("SELECT r.*, u.full_name as user_name, p.name as product_name FROM reviews r JOIN users u ON r.user_id = u.id JOIN products p ON r.product_id = p.id ORDER BY r.created_at DESC");
$reviews = $stmt->fetchAll();
?>

<div class="admin-header">
    <h1>Product Reviews</h1>
    <div class="admin-user-info">
        Total Reviews: <strong><?php echo count($reviews); ?></strong>
    </div>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Product</th>
                <th>Customer</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reviews as $review): ?>
            <tr>
                <td style="font-size: 0.8rem; color: #888;"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></td>
                <td style="font-weight: 600;"><?php echo $review['product_name']; ?></td>
                <td><?php echo $review['user_name']; ?></td>
                <td style="color: #f1c40f;">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <i class="fa-<?php echo $i <= $review['rating'] ? 'solid' : 'regular'; ?> fa-star"></i>
                    <?php endfor; ?>
                </td>
                <td style="max-width: 300px; font-size: 0.9rem;"><?php echo htmlspecialchars($review['comment']); ?></td>
                <td>
                    <a href="reviews.php?delete=<?php echo $review['id']; ?>" class="btn-admin btn-admin-del" onclick="return confirm('Delete this review?')"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$reviews): ?>
                <tr><td colspan="6" style="text-align: center;">No reviews yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

    </div>
</body>
</html>
