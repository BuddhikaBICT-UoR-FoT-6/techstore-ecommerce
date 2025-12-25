# TechStore.lk - E-Commerce Web Application

A modern e-commerce web application built with PHP and MySQL for selling technology products including mobiles, computers, wearables, and accessories.

## Features

- **Product Catalog**: Browse products by categories (Mobiles, Computers, Wearables, Accessories)
- **User Authentication**: User registration, login, and profile management
- **Shopping Cart**: Add products to cart and manage quantities
- **Order Management**: Place orders and track order history
- **Admin Panel**: Product management, order processing, and user management
- **Search Functionality**: Search products by brand and name
- **Wishlist**: Save favorite products for later
- **Responsive Design**: Mobile-friendly interface

## Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend**: PHP
- **Database**: MySQL
- **Additional Libraries**: Font Awesome, jQuery

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP/WAMP (for local development)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/techstore-ecommerce.git
   cd techstore-ecommerce
   ```

2. **Database Setup**
   - Create a MySQL database named `TechStore`
   - Import the database schema from `database/techstore.sql`
   - Update database credentials in `projectweb/config.php`

3. **Configuration**
   - Copy `projectweb/config.example.php` to `projectweb/config.php`
   - Update the database connection settings:
     ```php
     define('DB_SERVER', 'localhost');
     define('DB_USERNAME', 'your_username');
     define('DB_PASSWORD', 'your_password');
     define('DB_NAME', 'TechStore');
     ```

4. **File Permissions**
   - Ensure the `upload/` directory has write permissions for product images

5. **Web Server**
   - Point your web server document root to the `projectweb/` directory
   - Access the application at `http://localhost/`

## Project Structure

```
projectweb/
├── Admin/              # Admin panel files
├── account/            # User account management
├── css/               # Stylesheets
├── js/                # JavaScript files
├── img/               # Static images
├── upload/            # Product images
├── index.php          # Homepage
├── config.php         # Database configuration
├── header.php         # Common header
└── [other PHP files]  # Various pages
```

## Usage

### For Users
1. Register for a new account or login
2. Browse products by category
3. Add products to cart or wishlist
4. Proceed to checkout and place orders
5. Track order history in user profile

### For Administrators
1. Access admin panel at `/Admin/`
2. Login with admin credentials
3. Manage products, orders, and users
4. View sales analytics and reports

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/new-feature`)
3. Commit your changes (`git commit -am 'Add new feature'`)
4. Push to the branch (`git push origin feature/new-feature`)
5. Create a Pull Request

