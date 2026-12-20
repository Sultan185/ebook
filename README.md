# E-Book Store

An online bookstore built with Laravel, where readers buy e-books and authors publish and sell their own. Built during my internship.

## Features

- **Online book store**: browse books by category, rate them and buy them online
- **Author publishing**: authors upload and sell their own books on the platform
- **Stripe payments** at checkout
- **AI book summaries**: OpenAI (ChatGPT) integration summarizes each book, so buyers understand it before they purchase
- **Admin dashboard** to manage books, authors, categories, users, ratings, pages and contact messages
- **Versioned REST API** (v1 and v2) secured with Laravel Sanctum, powering the companion mobile app
- **Multi-language content** with spatie/laravel-translatable

## Tech stack

- PHP, Laravel, Laravel Sanctum
- MySQL
- Stripe (stripe-php), OpenAI (openai-php/client)
- Blade, Bootstrap, Tailwind CSS, Sass, Vite

## Getting started

```bash
git clone https://github.com/Sultan185/ebook.git
cd ebook
composer install
npm install
cp .env.example .env
php artisan key:generate
# set DB_*, STRIPE_KEY, STRIPE_SECRET and OPENAI_API_KEY in .env
php artisan migrate
npm run dev
php artisan serve
```

---

Built by [Mohamed Ashraf Sultan](https://sultan185.github.io/pro)
