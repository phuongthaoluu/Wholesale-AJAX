# Wholesale-AJAX

## 1. Project Overview

- Course: Web Programming & Applications (503073)
- Topic 2: AJAX
- Project: Wholesale Management System

Wholesale-AJAX is a web application developed to demonstrate
and experimentally compare three client-server communication
approaches:

- Full-Page Reload
- AJAX using the Fetch API
- Long Polling

The application supports product searching, category management,
inventory updates, and automatic product data synchronization.

The main objective is to investigate the differences in network
payload size, Time to First Byte (TTFB), and DOM update behavior
among the three communication approaches.

## 2. Technologies

- Frontend: HTML, CSS, Bootstrap, JavaScript
- Backend: PHP
- Database: MySQL/MariaDB
- Database Connection: PDO
- Data Exchange Format: JSON
- Asynchronous Communication: Fetch API
- Real-Time Communication: Long Polling
- Development Environment: XAMPP
- Performance Measurement: Chrome DevTools
- Version Control: Git and GitHub

## 3. Main Features

### 3.1. Product Management

- Display products from the database.
- Display product categories, prices, and stock quantities.
- Search products using Full-Page Reload.
- Search products using AJAX without reloading the page.
- Reset search results.
- Handle empty search results and API errors.

### 3.2. Inventory Management

- Display product categories.
- Add new categories.
- Add new products.
- Update existing product information.
- Update product stock quantities.
- Display inventory statistics.
- Automatically receive product changes using Long Polling.
- Display Long Polling connection status and activity logs.

### 3.3. Performance Benchmark

- Select one of three communication methods:
  - Full-Page Reload
  - AJAX (Fetch API)
  - Long Polling
- Search and display product data.
- Start and stop Long Polling.
- Automatically update product results when changes occur.
- Observe network requests using Chrome DevTools.
- Measure network payload size.
- Measure Time to First Byte (TTFB).
- Observe DOM update behavior.

- Automatically measure request sizes and TTFB using the browser Performance API.
- Support manual measurements collected from Chrome DevTools.
- Record search, stock update, and polling timeout scenarios separately.
- Store experiment records in browser localStorage.
- Calculate average results by measurement source, method, scenario, and keyword.
- Export experimental results to CSV.
- Delete individual measurements or clear experiment history.
- Provide a responsive workspace with a collapsible sidebar.

### 3.4. Data Validation and Error Handling

- Use PDO prepared statements to prevent SQL injection.
- Validate search API input.
- Validate supported HTTP request methods.
- Escape HTML output to reduce cross-site scripting risks.
- Handle database and network errors.
- Return appropriate HTTP status codes.
- Automatically retry Long Polling after connection errors.


## 4. Project Structure

    Wholesale-AJAX/
    |-- api/
    |   |-- categories.php
    |   |-- long_poll.php
    |   |-- save_product.php
    |   |-- search_products.php
    |
    |-- auth/
    |   |-- auth_check.php
    |   |-- api_auth_check.php
    |
    |-- assets/
    |   |-- css/
    |   |   |-- style.css
    |   |   |-- login.css
    |   |   |-- dashboard.css
    |   |
    |   |-- images/
    |   |   |-- products/
    |   |   |-- logo.svg
    |   |   |-- hero-products.webp
    |   |
    |   |-- js/
    |       |-- ajax_search.js
    |       |-- benchmark.js
    |       |-- benchmark_metrics.js
    |       |-- dashboard.js
    |       |-- inventory.js
    |       |-- long_polling.js
    |
    |-- categories/
    |   |-- index.php
    |
    |-- config/
    |   |-- database.php
    |
    |-- database/
    |   |-- schema.sql
    |   |-- seed.sql
    |
    |-- docs/
    |   |-- measurements/
    |       |-- conditions.md
    |       |-- long_polling.csv
    |       |-- search.csv
    |   |-- screenshots/
    |   |-- testing/
    |          |-- screenshots/
    |   |-- screenshots/
    |
    |-- includes/
    |   |-- site_navigation.php
    |
    |-- .gitignore
    |-- index.php
    |-- login.php
    |-- logout.php
    |-- products.php
    |-- benchmark.php
    |-- README.md

## 5. System Requirements

- XAMPP with PHP 8.x and MySQL/MariaDB
- Apache Web Server
- PHP extension: pdo_mysql
- PHP extension: mbstring
- Git
- Google Chrome 124 or later recommended
- Internet connection to load Bootstrap from CDN

No additional PHP framework, Node.js server, or WebSocket
server is required.

## 6. Installation and Setup

### Step 1: Start XAMPP

Open the XAMPP Control Panel and start the following services:

- Apache
- MySQL

Ensure that both services are running before proceeding.

### Step 2: Clone the Repository

Open a terminal inside the XAMPP htdocs directory.

    git clone https://github.com/phuongthaoluu/Wholesale-AJAX.git

Navigate to the project directory:

    cd Wholesale-AJAX

Ensure that the repository is accessible to your GitHub account.

### Step 3: Initialize the Database

Open phpMyAdmin in your browser:

    http://localhost/phpmyadmin

Import the following SQL files in order:

1. database/schema.sql
2. database/seed.sql

The database name is:

    wholesale_ajax

The database contains three main tables:

- categories: Stores product categories.
- products: Stores product information and stock quantities.
- change_log: Records product changes for Long Polling.

The seed file provides sample product data for functional
testing and performance experiments.

Import the seed file only once into a newly initialized
database to avoid duplicate sample data.

If the database already exists, back up important data
before performing any database reset.

### Step 4: Configure the Database Connection

Open the following file:

    config/database.php

Verify the database connection settings:

    Host: 127.0.0.1
    Database: wholesale_ajax
    Username: root
    Password: empty

These settings are intended for the local XAMPP development
environment.

Update the settings if your environment uses different
database credentials.

### Step 5: Run the Application

If the project is cloned directly into the XAMPP htdocs
directory, use the following URLs.

#### Product Management

    http://localhost/Wholesale-AJAX/products.php

#### Inventory Management

    http://localhost/Wholesale-AJAX/categories/index.php

#### Performance Benchmark

    http://localhost/Wholesale-AJAX/benchmark.php

If the project is located in a nested directory inside htdocs,
adjust the URLs accordingly.

For example, in our development environment, the application
is accessed using the following URLs:

#### Product Management

    http://localhost/demo/GK/Wholesale-AJAX/products.php

#### Inventory Management

    http://localhost/demo/GK/Wholesale-AJAX/categories/index.php

#### Performance Benchmark

    http://localhost/demo/GK/Wholesale-AJAX/benchmark.php

Users can navigate between the three pages using the
navigation bar.


### Demo Account

Authentication is required to access the application.

| Username | Password |
| --- | --- |
| Admin | demo123 |

Login page:

    http://localhost/Wholesale-AJAX/login.php

For a nested project directory, adjust the URL accordingly.

The application uses PHP sessions to protect pages and API endpoints.
Unauthenticated API requests return HTTP 401.

The demo credentials are intended for local educational use only.

## 7. Testing the Communication Methods

### 7.1. Full-Page Reload

1. Open the Performance Benchmark page.
2. Select Full-Page Reload.
3. Enter a product keyword, such as Pepsi.
4. Click Run Test.
5. Verify that the entire page is reloaded and the product
   results are updated.

Expected result:

The browser requests a new HTML document from the server
and renders the returned page.

### 7.2. AJAX Fetch API

1. Open the Performance Benchmark page.
2. Select AJAX (Fetch API).
3. Enter a product keyword, such as Pepsi.
4. Click Run Test.
5. Verify that the product results are updated without
   reloading the entire page.

Expected result:

The browser sends an asynchronous request to
api/search_products.php.

The server returns JSON data, and JavaScript updates the
product table dynamically.

### 7.3. Long Polling

1. Open the Performance Benchmark page.
2. Select Long Polling.
3. Enter a product keyword or leave the keyword empty.
4. Click Run Test.
5. Open Inventory Management in another browser tab.
6. Edit the stock quantity of an existing product.
7. Save the updated product.
8. Return to the Benchmark page.
9. Verify that the stock quantity is updated automatically
   without reloading the page.
10. Click Stop Polling to stop receiving updates.

Expected result:

The browser sends a Long Polling request to the server.

When a product change is detected, the server returns the
latest change information, and the client updates the
product results.

### 7.4. Long Polling Timeout

1. Start Long Polling.
2. Do not modify any product data.
3. Open Chrome DevTools and select the Network tab.
4. Observe the Long Polling request.
5. Verify that the request completes after approximately
   25 seconds when no changes occur.
6. Verify that another Long Polling request is automatically
   sent.

### 7.5. Start and Stop Long Polling

1. Start Long Polling.
2. Click Stop Polling while a request is pending.
3. Verify that the pending request is canceled.
4. Start Long Polling again.
5. Verify that only one active Long Polling loop is running.

## 8. Technical Implementation

### 8.1. Full-Page Reload

The browser submits an HTTP GET request containing the
search keyword.

PHP executes a database query and generates the HTML page
containing the search results.

The browser loads and renders the entire returned document.

### 8.2. AJAX Fetch API

JavaScript sends an asynchronous HTTP request using the
Fetch API.

The PHP API retrieves product data from the database and
returns a JSON response.

JavaScript updates the product table without reloading
the entire document.

### 8.3. Long Polling

Long Polling uses the change_log table to detect product
updates.

Each product insertion or update performed through the
product-saving API creates a change event.

Database transactions are used to ensure that product
updates and their corresponding change log entries are
committed together.

The Long Polling configuration is:

| Configuration | Value |
| --- | --- |
| Server waiting timeout | 25 seconds |
| Database checking interval | 1 second |
| Client request timeout | 35 seconds |
| Retry delay after connection error | 3 seconds |

The server holds a request until a product change is
detected or the waiting timeout is reached.

After receiving a response, the browser sends another
request to continue monitoring changes.

The Benchmark page supports starting and stopping this
process using AbortController.

## 9. Experimental Benchmark

### 9.1. Measurement Tools

Google Chrome DevTools is used to collect experimental
measurements.

Open DevTools by pressing:

    F12

The following tabs are used:

- Network: Inspect requests, responses, payload sizes,
  and timing information.
- Elements: Observe DOM changes.
- Console: Inspect application activity and error messages.

### 9.2. Evaluation Metrics

| Metric | Description |
| --- | --- |
| Network Payload Size | Amount of response data transferred between the server and browser |
| TTFB | Time to First Byte |
| DOM Update Behavior | How the browser updates the displayed content |
| Update Latency | Time between a product change and its appearance on the client |

Update Latency is an additional metric used to evaluate
Long Polling behavior.

### 9.3. Experimental Scenarios

#### Experiment 1: Product Search

Compare Full-Page Reload and AJAX using the same search
keywords, dataset, browser, and server environment.

#### Experiment 2: Inventory Data Synchronization

Compare how Full-Page Reload, AJAX, and Long Polling
retrieve and display updated product data.

For Long Polling, the intentional waiting time must be
distinguished from server processing time and update latency.

When testing Long Polling on the Benchmark page, additional
search requests triggered by change notifications should
also be included in the network analysis.

### 9.4. Measurement Records

Experimental conditions and measurement records are stored
in the following directory:

    docs/measurements/

Measurement files:

- conditions.md: Experimental environment and conditions.
- search.csv: Full-Page Reload and AJAX measurements.
- long_polling.csv: Long Polling measurements.

Experimental conclusions should be based on actual
measurements collected from the running application.

### 9.5. Automatic and Manual Measurement

The Benchmark page provides two measurement modes.

Auto Measurement:
- Uses Navigation Timing for Full-Page Reload.
- Uses Resource Timing for AJAX and Long Polling.
- Automatically records successful experimental operations.
- Stores results in localStorage.
- Calculates average measurements.
- Supports CSV export.

Manual Measurement:
- Allows users to enter actual Chrome DevTools measurements.
- Supports independent verification of automatic measurements.

Automatic and manual results are grouped separately.

Transfer sizes reported by the Performance API may differ from
Chrome DevTools measurements. Cross-origin resource timing
restrictions may prevent the calculation of total transferred size.

Long Polling waiting time must not be interpreted as server
processing time or inventory update latency.

DOM JavaScript timing measures synchronous table rendering,
not complete browser rendering or painting.

### 9.6. Demonstration Data

Product ratings and sold quantities are illustrative values
generated from product IDs for visual demonstration.

They are not actual customer ratings or sales records and are
not used in inventory calculations.

## 10. Development Workflow

The project uses the following Git branches:

- main
- docs/integration-testing
- feature/product-search
- feature/inventory-polling
- feature/ui-polish


The main branch contains the integrated application.

Development is performed incrementally through feature
branches, commits, and pull requests.

Each group member is responsible for implementing,
testing, and documenting their assigned components.

## 11. Contributors

| Member | Responsibilities |
| --- | --- |
| Luu Phuong Thao | Product Search, Full-Page Reload, AJAX Fetch API, Performance Benchmark, and integration testing |
| Huynh Ngoc Thanh | Database Design, Category Management, Inventory Management, Long Polling API, and Long Polling Client |

Both members participate in application integration,
experimental measurements, technical documentation,
and project presentation.

## 12. Academic Purpose

This project was developed for the Web Programming &
Applications course (503073).

The application is intended for educational purposes,
demonstrating asynchronous web communication, database
interaction, dynamic DOM updates, and experimental
performance evaluation.

It is designed for a local development environment
and is not intended to serve as a production-ready
wholesale management system.
