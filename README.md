🎬 Media Server

This repository contains the backend for the Media Server System, built with Laravel and following a modular, service-based architecture. The system integrates Vue 3 frontend via Inertia.js and supports scalable media handling.

This is the backend for the Ecommerce System built with **Laravel**, using:
- Laravel 12+
- Vite
- Vue 3 (frontend via Inertia.js)
- Modular service-based architecture

## 🧰 Requirements

- PHP >= 8.3
- Composer
- MySQL
- Node.js (for Vite + frontend +Inertia)
- Laravel 13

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
- Google Adsence
- Menu
- Menu Item
- Page
- Theme
- Upload
- Upload Category
- Upload Tag
- UploadDownloadLink
- UploadDownloadResolution

## 🚀 Installation

#### Clone Or download

    git clone <repo-url> watch-x

#### Install dependencies

    cd watch-x
    composer install

#### Copy environment and configure

    cp .env.example .env
    php artisan key:generate

#### Set DB credentials in .env

> - DB_DATABASE=...
> - DB_USERNAME=...
> - DB_PASSWORD=...

#### Migrate and seed

    php artisan migrate --seed

#### Install font end (if needed later).

    npm install
    npm run dev
    npm run build

  
## Testcase

### 📌 Run only single test


    php artisan test --filter={TestCaseName}


### 📌 Run all tests inside a folder

    php artisan test tests/Unit/{FolderName}

### 📌 Run all unit tests

    php artisan test --testsuite=Unit

## GoogleAds

Test ClientId: ca-pub-3940256099942544
Test AdSlot: 3940256099942544

## Cpanel Deploy

📁 STEP 1 — Go to home directory

    cd /home/username
    ls
✔️ Check folders

📁 STEP 2 — Create project folder

    mkdir watch_movie_main
    
📂 STEP 3 — Enter project folder

    cd watch_movie_main
You will stay inside this folder for ALL commands.
Path: 

> /home/username/watch_movie_main

📥 STEP 4 — Clone Git repository

    git clone https://github.com/user/repo.git .
This will download your Laravel project into this folder.

🌐 STEP 5 — Connect public_html using SYMLINK
⚠️ Run this while staying inside the project flow (anywhere is fine, but recommended here):

    rm -rf /home/username/public_html
    ln -s /home/username/watch_movie_main/public /home/username/public_html

Now your domain is connected to Laravel public folder.

📦 STEP 6 — Install PHP dependencies

    composer install

⚙️ STEP 7 — Setup environment file

    cp .env.example .env
    nano .env

Edit these values:

>     APP_NAME="watch_movie_main"
>     APP_ENV=production
>     APP_DEBUG=false
>     APP_URL=https://watch-movies.site/
>     
>     DB_CONNECTION=mysql
>     DB_HOST=localhost
>     DB_DATABASE=your_db_name
>     DB_USERNAME=your_db_user
>     DB_PASSWORD=your_db_password
Save and exit.

🔑 STEP 8 — Generate Laravel application key

    php artisan key:generate

🗄️ STEP 9 — Run database migrations

    php artisan migrate --force

🎨 STEP 10 — Install Node dependencies and build assets (Vite)

    npm install
    npm run build
    
Build output will go to:

> public/build

⚡ STEP 11 — Optimize Laravel for production

    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    
🔐 STEP 12 — Fix permissions

    chmod -R 775 storage
    chmod -R 775 bootstrap/cache



