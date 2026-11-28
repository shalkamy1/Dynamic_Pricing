# Dynamic Pricing Intelligence Platform (Laravel Core)

A Laravel 12 admin platform that lets retailers manage products, inventory and competitors, preview rule-based pricing strategies live in the browser, and fetch ML price recommendations from a companion FastAPI service.

This repository is the web application half of the platform. The machine-learning service lives in [Dynamic_Pricing_machine_learning_model](https://github.com/shalkamy1/Dynamic_Pricing_machine_learning_model).

---

## Overview

Retail pricing usually balances three things: cost and margin targets, what competitors charge, and demand. This application gives a pricing team one place to keep that data and act on it:

- **Catalog and stock data:** products, categories, retailers, inventory levels and inventory movements.
- **Market data:** competitors, competitor products and a history of competitor prices.
- **Pricing:** product prices with margins and effective dates, configurable pricing strategies, and pricing recommendations.
- **Decision support:** an in-page strategy preview that recalculates a price as you edit it, and a "recommended price" button that asks the ML service for a prediction.

## Key features

- **Layered architecture.** Each domain entity has a Controller, a Service and a Repository, with Form Requests for validation, API Resources for JSON output and Policies. Most of this scaffolding was generated with [`mrmarchone/laravel-auto-crud`](https://github.com/mrmarchone/laravel-auto-crud) and then extended.
- **Four configurable pricing strategies:** Cost-Plus, Competitive, Dynamic and Promotional. Each strategy stores its parameters as a JSON `rules_config` (see [Pricing strategies](#pricing-strategies)).
- **Live strategy preview (AJAX).** On the product-price edit page, changing the price or the selected strategy calls `POST /pricing/preview`. The recalculated price is written back into the form, the margin is recomputed, and a SweetAlert2 dialog summarises the change.
- **ML price recommendation.** `POST /predict-price/{product}` builds a payload from the product, its current price, inventory, sales statistics and category, then sends it to the FastAPI `/predict` endpoint through `App\Services\MLPricingService`. The page shows the recommended price, the expected margin and a confidence bar.
- **Admin dashboard.** Built on the Creative Tim Argon Dashboard 2 theme (Bootstrap 5.3) with Chart.js and Font Awesome. The dashboard's KPI cards and charts currently show placeholder values.
- **Authentication.** Laravel Breeze handles login, registration, email verification, password reset and profile management. All management pages require an authenticated, verified user.

## Pricing strategies

Strategies are stored in `pricing_strategies` with a `strategy_type`, a `priority`, an `is_active` flag and a JSON `rules_config`. The calculation logic is in `App\Services\PricingStrategyService`, and the live preview uses the same logic in `ProductPriceController::previewStrategy`.

| `strategy_type` | `rules_config` keys | Calculation |
|---|---|---|
| `cost_plus` | `markup_percent`, `minimum_margin` | `cost × (1 + markup%)`, raised if needed so the margin is at least `minimum_margin`. |
| `competitive` | `match_threshold` (default `0.05`), `beat_by_percent` | If the price is within the threshold of the competitor price, it is set to the competitor price minus `beat_by_percent`. |
| `dynamic` | `seasonal_multiplier`, `demand_responsive`, `max_increase_pct` | Adds a 10% bump in June to August when `seasonal_multiplier` is set, multiplies by a demand index when `demand_responsive` is set, and caps the increase at `max_increase_pct` over the base price. |
| `promotional` | `discount_percent`, `fixed_discount` | Applies the percentage discount, then the fixed discount, and never goes below zero. |

Example `rules_config` for a Cost-Plus strategy:

```json
{ "markup_percent": 30, "minimum_margin": 15 }
```

`PricingStrategyService::applyStrategies()` can also chain all of a retailer's active strategies in priority order. That method exists but is not yet called from any route; the preview applies one selected strategy.

## Machine-learning integration

The ML half of the platform is a separate FastAPI service, documented in its [own repository](https://github.com/shalkamy1/Dynamic_Pricing_machine_learning_model). It serves an XGBoost regressor saved with joblib.

On the Laravel side:

- `config/services.php` reads the service URL from `ML_PRICING_URL`. The default is `http://127.0.0.1:8000`.
- `App\Services\MLPricingService` wraps `POST /predict`, `POST /predict-batch` and `GET /health`, with a 60-second timeout and error logging.
- `ProductPriceController::predict` sends this payload:

```json
{
  "sku": "PROD-123",
  "title": "Nike Running Shoes",
  "current_price": 1200,
  "cost_price": 800,
  "inventory_level": 50,
  "units_sold": 300,
  "days_since_launch": 30,
  "category": "Shoes",
  "brand": "Nike",
  "min_margin_pct": 15
}
```

The edit page reads `recommended_price`, `expected_margin_pct` and `confidence_score` from the response. If the service cannot be reached, the endpoint returns HTTP 503 with an error message.

## Architecture

```mermaid
flowchart LR
    U[Admin user in browser] -->|Blade pages and fetch calls| L[Laravel 12 app<br/>Controllers, Services, Repositories]
    L --> DB[(MySQL)]
    L -->|POST /predict via MLPricingService| F[FastAPI ML service<br/>api.py]
    F --> M[XGBoost model<br/>joblib .pkl]
    F -.->|mock data in current api.py| C[Competitor snapshot]
    T[Training scripts<br/>ml.py, intgeration.py] -->|joblib.dump| M
    S[crawl4ai scraper<br/>Amazon and eBay] -.->|used by intgeration.py| T
```

Competitor data inside this Laravel app (competitors, competitor products and price history) is entered through the admin screens. The web scraper is part of the ML repository's training scripts and is not called by Laravel.

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+, Laravel 12, Laravel Breeze |
| Scaffolding | `mrmarchone/laravel-auto-crud` (Controllers, Services, Repositories, Requests, Resources) |
| Admin UI | Blade, Argon Dashboard 2 (Bootstrap 5.3), Chart.js, SweetAlert2, Font Awesome |
| Breeze pages | Tailwind CSS, Alpine.js, Vite |
| Database | MySQL (as configured in `.env.example`); database-backed sessions, cache and queue |
| ML service | Python, FastAPI, XGBoost, scikit-learn ([separate repo](https://github.com/shalkamy1/Dynamic_Pricing_machine_learning_model)) |

## Project structure

```text
app/
  Http/Controllers/        Web controllers (Blade views and JSON endpoints)
  Http/Controllers/API/    JSON controllers returning API Resources
  Http/Requests/           Validation rules per entity
  Http/Resources/          JSON transformers
  Models/                  Eloquent models
  Policies/                Authorization policies
  Repositories/            Data-access layer
  Services/                Business logic (PricingStrategyService, MLPricingService, ...)
database/
  migrations/  factories/  seeders/
laravel-auto-crud/         Generated Postman, Swagger and curl docs
public/assets/             Argon Dashboard theme assets
resources/views/           Blade views per entity, layouts, auth
routes/
  web.php                  Authenticated admin routes and AJAX endpoints
  api.php                  REST resource definitions (not registered yet, see below)
  auth.php                 Breeze authentication routes
```

### Data model

| Table | Main columns (from the model `$fillable` definitions) |
|---|---|
| `products` | `retailer_id`, `sku`, `product_name`, `category_id`, `brand`, `description`, `cost_price`, `min_margin_percent`, `target_margin_percent`, `weight_kg`, `dimensions_cm`, `barcode`, `supplier_info` (JSON), `is_active` |
| `product_prices` | `product_id`, `price`, `original_price`, `currency`, `price_type`, `strategy_id`, `margin_percent`, `calculated_margin`, `effective_from`, `effective_to`, `reason_for_change`, `auto_generated` |
| `pricing_strategies` | `retailer_id`, `strategy_name`, `strategy_type`, `description`, `rules_config`, `priority`, `is_active` |
| `categories` | `category_name`, `description`, `seasonal_factor` |
| `inventory` | `product_id`, `current_stock`, `reserved_stock`, `pending_orders`, `reorder_point`, `max_stock_level`, `warehouse_location`, `last_updated` |
| `inventory_movements` | `product_id`, `movement_type`, `quantity` |
| `product_statistecs` | `product_id`, `units_sold`, `revenue`, `avg_selling_price`, `last_sold_at` |
| `competitors` | `Competitor_name`, `website_url`, `business_type` |
| `competitor_products` | `product_name`, `product_url`, `competitor_id` |
| `competitor_price_histories` | `competitor_id`, `competitor_product_id`, `price`, `original_price` |

Retailers and pricing recommendations also have models and CRUD screens.

## Getting started

### Prerequisites

- PHP 8.2 or newer, and Composer
- Node.js and npm (to build the Vite assets for the Breeze pages)
- MySQL
- Python 3, to run the [ML service](https://github.com/shalkamy1/Dynamic_Pricing_machine_learning_model) if you want price predictions

### Install

```bash
git clone https://github.com/shalkamy1/Dynamic_Pricing.git
cd Dynamic_Pricing

composer install
npm install
npm run build

cp .env.example .env
php artisan key:generate
```

### Environment variables

Set these in `.env`. Only the names and their purpose are listed here.

| Variable | Purpose |
|---|---|
| `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL` | Standard Laravel application settings. `APP_KEY` is generated by `php artisan key:generate`. |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Database connection. The example file targets MySQL with a database named `productint`. |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | Set to `database` in the example, so they use the tables created by the default migrations. |
| `MAIL_MAILER` and other `MAIL_*` values | Outgoing mail. With `log`, email-verification and password-reset links are written to `storage/logs/laravel.log`. |
| `ML_PRICING_URL` | Base URL of the FastAPI ML service. It is read in `config/services.php` but missing from `.env.example`, so add it yourself. The default is `http://127.0.0.1:8000`. |

### Migrate and seed

```bash
php artisan migrate
php artisan db:seed
```

The seeder creates one verified test user, `test@example.com`. Its password is the default defined in `database/factories/UserFactory.php`. You can also register a new account at `/register`.

> **Note on the schema:** the migrations for the users, cache, jobs and sessions tables are complete. The migrations for the domain tables (`products`, `product_prices`, `pricing_strategies` and so on) are still stubs that only create `id` and timestamps, and no domain seeders are implemented. Before using the management screens, add the columns listed in [Data model](#data-model) to those migrations or create the tables yourself. Also note that the `Inventory` model points at a table named `inventory`, while its migration creates `inventories`.

### Run both services together

The Laravel dev server and the ML service both default to port 8000. Run the ML service on 8000, which is what `ML_PRICING_URL` expects by default, and Laravel on another port:

```bash
# Terminal 1: ML service (from the ML repository, see its README)
uvicorn api:app --host 127.0.0.1 --port 8000

# Terminal 2: Laravel
php artisan serve --port=8080
```

Then open `http://127.0.0.1:8080` and sign in. If you run the ML service on a different host or port, set `ML_PRICING_URL` to match.

For front-end development with hot reload, run `npm run dev` alongside `php artisan serve`. `composer run dev` starts the server, queue listener, log viewer and Vite together, but it also uses port 8000, which clashes with the ML service.

### Tests

```bash
php artisan test
```

The test suite contains the standard Breeze authentication and profile tests.

## API endpoints

### JSON endpoints used by the UI

These routes are in `routes/web.php`. They need an authenticated session and a CSRF token.

| Method | Path | Description |
|---|---|---|
| `POST` | `/pricing/preview` | Body: `product_id`, `price`, and optionally `strategy_id`. Returns `final_price`, `applied_strategies`, `original_price`, `strategy_type` and `message`. Returns 422 on validation errors. |
| `POST` | `/predict-price/{product}` | Builds the ML payload for a product and returns the FastAPI `/predict` response. Returns 503 if the ML service is unavailable. |
| `GET` | `/up` | Laravel health check. |

### Web resource routes

These routes require authentication and render Blade views. Standard resource routes (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) are registered for:

`/products`, `/categories`, `/competitor_price_histories`, `/competitor_products`, `/inventories`, `/inventory_movements`, `/pricing_recommendations`, `/pricing_strategies`, `/product_prices`, `/retailers`, `/users`

`/competitors` only has `index`, `create`, `store` and `destroy`. Product-scoped price routes are also available: `GET /products/{product}/prices/create`, `GET /products/{product}/prices/edit` and `POST /products/{product}/prices`.

### REST API (`routes/api.php`)

`routes/api.php` declares `apiResource` routes for the same twelve entities under `/api`. Two things are needed before these routes work:

1. Register the file. `bootstrap/app.php` currently loads only `web.php` and `console.php`. Run `php artisan install:api`, or add `api: __DIR__.'/../routes/api.php'` to `withRouting()`.
2. Point the routes at the JSON controllers in `App\Http\Controllers\API`. At the moment they reference the web controllers, which return views.

The `laravel-auto-crud/` folder holds documentation generated for this API: a Postman collection (`postman.json`), an OpenAPI 3 file (`swagger-api.json`) and `curl.txt`. These docs currently cover only the **Users** resource: `GET/POST /api/users` and `GET/PATCH/DELETE /api/users/{id}`, with base URL `http://localhost/api`. You can import `postman.json` into Postman or load `swagger-api.json` into Swagger UI.

## Known limitations

- Domain migrations and seeders are stubs (see [Migrate and seed](#migrate-and-seed)).
- The dashboard's KPI cards and charts show hard-coded placeholder values.
- Some strategy inputs read product attributes that the `Product` model does not have yet: `cost`, `competitor_price`, `demand_index` and `base_price`. Until they are mapped to real data, Cost-Plus marks up the entered price instead of `cost_price`, Competitive always applies `beat_by_percent`, and Dynamic only applies the seasonal bump.
- The `store` and `update` actions of `ProductPriceController` send the price form data to `/predict`. That data does not match the ML request schema, so these actions save without a prediction. Recommendations come from the `/predict-price/{product}` button.
- No scheduled jobs are defined (`routes/console.php` only has the default `inspire` command), and no application-level caching is implemented yet.

## Related repository

- **ML pricing service (FastAPI + XGBoost):** [shalkamy1/Dynamic_Pricing_machine_learning_model](https://github.com/shalkamy1/Dynamic_Pricing_machine_learning_model)

## Author

**Ahmed Shalkamy**

- GitHub: [github.com/shalkamy1](https://github.com/shalkamy1)
- LinkedIn: [linkedin.com/in/ahmed-shalkamy-a58885274](https://linkedin.com/in/ahmed-shalkamy-a58885274)
