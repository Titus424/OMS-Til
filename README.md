# OMS (Laravel + React)

## Quick start

Backend (Laravel 12 + Sanctum + SQLite):

- Copy `.env` from `backend/.env` and set:
  - `SHOPIFY_SHOP_URL=https://your-shop.myshopify.com`
  - `SHOPIFY_ACCESS_TOKEN=shpat_...`
  - `FRONTEND_URL=http://localhost:5173`
- Run:

```bash
cd backend
composer install
php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=AdminUserSeeder
php artisan serve --host=0.0.0.0 --port=8000
```

Frontend (Vite + React + TS + Tailwind + shadcn-ui):

```bash
cd frontend
npm install
npm run dev
```

## Cron / Scheduler

Define the server cron to run Laravel scheduler:

```bash
* * * * * cd /workspace/backend && php artisan schedule:run >> /dev/null 2>&1
```

Jobs:
- `shopify:fetch-orders` every 15 minutes
- `orders:auto-assign` every 15 minutes
- `shopify:sync-statuses` every 5 minutes
- `orders:integrity-check` daily 02:00

## API

Guarded via Sanctum cookie session. Key endpoints:
- `POST /login` email/password
- `GET /api/orders?status=...&assigned=1`
- `POST /api/orders/{order}/action` with `{action: "confirm|pack|out-for-delivery|deliver|cancel|return"}`
- `POST /api/admin/orders/{order}/reassign` with `{user_id}`
- `GET /api/admin/staff`
- `GET /api/reports/staff-performance?from=YYYY-MM-DD&to=YYYY-MM-DD`

Default admin: `admin@example.com` / `password`
