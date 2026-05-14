<?php require_once '../views/layout/header.php'; ?>

<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h2 class="fw-bold m-0">Store Shop</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <div class="d-inline-flex gap-2">
                <select class="form-select border-0 shadow-sm" style="width: 200px;">
                    <option selected>Sort by: Newest</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold mb-3">Categories</h6>
                <div class="list-group list-group-flush">
                    <a href="/products" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center">
                        All Products <span class="badge bg-light text-dark rounded-pill">12</span>
                    </a>
                    <?php if(isset($categories)): ?>
                        <?php foreach($categories as $cat): ?>
                            <a href="/products/category/<?= $cat['id'] ?>" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center">
                                <?= htmlspecialchars($cat['name']) ?> <span class="badge bg-light text-dark rounded-pill">3</span>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3">Price Range</h6>
                <input type="range" class="form-range" min="0" max="100000" id="priceRange">
                <div class="d-flex justify-content-between mt-2">
                    <span class="small text-muted"><?= format_price(0) ?></span>
                    <span class="small text-muted"><?= format_price(100000) ?></span>
                </div>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="col-lg-9">
            <?php if(isset($search_query)): ?>
                <div class="alert alert-light border-0 shadow-sm mb-4">
                    Showing results for: <strong>"<?= htmlspecialchars($search_query) ?>"</strong>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <?php foreach($products as $product): ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm product-card">
                            <div class="position-relative overflow-hidden rounded-top-4">
                                <img src="/uploads/<?= $product['image'] ? $product['image'] : 'placeholder.jpg' ?>" class="card-img-top" alt="<?= htmlspecialchars($product['title']) ?>" style="height: 200px; object-fit: cover;">
                                <div class="product-overlay">
                                    <a href="/products/view/<?= $product['id'] ?>" class="btn btn-white btn-sm rounded-pill px-3 shadow-sm">Details</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small mb-1"><?= htmlspecialchars($product['category_name']) ?></p>
                                <h6 class="card-title fw-bold mb-2"><?= htmlspecialchars($product['title']) ?></h6>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="h6 fw-bold text-primary mb-0"><?= format_price($product['price']) ?></span>
                                    <button onclick="addToCart(<?= $product['id'] ?>)" class="btn btn-soft-primary btn-sm rounded-pill px-3">
                                        <i class="fas fa-shopping-cart me-1"></i> Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <nav class="mt-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled"><a class="page-link border-0 shadow-sm rounded-circle mx-1" href="#"><i class="fas fa-chevron-left"></i></a></li>
                    <li class="page-item active"><a class="page-link border-0 shadow-sm rounded-circle mx-1" href="#">1</a></li>
                    <li class="page-item"><a class="page-link border-0 shadow-sm rounded-circle mx-1" href="#">2</a></li>
                    <li class="page-item"><a class="page-link border-0 shadow-sm rounded-circle mx-1" href="#"><i class="fas fa-chevron-right"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<style>
    .page-link { color: var(--text-dark); width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; }
    .page-item.active .page-link { background-color: var(--primary-color); border: none; }
</style>

<?php require_once '../views/layout/footer.php'; ?>
