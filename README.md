# E-Commerce System

A web-based shopping platform with product management, user authentication and order processing.

**Frontend:** HTML, CSS, JavaScript
**Backend:** PHP, MySQL

## Features

**Shoppers**
- Browse products, search, and view product details
- Add items to a cart
- Register, log in and manage their account
- Check out and view their orders

**Admin**
- Log in to a separate admin area
- Add, edit and delete products, brands and categories
- View orders, payments and registered users

## Run it locally

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this project folder into `C:\xampp\htdocs\`.
3. Open phpMyAdmin (`http://localhost/phpmyadmin`), create a database named `ecommerce`, and import `database.sql`.
4. In the `includes` folder, copy `config.example.php` to `config.php` and fill in your database details (on XAMPP: host `localhost`, user `root`, empty password).
5. Open `http://localhost/ecommerce-system/` in your browser.

![Home page](screenshots/home.png)
![Product details](screenshots/product.png)
![Admin area](screenshots/admin.png)
![Orders](screenshots/orders.png)

(Add screenshots here)

## What I learned

(Write 2 or 3 sentences: for example, how you designed the database or handled login.)