## Requisitos
- PHP 8.2+, Composer
- Node 18+, NPM
- MySQL/MariaDB

## Instalación rápida
```bash
git clone https://github.com/AdrianFMz/BibliotecaDigital.git
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
php artisan serve
