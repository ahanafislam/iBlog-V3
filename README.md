# iBlog V3

A simple blog management system built with **Laravel** and **Blade**.  
This project demonstrates how to manage blog categories and posts with full CRUD functionality, validation, and pagination for both categories and posts.  

---

## ✨ Features

### 🔐 Authentication & Authorization
- Multiple guards for different user roles:
  - **Administrator** – full access, including user management and dashboard.
  - **Content Creator** – manage posts.
  - **Regular User/Reader** – view published posts and categories.
- Middleware implemented to restrict access based on roles and guards.

### 📝 Post Management
- Create, edit, delete, and publish posts.
- Validation applied to ensure all fields are properly filled.
- Posts linked to categories for structured content organization.

### 📂 Category Management
- Create, edit, and delete blog categories.
- Validation applied (e.g., required `name`, unique `slug`).
- Categories linked with posts (one-to-many relationship).

### 📊 Admin Dashboard
- Statistics overview:
  - Total posts
  - Total categories
  - Total users
  - Total comments


## 🚀 Installation & Setup

Follow these steps to set up the project locally:

### 1️⃣ Clone the repository

### 2️⃣ Install PHP dependencies

```bash
composer install
```

### 3️⃣ Install frontend dependencies

```bash
pnpm install && pnpm build
```

### 4️⃣ Configure environment

Copy `.env.example` to `.env` and update your database credentials:

```bash
cp .env.example .env
```

### 5️⃣ Run database migrations with seed data

```bash
php artisan migrate:fresh --seed
```

### 6️⃣ Link storage

```bash
php artisan storage:link
```

### 7️⃣ Start the development server

```bash
php artisan serve
```

---

## 📖 Usage

* Access the admin panel to **manage categories** and **posts**.
* Create new categories and assign posts to them.
* Visit the frontend page to see categories and posts displayed together.

## 👨‍💻 Author

**Md Ahanaf Islam**
[Md Ahanaf Islam](https://github.com/ahanafislam)
