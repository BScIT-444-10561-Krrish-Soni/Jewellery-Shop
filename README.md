# Krrish Jewelry - Premium E-Commerce Platform

Welcome to the **Krrish Jewelry** project repository! This is a fully functional, aesthetic, and responsive e-commerce web application built using **PHP** and **MySQL**, designed to provide an elegant shopping experience for luxury handcrafted jewelry. 

## 🌟 Features

### 🛍️ Customer Facing (Frontend)
- **User Authentication**: Secure login and registration.
- **Dynamic Hero Slider**: Greeting that changes based on the time of day and displays dynamic promotional banners.
- **Product Catalog**: Browse the collection of jewelry with image, title, and price. 
- **Product Details**: View specific details of products.
- **Shopping Cart**: Add items to your cart, update quantities, and calculate checkout totals seamlessly.
- **Checkout & Order Placement**: Address integration and order confirmation system.
- **Order History**: Allow users to keep track of previous and ongoing orders.
- **Responsive UI**: Fully mobile-responsive interface powered by Bootstrap 5 with premium aesthetics (Gold & Dark themes, Google Fonts like Playfair Display).

### 🛠️ Administrator Panel (Backend)
- **Real-Time Dashboard**: See a summary of overall sales, active products, total users, and new orders.
- **Product Management**: Full CRUD capability to add new jewelry, update prices/images, and remove stock.
- **Order Management**: Monitor customer orders, update delivery status, and view deep details for any transaction.
- **User Management**: View registered customers, toggle their active status, and track their order history.
- **Content Management**: Manage the homepage hero slider images, titles, and subtitles directly from the admin panel.

## 💻 Tech Stack
- **Languages**: HTML5, CSS3, JavaScript, PHP
- **Database**: MySQL
- **Frontend Frameworks**: [Bootstrap 5](https://getbootstrap.com/), [Bootstrap Icons](https://icons.getbootstrap.com/)
- **Typography/Fonts**: Google Fonts - *Playfair Display* & *Poppins*

## 📁 Folder Structure

```
d:\Krrish\jewelleryshop\
├── admin/               # Administrator panel and management scripts
├── ajax/                # Asynchronous backend requests (Cart update, status changes)
├── assets/              # Static files (Custom scripts, extra css, default images)
├── auth/                # User authentication handling (Login, Signup, Logout)
├── includes/            # Configuration files and database connection (db.php)
├── uploads/             # Dynamically uploaded images (Products, Sliders)
├── index.php            # Homepage 
├── shop.php             # Product showroom 
├── cart.php             # Shopping Cart interface
├── checkout.php         # Checkout processing
├── orders.php           # User's order list
└── ... (Other logic files like contact, place-order, etc.)
```

## 🚀 Installation & Setup

1. **Prerequisites**: Ensure you have a local server environment capable of running Apache and MySQL installed (such as **XAMPP**, **WAMP**, or **MAMP**).
2. **Clone the Repository**:
   ```bash
   git clone <repository_url>
   ```
3. **Move to Server**: Place the `jewelleryshop` folder inside your web server's root directory (`htdocs` for XAMPP or `www` for WAMP).
4. **Database Configuration**:
   - Open phpMyAdmin (or any MySQL client) and create a new database.
   - Import the provided `.sql` file (if available in the repo root or db folder) to create the schema and tables (`users`, `products`, `sliders`, `cart`, `orders`, etc.).
   - Configure the database credentials. Open `includes/db.php` and match your `host`, `username`, `password`, and `database` name.
   ```php
   // Example db.php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db   = "your_database_name";
   ```
5. **Run the Project**:
   Access the application from your browser: 
   - Public Website: `http://localhost/jewelleryshop/`
   - Admin Panel: `http://localhost/jewelleryshop/admin/`

## 🎨 Design Philosophy
The design aesthetics heavily depend on creating a premium, state-of-the-art interface. The UI components use custom `--gold` highlights `#c6a44a` avoiding generic flat colors. Interactive elements support dynamic hover effects without layout shift, and smooth transitions emphasize the premium quality of the online jewelry shop.

## 📄 License
This project is for demonstration and personal development purposes. No commercial licensing is applied unless expressly stated. All rights reserved.
