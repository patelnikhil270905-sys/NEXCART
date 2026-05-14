<?php
require_once 'config/db.php';

$premium_products = [
    [
        'id' => 1,
        'name' => 'Aura Pro Noir Headphones',
        'description' => 'Immerse yourself in pure sound with the Aura Pro Noir. Featuring advanced active noise cancellation, 40-hour battery life, and handcrafted leather ear cushions for ultimate comfort during long listening sessions.',
        'price' => 299.99,
        'category' => 'Electronics',
        'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=1200'
    ],
    [
        'id' => 2,
        'name' => 'Legacy Chronograph Watch',
        'description' => 'A masterpiece of precision engineering. The Legacy Chronograph features a Japanese quartz movement, scratch-resistant sapphire crystal, and a brushed stainless steel case. Water-resistant up to 100 meters.',
        'price' => 450.00,
        'category' => 'Watches',
        'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=1200'
    ],
    [
        'id' => 3,
        'name' => 'CloudStep Leather Sneakers',
        'description' => 'Where minimalism meets performance. Crafted from premium Italian calfskin leather with a custom-molded ergonomic sole. The CloudStep offers unparalleled comfort and a timeless silhouette for the modern urban explorer.',
        'price' => 180.00,
        'category' => 'Shoes',
        'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1200'
    ],
    [
        'id' => 4,
        'name' => 'Arctic Tech Parka',
        'description' => 'Engineered for the extremes. Our Arctic Tech Parka is insulated with premium recycled down and features a water-repellent shell with triple-layer ventilation. Designed to keep you warm in temperatures as low as -20°C.',
        'price' => 550.00,
        'category' => 'Clothes',
        'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?q=80&w=1200'
    ],
    [
        'id' => 5,
        'name' => 'Prism UV Sunglasses',
        'description' => 'Protect your vision with style. The Prism collection features polarized Zeiss lenses that eliminate glare while maintaining true color perception. Hand-polished acetate frames ensure durability and a lightweight feel.',
        'price' => 125.00,
        'category' => 'Accessories',
        'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?q=80&w=1200'
    ]
];

try {
    $pdo->beginTransaction();
    
    $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, category = ?, image = ? WHERE id = ?");
    
    foreach ($premium_products as $product) {
        $stmt->execute([
            $product['name'],
            $product['description'],
            $product['price'],
            $product['category'],
            $product['image'],
            $product['id']
        ]);
        echo "Updated Product ID: " . $product['id'] . "\n";
    }
    
    $pdo->commit();
    echo "Transformation Complete: 5 Products upgraded to Premium status.\n";
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "Fatal Error: " . $e->getMessage() . "\n";
}
?>
