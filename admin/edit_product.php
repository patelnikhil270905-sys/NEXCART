<?php
// admin/edit_product.php
require_once '../config/init.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: products.php");
    exit;
}

require_once 'header.php';
require_once '../includes/notification_helper.php';

$message = "";

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];
    $gender = $_POST['gender'];
    
    $image_name = $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category = ?, gender = ?, image = ? WHERE id = ?");
    if ($stmt->execute([$name, $description, $price, $stock, $category, $gender, $image_name, $id])) {
        
        // If stock was 0 and now > 0, notify users
        if ($product['stock'] <= 0 && $stock > 0) {
            notifyUsersForProduct($pdo, $id);
            $message = "Product updated successfully! Waiting users have been notified.";
        } else {
            $message = "Product updated successfully!";
        }
        
        // Refresh product data
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
    } else {
        $message = "Error updating product.";
    }
}
?>

<div class="admin-header">
    <div>
        <h1 style="margin:0;">Edit <span style="color:var(--primary-color);">Product</span></h1>
        <p style="color:var(--text-muted); margin-top:5px;">Editing #<?php echo $product['id']; ?>: <?php echo $product['name']; ?></p>
    </div>
    <a href="products.php" class="btn-admin btn-admin-edit" style="padding: 12px 25px;"><i class="fa-solid fa-arrow-left"></i> BACK TO PRODUCTS</a>
</div>

<div class="admin-card">
    <?php if ($message): ?>
        <div style="padding: 15px; background: #f0fff4; border-left: 4px solid #388e3c; color: #388e3c; margin-bottom: 25px; border-radius: 4px; font-weight: 600;">
            <i class="fa-solid fa-circle-check" style="margin-right: 10px;"></i>
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 350px; gap: 40px;">
            <!-- Left Column: Details -->
            <div>
                <div style="margin-bottom: 25px;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Product Title</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; transition: 0.3s; background: var(--glass-bg);">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Category</label>
                        <select name="category" id="product_category" required style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; background: var(--glass-bg);">
                            <option value="Shoes" <?php echo $product['category'] == 'Shoes' ? 'selected' : ''; ?>>Shoes</option>
                            <option value="Clothes" <?php echo $product['category'] == 'Clothes' ? 'selected' : ''; ?>>Clothes</option>
                            <option value="Watches" <?php echo $product['category'] == 'Watches' ? 'selected' : ''; ?>>Watches</option>
                            <option value="Accessories" <?php echo $product['category'] == 'Accessories' ? 'selected' : ''; ?>>Accessories</option>
                            <option value="Electronics" <?php echo $product['category'] == 'Electronics' ? 'selected' : ''; ?>>Electronics</option>
                        </select>
                    </div>
                    <div id="gender_container" style="<?php echo $product['category'] == 'Electronics' ? 'display: none;' : ''; ?>">
                        <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Collection Type</label>
                        <select name="gender" id="product_gender" required style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; background: var(--glass-bg);">
                            <option value="Unisex" <?php echo $product['gender'] == 'Unisex' ? 'selected' : ''; ?>>Unisex Collection</option>
                            <option value="Male" <?php echo $product['gender'] == 'Male' ? 'selected' : ''; ?>>Men's Collection</option>
                            <option value="Female" <?php echo $product['gender'] == 'Female' ? 'selected' : ''; ?>>Women's Collection</option>
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Product Description</label>
                    <textarea name="description" rows="5" style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; resize: none; background: var(--glass-bg);"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 35px;">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Price ($)</label>
                        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; background: var(--glass-bg);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Available Stock</label>
                        <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; background: var(--glass-bg);">
                    </div>
                </div>

                <button type="submit" class="btn-admin btn-admin-add" style="width: 100%; padding: 18px; border: none; font-size: 1.1rem; border-radius: 12px; font-weight: 800;">
                    <i class="fa-solid fa-pen-nib"></i> UPDATE PRODUCT
                </button>
            </div>

            <!-- Right Column: Image Preview -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Product Image</label>
                <div id="imagePreviewContainer" style="width: 100%; height: 350px; border: 2px solid var(--primary-color); border-radius: 20px; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; background: white; transition: 0.3s; cursor: pointer;" onclick="document.getElementById('productImage').click()">
                    <img id="imagePreview" src="<?php echo get_product_image($product['image'], '../'); ?>" alt="Preview" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                </div>
                <input type="file" name="image" id="productImage" accept="image/*" style="display: none;" onchange="previewFile()">
                
                <p style="text-align: center; margin-top: 10px; font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">Click the image to change product image</p>

                <div style="margin-top: 25px; padding: 15px; background: rgba(99, 102, 241, 0.05); border-radius: 12px; border: 1px solid rgba(99, 102, 241, 0.1);">
                    <h5 style="margin: 0; font-size: 0.85rem; color: var(--primary-color); font-weight: 800;"><i class="fa-solid fa-wand-magic-sparkles"></i> PRESENTATION</h5>
                    <p style="margin: 8px 0 0; font-size: 0.75rem; color: var(--text-muted); line-height: 1.5;">The current visual is sourced from: <br><strong style="word-break: break-all;"><?php echo basename($product['image']); ?></strong></p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewFile() {
    const preview = document.getElementById('imagePreview');
    const file = document.getElementById('productImage').files[0];
    const reader = new FileReader();

    reader.onloadend = function () {
        preview.src = reader.result;
        document.getElementById('imagePreviewContainer').style.borderColor = '#10b981';
    }

    if (file) {
        reader.readAsDataURL(file);
    }
}

// Logic to hide gender for Electronics
document.getElementById('product_category').addEventListener('change', function() {
    const genderContainer = document.getElementById('gender_container');
    const genderSelect = document.getElementById('product_gender');
    
    if (this.value === 'Electronics') {
        genderContainer.style.display = 'none';
        genderSelect.value = 'Unisex';
    } else {
        genderContainer.style.display = 'block';
    }
});
</script>
</div> <!-- Closing admin-main div from header.php -->

</body>
</html>
