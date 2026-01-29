<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# ShopHub - E-commerce Platform

ShopHub is a modern e-commerce platform built with Laravel. It features a complete online shopping experience with product listings, category browsing, shopping cart, user profiles, and administrative controls.

## Features

- **Product Management**: Browse and search products by category
- **Shopping Cart**: Add/remove items and manage your cart
- **User Profiles**: Register, login, and manage your account information
- **Admin Panel**: Manage products, categories, and orders
- **Responsive Design**: Works seamlessly on desktop and mobile devices
- **Category Dropdown**: Hover-enabled category navigation
- **Inline Profile Editing**: Edit profile information directly on the profile page
- **Modern UI**: Clean, intuitive user interface with Tailwind CSS

## Prerequisites

Before you begin, ensure you have the following installed:
- PHP >= 8.1
- Composer
- Node.js and npm
- MySQL or PostgreSQL
- Apache or Nginx

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel_ecom
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Set up environment variables**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure your database in `.env`**
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run database migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

7. **Build front-end assets**
   ```bash
   npm run build
   # Or for development with hot reloading:
   # npm run dev
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

9. **Access the application**
   - Frontend: [http://localhost:8000](http://localhost:8000)
   - Admin Panel: [http://localhost:8000/admin](http://localhost:8000/admin)

## Usage

### User Features
- Browse products by category
- Add products to cart
- Create an account and manage your profile
- View order history

### Admin Features
- Manage products (CRUD operations)
- Manage categories (CRUD operations)
- View and manage orders
- Access admin dashboard

### Development Commands
- `php artisan serve` - Start development server
- `npm run dev` - Watch and compile assets during development
- `npm run build` - Build production assets
- `php artisan migrate:refresh --seed` - Reset database and re-seed

## Environment Variables

The following environment variables need to be configured in your `.env` file:

- `APP_NAME` - Application name
- `APP_URL` - Base URL of your application
- `DB_*` - Database connection settings
- `MAIL_*` - Email configuration (optional)

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Acknowledgments

- Built with [Laravel](https://laravel.com)
- UI components with [Tailwind CSS](https://tailwindcss.com)
- Icons from [Heroicons](https://heroicons.com)
