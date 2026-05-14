<?php
// scripts/db_seed.php
require_once __DIR__ . '/../config/init.php';
require_once __DIR__ . '/../includes/helpers.php';

header('Content-Type: text/plain');

echo "--- PRODUCT SEEDING STARTED ---\n";

// Curated Unsplash IDs for high-resolution studio shots (white bg, professional lighting)
$curated_images = [
    'Shoes' => [
        '1542291026-7eec264c27ff', '1606107557195-0e29a4b5b4aa', '1593081891731-fda085cc48c9',
        '1603808033192-082d6919d3e1', '1549298916-b41d501d3772', '1560769629-975ec94e6a86'
    ],
    'Clothes' => [
        '1523381210434-271e8be1f52b', '1591047139829-d91aecb6caea', '1541099649105-f69ad21f3246',
        '1618354691373-d851c5c3a990', '1551488831-00ddcb6c6bd3', '1602810318383-e386cc2a3cc7'
    ],
    'Watches' => [
        '1522335789203-aabd1fc54bc9', '1524592094714-0f0654e20314', '1524805444758-089113d67d65',
        '1614164185128-e4ec99c436d7', '1434493905270-98a2ca90f3ab', '1585123334904-845d60e97b29'
    ],
    'Accessories' => [
        '1627123430984-71bdfe199e62', '1553062407-98eeb64c6a62', '1572635196237-14b3f281503f',
        '1584917865442-de89df76afd3', '1515940175661-f15cde2ca48b', '1523275335684-37898b6baf30'
    ],
    'Electronics' => [
        '1505740420928-5e560c06d30e', '1511707171634-5f897ff02aa9', '1525547710522-d05542285771',
        '1546435770-eb0b43deb12e', '1498049794561-7780e7231661', '1508138221699-796946bc57ee',
        '1606144042762-9745d0ed2d43', '1544244015-c4fc6099c6ed', '1516035069174-883582d0a3c9'
    ]
];

$categories = [
    'Shoes' => [
        'items' => [
            ['name' => 'Nike Air Force 1', 'price' => 110, 'gender' => 'Male'],
            ['name' => 'Adidas NMD R1', 'price' => 140, 'gender' => 'Unisex'],
            ['name' => 'Timberland Boot', 'price' => 190, 'gender' => 'Unisex'],
            ['name' => 'Puma Suede Classic', 'price' => 75, 'gender' => 'Male'],
            ['name' => 'Reebok Nano X4', 'price' => 135, 'gender' => 'Male'],
            ['name' => 'Vans Sk8-Hi Black', 'price' => 80, 'gender' => 'Unisex'],
            ['name' => 'Converse Chuck 70', 'price' => 85, 'gender' => 'Male'],
            ['name' => 'New Balance 990v6', 'price' => 200, 'gender' => 'Unisex'],
            ['name' => 'Asics Gel-Nimbus 25', 'price' => 160, 'gender' => 'Female'],
            ['name' => 'Brooks Adrenaline', 'price' => 140, 'gender' => 'Female'],
            ['name' => 'Jordan 4 Retro', 'price' => 210, 'gender' => 'Unisex'],
            ['name' => 'Balenciaga Triple S', 'price' => 950, 'gender' => 'Female'],
            ['name' => 'Gucci Ace Sneaker', 'price' => 680, 'gender' => 'Male'],
            ['name' => 'Common Projects Achilles', 'price' => 420, 'gender' => 'Unisex'],
            ['name' => 'Dr. Martens 1460', 'price' => 170, 'gender' => 'Male'],
            ['name' => 'Chelsea Leather Boot', 'price' => 110, 'gender' => 'Female'],
            ['name' => 'Oxford Brogue Shoes', 'price' => 130, 'gender' => 'Unisex'],
            ['name' => 'Loafers Tassel Brown', 'price' => 95, 'gender' => 'Unisex'],
            ['name' => 'Birkenstock Boston', 'price' => 155, 'gender' => 'Female'],
            ['name' => 'Crocs Echo Clog', 'price' => 65, 'gender' => 'Female'],
            ['name' => 'Skechers Slip-ins', 'price' => 85, 'gender' => 'Male'],
            ['name' => 'Under Armour Hovr', 'price' => 120, 'gender' => 'Unisex'],
            ['name' => 'Salomon XT-6', 'price' => 180, 'gender' => 'Male'],
            ['name' => 'Merrell Hydro Moc', 'price' => 55, 'gender' => 'Female'],
            ['name' => 'Lacoste T-Clip High', 'price' => 115, 'gender' => 'Male'],
        ]
    ],
    'Clothes' => [
        'items' => [
            ['name' => 'Levi\'s 501 Original', 'price' => 79, 'gender' => 'Male'],
            ['name' => 'Ralph Lauren Polo', 'price' => 95, 'gender' => 'Male'],
            ['name' => 'Nike Tech Fleece', 'price' => 125, 'gender' => 'Male'],
            ['name' => 'Carhartt WIP Jacket', 'price' => 185, 'gender' => 'Male'],
            ['name' => 'Diesel Graphic Tee', 'price' => 95, 'gender' => 'Male'],
            ['name' => 'North Face Nuptse', 'price' => 320, 'gender' => 'Male'],
            ['name' => 'Stone Island Crewneck', 'price' => 280, 'gender' => 'Male'],
            ['name' => 'Adidas Track Jacket', 'price' => 70, 'gender' => 'Male'],
            ['name' => 'Dickies 874 Work Pant', 'price' => 50, 'gender' => 'Male'],
            ['name' => 'Tommy Hilfiger Oxford', 'price' => 89, 'gender' => 'Male'],
            ['name' => 'G-Star RAW Denim', 'price' => 160, 'gender' => 'Male'],
            ['name' => 'Supreme Box Logo', 'price' => 450, 'gender' => 'Male'],
            ['name' => 'Uniqlo Airism Tee', 'price' => 25, 'gender' => 'Female'],
            ['name' => 'Patagonia Sweater', 'price' => 119, 'gender' => 'Female'],
            ['name' => 'H&M Hoodie', 'price' => 35, 'gender' => 'Female'],
            ['name' => 'Zara Velvet Blazer', 'price' => 145, 'gender' => 'Female'],
            ['name' => 'Lululemon Yoga Pants', 'price' => 118, 'gender' => 'Female'],
            ['name' => 'Champion Hoodie', 'price' => 65, 'gender' => 'Female'],
            ['name' => 'Burberry Trench Coat', 'price' => 2200, 'gender' => 'Female'],
            ['name' => 'Gap Khaki Chinos', 'price' => 45, 'gender' => 'Female'],
            ['name' => 'Abercrombie Flannel', 'price' => 60, 'gender' => 'Female'],
            ['name' => 'Moncler Puffer Vest', 'price' => 850, 'gender' => 'Female'],
            ['name' => 'Stussy 8 Ball Fleece', 'price' => 165, 'gender' => 'Female'],
            ['name' => 'Arc\'teryx Beta Jacket', 'price' => 450, 'gender' => 'Female'],
            ['name' => 'Fear of God Hoodie', 'price' => 95, 'gender' => 'Female'],
        ]
    ],
    'Watches' => [
        'items' => [
            ['name' => 'Rolex Daytona Gold', 'price' => 38000, 'gender' => 'Male'],
            ['name' => 'Patek Philippe Calatrava', 'price' => 24000, 'gender' => 'Female'],
            ['name' => 'Omega Speedmaster', 'price' => 6500, 'gender' => 'Unisex'],
            ['name' => 'Cartier Santos Dumont', 'price' => 4200, 'gender' => 'Male'],
            ['name' => 'Seiko Alpinist Green', 'price' => 725, 'gender' => 'Unisex'],
            ['name' => 'Tudor Black Bay 58', 'price' => 3800, 'gender' => 'Unisex'],
            ['name' => 'Casio F-91W Digital', 'price' => 25, 'gender' => 'Male'],
            ['name' => 'Timex Weekender', 'price' => 45, 'gender' => 'Female'],
            ['name' => 'Fossil Carlyle Smart', 'price' => 199, 'gender' => 'Unisex'],
            ['name' => 'Apple Watch Ultra 2', 'price' => 799, 'gender' => 'Unisex'],
            ['name' => 'Garmin Epix Pro', 'price' => 899, 'gender' => 'Male'],
            ['name' => 'Bulova Lunar Pilot', 'price' => 595, 'gender' => 'Male'],
            ['name' => 'Citizen Tsuyosa', 'price' => 450, 'gender' => 'Unisex'],
            ['name' => 'Orient Kamasu Diver', 'price' => 280, 'gender' => 'Male'],
            ['name' => 'Hamilton Murph 38mm', 'price' => 895, 'gender' => 'Unisex'],
            ['name' => 'IWC Portugieser', 'price' => 7800, 'gender' => 'Male'],
            ['name' => 'Longines Legend Diver', 'price' => 2400, 'gender' => 'Male'],
            ['name' => 'Zenith El Primero', 'price' => 9000, 'gender' => 'Male'],
            ['name' => 'Audemars Piguet Royal', 'price' => 55000, 'gender' => 'Female'],
            ['name' => 'Vacheron Overseas', 'price' => 28000, 'gender' => 'Male'],
            ['name' => 'Nomos Tangente', 'price' => 2100, 'gender' => 'Unisex'],
            ['name' => 'Junghans Max Bill', 'price' => 1100, 'gender' => 'Unisex'],
            ['name' => 'Swatch MoonSwatch', 'price' => 260, 'gender' => 'Unisex'],
            ['name' => 'Mido Ocean Star', 'price' => 990, 'gender' => 'Male'],
            ['name' => 'Oris Big Crown', 'price' => 1850, 'gender' => 'Unisex'],
        ]
    ],
    'Accessories' => [
        'items' => [
            ['name' => 'Ray-Ban Wayfarer', 'price' => 163, 'gender' => 'Unisex'],
            ['name' => 'Louis Vuitton Wallet', 'price' => 540, 'gender' => 'Unisex'],
            ['name' => 'Fjallraven Kanken', 'price' => 80, 'gender' => 'Unisex'],
            ['name' => 'Herschel Backpack', 'price' => 110, 'gender' => 'Unisex'],
            ['name' => 'Bellroy Slim Sleeve', 'price' => 79, 'gender' => 'Unisex'],
            ['name' => 'Oakley Holbrook', 'price' => 150, 'gender' => 'Unisex'],
            ['name' => 'Gucci Marmont Belt', 'price' => 520, 'gender' => 'Unisex'],
            ['name' => 'Tiffany Gold Chain', 'price' => 1200, 'gender' => 'Female'],
            ['name' => 'Peak Design 20L', 'price' => 275, 'gender' => 'Unisex'],
            ['name' => 'Tumi Navigation Pack', 'price' => 525, 'gender' => 'Unisex'],
            ['name' => 'Montblanc Meisterstuck', 'price' => 450, 'gender' => 'Unisex'],
            ['name' => 'Burberry Check Scarf', 'price' => 490, 'gender' => 'Unisex'],
            ['name' => 'Goyard St. Louis Tote', 'price' => 1800, 'gender' => 'Female'],
            ['name' => 'Rimowa Essential Lite', 'price' => 650, 'gender' => 'Unisex'],
            ['name' => 'Porter Yoshida Tanker', 'price' => 380, 'gender' => 'Unisex'],
            ['name' => 'Secrid Slimwallet', 'price' => 95, 'gender' => 'Unisex'],
            ['name' => 'Orbitkey Organizer', 'price' => 40, 'gender' => 'Unisex'],
            ['name' => 'Carhartt Acrylic Beanie', 'price' => 22, 'gender' => 'Unisex'],
            ['name' => 'Prada Bucket Hat', 'price' => 650, 'gender' => 'Female'],
            ['name' => 'Kith 5-Panel Cap', 'price' => 65, 'gender' => 'Unisex'],
            ['name' => 'Pandora Bracelet', 'price' => 75, 'gender' => 'Female'],
            ['name' => 'Swarovski Necklace', 'price' => 145, 'gender' => 'Female'],
            ['name' => 'Nike Elite Socks', 'price' => 14, 'gender' => 'Unisex'],
            ['name' => 'Hydro Flask 32oz', 'price' => 45, 'gender' => 'Unisex'],
            ['name' => 'Peak Design Strap', 'price' => 50, 'gender' => 'Unisex'],
        ]
    ],
    'Electronics' => [
        'items' => [
            ['name' => 'Sony WH-1000XM5', 'price' => 399, 'gender' => 'Unisex'],
            ['name' => 'AirPods Pro Gen 2', 'price' => 249, 'gender' => 'Unisex'],
            ['name' => 'iPad Pro 12.9 M2', 'price' => 1099, 'gender' => 'Unisex'],
            ['name' => 'DJI Mini 3 Pro', 'price' => 759, 'gender' => 'Unisex'],
            ['name' => 'PlayStation 5 Slim', 'price' => 499, 'gender' => 'Unisex'],
            ['name' => 'Sony Alpha A7 IV', 'price' => 2499, 'gender' => 'Unisex'],
            ['name' => 'Nintendo Switch OLED', 'price' => 349, 'gender' => 'Unisex'],
            ['name' => 'Steam Deck 512GB', 'price' => 649, 'gender' => 'Unisex'],
            ['name' => 'Marshall Emberton II', 'price' => 169, 'gender' => 'Unisex'],
            ['name' => 'Kindle Scribe', 'price' => 339, 'gender' => 'Unisex'],
            ['name' => 'Keychron Q1 Pro', 'price' => 199, 'gender' => 'Unisex'],
            ['name' => 'Logitech G Pro Mouse', 'price' => 159, 'gender' => 'Unisex'],
            ['name' => 'GoPro HERO 12', 'price' => 399, 'gender' => 'Unisex'],
            ['name' => 'Bose Headphones 700', 'price' => 379, 'gender' => 'Unisex'],
            ['name' => 'Samsung S24 Ultra', 'price' => 1299, 'gender' => 'Unisex'],
            ['name' => 'Dell UltraSharp 32', 'price' => 899, 'gender' => 'Unisex'],
            ['name' => 'Razer Blade 16', 'price' => 2999, 'gender' => 'Unisex'],
            ['name' => 'Sonos Arc Soundbar', 'price' => 899, 'gender' => 'Unisex'],
            ['name' => 'Stream Deck MK.2', 'price' => 149, 'gender' => 'Unisex'],
            ['name' => 'ASUS ROG Ally', 'price' => 699, 'gender' => 'Unisex'],
            ['name' => 'SteelSeries Arctis', 'price' => 349, 'gender' => 'Unisex'],
            ['name' => 'Nothing Phone (2)', 'price' => 599, 'gender' => 'Unisex'],
            ['name' => 'Anker 737 Power Bank', 'price' => 149, 'gender' => 'Unisex'],
            ['name' => 'Wyze Cam Pan v3', 'price' => 39, 'gender' => 'Unisex'],
            ['name' => 'Sennheiser HD 660S2', 'price' => 599, 'gender' => 'Unisex'],
        ]
    ]
];

try {
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category, gender, stock) VALUES (:name, :desc, :price, :image, :category, :gender, :stock)");

    $count = 0;
    foreach ($categories as $catName => $catData) {
        $img_list = $curated_images[$catName];
        foreach ($catData['items'] as $index => $p) {
            $photo_id = $img_list[$index % count($img_list)];
            $imagePath = "https://images.unsplash.com/photo-{$photo_id}?q=80&w=800&auto=format&fit=crop";
            
            $description = "The {$p['name']} is a premium addition to our {$catName} collection. Crafted with precision and style, it offers the perfect balance of luxury and utility.";
            
            $stmt->execute([
                ':name' => $p['name'],
                ':desc' => $description,
                ':price' => $p['price'],
                ':image' => $imagePath,
                ':category' => $catName,
                ':gender' => $p['gender'],
                ':stock' => rand(5, 50)
            ]);
            $count++;
        }
    }

    echo "🏆 Success! Total items seeded: $count\n";

} catch (PDOException $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    exit(1);
}

echo "--- PRODUCT SEEDING FINISHED ---";
?>
