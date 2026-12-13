# SGI Energía — Institutional Energy Management Platform (TecNM Campus Nochistlán)

> **Status:** In active institutional use at **TecNM Campus Nochistlán (ITSN)**  
> **Role:** Full-Stack Developer

## Overview

**SGI Energía** digitizes institutional energy inventory and centralizes monthly electricity consumption, operating costs, and savings-goal monitoring for campus energy management. It replaces fragmented spreadsheet tracking with a role-protected Laravel web application featuring bulk Excel imports, an energy baseline workflow, interactive KPI dashboards, and consumption forecasting.

## Tech Stack

- **Backend & Database:** PHP, Laravel 12, Eloquent ORM, MySQL, Service Layer (`App\Services\LineaBaseEngine`)
- **Frontend:** Blade, Vite, SCSS, Interactive KPI Charts
- **Analytics:** Holt-Winters Exponential Smoothing Forecasting Module (`LineaBaseEngine`)

## Core Modules & Capabilities

- **Energy Inventory Management:** CRUD catalog and **bulk Excel import** (`InventarioController::importarExcel`) for electrical equipment across campus facilities.
- **Monthly Performance & Savings Goals:** Multi-year consumption tracking (`SeguimientoController`) and goal management (`MetasController`) comparing actual monthly usage and cost against targets.
- **Energy Baseline & Forecasting:** Dedicated administrative staging and confirmation flow for historical baseline data (`LineaBaseController`) coupled with a **Holt-Winters** seasonal smoothing engine (`LineaBaseEngine`) to project future consumption trends.
- **Security & Access Control:** Closed registration (`Auth::routes(['register' => false])`), `PreventBackHistory` middleware, and administrative `CheckRole` middleware protecting user management and baseline data modifications.

## Local Setup

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
# Configure MySQL or SQLite connection in .env
php artisan migrate --seed
npm run dev
php artisan serve
```
