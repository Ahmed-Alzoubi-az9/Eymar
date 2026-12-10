# Eymar Marketplace

Eymar is a bilingual (English and Arabic) construction marketplace built with Laravel 13. It connects customers with companies, contractors, and skilled professionals, allowing customers to publish project requests, receive quotations, and buy or rent construction materials, equipment, and machinery.

This project is a Laravel-based rebuild of my university graduation project.

## Features

- **User Accounts & Authentication:** Customer and company registration, role-based access, authentication, and password reset.
- **User Profiles:** Customer and company profiles with image uploads and validated contact information.
- **Contractor & Craftsman Profiles:** Customers can activate or deactivate their professional profiles without losing their buyer accounts.
- **Projects & Quotations:** Customers can publish project requests, receive offers from service providers, and accept quotations.
- **Product Marketplace:** Companies can list construction materials, equipment, and machinery for sale or rent.
- **Product Management:** Searchable listings with category, price, stock, location, experience, and availability filters. New products require staff approval before publication.
- **Purchases & Rentals:** Shopping carts, seller-grouped checkout orders, stock management, rental availability checks, and order tracking.
- **Community:** Posts, comments, likes, and notifications.
- **Admin Management:** Staff-created administrator accounts and user moderation.
- **Multilingual Support:** English and Arabic interfaces with right-to-left (RTL) layout support.

## Screenshots

### 1. Homepage

The landing page, showcasing the project identity and bilingual experience.

![Eymar homepage in English](screenshots/Home-Page.png)

![Eymar homepage in Arabic with RTL layout](screenshots/Home-Page-AR.png)

### 2. Marketplace

Product listings with search, categories, and filters.

![Marketplace product listings](screenshots/Products.png)

### 3. Companies & Service Providers

Companies, contractors, and skilled professionals available on the platform.

![Companies and service providers](<screenshots/Service Providers.png>)

### 4. Product Details

A single product page with image, price, seller information, and purchase options.

![Product details page](screenshots/Product_Info.png)

### 5. Admin Dashboard

The staff administration area.

![Admin dashboard](screenshots/Admin-Dashboard.png)

## Technologies

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** MySQL / MariaDB
- **Frontend:** Blade, HTML, CSS, JavaScript
- **CSS Framework:** Tailwind CSS 4 (utility classes used in parts of the interface)
- **Build Tools:** Vite 7, Node.js, npm
- **Dependency Management:** Composer

## Requirements

- PHP 8.3 or later with the required Laravel extensions.
- Composer.
- Node.js 20.19+ or 22.12+.
- MySQL or MariaDB.
- PHP PDO MySQL extension.

## Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/Ahmed-Alzoubi-az9/Eymar.git
cd Eymar
```

### 2. Install Dependencies

```bash
composer install
```

Create the local environment file.

**PowerShell:**

```powershell
Copy-Item .env.example .env
```

**macOS / Linux:**

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Install frontend dependencies:

```bash
npm install
```

### 3. Configure the Database

Create a MySQL database named:

```text
eymar_marketplace
```

Configure your database connection in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eymar_marketplace
DB_USERNAME=root
DB_PASSWORD=
```

The above credentials are intended for a local XAMPP development environment only. Adjust them according to your MySQL configuration.

### 4. Run Migrations & Seeders

```bash
php artisan migrate --seed
```

### 5. Optional: Add Demo Data

The project includes optional seeders that generate synthetic sample companies, customers, contractors, craftsmen, and products for local testing.

Run the following command to populate the demo records:

```bash
php artisan db:seed --class=DemoDataSeeder
```

**Note:** Demo image assets are not included in this repository. The demo records can be generated separately, but the corresponding images need to be added locally to reproduce the complete visual demo.

### 6. Configure Public Storage

```bash
php artisan storage:link
```

### 7. Build Frontend Assets

```bash
npm run build
```

### 8. Start the Application

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

### 9. Create a Staff Administrator

```bash
php artisan staff:create "Administrator" admin@example.com
```

The command prompts for the administrator password privately. The password must contain at least 12 characters.

For frontend development with hot reload, run the following command in a separate terminal:

```bash
npm run dev
```

## Testing & Validation

Run the automated test suite:

```bash
php artisan test
```

Build production frontend assets:

```bash
npm run build
```

## Current Limitations

- Checkout currently supports Cash on Delivery (COD) in Jordanian Dinars (JOD). No online payment gateway is currently integrated.
- The application does not store payment-card information.
- Password reset emails require a properly configured Laravel mail transport.
