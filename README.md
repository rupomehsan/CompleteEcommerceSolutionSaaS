# Ecommerce Project

This is an LMS project developed using **Laravel**, **Vue.js**, **Pinia**, and **blade**. Customers can browse and purchase products, while administrators manage products, categories, orders, accounts, and more.

## Getting Started

### Tech Stack

- PHP ^8.2
- MySQL
- Laravel 10
- Composer
- Node.js
- Vue.js
- Pinia

### Installation

1. Clone the project  
  ```bash
  git clone -b main https://github.com/Md-shefat-masum/laravel_vue_pro_ecommerce.git
  ```
2. Install PHP dependencies  
  ```bash
  composer install
  ```
3. Install JS dependencies  
  ```bash
  npm install
  ```
4. Run backend on default port  
  ```bash
  php artisan serve
  ```
5. Run backend on custom port  
  ```bash
  php artisan serve --port=8002
  ```
6. Start frontend development  
  ```bash
  npm run dev
  ```
7. Build frontend for production  
  ```bash
  npm run prod
  ```
8. Start frontend in watch mode  
  ```bash
  npm run watch
  ```

## Usage

- Store: [http://127.0.0.1:8000/](http://127.0.0.1:8000/)
- Admin Dashboard: [http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin)

## Admin panel UI

| What | Where |
| --- | --- |
| Design system (tokens, layout, components) | `resources/css/admin/` (entry: `app.css`) |
| Theme engine (light / dark / system, accent, sidebar style) | `resources/js/backend/utils/theme.js` |
| Shell: sidebar, topbar, footer, customizer | `resources/js/backend/Views/Layouts/` |
| Reusable UI (`<page-header>`, `<stat-card>`, `<empty-state>`, `<ui-dropdown>`, `<user-avatar>`) | `resources/js/backend/GlobalComponents/UI/` |
| Generated CRUD pages (list / form / details templates) | `Modules/Helpers/CommandFiles/FrontendModule/pages/` |

- **Theming:** colors are CSS custom properties on `<html>` (`data-theme`, `data-accent`, `data-sidebar`), so switching theme is a single attribute change with no transitions. Change the default palette in `resources/css/admin/tokens.css`; change default mode/accent in `theme.js` and the inline script in `resources/views/backend/app.blade.php`.
- **Sidebar:** the module generator inserts new modules before `<!-- Management end -->` in `Sidebar/Index.vue`. Keep that marker and the multi-line `menus` format.
- **Dashboard:** cards, chart series and shortcuts are defined in `Views/Management/Dashboard/dashboard_config.js`. To add a module's totals, list its model in `Modules/Management/Dashboard/Actions/GetAllDashboardData.php` (`$models`, and `$trend` for the growth chart), then add a card with the same key.

## Features

### Customer-Facing Store

- Browse products by category or search
- View product details (images, description, price, availability)
- Add products to cart and checkout
- View order history and track orders

### Administrator Dashboard

- Add, edit, delete products and categories
- Manage orders
- Manage customers

## Contributors

> <br>
> <img src="https://github.com/MahfujuRahman.png" alt="alt text" width="50" height="50" > <br> 
> <a href="https://github.com/MahfujuRahman">S. M. Mahfujur Rahman</a> <br>
> Software Engineer ( Tech Park IT )
> <br>
<br>




