# Game Leaderboard Application

This project is a Laravel backend with a React + Inertia frontend, showing player rankings, total wagers, and performance scores.

## Prerequisites

- PHP >= 8.2
- Composer
- Node.js >= 18 + npm
- PostgreSQL
- Git

Make sure PHP has the pdo_pgsql extension. php.ini should have
- extension=pdo_pgsql
- extension=pgsql

## Installation

1. Clone the repository

- git clone https://github.com/Jonc1989/Leaderboard.git

- cd Leaderboard

2. Install backend dependencies

- composer install

3. Set up environment variables

- Make .env file in project root and copy .env.example file contents

- Edit .env and configure your database credentials:

---
- DB_CONNECTION=pgsql

- DB_HOST=127.0.0.1

- DB_PORT=5432

- DB_DATABASE=game

- DB_USERNAME=postgres

- DB_PASSWORD=admin

---

4. Generate application key

- php artisan key:generate

5. Run database migrations and seed data

- php artisan migrate --seed

To reset the database and seed fresh data:

- php artisan migrate:fresh --seed

6. Install frontend dependencies

- npm install

7. Run Vite development server and Laravel backend server

- npm run dev
- php artisan serve

Application will be available at http://localhost:8000/

# Notes

React Query is used for asynchronous data loading and caching.

Tailwind CSS provides styling for loaders and tables.

The leaderboard displays player ranks based on performance scores.

Error handling is supported via backend responses, which can be viewed in the frontend if fetch requests fail.
