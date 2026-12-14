## Light Music

This is an application for streaming music. Feel free to use it as you wish.

# Installation

Before running the application, make sure the following requirements are installed and running on your machine:

## Requirements

- PHP
- Composer
- Node.js
- NPM
- SQL Server (e.g., SQL Server Express)

## Installation Steps

### 1. Clone the repository

```bash
git clone https://github.com/nikolaradenkovic-byte/lightmusic.git
cd lightmusic
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure environment variables

Copy `.env.example` to `.env`, update the database configuration parameters, and generate the application key:

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Run database migrations

```bash
php artisan migrate
```

### 5. Run the application

```bash
composer run dev
```
