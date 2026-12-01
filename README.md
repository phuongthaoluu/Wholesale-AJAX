
# Wholesale-AJAX

## 1. Project Overview

- Course: Web Programming & Applications (503073)
- Topic 2: AJAX
- Project: Wholesale Management System

Wholesale-AJAX is a web application developed to demonstrate
and compare three client-server communication approaches:

- Full-Page Reload
- AJAX using the Fetch API
- Long Polling

The application supports product searching, category management,
inventory updates, and automatic product data synchronization.

## 2. Technologies

- Frontend: HTML, CSS, Bootstrap, JavaScript
- Backend: PHP
- Database: MySQL
- Database Connection: PDO
- Asynchronous Communication: Fetch API
- Development Environment: XAMPP
- Version Control: Git and GitHub

## 3. Main Features

### Product Management

- Display products from the database.
- Search products using Full-Page Reload.
- Search products using AJAX without reloading the page.

### Inventory Management

- Manage product categories.
- Add and update products.
- Update product stock quantities.
- Automatically receive product changes using Long Polling.

### Performance Benchmark

- Compare Full-Page Reload, AJAX, and Long Polling.
- Measure network payload size using Chrome DevTools.
- Measure Time to First Byte (TTFB).
- Observe DOM update behavior.
- Start and stop Long Polling.

## 4. Project Structure

    Wholesale-AJAX/
    |-- api/
    |   |-- categories.php
    |   |-- long_poll.php
    |   |-- save_product.php
    |   |-- search_products.php
    |-- assets/
    |   |-- js/
    |       |-- ajax_search.js
    |       |-- benchmark.js
    |       |-- inventory.js
    |       |-- long_polling.js
    |-- categories/
    |   |-- index.php
    |-- config/
    |   |-- database.php
    |-- database/
    |   |-- schema.sql
    |   |-- seed.sql
    |-- docs/
    |   |-- measurements/
    |       |-- conditions.md
    |       |-- long_polling.csv
    |       |-- search.csv
    |-- benchmark.php
    |-- products.php
    |-- README.md

## 5. System Requirements

- XAMPP with PHP 8.x and MySQL/MariaDB
- Apache Web Server
- Git
- A modern web browser (Google Chrome recommended)
- Internet connection to load Bootstrap from CDN

## 6. Installation and Setup

### Step 1: Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### Step 2: Clone the Repository

Open a terminal inside the XAMPP htdocs directory.

    git clone https://github.com/phuongthaoluu/Wholesale-AJAX.git

Ensure that the repository is accessible to your GitHub account.

### Step 3: Initialize the Database

Open phpMyAdmin:

    http://localhost/phpmyadmin

Import the following files in order:

1. database/schema.sql
2. database/seed.sql

The database name is wholesale_ajax.

Import the seed file only once into a newly initialized database
to avoid duplicate sample data.

### Step 4: Configure the Database Connection

Open config/database.php and verify the database settings:

    Host: localhost
    Database: wholesale_ajax
    Username: root
    Password: empty

These are the default local XAMPP credentials.
Update them if your environment uses different credentials.

### Step 5: Run the Application

Open the following URLs in your browser:

Product Management:

    http://localhost/Wholesale-AJAX/products.php

Inventory Management:

    http://localhost/Wholesale-AJAX/categories/index.php

Performance Benchmark:

    http://localhost/Wholesale-AJAX/benchmark.php

Adjust the URLs if the project is located in a subdirectory
inside htdocs.

No application login is required for this demonstration.

## 7. Testing Long Polling

1. Open the Performance Benchmark page.
2. Select Long Polling.
3. Click Run Test.
4. Open Inventory Management in another browser tab.
5. Update the stock quantity of an existing product.
6. Return to the Benchmark page.
7. Verify that the product stock is updated automatically
   without reloading the page.
8. Click Stop Polling to stop receiving updates.

The server holds each Long Polling request for up to 25 seconds.
The client sends another request after receiving a response.

## 8. Experimental Benchmark

Open Chrome DevTools by pressing F12.

Use the Network and Elements tabs to examine:

- Network Payload Size
- Time to First Byte (TTFB)
- DOM Update Behavior

For Long Polling, distinguish the intentional waiting time
from server processing and data update latency.

Experimental conditions and measurement records are stored in:

    docs/measurements/

## 9. Development Workflow

The project uses the following Git branches:

- main
- feature/product-search
- feature/inventory-polling

Development is performed incrementally using feature branches,
commits, and pull requests.

## 10. Contributors

- Luu Phuong Thao: Product Search and Performance Benchmark
- Huynh Ngoc Thanh: Database, Inventory Management, and Long Polling

## 11. Academic Purpose

This project was developed for the Web Programming &
Applications course (503073).
