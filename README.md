# Help Queue

A queue to ask for help during lab sessions (Laravel).

## Installation

```
git clone https://github.com/g461952-coder/help-queue-.git help-queue
cd help-queue
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
composer run dev
```

Answer "yes" if `migrate` offers to create the SQLite database file.