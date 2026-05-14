<?php
// seed_products_v2.php
require_once 'config/db.php';

// Clear existing products to start fresh (Handled by separate script if needed)
echo "<h2>🚀 Seeding 125 Unique Premium Products...</h2>";

$categories = [
    'Shoes' => [
        'items' => [
            ['name' => 'Nike Air Force 1', 'price' => 110, 'kw' => 'nike,shoes'],
            ['name' => 'Adidas NMD R1', 'price' => 140, 'kw' => 'adidas,shoes'],
            ['name' => 'Timberland 6-Inch Boot', 'price' => 190, 'kw' => 'timberland,boot'],
            ['name' => 'Puma Suede Classic', 'price' => 75, 'kw' => 'puma,sneakers'],
            ['name' => 'Reebok Nano X4', 'price' => 135, 'kw' => 'reebok,fitness'],
            ['name' => 'Vans Sk8-Hi Black', 'price' => 80, 'kw' => 'vans,shoes'],
            ['name' => 'Converse Chuck 70', 'price' => 85, 'kw' => 'converse,sneakers'],
            ['name' => 'New Balance 990v6', 'price' => 200, 'kw' => 'newbalance,shoes'],
            ['name' => 'Asics Gel-Nimbus 25', 'price' => 160, 'kw' => 'asics,running'],
            ['name' => 'Brooks Adrenaline GTS', 'price' => 140, 'kw' => 'brooks,shoes'],
            ['name' => 'Jordan 4 Retro', 'price' => 210, 'kw' => 'jordan,shoes'],
            ['name' => 'Balenciaga Triple S', 'price' => 950, 'kw' => 'luxury,sneaker'],
            ['name' => 'Gucci Ace Sneaker', 'price' => 680, 'kw' => 'gucci,shoes'],
            ['name' => 'Common Projects Achilles', 'price' => 420, 'kw' => 'white,sneaker'],
            ['name' => 'Dr. Martens 1460', 'price' => 170, 'kw' => 'docmartens,boot'],
            ['name' => 'Chelsea Leather Boot', 'price' => 110, 'kw' => 'chelsea,boot'],
            ['name' => 'Oxford Brogue Shoes', 'price' => 130, 'kw' => 'oxford,shoes'],
            ['name' => 'Loafers Tassel Brown', 'price' => 95, 'kw' => 'loafers,shoes'],
            ['name' => 'Birkenstock Boston', 'price' => 155, 'kw' => 'birkenstock'],
            ['name' => 'Crocs Echo Clog', 'price' => 65, 'kw' => 'crocs,clog'],
            ['name' => 'Skechers Slip-ins', 'price' => 85, 'kw' => 'skechers,shoes'],
            ['name' => 'Under Armour Hovr', 'price' => 120, 'kw' => 'underarmour,shoes'],
            ['name' => 'Salomon XT-6 Expanse', 'price' => 180, 'kw' => 'salomon,hiking'],
            ['name' => 'Merrell Hydro Moc', 'price' => 55, 'kw' => 'merrell,shoes'],
            ['name' => 'Lacoste T-Clip High', 'price' => 115, 'kw' => 'lacoste,shoes'],
        ]
    ],
    'Clothes' => [
        'items' => [
            ['name' => 'Levi\'s 501 Original', 'price' => 79, 'kw' => 'jeans,levis'],
            ['name' => 'Ralph Lauren Polo', 'price' => 95, 'kw' => 'polo,shirt'],
            ['name' => 'Nike Tech Fleece', 'price' => 125, 'kw' => 'fleece,hoodie'],
            ['name' => 'Carhartt WIP Jacket', 'price' => 185, 'kw' => 'carhartt,jacket'],
            ['name' => 'Uniqlo Airism Tee', 'price' => 25, 'kw' => 'plain,tshirt'],
            ['name' => 'Patagonia Better Sweater', 'price' => 119, 'kw' => 'patagonia,sweater'],
            ['name' => 'H&M Oversized Hoodie', 'price' => 35, 'kw' => 'hoodie,fashion'],
            ['name' => 'Zara Velvet Blazer', 'price' => 145, 'kw' => 'blazer,fashion'],
            ['name' => 'North Face Nuptse 1996', 'price' => 320, 'kw' => 'puffer,jacket'],
            ['name' => 'Stone Island Crewneck', 'price' => 280, 'kw' => 'designer,clothes'],
            ['name' => 'Adidas Track Jacket', 'price' => 70, 'kw' => 'tracksuit,adidas'],
            ['name' => 'Dickies 874 Work Pant', 'price' => 50, 'kw' => 'dickies,pants'],
            ['name' => 'Lululemon Yoga Pants', 'price' => 118, 'kw' => 'yoga,leggings'],
            ['name' => 'Tommy Hilfiger Oxford', 'price' => 89, 'kw' => 'shirt,oxford'],
            ['name' => 'Champion Reverse Weave', 'price' => 65, 'kw' => 'champion,hoodie'],
            ['name' => 'G-Star RAW Denim', 'price' => 160, 'kw' => 'denim,jacket'],
            ['name' => 'Burberry Trench Coat', 'price' => 2200, 'kw' => 'trenchcoat,luxury'],
            ['name' => 'Diesel Graphic Tee', 'price' => 95, 'kw' => 'graphic,tshirt'],
            ['name' => 'Gap Khaki Chinos', 'price' => 45, 'kw' => 'khaki,pants'],
            ['name' => 'Abercrombie Flannel', 'price' => 60, 'kw' => 'flannel,shirt'],
            ['name' => 'Moncler Puffer Vest', 'price' => 850, 'kw' => 'moncler,vest'],
            ['name' => 'Stussy 8 Ball Fleece', 'price' => 165, 'kw' => 'stussy,fleece'],
            ['name' => 'Arc\'teryx Beta Jacket', 'price' => 450, 'kw' => 'arcteryx,jacket'],
            ['name' => 'Supreme Box Logo', 'price' => 450, 'kw' => 'supreme,boxlogo'],
            ['name' => 'Fear of God Hoodie', 'price' => 95, 'kw' => 'fog,essentials'],
        ]
    ],
    'Watches' => [
        'items' => [
            ['name' => 'Rolex Daytona Gold', 'price' => 38000, 'kw' => 'rolex,watch'],
            ['name' => 'Patek Philippe Calatrava', 'price' => 24000, 'kw' => 'luxury,watch'],
            ['name' => 'Omega Speedmaster', 'price' => 6500, 'kw' => 'omega,watch'],
            ['name' => 'Cartier Santos Dumont', 'price' => 4200, 'kw' => 'cartier,watch'],
            ['name' => 'Seiko Alpinist Green', 'price' => 725, 'kw' => 'seiko,watch'],
            ['name' => 'Tudor Black Bay 58', 'price' => 3800, 'kw' => 'tudor,watch'],
            ['name' => 'Casio F-91W Digital', 'price' => 25, 'kw' => 'casio,digital'],
            ['name' => 'Timex Weekender', 'price' => 45, 'kw' => 'timex,watch'],
            ['name' => 'Fossil Carlyle Smart', 'price' => 199, 'kw' => 'smartwatch,fossil'],
            ['name' => 'Apple Watch Ultra 2', 'price' => 799, 'kw' => 'applewatch,ultra'],
            ['name' => 'Garmin Epix Pro', 'price' => 899, 'kw' => 'garmin,watch'],
            ['name' => 'Bulova Lunar Pilot', 'price' => 595, 'kw' => 'bulova,watch'],
            ['name' => 'Citizen Tsuyosa', 'price' => 450, 'kw' => 'citizen,watch'],
            ['name' => 'Orient Kamasu Diver', 'price' => 280, 'kw' => 'orient,watch'],
            ['name' => 'Hamilton Murph 38mm', 'price' => 895, 'kw' => 'hamilton,watch'],
            ['name' => 'IWC Portugieser', 'price' => 7800, 'kw' => 'iwc,watch'],
            ['name' => 'Longines Legend Diver', 'price' => 2400, 'kw' => 'longines,watch'],
            ['name' => 'Zenith El Primero', 'price' => 9000, 'kw' => 'zenith,watch'],
            ['name' => 'Audemars Piguet Royal', 'price' => 55000, 'kw' => 'ap,watch'],
            ['name' => 'Vacheron Constantin Overseas', 'price' => 28000, 'kw' => 'vacheron,watch'],
            ['name' => 'Nomos Tangente', 'price' => 2100, 'kw' => 'nomos,watch'],
            ['name' => 'Junghans Max Bill', 'price' => 1100, 'kw' => 'junghans,watch'],
            ['name' => 'Swatch MoonSwatch', 'price' => 260, 'kw' => 'swatch,omega'],
            ['name' => 'Mido Ocean Star', 'price' => 990, 'kw' => 'mido,watch'],
            ['name' => 'Oris Big Crown Pointer', 'price' => 1850, 'kw' => 'oris,watch'],
        ]
    ],
    'Accessories' => [
        'items' => [
            ['name' => 'Ray-Ban Wayfarer', 'price' => 163, 'kw' => 'rayban,sunglasses'],
            ['name' => 'Louis Vuitton Wallet', 'price' => 540, 'kw' => 'luxury,wallet'],
            ['name' => 'Fjallraven Kanken', 'price' => 80, 'kw' => 'kanken,backpack'],
            ['name' => 'Herschel Little America', 'price' => 110, 'kw' => 'herschel,backpack'],
            ['name' => 'Bellroy Slim Sleeve', 'price' => 79, 'kw' => 'bellroy,wallet'],
            ['name' => 'Oakley Holbrook', 'price' => 150, 'kw' => 'oakley,sunglasses'],
            ['name' => 'Gucci Marmont Belt', 'price' => 520, 'kw' => 'gucci,belt'],
            ['name' => 'Tiffany HardWear Chain', 'price' => 1200, 'kw' => 'gold,necklace'],
            ['name' => 'Peak Design 20L Pack', 'price' => 275, 'kw' => 'camera,backpack'],
            ['name' => 'Tumi Navigation Pack', 'price' => 525, 'kw' => 'tumi,backpack'],
            ['name' => 'Montblanc Meisterstuck', 'price' => 450, 'kw' => 'pen,montblanc'],
            ['name' => 'Burberry Check Scarf', 'price' => 490, 'kw' => 'burberry,scarf'],
            ['name' => 'Goyard St. Louis Tote', 'price' => 1800, 'kw' => 'goyard,bag'],
            ['name' => 'Rimowa Essential Lite', 'price' => 650, 'kw' => 'rimowa,luggage'],
            ['name' => 'Porter Yoshida Tanker', 'price' => 380, 'kw' => 'porter,bag'],
            ['name' => 'Secrid Slimwallet', 'price' => 95, 'kw' => 'secrid,wallet'],
            ['name' => 'Orbitkey Key Organizer', 'price' => 40, 'kw' => 'orbitkey,keys'],
            ['name' => 'Carhartt Acrylic Beanie', 'price' => 22, 'kw' => 'carhartt,beanie'],
            ['name' => 'Prada Bucket Hat', 'price' => 650, 'kw' => 'prada,hat'],
            ['name' => 'Kith 5-Panel Cap', 'price' => 65, 'kw' => 'kith,cap'],
            ['name' => 'Pandora Charm Bracelet', 'price' => 75, 'kw' => 'pandora,bracelet'],
            ['name' => 'Swarovski Swan Necklace', 'price' => 145, 'kw' => 'swarovski,jewelry'],
            ['name' => 'Nike Elite Socks', 'price' => 14, 'kw' => 'nike,socks'],
            ['name' => 'Hydro Flask 32oz', 'price' => 45, 'kw' => 'hydroflask,bottle'],
            ['name' => 'Peak Design Slide Lite', 'price' => 50, 'kw' => 'camera,strap'],
        ]
    ],
    'Electronics' => [
        'items' => [
            ['name' => 'Sony WH-1000XM5', 'price' => 399, 'kw' => 'sony,headphones'],
            ['name' => 'AirPods Pro Gen 2', 'price' => 249, 'kw' => 'airpods,apple'],
            ['name' => 'iPad Pro 12.9 M2', 'price' => 1099, 'kw' => 'ipad,apple'],
            ['name' => 'DJI Mini 3 Pro', 'price' => 759, 'kw' => 'dji,drone'],
            ['name' => 'PlayStation 5 Slim', 'price' => 499, 'kw' => 'ps5,console'],
            ['name' => 'Sony Alpha A7 IV', 'price' => 2499, 'kw' => 'sony,camera'],
            ['name' => 'Nintendo Switch OLED', 'price' => 349, 'kw' => 'nintendo,switch'],
            ['name' => 'Steam Deck 512GB', 'price' => 649, 'kw' => 'steamdeck,gaming'],
            ['name' => 'Marshall Emberton II', 'price' => 169, 'kw' => 'marshall,speaker'],
            ['name' => 'Kindle Scribe', 'price' => 339, 'kw' => 'kindle,amazon'],
            ['name' => 'Keychron Q1 Pro', 'price' => 199, 'kw' => 'keyboard,custom'],
            ['name' => 'Logitech G Pro X Superlight', 'price' => 159, 'kw' => 'logitech,mouse'],
            ['name' => 'GoPro HERO 12 Black', 'price' => 399, 'kw' => 'gopro,camera'],
            ['name' => 'Bose Noise Cancelling 700', 'price' => 379, 'kw' => 'bose,headphones'],
            ['name' => 'Samsung S24 Ultra', 'price' => 1299, 'kw' => 'samsung,s24'],
            ['name' => 'Dell UltraSharp 32', 'price' => 899, 'kw' => 'dell,monitor'],
            ['name' => 'Razer Blade 16', 'price' => 2999, 'kw' => 'razer,laptop'],
            ['name' => 'Sonos Arc Soundbar', 'price' => 899, 'kw' => 'sonos,speaker'],
            ['name' => 'Elgato Stream Deck MK.2', 'price' => 149, 'kw' => 'elgato,streamdeck'],
            ['name' => 'ASUS ROG Ally', 'price' => 699, 'kw' => 'asus,rog'],
            ['name' => 'SteelSeries Arctis Nova', 'price' => 349, 'kw' => 'steelseries,headset'],
            ['name' => 'Nothing Phone (2)', 'price' => 599, 'kw' => 'nothing,phone'],
            ['name' => 'Anker 737 Power Bank', 'price' => 149, 'kw' => 'anker,battery'],
            ['name' => 'Wyze Cam Pan v3', 'price' => 39, 'kw' => 'wyze,camera'],
            ['name' => 'Sennheiser HD 660S2', 'price' => 599, 'kw' => 'sennheiser,headphones'],
        ]
    ]
];

$stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category, gender, stock) VALUES (?, ?, ?, ?, ?, ?, ?)");

$genders = ['Male', 'Female', 'Unisex'];

foreach ($categories as $catName => $catData) {
    echo "<h3>Seeding $catName...</h3>";
    foreach ($catData['items'] as $index => $item) {
        $desc = "The " . $item['name'] . " is a masterclass in design. This " . strtolower($catName) . " essential combines peak performance with timeless style.";
        
        // Using LoremScribe/Unsplash Source for high-quality variety
        // Each image gets a unique seed based on the product name and index to prevent duplication
        $img = "https://loremflickr.com/800/800/" . str_replace(',', ' ', $item['kw']) . "?lock=" . (crc32($item['name']) % 1000);
        
        $gender = $genders[array_rand($genders)];
        // Keep Shoes/Clothes/Watches gender specific sometimes or random
        if ($catName == 'Watches' && rand(0, 10) > 7) $gender = 'Unisex';
        
        $stock = rand(5, 50);
        
        $stmt->execute([
            $item['name'],
            $desc,
            $item['price'],
            $img,
            $catName,
            $gender,
            $stock
        ]);
        echo "✅ Added: " . $item['name'] . " ($" . $item['price'] . ")<br>";
    }
}

echo "<h2>🎯 Success! 125 Unique Products Seeded.</h2>";
echo "<p>Every product now has a unique image search query and specific price point.</p>";
echo "<a href='products.php'>Go to Shop</a>";
?>
