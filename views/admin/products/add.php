<?php require_once '../views/layout/header.php'; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-5">
                    <h2 class="fw-bold mb-4">Add New Product</h2>
                    
                    <form action="/admin/addProduct" method="POST" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Product Title</label>
                                <input type="text" name="title" class="form-control form-control-lg" placeholder="e.g. iPhone 15 Pro" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Price (INR)</label>
                                <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Stock Quantity</label>
                                <input type="number" name="stock" class="form-control" placeholder="e.g. 50" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Category</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <textarea name="description" class="form-control" rows="4" placeholder="Enter product details..." required></textarea>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold">Product Image</label>
                                <div class="bg-light p-4 rounded-3 border-dashed text-center">
                                    <input type="file" name="image" class="form-control mb-2" accept="image/*" required>
                                    <small class="text-muted">Recommended size: 800x800px (JPG, PNG)</small>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <hr class="my-4">
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="/admin/products" class="btn btn-light px-4">Cancel</a>
                                    <button type="submit" class="btn btn-primary px-5 fw-bold">Save Product</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-dashed {
    border: 2px dashed #dee2e6;
}
</style>

<?php require_once '../views/layout/footer.php'; ?>
