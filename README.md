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



## What I learned

Building this project taught me how the front end and back end of a web app work together. I designed the MySQL database for products, brands, categories, users, orders and payments, and wrote PHP to connect the pages to it, including login for shoppers and a separate admin area.

I also learned how to build a full shopping flow, from browsing and searching products to the cart, checkout and order tracking, and how to build admin tools for adding, editing and deleting records.

The hardest part was connecting the database to the front end so the two could communicate. Getting the HTML pages to send data to PHP, and getting PHP to read from and write to MySQL correctly, took a lot of testing. I solved it by putting the database connection in one file (`connect.php`) that the pages share, and by testing each feature one at a time until the data flowed properly from the form to the database and back to the page.

While preparing the project for GitHub, I learned to keep database settings out of the public code and to share a clean, runnable project that other people can set up themselves.

**Live demo:** https://vivian-shop.infinityfree.io
**Demo admin login:** (add a username and password you're happy to share)