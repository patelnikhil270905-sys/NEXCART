# XAMPP Installation & Setup Guide for E-Shop Plus

Follow these steps to get your E-Commerce website running locally.

### 1. Install XAMPP
- Download XAMPP from [apachefriends.org](https://www.apachefriends.org/index.html).
- Run the installer and include **Apache** and **MySQL**.
- Start XAMPP Control Panel and click **Start** for both Apache and MySQL.

### 2. Prepare Project Folder
- Move the `E Commerce web` folder into `C:\xampp\htdocs\`.
- Rename it to `eshop-plus` if you prefer a cleaner URL.

### 3. Setup Database
- Open your browser and go to `http://localhost/phpmyadmin`.
- Click on **New** and create a database named `ecommerce_db`.
- Click on the `ecommerce_db` database in the sidebar.
- Go to the **Import** tab.
- Click **Choose File** and select `ecommerce_db.sql` from your project folder.
- Click **Import** (at the bottom).

### 4. Configuration
- Check `config/database.php` to ensure the credentials match your MySQL setup (default for XAMPP is `username: root`, `password: ""`).
- Update your Razorpay Test Keys in `views/order/checkout.php` (search for `rzp_test_YOUR_KEY_HERE`).

### 5. Access the Website
- Open your browser and go to: `http://localhost/E Commerce web` (or your renamed folder).
- Admin Login Credential:
  - **Email:** `admin@eshop.com`
  - **Password:** `admin123`

### 6. Enable .htaccess (Optional/Recommended)
- Ensure the `RewriteEngine` is enabled in Apache.
- In XAMPP, click **Config** next to Apache → `httpd.conf`.
- Find `AllowOverride None` and change it to `AllowOverride All` for the `htdocs` directory.
- Restart Apache.

---
**Happy Coding!**
