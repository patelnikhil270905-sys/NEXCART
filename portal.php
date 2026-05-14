<?php
// portal.php - A central entry point for development
require_once 'config/init.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexCart | Project Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg: #0f172a;
            --primary: #6366f1;
            --secondary: #a855f7;
            --text: #f8fafc;
            --text-muted: #94a3b8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: radial-gradient(circle at top left, #1e1b4b 0%, #0f172a 100%);
        }

        .portal-container {
            text-align: center;
            z-index: 10;
        }

        .logo {
            font-family: 'Outfit', sans-serif;
            font-size: 3rem;
            font-weight: 850;
            letter-spacing: -2px;
            margin-bottom: 50px;
            animation: fadeInDown 1s ease;
        }

        .logo span { color: var(--primary); font-weight: 400; }

        .choice-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            max-width: 900px;
        }

        .choice-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 60px 40px;
            border-radius: 30px;
            text-decoration: none;
            color: inherit;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .choice-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            opacity: 0;
            transition: 0.4s;
            z-index: -1;
        }

        .choice-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .choice-card:hover::before { opacity: 0.1; }

        .icon-box {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 30px;
            color: var(--primary);
            transition: 0.4s;
        }

        .choice-card:hover .icon-box {
            background: var(--primary);
            color: white;
            transform: scale(1.1) rotate(5deg);
        }

        .choice-card h2 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }

        .choice-card p {
            color: var(--text-muted);
            line-height: 1.6;
            font-size: 0.95rem;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glow-orb {
            position: absolute;
            width: 400px;
            height: 400px;
            background: var(--primary);
            filter: blur(150px);
            opacity: 0.1;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="glow-orb" style="top: -100px; left: -100px;"></div>
    <div class="glow-orb" style="bottom: -100px; right: -100px; background: var(--secondary);"></div>

    <div class="portal-container">
        <div class="logo">NEX<span>CART</span></div>
        
        <div class="choice-grid">
            <a href="index.php" class="choice-card">
                <div class="icon-box">
                    <i class="fa-solid fa-shop"></i>
                </div>
                <h2>USER PORTAL</h2>
                <p>Browse products, manage your bag, and experience the luxury storefront.</p>
            </a>

            <a href="admin/index.php" class="choice-card">
                <div class="icon-box">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
                <h2>ADMIN CENTER</h2>
                <p>Manage inventory, process acquisitions, and track global sales metrics.</p>
            </a>
        </div>

        <div style="margin-top: 60px; color: var(--text-muted); font-size: 0.8rem; letter-spacing: 2px; font-weight: 700;">
            LOCAL DEVELOPMENT ENVIRONMENT &bull; V2.0
        </div>
    </div>
</body>
</html>
