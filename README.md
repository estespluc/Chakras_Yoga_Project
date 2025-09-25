# Chakra Yoga  App 

Chakra Yoga App is an online app where you can get your yoga personalized routines based on specific chakras (energetic centers). This customized app aims to allow you to get your personalized yoga routines selecting the chakras you want to improve/work on or if you don't know, it would propose a list of chakras after complete a survey with questions about your physical and mental status. 

This app constitutes the Capstone Project fot eh Web Development Technical Degree at Junta de Andalucia and it is conceived to showcase the key tools, languages and skills acquired during this intensive program.

Practising yoga adjusted to your needs and by the silence of your own home is very important to get the maximum of its benefits. Yoga practitioners usually don't know what it is good for them or where they would need to emphasize to improve their physical and mental health. Also, most of the time the practice got disturb by the fact of commuting, attending to specific scheduled times, listening/watching a video instead of focusing on the present and your body. This apps brings the opportunity to get your own personalized practice to be done at your own peace and with your safe and relax environment. 

Anyone, beginners practitioners or advance can use this app. Beginners could use the option which suggests the chakras to work on after completing the personal survey about their physical and mental health. More advance practitioner could select the chakras to work on their yoga routines plan. For both, the customization of their yoga plan in terms of duration of the routines and number of routines per weeks are available. Also, both would have available the list of yoga plans created by theirself for practising again, printing in pdf, deleting them or marking as completed.

This app also includes an administrator user which could manage the users and check the list of postures and plans in the database.



Technologies used in this project:
- **Backend:** Laravel 10 (PHP 8+)
- **Frontend**: HTML5, CSS, Blade templates, JavaScript, Bootstrap 5
- **Database**: MySQL
- **Authentication**: Laravel Breeze
- **PDF Export**: SnappyPDF (wkhtmltopdf)
- **Tooling:** Composer, npm
- **Deployment**: Alwaysdata
- **Version Control**: Git




---

## Table of Contents
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Prerequisites](#prerequisites)
- [Installation](#Installation)
- [Environment Variables](#environment-variables)
- [Project Structure](#project-structure)
- [Security & Git Hygiene](#security--git-hygiene)
- [Author](#author)
- [Links](#Links)
- [License](#license)

---

## Features
- User authentication (Laravel Breeze).
- Chakra survey with automatic routine generation.
- Manual chakra selection for custom routines.
- Admin panel for managing postures and content.
- Multi-language support (Blade `lang` files).
- PDF generation (SnappyPDF + custom Blade views).
- Responsive design with JavaScript + Bootstrap.
- Two DB paths: **SQLite** for zero-setup, **MySQL** for XAMPP users.

---

## Tech Stack
- **Backend:** Laravel 10 (PHP 8+)
- **Frontend**: Blade templates, JavaScript, Bootstrap 5
- **Database**: SQLite (default) or MySQL / MariaDB
- **Authentication**: Laravel Breeze
- **PDF Export**: SnappyPDF (wkhtmltopdf)
- **Tooling:** Composer, npm
- **Deployment**: Alwaysdata
- **Version Control**: Git

---

## Prerequisites
- PHP 8.2.4
- Composer
- Node.js 18+ & npm
- (Optional) XAMPP / MySQL if you choose the MySQL path



Verify locally:
```bash
php -v
composer -V
node -v
npm -v
```
---

## Installation

1) **Clone the repository**
```bash
git clone https://github.com/estespluc/Chakras_Yoga_Project.git
cd Chakras_Yoga_Project.git
```

2) **Install dependencies**
```bash
composer install
npm install
```

3) **Environment setup**
```bash
# copy env and generate app key
cp .env.example .env        # PowerShell: Copy-Item .env.example .env -Force
php artisan key:generate
```

4) **Choose your database (pick ONE)**

**A) SQLite (fastest for first run)**
```bash
# create the SQLite file
mkdir -p database                # PowerShell: New-Item -ItemType Directory -Path .\database -Force | Out-Null
touch database/database.sqlite   # PowerShell: New-Item -ItemType File -Path .\database\database.sqlite -Force | Out-Null

# .env already defaults to DB_CONNECTION=sqlite
php artisan optimize:clear
php artisan migrate:fresh --seed   # drops/recreates tables, seeds demo data
```

**B) MySQL (XAMPP/WAMP/MAMP)**

Edit `.env`:
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306          # XAMPP may use 3307
DB_DATABASE=laravel   # your database name
DB_USERNAME=root
DB_PASSWORD=
```
Then:
```bash
php artisan optimize:clear
php artisan migrate:fresh --seed   # drops/recreates tables, seeds demo data
```

> Tip: use `php artisan db:seed` instead of `migrate:fresh --seed` if you **don’t** want to drop tables.

5) **Run the app (development)**
```bash
npm run dev
php artisan serve    # visit http://127.0.0.1:8000
```

6) **Build assets (production)**
```bash
npm run build
```

## Environment Variables
`.env.example` is safe to commit and includes sane defaults:

```dotenv
APP_NAME="Yoga Chakra App"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

# Default to SQLite for easiest first run
DB_CONNECTION=sqlite
# DB_DATABASE=   # leave blank to use database/database.sqlite

# --- MySQL option (uncomment & edit if using MySQL) ---
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

> Never commit your real `.env`. Users will copy `.env.example` → `.env` and set **their** values.

---

## Project Structure
```
.
├─ app/                 # Controllers, Models, Services (MVC)
├─ database/
│  ├─ migrations/
│  └─ seeders/
├─ public/              # Public webroot (index.php, images, etc.)
├─ resources/
│  ├─ views/            # Blade templates
│  └─ js/, css/         # Frontend assets 
├─ routes/
│  ├─ auth.php
│  ├─ web.php
│  └─ api.php
├─ tests/
├─ .env.example
├─ composer.json
├─ composer.lock
├─ package.json
├─ package-lock.json
├─ vite.config.*
└─ artisan
```



---

## Security & Git Hygiene
- Do **not** commit: `.env`, `vendor/`, `node_modules`, build artifacts, or local SQLite DB files.
- Keep lockfiles for reproducible installs: `composer.lock`, `package-lock.json`.
- Useful `.gitignore` entries:
```
/vendor
/node_modules
/public/build
/public/hot
/public/storage
/.env
/database/*.sqlite
/database/*.db
/.idea
/.vscode
```

---

## Author
Esther Espejo Lucena


---

## Links

https://github.com/estespluc/

[LinkedIn – Esther Espejo Lucena](https://www.linkedin.com/in/estherespejo/)



---

## License
MIT