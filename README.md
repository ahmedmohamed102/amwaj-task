# Amwaj Task - Frontend Only

This is a **Laravel + Vite + TailwindCSS** project. It focuses entirely on the **Frontend implementation** using Blade templates.

---

## ⚡ Requirements
- PHP >= 8.1
- Composer
- Node.js & npm
- Browser (Chrome/Firefox/Edge)

---

## 🚀 Installation & Running Locally

Follow these steps to run the project locally:

```bash
# 1. Clone the repository
git clone https://github.com/username/repo-name.git
cd repo-name

# 2. Install PHP dependencies
composer install

# 3. Install Node.js dependencies
npm install

# 4. Copy the environment file
cp .env.example .env   # For Linux / Mac
copy .env.example .env # For Windows

# 5. Generate application key
php artisan key:generate

# 6. Serve Laravel backend (only needed for Blade rendering)
php artisan serve

# 7. Run Vite development server for Tailwind CSS & assets
npm run dev
