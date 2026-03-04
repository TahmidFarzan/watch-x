
🎬 Media Server

This repository contains the backend for the Media Server System, built with Laravel and following a modular, service-based architecture. The system integrates Vue 3 frontend via Inertia.js and supports scalable media handling.

This is the backend for the Ecommerce System built with **Laravel**, using:

- Laravel 12+

- Vite

- Vue 3 (frontend via Inertia.js)

- Modular service-based architecture

  

## 🧰 Requirements

- PHP >= 8.2

- Composer

- MySQL

- Node.js (for Vite + frontend +Inertia)

- Laravel 12

  

## 📦 Laravel Package

-  ***Laravel-activitylog*** by **Spatie**

-  ***Laravel-sluggable*** by **Spatie**

-  ***Inertia-laravel*** by **Inertiajs**

-  ***Ziggy*** by **Tightenco**

  

## 📦 Fontend Package

-  **Fontawesome-svg-core**

-  **Free-brands-svg-icons**

-  **Free-regular-svg-icons**

-  **Free-solid-svg-icons**

-  **Vue-fontawesome**

-  **Inertiajs/Inertia**

-  **Inertiajs/Inertia-vue3**

-  **Inertiajs/Progress**

-  **Vitejs/plugin-vue**

-  **BootstrapVue**

-  **Vue**

-  **Ziggy-js**

-  **Jquery**

-  **Vue Select**

-  **Date Fns**

  

## 🧩 Models

- 🧑 User

- 🗂 Media (Spatie)

- 📝 Activity Log (Spatie)

  

## 🚀 Installation

#### Clone Or download

git clone <repo-url> hostel-management

cd hostel-management

  

#### Install dependencies

composer install

  

#### Copy environment and configure

cp .env.example .env

php artisan key:generate

  

#### Set DB credentials in .env

- DB_DATABASE=...

- DB_USERNAME=...

- DB_PASSWORD=...

#### Migrate and seed

php artisan migrate --seed

  

#### Install font end (if needed later).

npm install

npm run dev

npm run build

  

##  Testcase

### 📌 Run only single test

      php artisan test --filter={TestCaseName}

### 📌 Run all tests inside a folder

    php artisan test tests/Unit/{FolderName}

### 📌 Run all unit tests

    php artisan test --testsuite=Unit

##  GoogleAds
Test ClientId: ca-pub-3940256099942544
Test AdSlot: 3940256099942544
