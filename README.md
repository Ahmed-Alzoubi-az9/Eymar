# Eymar Marketplace

A bilingual (English and Arabic) construction marketplace built with Laravel 13. Eymar connects customers with companies, contractors, and skilled professionals, allowing customers to publish project requests, receive and compare provider quotes, and purchase or rent construction materials, equipment, and machinery.

This repository contains the Laravel 13 rebuild of Eymar, a university graduation project.

## Key Features

### 1. User Accounts & Authentication
- Customer and company registration.
- Role-based authentication and login redirects.
- Customers can activate or deactivate their contractor/craftsman profile without losing their buyer account.
- Strong-password validation and email normalization.
- Token-based password reset.
- Administrator accounts are created by staff, not through public registration.

### 2. Profiles & User Management
- Customer and company profiles.
- Profile image uploads.
- Validated contact information.
- Role-specific account management and staff moderation.

### 3. Projects & Service Providers
- Customers can publish construction project requests.
- Companies and professionals can submit quotations.
- Customers can review and accept provider quotes.

### 4. Products & Marketplace
- Company product catalogues for construction materials, equipment, and machinery.
- Searchable product listings and category filters.
- Price, stock, location, experience, and availability information.
- Detailed product information covering usage, safety, manufacturing, and storage.
- Daily rental rates for applicable equipment and machinery.
- Staff review and approval before products become publicly available.

### 5. Orders, Purchases & Rentals
- Shopping carts for purchases and rentals.
- Seller-grouped checkout orders.
- Purchase stock management.
- Rental date and availability validation.
- Order status tracking.

### 6. Community & Notifications
- Community posts and comments.
- Likes and notifications.
- Staff account moderation.

### 7. Localization
- English and Arabic interfaces.
- Right-to-left (RTL) layout support.

## Technology Stack

| Area | Technologies |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Database | MySQL / MariaDB |
| Frontend & Styling | Tailwind CSS 4, Vite 7, Node.js, npm |
| Dependency Management | Composer |

## Requirements

- PHP 8.3 or later with the required Laravel extensions.
- Composer.
- Node.js 20.19+ or 22.12+.
- MySQL or MariaDB.
- PHP `pdo_mysql` extension.

## Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/Ahmed-Alzoubi-az9/Eymar.git
cd Eymar
```

### 2. Install Dependencies

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
```

### 3. Configure the Database

Create an empty MySQL database named:

```text
eymar_marketplace
```

Configure your database credentials in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eymar_marketplace
DB_USERNAME=root
DB_PASSWORD=
```

The above credentials are intended for a local XAMPP development environment only. Use appropriate database credentials for your environment.

### 4. Run Migrations & Seeders

```bash
php artisan migrate --seed
```

### 5. Configure Public Storage

```bash
php artisan storage:link
```

### 6. Build Frontend Assets

```bash
npm run build
```

### 7. Start the Application

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

### 8. Create a Staff Administrator

```bash
php artisan staff:create "Administrator" admin@example.com
```

The command prompts for the administrator password privately. Use a password containing at least 12 characters.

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

- Checkout currently supports Cash on Delivery (COD) in Jordanian Dinars (JOD).
- No online payment gateway is currently integrated.
- The application does not store payment-card information.
- Password reset emails require a properly configured Laravel mail transport.

## Project Notes

Eymar is a Laravel-based rebuild of my university graduation project, developed to improve and expand the original application using a structured web application architecture.
