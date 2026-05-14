<?php
// seed_products_final.php
require_once 'config/db.php';

// Safe Truncate
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
$pdo->exec("TRUNCATE TABLE products");
$pdo->exec("TRUNCATE TABLE product_images");
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

echo "<h2>🚀 Seeding Premium Catalog with High-Resolution Professional Photography...</h2>";

// Reliable Unsplash IDs for professional product shots on white/minimal backgrounds
$photo_ids = [
    'Shoes' => [
        '1542291026-7eec264c27ff', // Nike Red
        '1606107557195-0e29a4b5b4aa', // Nike White/Green
        '1593081891731-fda085cc48c9', // Converse
        '1603808033192-082d6919d3e1', // Heeled shoes
        '1549298916-b41d501d3772', // Vans
        '1560769629-975ec94e6a86', // Sneakers
        '1511556532299-8f662fc26c06', // Formal
        '1539185441755-769473a23957', // Boots
        '1520639888713-7851133b1ee0', // Loafers
    ],
    'Clothes' => [
        '1523381210434-271e8be1f52b', // T-shirts
        '1591047139829-d91aecb6caea', // Jacket
        '1541099649105-f69ad21f3246', // Jeans
        '1618354691373-d851c5c3a990', // Black T-shirt
        '1551488831-00ddcb6c6bd3', // White hoodie
        '1602810318383-e386cc2a3cc7', // Plaid shirt
        '1598033129183-c4eb5099e891', // Classic blazer
        '1603252109303-2751441dd157', // White shirt
    ],
    'Watches' => [
        '1522335789203-aabd1fc54bc9', // Silver Watch
        '1524592094714-0f0654e20314', // Leather Watch
        '1524805444758-089113d67d65', // Black Watch
        '1614164185128-e4ec99c436d7', // SmartWatch
        '1434493905270-98a2ca90f3ab', // Elegant Watch
        '1585123334904-845d60e97b29', // Sport Watch
    ],
    'Accessories' => [
        '1627123430984-71bdfe199e62', // Wallet
        '1553062407-98eeb64c6a62', // Backpack
        '1572635196237-14b3f281503f', // Sunglasses
        '1584917865442-de89df76afd3', // Handbag
        '1515940175661-f15cde2ca48b', // Belt
    ],
    'Electronics' => [
        '1505740420928-5e560c06d30e', // Headphones
        '1511707171634-5f897ff02aa9', // Phone
        '1525547710522-d05542285771', // Laptop
        '1588600000000-000000000000', // Keyboard placeholder
        '1546435770-eb0b43deb12e', // Speaker
        '1498049794561-7780e7231661', // Camera
    ]
];

$categories = [
    'Shoes' => [
        ['name' => 'Nike Air Force 1', 'price' => 110],
        ['name' => 'Adidas NMD R1', 'price' => 140],
        ['name' => 'Timberland Boot', 'price' => 190],
        ['name' => 'Puma Suede Classic', 'price' => 75],
        ['name' => 'Reebok Nano X4', 'price' => 135],
        ['name' => 'Vans Sk8-Hi Black', 'price' => 80],
        ['name' => 'Converse Chuck 70', 'price' => 85],
        ['name' => 'New Balance 990v6', 'price' => 200],
        ['name' => 'Asics Gel-Nimbus 25', 'price' => 160],
        ['name' => 'Brooks Adrenaline', 'price' => 140],
        ['name' => 'Jordan 4 Retro', 'price' => 210],
        ['name' => 'Balenciaga Triple S', 'price' => 950],
        ['name' => 'Gucci Ace Sneaker', 'price' => 680],
        ['name' => 'Common Projects Achilles', 'price' => 420],
        ['name' => 'Dr. Martens 1460', 'price' => 170],
        ['name' => 'Chelsea Leather Boot', 'price' => 110],
        ['name' => 'Oxford Brogue Shoes', 'price' => 130],
        ['name' => 'Loafers Tassel Brown', 'price' => 95],
        ['name' => 'Birkenstock Boston', 'price' => 155],
        ['name' => 'Crocs Echo Clog', 'price' => 65],
        ['name' => 'Skechers Slip-ins', 'price' => 85],
        ['name' => 'Under Armour Hovr', 'price' => 120],
        ['name' => 'Salomon XT-6', 'price' => 180],
        ['name' => 'Merrell Hydro Moc', 'price' => 55],
        ['name' => 'Lacoste T-Clip High', 'price' => 115],
    ],
    'Clothes' => [
        ['name' => 'Levi\'s 501 Original', 'price' => 79],
        ['name' => 'Ralph Lauren Polo', 'price' => 95],
        ['name' => 'Nike Tech Fleece', 'price' => 125],
        ['name' => 'Carhartt WIP Jacket', 'price' => 185],
        ['name' => 'Uniqlo Airism Tee', 'price' => 25],
        ['name' => 'Patagonia Sweater', 'price' => 119],
        ['name' => 'H&M Hoodie', 'price' => 35],
        ['name' => 'Zara Velvet Blazer', 'price' => 145],
        ['name' => 'North Face Nuptse', 'price' => 320],
        ['name' => 'Stone Island Crewneck', 'price' => 280],
        ['name' => 'Adidas Track Jacket', 'price' => 70],
        ['name' => 'Dickies 874 Work Pant', 'price' => 50],
        ['name' => 'Lululemon Yoga Pants', 'price' => 118],
        ['name' => 'Tommy Hilfiger Oxford', 'price' => 89],
        ['name' => 'Champion Hoodie', 'price' => 65],
        ['name' => 'G-Star RAW Denim', 'price' => 160],
        ['name' => 'Burberry Trench Coat', 'price' => 2200],
        ['name' => 'Diesel Graphic Tee', 'price' => 95],
        ['name' => 'Gap Khaki Chinos', 'price' => 45],
        ['name' => 'Abercrombie Flannel', 'price' => 60],
        ['name' => 'Moncler Puffer Vest', 'price' => 850],
        ['name' => 'Stussy 8 Ball Fleece', 'price' => 165],
        ['name' => 'Arc\'teryx Beta Jacket', 'price' => 450],
        ['name' => 'Supreme Box Logo', 'price' => 450],
        ['name' => 'Fear of God Hoodie', 'price' => 95],
    ],
    'Watches' => [
        ['name' => 'Rolex Daytona Gold', 'price' => 38000],
        ['name' => 'Patek Philippe Calatrava', 'price' => 24000],
        ['name' => 'Omega Speedmaster', 'price' => 6500],
        ['name' => 'Cartier Santos Dumont', 'price' => 4200],
        ['name' => 'Seiko Alpinist Green', 'price' => 725],
        ['name' => 'Tudor Black Bay 58', 'price' => 3800],
        ['name' => 'Casio F-91W Digital', 'price' => 25],
        ['name' => 'Timex Weekender', 'price' => 45],
        ['name' => 'Fossil Carlyle Smart', 'price' => 199],
        ['name' => 'Apple Watch Ultra 2', 'price' => 799],
        ['name' => 'Garmin Epix Pro', 'price' => 899],
        ['name' => 'Bulova Lunar Pilot', 'price' => 595],
        ['name' => 'Citizen Tsuyosa', 'price' => 450],
        ['name' => 'Orient Kamasu Diver', 'price' => 280],
        ['name' => 'Hamilton Murph 38mm', 'price' => 895],
        ['name' => 'IWC Portugieser', 'price' => 7800],
        ['name' => 'Longines Legend Diver', 'price' => 2400],
        ['name' => 'Zenith El Primero', 'price' => 9000],
        ['name' => 'Audemars Piguet Royal', 'price' => 55000],
        ['name' => 'Vacheron Overseas', 'price' => 28000],
        ['name' => 'Nomos Tangente', 'price' => 2100],
        ['name' => 'Junghans Max Bill', 'price' => 1100],
        ['name' => 'Swatch MoonSwatch', 'price' => 260],
        ['name' => 'Mido Ocean Star', 'price' => 990],
        ['name' => 'Oris Big Crown', 'price' => 1850],
    ],
    'Accessories' => [
        ['name' => 'Ray-Ban Wayfarer', 'price' => 163],
        ['name' => 'Louis Vuitton Wallet', 'price' => 540],
        ['name' => 'Fjallraven Kanken', 'price' => 80],
        ['name' => 'Herschel Backpack', 'price' => 110],
        ['name' => 'Bellroy Slim Sleeve', 'price' => 79],
        ['name' => 'Oakley Holbrook', 'price' => 150],
        ['name' => 'Gucci Marmont Belt', 'price' => 520],
        ['name' => 'Tiffany Gold Chain', 'price' => 1200],
        ['name' => 'Peak Design 20L', 'price' => 275],
        ['name' => 'Tumi Navigation Pack', 'price' => 525],
        ['name' => 'Montblanc Meisterstuck', 'price' => 450],
        ['name' => 'Burberry Check Scarf', 'price' => 490],
        ['name' => 'Goyard St. Louis Tote', 'price' => 1800],
        ['name' => 'Rimowa Essential Lite', 'price' => 650],
        ['name' => 'Porter Yoshida Tanker', 'price' => 380],
        ['name' => 'Secrid Slimwallet', 'price' => 95],
        ['name' => 'Orbitkey Organizer', 'price' => 40],
        ['name' => 'Carhartt Acrylic Beanie', 'price' => 22],
        ['name' => 'Prada Bucket Hat', 'price' => 650],
        ['name' => 'Kith 5-Panel Cap', 'price' => 65],
        ['name' => 'Pandora Bracelet', 'price' => 75],
        ['name' => 'Swarovski Necklace', 'price' => 145],
        ['name' => 'Nike Elite Socks', 'price' => 14],
        ['name' => 'Hydro Flask 32oz', 'price' => 45],
        ['name' => 'Peak Design Strap', 'price' => 50],
    ],
    'Electronics' => [
        ['name' => 'Sony WH-1000XM5', 'price' => 399],
        ['name' => 'AirPods Pro Gen 2', 'price' => 249],
        ['name' => 'iPad Pro 12.9 M2', 'price' => 1099],
        ['name' => 'DJI Mini 3 Pro', 'price' => 759],
        ['name' => 'PlayStation 5 Slim', 'price' => 499],
        ['name' => 'Sony Alpha A7 IV', 'price' => 2499],
        ['name' => 'Nintendo Switch OLED', 'price' => 349],
        ['name' => 'Steam Deck 512GB', 'price' => 649],
        ['name' => 'Marshall Emberton II', 'price' => 169],
        ['name' => 'Kindle Scribe', 'price' => 339],
        ['name' => 'Keychron Q1 Pro', 'price' => 199],
        ['name' => 'Logitech G Pro Mouse', 'price' => 159],
        ['name' => 'GoPro HERO 12', 'price' => 399],
        ['name' => 'Bose Headphones 700', 'price' => 379],
        ['name' => 'Samsung S24 Ultra', 'price' => 1299],
        ['name' => 'Dell UltraSharp 32', 'price' => 899],
        ['name' => 'Razer Blade 16', 'price' => 2999],
        ['name' => 'Sonos Arc Soundbar', 'price' => 899],
        ['name' => 'Stream Deck MK.2', 'price' => 149],
        ['name' => 'ASUS ROG Ally', 'price' => 699],
        ['name' => 'SteelSeries Arctis', 'price' => 349],
        ['name' => 'Nothing Phone (2)', 'price' => 599],
        ['name' => 'Anker 737 Power Bank', 'price' => 149],
        ['name' => 'Wyze Cam Pan v3', 'price' => 39],
        ['name' => 'Sennheiser HD 660S2', 'price' => 599],
    ]
];

// Comprehensive high-end luxury photography IDs for elite catalog
$professional_photos = [
    'Shoes' => [
        '1542291026-7eec264c27ff', '1606107557195-0e29a4b5b4aa', '1593081891731-fda085cc48c9', 
        '1560769629-975ec94e6a86', '1511556532299-8f662fc26c06', '1520639888713-7851133b1ee0',
        '1491553895911-0055eca6402d', '1549298916-b41d501d3772', '1603808033192-082d6919d3e1'
    ],
    'Clothes' => [
        '1523381210434-271e8be1f52b', '1591047139829-d91aecb6caea', '1541099649105-f69ad21f3246', 
        '1618354691373-d851c5c3a990', '1551488831-00ddcb6c6bd3', '1602810318383-e386cc2a3cc7',
        '1598033129183-c4eb5099e891', '1603252109303-2751441dd157', '1490481651871-ab68ff25ede4'
    ],
    'Watches' => [
        '1523275335684-37898b6baf30', '1524592094714-0f0654e20314', '1524805444758-089113d67d65',
        '1614164185128-e4ec99c436d7', '1434493905270-98a2ca90f3ab', '1585123334904-845d60e97b29',
        '1508685096489-775b1c3f9e34', '1522335789203-aabd1fc54bc9', '1524592094714-0f0654e20314'
    ],
    'Accessories' => [
        '1627123430984-71bdfe199e62', '1553062407-98eeb64c6a62', '1572635196237-14b3f281503f',
        '1584917865442-de89df76afd3', '1515940175661-f15cde2ca48b', '1601924991171-69a49469930e',
        '1596704017254-9b1210620ed7', '1606760227091-3dd870d97f1f', '1491637662399-7f58bfe7fbe7'
    ],
    'Electronics' => [
        '1505740420928-5e560c06d30e', '1511707171634-5f897ff02aa9', '1525547710522-d05542285771',
        '1546435770-eb0b43deb12e', '1498049794561-7780e7231661', '1504274066910-ee3061728e9c',
        '1550000000000-000000000000', '1521333621517-45e4a71a0f70', '1512499617643-401034057bb0'
    ]
];

$stmt = $pdo->prepare("INSERT INTO products (name, description, price, front_image, image, category, gender, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$genders = ['Male', 'Female', 'Unisex'];

foreach ($categories as $catName => $items) {
    echo "<h3>Seeding $catName with Elite Imagery...</h3>";
    $cat_photos = $professional_photos[$catName];
    
    foreach ($items as $index => $item) {
        $desc = "The " . $item['name'] . " is a masterclass in professional design. This " . strtolower($catName) . " essential combines peak performance with a clean, high-end aesthetic.";
        
        $gender = $genders[array_rand($genders)];
        if ($catName === 'Electronics') {
            $gender = 'Unisex';
        }
        
        // Primary Header Image
        $photo_id = $cat_photos[$index % count($cat_photos)];
        $front_img = "https://images.unsplash.com/photo-" . $photo_id . "?q=80&w=1200&auto=format&fit=crop";
        
        // Detailed Main Image (slightly different variant if possible)
        $main_img = "https://images.unsplash.com/photo-" . $photo_id . "?q=80&w=1200&auto=format&fit=crop&duotone=000,ffffff&blend-mode=overlay";

        $stock = rand(5, 50);
        
        $stmt->execute([
            $item['name'],
            $desc,
            $item['price'],
            $front_img,
            $front_img, // Use same high-res for both image columns for consistency
            $catName,
            $gender,
            $stock
        ]);
        
        $product_id = $pdo->lastInsertId();
        
        // Seed unique gallery images
        $stmt_img = $pdo->prepare("INSERT INTO product_images (product_id, image_name) VALUES (?, ?)");
        
        // Randomly pick unique photos from the category for the gallery
        $gallery_choices = array_rand(array_flip($cat_photos), 3);
        if(!is_array($gallery_choices)) $gallery_choices = [$gallery_choices];
        
        foreach ($gallery_choices as $g_id) {
            $gallery_url = "https://images.unsplash.com/photo-" . $g_id . "?q=80&w=800&auto=format&fit=crop";
            $stmt_img->execute([$product_id, $gallery_url]);
        }

        echo "✅ Linked: " . $item['name'] . "<br>";
    }
}

echo "<h2>🎯 Success! Catalog fully linked to High-End Internet Assets.</h2>";
echo "<a href='products.php'>Enter Boutique</a>";
?>
