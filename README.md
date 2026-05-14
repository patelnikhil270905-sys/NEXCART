# NexCart | PHP E-Commerce Project

A complete e-commerce website built with PHP, MySQL, and modern CSS.

## Features
- **User System**: Registration, Login, Session Management.
- **Product Catalog**: Dynamic product listing from database.
- **Shopping Cart**: Session-based cart with CRUD operations.
- **Checkout**: Order storage in database with stock reduction.
- **Admin Panel**: Dashboard for orders and full Product CRUD (with image upload).
- **Responsive Design**: Works on mobile and desktop.

## Folder Structure
```
/E Commerce web
├── /admin             # Admin panel scripts
├── /assets
│   ├── /css           # Global CSS
│   ├── /js            # Frontend JavaScript (if any)
│   └── /images        # Placeholder and static images
├── /includes          # Core PHP components (DB, Header, Footer)
├── /uploads           # Product image uploads
├── index.php          # Homepage
├── products.php       # Product listing
├── product_details.php # Product view
├── cart.php           # Shopping cart
├── checkout.php       # Order finalizing
├── login.php          # User login
├── register.php       # User registration
├── logout.php         # Logout script
└── ecommerce_db.sql   # Database schema
```

## Setup Instructions (XAMPP)

1. **Copy Project Folder**:
   - Copy the `E Commerce web` folder to `C:\xampp\htdocs\`.

2. **Start Services**:
   - Open the **XAMPP Control Panel**.
   - Start **Apache** and **MySQL**.

3. **Import Database**:
   - Go to [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
   - Click on **New** and create a database named `ecommerce_db`.
   - Select the `ecommerce_db` database, click **Import**, choose the `ecommerce_db.sql` file from the project folder, and click **Go**.

4. **Access the Website**:
   - Storefront: [http://localhost/E%20Commerce%20web/index.php](http://localhost/E%20Commerce%20web/index.php)
   - Admin Panel: [http://localhost/E%20Commerce%20web/admin/](http://localhost/E%20Commerce%20web/admin/)

## Demo Credentials
- **Admin Email**: `admin@example.com`
- **Admin Password**: `admin123`

## Implementation Details
- **Backend**: PHP (PDO for database interactions).
- **Database**: MySQL.
- **Frontend**: HTML5, CSS3 (Vanilla), FontAwesome for icons.
- **Security**: Password hashing using `password_hash()`, Session security, Prepared statements.
