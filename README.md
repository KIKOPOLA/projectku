
# 🏰 Alderia

### A Browser-Based Fantasy RPG Experience

Alderia is an experimental browser-based RPG project built with Laravel. It combines exploration, hero collection, team management, and resource management into an interactive web gaming experience.

Originally started as a small side project out of curiosity, Alderia is an ongoing experiment in building game mechanics and interactive experiences using web technologies.

---

## ✨ Features

- **Adventure & Exploration** — Explore the wilderness and discover new adventures.
- **Hero Collection** — Collect heroes with different rarities.
- **Hero Summoning** — Discover and obtain new heroes through the summoning system.
- **Team Management** — Build and manage your active hero team.
- **Inventory & Resources** — Manage your in-game resources and items.
- **In-Game Shop** — Buy and sell available items.
- **Player Dashboard** — View your game progress, heroes, and active team.
- **User Authentication** — Register, log in, and manage your player profile.
- **Interactive UI** — Enjoy a dark-themed interface with responsive navigation and custom sound effects.

---

## 🛠️ Tech Stack

| Technology | Purpose |
|---|---|
| PHP 8.2+ | Backend development |
| Laravel 12 | Web application framework |
| MySQL / SQLite | Database support |
| Blade | Server-side templating |
| Tailwind CSS | UI styling |
| Alpine.js | Interactive frontend components |
| Vite | Frontend asset bundling |
| JavaScript | Client-side interactions |

---

## 🚀 Getting Started

### Prerequisites

Make sure you have installed:

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL or SQLite

### Installation

**1. Clone the repository**

```bash
git clone https://github.com/KIKOPOLA/alderia.git
cd alderia
```

**2. Install PHP dependencies**

```bash
composer install
```

**3. Configure environment**

```bash
cp .env.example .env
```

**4. Generate application key**

```bash
php artisan key:generate
```

**5. Configure your database**

Update your `.env` file with your database credentials.

**6. Run database migrations**

```bash
php artisan migrate
```

**7. Install frontend dependencies**

```bash
npm install
```

**8. Build frontend assets**

```bash
npm run build
```

**9. Start the development server**

```bash
composer run dev
```

Open your browser and visit:

http://localhost:8000

---

## 📁 Project Structure

```text
alderia/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── composer.json
├── package.json
└── README.md
```

---

## 🎮 Project Status

Alderia is currently an experimental project and is still under development.

Features, mechanics, and overall gameplay may change as development progresses.

---

## 📄 License

This project is currently maintained as a personal side project.

---

<p align="center">
  Made with ❤️ and curiosity using Laravel.
</p>
