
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

  

>  - DB_DATABASE=...

>  - DB_USERNAME=...

>  - DB_PASSWORD=...

  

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

## Cpanel Setup
###  Composer install (If Cpanel allow)
  Go to your home directory:

      cd ~
Download the installer:

    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"

Install Composer:

    php composer-setup.php
    
This creates `composer.phar`.

Move it to your personal `bin` directory:

    mkdir -p ~/bin
    mv composer.phar ~/bin/composer
    chmod +x ~/bin/composer

If `~/bin` isn't already in your `PATH`, add it:

    echo  'export PATH=$HOME/bin:$PATH' >> ~/.bashrc  
    source ~/.bashrc
Verify:

    composer --version

If `composer` still isn't found, you can always run it directly:

    php ~/bin/composer install
   or

       php ~/composer.phar install

###  NodeJs install (If Cpanel allow)
### Do this first

1.  Log in to **cPanel**.
2.  Open **Setup Node.js App**.
3.  Click **Create Application**.
4.  Choose:
    -   **Node.js version:** 20 (or the latest available)
    -   **Application mode:** Development (or Production)
    -   **Application root:** For example:
        
        ```
        nodeapp
        ```
        
    -   **Application URL:**  (you can create an empty one for now).
    -   **Application startup file:** `app.js` (you can create an empty one for now).
5.  Click **Create**.

### After it's created

The page will usually show an activation command similar to:

    source /home/USERNAME/nodevenv/nodeapp/20/bin/activate

Run that command in SSH.

Then verify:

    node -v
    npm -v
If you don't want to type it every time
Add it to your shell startup file.

    echo 'source /home/watchmov/nodevenv/nodeapp/24/bin/activate' >> ~/.bashrc
    source ~/.bashrc
Or if your account uses `.bash_profile`:

    echo  'source /home/watchmov/nodevenv/nodeapp/24/bin/activate' >> ~/.bash_profile  
    source ~/.bash_profile

After that, every new SSH session should automatically activate the environment, and you can run:

Config
Run these commands:

    pwd  
    which npm  
    npm config get prefix  
    echo  $NPM_CONFIG_PREFIX  
    echo  $PREFIX
Also run:

    npm config list
if not work then
    /opt/alt/alt-nodejs24/root/usr/bin/npm install


## Cpanel Deploy

    node -v
    npm -v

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

  

> APP_NAME="watch_movie_main"

> APP_ENV=production

> APP_DEBUG=false

> APP_URL=https://watch-movies.site/

>

> DB_CONNECTION=mysql

> DB_HOST=localhost

> DB_DATABASE=your_db_name

> DB_USERNAME=your_db_user

> DB_PASSWORD=your_db_password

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

