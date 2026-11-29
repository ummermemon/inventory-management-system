# Inventory Management System

A simple web-based Inventory Management System built with Laravel to manage products, categories, and stock levels.

## Features

- Dashboard with inventory overview
- Product management (Create, Read, Update, Delete)
- Category management (Create, Read, Update, Delete)
- Product search
- Stock quantity tracking
- Low-stock alerts
- Product status indicators
- Responsive interface

## Screenshots

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Products
![Products](screenshots/products.png)

## Tech Stack

- PHP
- Laravel
- MySQL
- Blade
- Bootstrap
- HTML & CSS

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/ummermemon/inventory-management-system.git
   ```

2. Navigate to the project directory:

   ```bash
   cd inventory-management-system
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your database credentials in the `.env` file.

7. Run migrations:

   ```bash
   php artisan migrate
   ```

8. Start the development server:

   ```bash
   php artisan serve
   ```

## Author

**Ummer Memon**

GitHub: [ummermemon](https://github.com/ummermemon)
