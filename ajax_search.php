<?php
// ajax_search.php
require_once 'config/init.php';

$query = $_GET['q'] ?? '';

if (strlen($query) >= 2) {
    $stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE name LIKE ? LIMIT 5");
    $stmt->execute(['%'.$query.'%']);
    $products = $stmt->fetchAll();

    if ($products) {
        foreach ($products as $product) {
            $img = get_product_image($product['image']); 
            
            echo '<a href="product_details.php?id='.$product['id'].'" class="search-item-premium">';
            echo '<div class="search-img-box"><img src="'.$img.'"></div>';
            echo '<div class="search-info">';
            echo '<div class="search-name">'.$product['name'].'</div>';
            echo '<div class="search-price">$'.format_price($product['price']).'</div>';
            echo '</div>';
            echo '<i class="fa-solid fa-chevron-right search-icon"></i>';
            echo '</a>';
        }
    } else {
        echo '<div class="search-empty-state">No treasures found for "<b>'.htmlspecialchars($query).'</b>"</div>';
    }
}
?>
<style>
.search-item-premium {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    text-decoration: none;
    gap: 20px;
    transition: var(--transition);
    border-bottom: 1px solid var(--border-color);
    position: relative;
    overflow: hidden;
}

.search-item-premium:hover {
    background: rgba(99, 102, 241, 0.05);
    padding-left: 25px;
}

.search-img-box {
    width: 50px;
    height: 50px;
    background: white;
    border-radius: 12px;
    padding: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--border-color);
    flex-shrink: 0;
}

body.dark-mode .search-img-box {
    background: rgba(255, 255, 255, 0.02);
}

.search-img-box img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.search-info {
    flex: 1;
}

.search-name {
    font-weight: 750;
    font-size: 0.95rem;
    color: var(--text-color);
    margin-bottom: 4px;
    letter-spacing: -0.3px;
}

.search-price {
    font-weight: 850;
    font-size: 0.85rem;
    color: var(--primary-color);
}

.search-icon {
    font-size: 0.8rem;
    color: var(--text-dim);
    opacity: 0;
    transition: 0.3s;
}

.search-item-premium:hover .search-icon {
    opacity: 1;
    transform: translateX(5px);
}

.search-empty-state {
    padding: 30px 20px;
    text-align: center;
    color: var(--text-muted);
    font-size: 0.9rem;
    font-weight: 600;
}
</style>
