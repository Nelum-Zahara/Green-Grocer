# 🌿 GreenGrocer — Fresh & Organic Daily Essentials

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)

**GreenGrocer** is a modern, full-stack e-commerce web platform designed to connect consumers directly with fresh, farm-grown organic produce and everyday kitchen staples. From farm-fresh vegetables and seasonal fruits to daily dairy and pantry essentials, GreenGrocer provides a smooth, dependable online shopping experience with prompt doorstep delivery.

---

## 🛒 Table of Contents

- [About the Platform](#-about-the-platform)
- [Key Features](#-key-features)
- [Product Categories](#-product-categories)
- [Tech Stack](#-tech-stack)
- [Project Architecture](#-project-architecture)
- [Getting Started](#-getting-started)
  - [Prerequisites](#prerequisites)
  - [Installation](#installation)
  - [Environment Configuration](#environment-configuration)
  - [Running Locally](#running-locally)
- [Roadmap & Modules](#-roadmap--modules)
- [Contributing](#-contributing)
- [License](#-license)

---

## 🍃 About the Platform

Consumers today are increasingly mindful of health, nutrition, and sustainability. **GreenGrocer** bridges the gap between certified organic farmers/producers and households by offering:

- **100% Certified Organic & Chemical-Free:** Rigorous sourcing standards for pesticide-free fruits and vegetables.
- **Farm-to-Door Transparency:** Visible origin, harvest timestamps, and freshness ratings.
- **Eco-Friendly Fulfillment:** Minimal, biodegradable packaging options and optimized delivery routes.
- **Convenient Daily Recurring Deliveries:** Flexible scheduled deliveries for daily essentials like fresh milk, sourdough bread, and seasonal greens.

---

## ✨ Key Features

### 👤 Customer Experience
- **Smart Product Discovery:** Intuitive search, filtering by category, organic certification, harvest date, and dietary preferences (e.g., vegan, gluten-free).
- **Flexible Ordering by Weight & Unit:** Buy products by count, bunch, or variable weights (e.g., 250g, 500g, 1kg).
- **Cart & Dynamic Pricing:** Real-time subtotal calculations, seasonal discount coupons, and delivery fee estimates.
- **Address Book & Geolocation:** Multiple saved addresses (Home, Office) with precise delivery instructions.
- **Order Tracking:** Real-time updates from order placement through packing, dispatch, and doorstep drop-off.
- **Customer Dashboard:** Re-order past baskets in one click and track order history & digital receipts.

### 📦 Admin & Operations Management
- **Catalog Management:** Create and organize products, categories, tags, organic verification badges, and seasonal stock.
- **Inventory & Batch Tracking:** Monitor batch numbers, perishability, expiry windows, and low-stock alerts.
- **Order Fulfillment Pipeline:** Live status management (`Pending`, `Confirmed`, `Packing`, `Out for Delivery`, `Delivered`, `Cancelled`).
- **Delivery Slots Management:** Configurable morning, afternoon, and evening delivery time slots with capacity limits.

---

## 🥦 Product Categories

| Category | Description | Examples |
| :--- | :--- | :--- |
| **🍎 Organic Fruits** | Farm-picked seasonal and perennial organic fruits | Apples, Bananas, Berries, Citrus, Mangoes |
| **🥕 Fresh Vegetables** | Chemical-free, local farm-to-table vegetables & leafy greens | Spinach, Tomatoes, Broccoli, Carrots, Potatoes |
| **🥛 Daily Dairy & Eggs** | Fresh organic milk, pasture-raised eggs, and butter | Organic Whole Milk, Free-range Eggs, Artisan Cheese |
| **🌾 Pantry & Staples** | Unprocessed grains, flours, pulses, cold-pressed oils, and spices | Brown Rice, Organic Quinoa, Cold-Pressed Olive Oil |
| **🍞 Bakery & Breakfast** | Freshly baked sourdoughs, whole-grain breads, and raw honey | Sourdough Loaf, Granola, Pure Honey |

---

## 🛠 Tech Stack

- **Backend:** [Laravel 12](https://laravel.com/) (PHP 8.2+)
- **Frontend:** [Blade Templates](https://laravel.com/docs/blade), [Tailwind CSS v4](https://tailwindcss.com/), [Vite](https://vitejs.dev/)
- **Database:** MySQL / PostgreSQL / SQLite
- **Asset Bundling:** Vite + `@tailwindcss/vite`
- **Development Tooling:** Laravel Pint, PHPUnit / Pest, Laravel Pail

---

## 📂 Project Architecture

```plaintext
greengrocer/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Catalog, Cart, Checkout, Order, & Admin controllers
│   │   ├── Middleware/        # Authentication, Role checks
│   │   └── Requests/          # Form validations
│   └── Models/                # User, Product, Category, Order, OrderItem, Address
├── bootstrap/                 # Application bootstrap & configuration
├── config/                    # Framework & custom application configs
├── database/
│   ├── factories/             # Product and customer mock factories
│   ├── migrations/            # Schema migrations (products, orders, etc.)
│   └── seeders/               # Initial seed data (categories, initial products)
├── public/                    # Web root (compiled assets, entry index.php)
├── resources/
│   ├── css/                   # Tailwind CSS styling
│   ├── js/                    # Client-side scripts
│   └── views/                 # Blade views (storefront, cart, checkout, admin)
├── routes/
│   ├── web.php                # Web routes
│   └── console.php            # Artisan console commands
└── tests/                     # Unit and feature tests
```

---

## 🚀 Getting Started

Follow these steps to set up the project locally for development.

### Prerequisites

Ensure you have the following installed on your machine:
- **PHP** >= 8.2 with `bcmath`, `curl`, `mbstring`, `pdo`, `xml`, and `tokenizer` extensions
- **Composer** (PHP Package Manager)
- **Node.js** >= 18.x & **NPM**
- **MySQL** or **PostgreSQL** (or use SQLite for quick local setup)

### Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/your-username/greengrocer.git
   cd greengrocer
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install Node dependencies:**
   ```bash
   npm install
   ```

### Environment Configuration

1. **Copy the example environment file:**
   ```bash
   copy .env.example .env
   ```

2. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

3. **Configure database credentials** in your `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=greengrocer_db
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```
   *(For rapid testing with SQLite, set `DB_CONNECTION=sqlite` and create `database/database.sqlite`)*

4. **Run database migrations and seed default data:**
   ```bash
   php artisan migrate --seed
   ```

5. **Link storage folder** (for uploaded product imagery):
   ```bash
   php artisan storage:link
   ```

### Running Locally

Run both the Laravel development server and Vite asset compiler simultaneously:

```bash
composer run dev
```

Alternatively, run them in separate terminals:

```bash
# Terminal 1: Backend Server
php artisan serve

# Terminal 2: Vite Hot Reload
npm run dev
```

Once started, open your browser and visit: **`http://localhost:8000`**

---

## 🗺 Roadmap & Planned Modules

- [ ] **Phase 1: Foundation**
  - [x] Project scaffolding (Laravel 12 + Tailwind CSS 4)
  - [ ] Customer authentication & address management
  - [ ] Product catalog database schema & initial seeders
- [ ] **Phase 2: Storefront & Shopping Flow**
  - [ ] Category browsing & product detail pages with organic certificates
  - [ ] Session & database-backed shopping cart with quantity/weight adjustments
  - [ ] Checkout flow with delivery slot scheduling
- [ ] **Phase 3: Payments & Notifications**
  - [ ] Payment gateway integration (Stripe / Razorpay / Cash on Delivery)
  - [ ] Order confirmation via Email & SMS notifications
- [ ] **Phase 4: Admin & Delivery Operations**
  - [ ] Admin management portal for orders, inventory, and stock alerts
  - [ ] Dispatch management & driver delivery notes

---

## 🤝 Contributing

Contributions make the open-source community an incredible place to learn, inspire, and create. Any contributions you make are **greatly appreciated**.

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/FreshFeature`)
3. Commit your Changes (`git commit -m 'Add some FreshFeature'`)
4. Push to the Branch (`git push origin feature/FreshFeature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the [MIT License](LICENSE).
