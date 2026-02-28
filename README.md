# 🚭 QuitBuddy — Smoking Cessation Support Web App

A full-featured Laravel 10 web application to help users quit smoking. Track your progress, manage cravings, and get AI-powered support — all in one place.

---

## 📸 Features

- **Dashboard** — daily cigarette count, weekly totals, money saved, progress chart (Chart.js)
- **Smoking Log** — log your daily cigarettes; auto-generates a 14-day quit plan on first entry
- **AI Coach** — ChatGPT-powered chat assistant with craving support and motivational messages
- **Craving Modal** — instant tips when you need help right now
- **Settings** — configure cigarette price for accurate money-saved calculations
- **Demo Account** — pre-seeded 14-day journey with decreasing logs

---

## 🛠 Tech Stack

| Layer       | Technology                                    |
|-------------|-----------------------------------------------|
| Backend     | Laravel 10 (PHP 8.1+)                         |
| Database    | MySQL                                          |
| Frontend    | Blade templates + Bootstrap 5 (CDN)           |
| Charts      | Chart.js (CDN)                                 |
| Auth        | Laravel Breeze-style (custom session auth)     |
| AI          | OpenAI API (GPT-3.5 Turbo) via HTTP Client    |

---

## 🚀 Setup Instructions

### 1. Clone / Extract the project

```bash
cd /your/projects/folder
# If you downloaded a zip:
unzip quitbuddy.zip
cd quitbuddy
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and update your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quitbuddy
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Create the database

Using MySQL CLI or phpMyAdmin, create a database named `quitbuddy`:

```sql
CREATE DATABASE quitbuddy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run migrations and seed demo data

```bash
php artisan migrate --seed
```

This will:
- Create all tables (`users`, `smoking_logs`, `plans`, `settings`)
- Create a demo account with 14 days of realistic smoking data

### 6. Start the development server

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 🔑 Demo Login Credentials

| Field    | Value                  |
|----------|------------------------|
| Email    | `demo@quitbuddy.com`   |
| Password | `password`             |

---

## 🤖 OpenAI API Key Setup

The AI Coach feature requires an OpenAI API key.

1. Sign up at [platform.openai.com](https://platform.openai.com)
2. Generate an API key in your dashboard
3. Add it to your `.env` file:

```env
OPENAI_API_KEY=sk-your-actual-key-here
OPENAI_MODEL=gpt-3.5-turbo
```

> **Note:** If no API key is set, the chat will return a helpful fallback message instead of crashing.

---

## 🧪 Testing the App

After running setup, test these key flows:

### ✅ 1. Login with demo account
- Go to `http://localhost:8000/login`
- Enter `demo@quitbuddy.com` / `password`
- You should see the dashboard with 14 days of seeded data

### ✅ 2. View the dashboard
- Check the 4 stat cards (today's count, weekly total, money saved, progress %)
- View the 7-day Chart.js line chart (Actual vs Plan)

### ✅ 3. Submit a cigarette log
- Enter a number in the "Log Today's Count" form
- Click **Save Log**
- Stats and chart should update immediately

### ✅ 4. Open the craving modal
- Click the red **"I Have a Craving!"** button
- A modal with quick tips appears
- Click "Talk to My AI Coach" to go to chat

### ✅ 5. Test the AI chat
- Go to `/chat`
- Type "I'm having a craving right now" and press Enter
- (Requires `OPENAI_API_KEY` in `.env` for live AI response)
- Or click any Quick Prompt button

### ✅ 6. Update settings
- Go to `/settings`
- Change the pack price and cigarettes per pack
- Save and check that money saved on dashboard updates

---

## 📁 Project Structure

```
quitbuddy/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           # Login, register, password reset
│   │   │   ├── DashboardController.php
│   │   │   ├── SmokingLogController.php
│   │   │   ├── ChatController.php
│   │   │   └── SettingsController.php
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   │   ├── User.php
│   │   ├── SmokingLog.php
│   │   ├── Plan.php
│   │   └── Setting.php
│   ├── Services/
│   │   └── PlanGeneratorService.php
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── ...create_users_table.php
│   │   ├── ...create_smoking_logs_table.php
│   │   ├── ...create_plans_table.php
│   │   └── ...create_settings_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── DemoUserSeeder.php
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php       # Main layout with sidebar
│   │   └── guest.blade.php     # Auth layout
│   ├── auth/
│   │   ├── login.blade.php
│   │   ├── register.blade.php
│   │   └── forgot-password.blade.php
│   ├── dashboard/
│   │   └── index.blade.php     # Stats + Chart.js
│   ├── chat/
│   │   └── index.blade.php     # AI chat UI
│   └── settings/
│       └── index.blade.php     # Settings form
├── routes/
│   ├── web.php
│   ├── auth.php
│   └── console.php
├── config/
│   ├── app.php
│   ├── database.php
│   └── services.php            # OpenAI config entry
├── .env.example
└── README.md
```

---

## 🚢 Deployment Notes

### Railway
1. Create a new project → Deploy from GitHub
2. Add a MySQL service
3. Set environment variables in the Railway dashboard (copy from `.env`)
4. Set `APP_KEY`, `DB_*` variables, and `OPENAI_API_KEY`
5. Add build command: `composer install --no-dev && php artisan migrate --seed`

### Render
1. Create a Web Service → connect your GitHub repo
2. Build Command: `composer install --no-dev --optimize-autoloader`
3. Start Command: `php artisan serve --host=0.0.0.0 --port=$PORT`
4. Add environment variables in the Render dashboard
5. Add a Render MySQL/PostgreSQL database and update `DB_*` vars

### General Production Checklist
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
Set `APP_DEBUG=false` and `APP_ENV=production` in production.

---

## 🔒 Security Notes

- Never commit your `.env` file
- Keep `APP_DEBUG=false` in production
- Use environment variables for all secrets
- The OpenAI key is stored only in `.env`, never hardcoded

---

## 📝 License

MIT — free to use and modify for personal and commercial projects.
