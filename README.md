<h1 align="center">🧯 IPCS – Industrial Product Catalog System</h1>

<p align="center">
  <strong>A lightweight product catalog & gallery management system built with Laravel & MySQL.</strong><br>
  <em>Published strictly as a portfolio project. Not licensed for commercial or production use.</em>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Framework-Laravel-red?style=for-the-badge">
  <img src="https://img.shields.io/badge/Language-PHP%20%7C%20MySQL-blue?style=for-the-badge">
  <img src="https://img.shields.io/badge/Frontend-Blade%20%7C%20Bootstrap-blueviolet?style=for-the-badge">
  <img src="https://img.shields.io/badge/Status-Showcase%20Only-yellow?style=for-the-badge">
  <img src="https://img.shields.io/badge/License-Portfolio%20Only-lightgrey?style=for-the-badge">
</p>

---

## 📌 Overview

**IPCS** is a product catalog web application designed for managing industrial items such as oxygen cylinders, CO₂ containers, powder/gas equipment, and related products.  
The system includes product management, brand/category organization, galleries, and dynamic variables.

This repository is published **exclusively as a portfolio sample** to demonstrate backend structure, database design, and Laravel-based development workflow.

It is **not licensed for commercial, personal, or production use**.

---

## ✨ Features

### 🛒 Product Management
- Categories & Brands  
- Product details (name, image, description, weight, stock)  
- Slider & featured product flags  
- Category/brand relations with foreign keys  

### 🗂 Categories
- Sortable categories using a display order field  
- Unique prefixes for clean URL-friendly IDs  

### 🏭 Brands
- Soft-delete support  
- Brand association with products  

### 🖼 Gallery System
- Manage exhibitions & galleries  
- Multiple images per gallery  

### ⚙️ Variables System
- Dynamic values for text, links, or configuration  
- Useful for site-wide editable content  

### 🔧 Admin-focused Structure
- Built with expandability in mind  
- Simple CRUD architecture  
- MySQL-based relational design  

---

## 🛠 Tech Stack

| Category      | Technology          |
|--------------|---------------------|
| Backend      | Laravel (PHP)       |
| Frontend     | Blade, Bootstrap    |
| Database     | MySQL               |
| Encoding     | UTF8MB4 (Persian-safe) |
| Environment  | Docker (dev only)   |
| Language     | PHP 8               |

---

## 🧱 Architecture (Simplified)

```text
EGTI/
 ├── app/
 │   ├── Models/
 │   ├── Http/
 │   ├── Controllers/
 │   └── Services/
 ├── resources/
 │   └── views/
 ├── public/
 ├── routes/
 │   └── web.php
 ├── database/
 │   ├── migrations/
 │   └── seeders/
 ├── docker/
 │   └── nginx.conf
 ├── docker-compose.yml
 ├── Dockerfile
 ├── .env.example
 ├── README.md
 └── LICENSE
```

---

## 🚀 Getting Started (Docker – Development Only)

> This setup is for **local development / review only**,  
> not intended for production deployment.

### Requirements
- Docker + Docker Compose  
- Git  

---

### 1️⃣ Clone the repository

```bash
git clone https://github.com/alirezabehnamnik/ipcs.git
cd egti
```

---

### 2️⃣ Create a new `.env` file

```bash
cp .env.example .env
```

---

### 3️⃣ Start Docker stack

```bash
docker compose up -d --build
```

---

### 4️⃣ Install dependencies

```bash
docker compose exec app composer install
```

---

### 5️⃣ Generate application key

```bash
docker compose exec app php artisan key:generate
```

---

### 6️⃣ Run migrations

```bash
docker compose exec app php artisan migrate --seed
```

If no seeders:

```bash
docker compose exec app php artisan migrate
```

---

### 7️⃣ Access the application

```
http://localhost:8000
```

---

## 📦 Optional Frontend

```bash
docker compose exec app npm install
docker compose exec app npm run dev
```

---

## 🧹 Useful Docker Commands

```bash
docker compose down
docker compose down -v
docker compose logs app
docker compose logs web
docker compose logs db
```

---

## ⚠ License & Usage Restrictions

This project is **NOT open-source**.  
It is provided **strictly for portfolio use**.

You may NOT:
- Use commercially  
- Deploy publicly  
- Redistribute or sell the code  
- Copy large parts  
- Host tournaments  

You MAY:
- Read the code  
- Learn from it  
- Use for interviews  

See `LICENSE` for details.

---

## 👤 Author

**Alireza Behnamnik**  
Full Stack Developer  
Email: info@Alirezabehnamnik.com
Portfolio: https://Alirezabehnamnik.com
