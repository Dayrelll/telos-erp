# 🚀 TelosERP --- Full Stack Technical Challenge

## 📌 Overview

This project was developed as a Full Stack technical challenge using
**Laravel + Vue + Docker + Queues + Scheduler**.

The goal was to build a small ERP-like system with authentication,
CRUDs, integrations, background processing and scheduled reports.

------------------------------------------------------------------------

## 🧱 Tech Stack

### Backend

-   Laravel 12
-   PHP 8.3
-   MySQL 8
-   Redis (Queue + Cache)
-   InertiaJS

### Frontend

-   Vue 3
-   Vite

### Infrastructure

-   Docker
-   Docker Compose

------------------------------------------------------------------------

## ⚙️ Running the Project

### 1️⃣ Start Containers

``` bash
docker compose up -d --build
```

### 2️⃣ Run Migrations + Seed

``` bash
docker compose exec app php artisan migrate --seed
```

### 3️⃣ Start Frontend Dev Server

``` bash
docker compose exec node npm run dev
```

### 4️⃣ Access Application

App → http://localhost:8000\
Vite → http://localhost:5173

------------------------------------------------------------------------

## 👤 Seed Users

### Admin

Email: admin@admin.com\
Password: password

### User

Email: user@user.com\
Password: password

------------------------------------------------------------------------

## 🔐 Authentication

-   Laravel Breeze + Inertia + Vue
-   Role based access (Admin / Seller)

------------------------------------------------------------------------

## 👥 Users CRUD

Fields: - Name - Email - Password - Status - Type (Admin / Seller)

------------------------------------------------------------------------

## 🏢 Suppliers CRUD

Fields: - Name - CNPJ (Custom Validation Rule) - CEP (ViaCEP
Integration) - Address (Auto filled) - Status (Active / Inactive)

------------------------------------------------------------------------

## 📦 Products CRUD

Fields: - Supplier (FK) - Reference - Name - Color - Price

------------------------------------------------------------------------

## 🧾 Orders Module

-   Order creation
-   Linked to logged user
-   Order listing

------------------------------------------------------------------------

## 📥 CSV Import

Flow: Upload → Job → Queue → Database → Email

Run worker:

``` bash
docker compose exec app php artisan queue:work
```

------------------------------------------------------------------------

## 📧 Email

Email is sent after CSV import processing.

------------------------------------------------------------------------

## 📊 Daily Report

Daily order report via Scheduler.

Manual run:

``` bash
docker compose exec app php artisan report:daily
```

------------------------------------------------------------------------

## ⏰ Scheduler

``` bash
docker compose exec app php artisan schedule:work
```

------------------------------------------------------------------------

## 🧪 Main Test Scenarios

✅ Admin login → Admin area access\
✅ User login → Normal access\
✅ CSV upload → Orders imported + Email sent\
✅ Scheduler → Daily report generated

------------------------------------------------------------------------

## 📁 Project Structure

    app/
     ├ Http/
     ├ Controllers/
     ├ Jobs/
     ├ Mail/
     ├ Models/
     ├ Rules/

    resources/
     ├ js/
     ├ Pages/

    database/
     ├ migrations/
     ├ seeders/

------------------------------------------------------------------------

## ⚠️ Technical Highlights

✔ Queue + Jobs architecture\
✔ External API integration (ViaCEP)\
✔ Custom CNPJ validation rule\
✔ Middleware role access control\
✔ Scheduler automation\
✔ Fully Dockerized environment

------------------------------------------------------------------------

## 🧠 Technical Decisions

### Laravel + Inertia

Fast development + SPA experience without full API layer.

### Queue System

Async CSV processing improves performance and UX.

### Scheduler

Automates recurring reporting tasks.

### Docker

Ensures reproducible dev environment.

------------------------------------------------------------------------

## 🏁 Challenge Status

✅ Authentication\
✅ Users CRUD\
✅ Suppliers CRUD\
✅ Products CRUD\
✅ Orders Module\
✅ CSV Import + Queue + Email\
✅ Scheduler + Reports\
✅ Docker Environment

------------------------------------------------------------------------

## 👨‍💻 Author

**Matheus Dayrell**
