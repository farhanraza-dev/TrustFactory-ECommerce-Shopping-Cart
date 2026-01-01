# Simple E-Commerce Shopping Cart (Laravel + Vue)

This project is a small e-commerce shopping cart built as part of a technical assignment using **Laravel** and **Vue 3 (Inertia)**.

## Features
- Products can be browsed by guest users
- Cart actions are available only to authenticated users
- Add products to cart
- Increase / decrease quantity
- Remove items from cart
- Cart data is stored in the database (no sessions or local storage)
- Cart icon shows total item count

## Stock & Background Jobs
- Product stock is safely managed using database transactions
- When stock goes below a threshold, a **queue job** sends a low-stock email to admin
- A **scheduled job** runs every evening and sends a daily sales report email

(Emails are logged for testing.)

## Tech Stack
- Laravel (latest)
- Vue 3 + Inertia
- Tailwind CSS
- MySQL
- Laravel Queues & Scheduler

## Run the Project
```bash
php artisan migrate --seed
php artisan serve
npm run dev
php artisan queue:work

php artisan report:daily-sales
