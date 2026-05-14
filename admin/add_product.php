<?php
// admin/add_product.php
require_once 'header.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];
    $gender = $_POST['gender'];
    
    $errors = [];
    $uploaded_images = [];
    $target_dir = "../uploads/products/";

    // Create directory if not exists
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Handle Front Image Upload
    $front_image_name = "";
    if (isset($_FILES['front_image']) && $_FILES['front_image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $max_size = 2 * 1024 * 1024; // 2MB

        if (!in_array($_FILES['front_image']['type'], $allowed_types)) {
            $errors[] = "Invalid type for Front Image. (Allowed: JPG, PNG, WEBP)";
        } elseif ($_FILES['front_image']['size'] > $max_size) {
            $errors[] = "Front Image too large (Max 2MB)";
        } else {
            $ext = pathinfo($_FILES['front_image']['name'], PATHINFO_EXTENSION);
            $front_image_name = "products/front_" . uniqid() . "." . $ext;
            if (!move_uploaded_file($_FILES['front_image']['tmp_name'], $target_dir . basename($front_image_name))) {
                $errors[] = "Failed to upload Front Image.";
            }
        }
    } else {
        $errors[] = "Front Image is required.";
    }

    // Handle Gallery Images Upload
    if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
        $total_files = count($_FILES['images']['name']);
        
        if ($total_files > 10) {
            $errors[] = "Maximum 10 gallery images allowed.";
        } else {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $max_size = 2 * 1024 * 1024; // 2MB

            for ($i = 0; $i < $total_files; $i++) {
                $file_name = $_FILES['images']['name'][$i];
                $file_tmp = $_FILES['images']['tmp_name'][$i];
                $file_size = $_FILES['images']['size'][$i];
                $file_type = $_FILES['images']['type'][$i];
                $file_error = $_FILES['images']['error'][$i];

                if ($file_error === 0) {
                    if (!in_array($file_type, $allowed_types)) {
                        $errors[] = "Invalid type for gallery file: $file_name";
                        continue;
                    }
                    if ($file_size > $max_size) {
                        $errors[] = "Gallery file too large: $file_name";
                        continue;
                    }

                    $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                    $new_name = "products/gallery_" . uniqid() . "." . $ext;
                    
                    if (move_uploaded_file($file_tmp, $target_dir . basename($new_name))) {
                        $uploaded_images[] = $new_name;
                    } else {
                        $errors[] = "Failed to upload gallery: $file_name";
                    }
                }
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock, category, gender, front_image, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        // Use front_image for 'image' column as well to maintain legacy support until all pages updated
        if ($stmt->execute([$name, $description, $price, $stock, $category, $gender, $front_image_name, $front_image_name])) {
            $product_id = $pdo->lastInsertId();
            
            // Insert all gallery images into product_images table
            if (!empty($uploaded_images)) {
                $imgStmt = $pdo->prepare("INSERT INTO product_images (product_id, image_name) VALUES (?, ?)");
                foreach ($uploaded_images as $img) {
                    $imgStmt->execute([$product_id, $img]);
                }
            }
            $message = "Product added successfully with Front Image and " . count($uploaded_images) . " gallery images!";
        } else {
            $message = "Error adding product to database.";
        }
    } else {
        $message = implode("<br>", $errors);
    }
}
?>

<div class="admin-header">
    <div>
        <h1 style="margin:0;">Add New <span style="color:var(--primary-color);">Product</span></h1>
        <p style="color:var(--text-muted); margin-top:5px;">Add a new item to your store's inventory.</p>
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

    <form method="POST" enctype="multipart/form-data" id="addProductForm">
        <div style="display: grid; grid-template-columns: 1fr 350px; gap: 40px;">
            <!-- Left Column: Details -->
            <div>
                <div style="margin-bottom: 25px;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px;  letter-spacing: 1px;">Product Title</label>
                    <input type="text" name="name" required placeholder="Enter product name..." style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; transition: 0.3s; background: var(--glass-bg);">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Category</label>
                        <select name="category" id="product_category" required style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; background: var(--glass-bg);">
                            <option value="Shoes">Shoes</option>
                            <option value="Clothes">Clothes</option>
                            <option value="Watches">Watches</option>
                            <option value="Accessories">Accessories</option>
                            <option value="Electronics">Electronics</option>
                        </select>
                    </div>
                    <div id="gender_container">
                        <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Collection Type</label>
                        <select name="gender" id="product_gender" required style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; background: var(--glass-bg);">
                            <option value="Unisex">Unisex Collection</option>
                            <option value="Male">Men's Collection</option>
                            <option value="Female">Women's Collection</option>
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Product Description</label>
                    <textarea name="description" rows="5" placeholder="Describe this product..." style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; resize: none; background: var(--glass-bg);"></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 35px;">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Price ($)</label>
                        <input type="number" step="0.01" name="price" required placeholder="0.00" style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; background: var(--glass-bg);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; ">Available Stock</label>
                        <input type="number" name="stock" required placeholder="Quantity" style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 12px; font-size: 1rem; outline: none; background: var(--glass-bg);">
                    </div>
                </div>

                <button type="submit" class="btn-admin btn-admin-add" style="width: 100%; padding: 18px; border: none; font-size: 1.1rem; border-radius: 12px; font-weight: 800; letter-spacing: 1px;">
                    <i class="fa-solid fa-plus-circle"></i> ADD PRODUCT
                </button>
            </div>

            <!-- Right Column: Images -->
            <div>
                <!-- Front Image -->
                <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px;  letter-spacing: 1px;">Primary Front Image</label>
                <div id="frontPreviewContainer" style="width: 100%; height: 200px; border: 2px dashed var(--border-color); border-radius: 20px; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; background: var(--glass-bg); transition: 0.3s; cursor: pointer; margin-bottom: 25px;" onclick="document.getElementById('frontImageInput').click()">
                    <div id="frontPlaceholder" style="text-align: center; color: var(--text-muted);">
                        <i class="fa-solid fa-image" style="font-size: 2rem; margin-bottom: 10px; opacity: 0.5;"></i>
                        <p style="font-weight: 700; font-size: 0.8rem;">Click for Front Image</p>
                    </div>
                    <img id="frontPreview" src="#" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: contain;">
                </div>
                <input type="file" name="front_image" id="frontImageInput" accept="image/*" required style="display: none;" onchange="previewFront()">

                <!-- Gallery Images -->
                <label style="display: block; font-size: 0.85rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px;  letter-spacing: 1px;">Gallery Images (Max 10)</label>
                <div id="galleryPreviewContainer" style="width: 100%; min-height: 150px; border: 2px dashed var(--border-color); border-radius: 20px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; padding: 15px; background: var(--glass-bg); transition: 0.3s; cursor: pointer;" onclick="document.getElementById('galleryImagesInput').click()">
                    <div id="galleryPlaceholder" style="grid-column: span 3; text-align: center; color: var(--text-muted); padding: 20px 0;">
                        <i class="fa-solid fa-images" style="font-size: 2rem; margin-bottom: 10px; opacity: 0.5;"></i>
                        <p style="font-weight: 700; font-size: 0.8rem;">Click for Gallery</p>
                    </div>
                </div>
                <input type="file" name="images[]" id="galleryImagesInput" accept="image/*" multiple style="display: none;" onchange="previewGallery()">
                
                <style>
                .preview-item {
                    position: relative;
                    width: 100%;
                    height: 80px;
                    border-radius: 8px;
                    overflow: hidden;
                    background: #fff;
                    border: 1px solid var(--border-color);
                    transition: 0.3s;
                }
                .preview-item:hover {
                    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                    transform: translateY(-2px);
                }
                .preview-item .delete-overlay {
                    position: absolute;
                    top: 0; left: 0; width: 100%; height: 100%;
                    background: rgba(239, 68, 68, 0.8);
                    color: white;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    opacity: 0;
                    transition: 0.3s;
                    cursor: pointer;
                    font-size: 1.2rem;
                }
                .preview-item:hover .delete-overlay {
                    opacity: 1;
                }
                </style>

                <div style="margin-top: 20px; padding: 15px; background: rgba(99, 102, 241, 0.05); border-radius: 12px; border: 1px solid rgba(99, 102, 241, 0.1);">
                    <h5 style="margin: 0; font-size: 0.8rem; color: var(--primary-color); font-weight: 800;"><i class="fa-solid fa-circle-info"></i> UPLOAD SPECS</h5>
                    <p style="margin: 5px 0 0; font-size: 0.7rem; color: var(--text-muted); line-height: 1.5;">Front image is mandatory. Gallery is optional but recommended for higher conversions.</p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewFront() {
    const preview = document.getElementById('frontPreview');
    const placeholder = document.getElementById('frontPlaceholder');
    const file = document.getElementById('frontImageInput').files[0];
    const reader = new FileReader();

    reader.onloadend = function () {
        preview.src = reader.result;
        preview.style.display = 'block';
        placeholder.style.display = 'none';
        document.getElementById('frontPreviewContainer').style.borderStyle = 'solid';
        document.getElementById('frontPreviewContainer').style.borderColor = 'var(--primary-color)';
    }

    if (file) {
        reader.readAsDataURL(file);
    }
}

let galleryFiles = [];

function previewGallery() {
    const input = document.getElementById('galleryImagesInput');
    const container = document.getElementById('galleryPreviewContainer');
    const placeholder = document.getElementById('galleryPlaceholder');
    
    // Convert FileList to Array and add to our tracking array
    const newFiles = Array.from(input.files);
    
    // Enforce 10 image limit total
    if (galleryFiles.length + newFiles.length > 10) {
        showToast("Maximum 10 gallery images allowed", "error");
        // Only take what fits
        const remainingSlots = 10 - galleryFiles.length;
        galleryFiles = galleryFiles.concat(newFiles.slice(0, remainingSlots));
    } else {
        galleryFiles = galleryFiles.concat(newFiles);
    }

    renderGallery();
}

function renderGallery() {
    const container = document.getElementById('galleryPreviewContainer');
    const placeholder = document.getElementById('galleryPlaceholder');
    const input = document.getElementById('galleryImagesInput');

    container.querySelectorAll('.preview-item').forEach(el => el.remove());

    if (galleryFiles.length > 0) {
        placeholder.style.display = 'none';
        container.style.borderStyle = 'solid';
        container.style.borderColor = 'var(--primary-color)';

        galleryFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const div = document.createElement('div');
                div.className = 'preview-item';
                div.innerHTML = `
                    <div class="delete-overlay" onclick="event.stopPropagation(); removeGalleryImage(${index})">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                    <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: contain;">
                `;
                container.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    } else {
        placeholder.style.display = 'block';
        container.style.borderStyle = 'dashed';
        container.style.borderColor = 'var(--border-color)';
    }

    // Sync back to hidden input using DataTransfer
    const dt = new DataTransfer();
    galleryFiles.forEach(file => dt.items.add(file));
    input.files = dt.files;
}

function removeGalleryImage(index) {
    galleryFiles.splice(index, 1);
    renderGallery();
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
