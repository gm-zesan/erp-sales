# 🛒 Simple ERP system - Laravel 12

This is a powerful ERP Sales Management Module built using Laravel. It supports full sales tracking, product & customer integration, notes management, trash/restore functionality, dynamic entry with Ajax, and more.

---

## Live Demo Link

- 🌐 URL: http://erp-sales.deshicreative.com/


---


Admin login details are not published here. Run `php artisan db:seed` to create the seeded user, or create an account from the register page.


---


## 🚀 Features

- Multiple products per sale
- Auto price fill from selected product
- Live total calculation
- Ajax-based dynamic form submission
- sales, sale_items, customers, and products tables
- Notes System
- Attach multiple notes to any Sale or Product
- Shared notes table
- Trash System
- Restore deleted sales with all details
- Trash view with restore and permanent delete
- Paginated sale lists with filters
- Filter by Customer, Product, Date Range

---

## 🔧 Installation Guide

### 1️⃣ Clone the Repository

```bash
git clone https://github.com/gm-zesan/erp-system.git
cd erp-system
```

### 2️⃣ Install Dependencies

```bash
composer install
npm install
npm run build
```

### 3️⃣ Configure Environment

Copy `.env.example` to `.env`:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Update `.env` with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erp_sales_management
DB_USERNAME=root
DB_PASSWORD=
```

### 4️⃣ Run Migrations & Seeders

Run database migrations:

```bash
php artisan migrate
```

(Optional) Seed sample data:

```bash
php artisan db:seed
```

### 5️⃣ Run the Project

```bash
php artisan serve
```

Visit your app:

```
http://127.0.0.1:8000
```

---

The database seeder creates a default user for local testing. Set your own email and password in `database/seeders/DatabaseSeeder.php` before seeding, or create an account from the register page.

---



## 👨‍💻 Author

- **Developer:** G.M. Zesan
- **GitHub:** [https://github.com/gm-zesan](https://github.com/gm-zesan)
- **Email:** gmzesan7767@gmail.com

---

