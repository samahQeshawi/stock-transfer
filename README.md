# 📦 Laravel Stock Transfer Module

This is a simple **Stock Transfer System** built with Laravel to manage transfers between warehouses. It includes role-based permissions, delivery integrations, and product management.

## 🧱 Features

- Admin and role-based access
- Create and manage warehouses
- Transfer stock between warehouses
- Assign delivery integrations
- Track transfer statuses (`new`, `preparing`, `ready`, `shipping`, `received`, `completed`, `cancelled`, `returning`)
- Seeders included to populate demo data

---

## 🛠 Installation

### 1. Clone the Repository

git clone https://github.com/your-username/stock-transfer.git
cd stock-transfer

### 2. Install Dependencies
composer install
npm install && npm run dev

### 3. Create .env
cp .env.example .env

### 4. run
php artisan migrate --seed

## Default Admin Credentials

Email: admin@example.com
Password: 123456


