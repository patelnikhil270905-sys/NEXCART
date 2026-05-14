<?php require_once '../views/layout/header.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Products</h2>
            <p class="text-muted">Manage your store inventory</p>
        </div>
        <a href="/admin/addProduct" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-plus me-2"></i> Add Product
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Date Added</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $product): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="/uploads/<?= $product['image'] ? $product['image'] : 'placeholder.jpg' ?>" class="rounded-3 me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                        <div>
                                            <h6 class="fw-bold mb-0"><?= htmlspecialchars($product['title']) ?></h6>
                                            <small class="text-muted">ID: #<?= $product['id'] ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark fw-normal"><?= htmlspecialchars($product['category_name']) ?></span></td>
                                <td class="fw-bold text-primary"><?= format_price($product['price']) ?></td>
                                <td>
                                    <?php if($product['stock'] <= 5): ?>
                                        <span class="text-danger small fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Low Stock (<?= $product['stock'] ?>)</span>
                                    <?php else: ?>
                                        <span class="text-muted small"><?= $product['stock'] ?> in stock</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= date('M d, Y', strtotime($product['created_at'])) ?></td>
                                <td class="text-end pe-4">
                                    <a href="/admin/editProduct/<?= $product['id'] ?>" class="btn btn-light btn-sm me-2"><i class="fas fa-edit text-info"></i></a>
                                    <a href="/admin/deleteProduct/<?= $product['id'] ?>" class="btn btn-light btn-sm" onclick="return confirm('Are you sure?')"><i class="fas fa-trash text-danger"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../views/layout/footer.php'; ?>
