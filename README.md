# Restaurant Management & Ordering System API

[![Tests](https://github.com/Fekryelsherif/Restaurant-Management-Ordering-System/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/Fekryelsherif/Restaurant-Management-Ordering-System/actions/workflows/tests.yml)

[Swagger](https://restaurant-management-ordering-system.ethiodeploy.app/api/documentation) · [CI](https://github.com/Fekryelsherif/Restaurant-Management-Ordering-System/actions/workflows/tests.yml)

A Laravel REST API for running a restaurant's menu and order operations: restaurant profile management, categories and products with image uploads, dine-in / take-away / delivery orders with a guarded status workflow, driver assignment and availability, driver location updates, and privacy-limited order tracking by order number.

The project is API-first. There is no customer-facing frontend in this repository beyond Laravel's default welcome page; the API is designed to be consumed by a separate web or mobile client.

## Live Interactive Demo

**Live API:** https://restaurant-management-ordering-system.ethiodeploy.app

**Swagger UI (42 operations):** https://restaurant-management-ordering-system.ethiodeploy.app/api/documentation

This is a fully interactive sandbox, not a read-only viewer: log in with a demo account below, authorize in Swagger with the returned Sanctum token, and try the real flows — browse the menu, create orders, advance order statuses, assign drivers, and track orders. Demo data is seeded and isolated, and may be reset.

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@restaurant.test` | `Demo@Restaurant2026!` |
| Client | `client@restaurant.test` | `Demo@Restaurant2026!` |
| Driver | `driver@restaurant.test` | `Demo@Restaurant2026!` |
| Driver 2 | `driver2@restaurant.test` | `Demo@Restaurant2026!` |

Users log in via `POST /api/auth/login`; drivers via `POST /api/auth/driver-login`.

> Hosted on EthioDeploy's free tier: the app sleeps after 30 minutes without traffic, so the first request may take up to ~30 seconds to wake it. Subsequent requests are fast.

## Highlights

- **Three order types** — `dine_in`, `take_away`, and `delivery`, each with its own validated status flow (`NEW → CONFIRMED → PREPARING → READY → RECEIVED` for dine-in/take-away, and `READY → OUT_FOR_DELIVERY → DELIVERED` for delivery; cancellation is possible from `NEW`).
- **Server-side pricing with price snapshots** — order totals are calculated on the server from current product prices inside a database transaction, and each order item stores a `price_snapshot`, so later menu price changes do not alter existing orders.
- **Generated order numbers** — every order receives a unique `ORD-XXXXXXXX` number used for tracking.
- **Driver workflow** — an admin assigns an available driver to a `READY` delivery order, which moves it to `OUT_FOR_DELIVERY` and marks the driver unavailable; when the driver confirms delivery, availability is restored.
- **Privacy-limited tracking** — public tracking by order number returns only status, items, and total; driver identity/location are included only for the order owner or an admin.
- **Separate user and driver authentication** — users and drivers are distinct authenticatable models with their own Sanctum guards and token flows.
- **Layered architecture** — controllers, form requests, services, and repositories are separated behind contracts bound in the service container, with policies for role-based authorization on key operations.
- **Image handling** — restaurant logo/gallery images and category/product images are uploaded, replaced, and deleted through a dedicated image service on Laravel's `public` disk.
- **Owner-scoped orders** — clients can list, view, update, and delete only their own orders within allowed states; admins can manage all orders.
- **Swagger/OpenAPI** — 42 business operations are documented under `app/Swagger/Endpoints` with Sanctum bearer authentication.
- **Docker-ready** — a single Nginx + PHP-FPM container exposes port `8080` and can run migrations on startup; demo seeding is controlled by an environment flag.

## Modules & Workflow

| Module | Responsibility |
| --- | --- |
| Auth | Client registration/login, driver login, logout, and token refresh via Sanctum |
| Restaurant | Restaurant profile (name, address, working hours, logo), multiple phone numbers, and a gallery of images |
| Categories & Products | Menu structure: categories with images, products with description, price, and image; products can be listed by category |
| Orders | Order placement with line items, listing/filtering by type, status transitions, and tracking |
| Drivers (admin) | Driver account management and listing of currently available drivers |
| Driver operations | Driver's active orders, location updates, and delivery confirmation |

Typical flow:

1. An admin creates the restaurant profile, categories, and products.
2. A customer places an order with a type (`dine_in` with a table number, `take_away`, or `delivery` with name/phone/address) and a list of product items.
3. The API validates the items, snapshots prices, computes the total, and returns the order with its order number in `NEW` status.
4. Staff advance the order through the status flow for its type.
5. For delivery, an admin assigns an available driver once the order is `READY`; the driver reports location updates and confirms delivery.
6. The customer tracks the order at any time using its order number.

## Architecture

Most domain modules follow a layered structure:

```text
HTTP Request
  → Controller (app/Http/Controllers/Api)
  → Form Request validation (app/Http/Requests)
  → Service (app/Services, behind app/Contracts/Services interfaces)
  → Repository (app/Repositories, behind app/Contracts/Repositories interfaces)
  → Eloquent Model (app/Models)
```

- Interface-to-implementation bindings are registered in `AppServiceProvider`.
- Authorization policies (`app/Policies`) guard operations such as restaurant creation/update, order listing and status changes, and driver assignment.
- `OrderStatusFlow` (`app/Support`) defines the allowed status transitions per order type in one place.
- `ImageService` centralizes upload/replace/delete logic for all image-bearing resources.
- List endpoints (categories, products, orders, drivers) are paginated.

## Tech Stack

| Layer | Technology |
| --- | --- |
| Language | PHP `^8.3` |
| Framework | Laravel `^13.0` |
| API authentication | Laravel Sanctum `^4.0` |
| HTTP client | Guzzle `^7.2` |
| Database | MySQL (default connection in configuration) |
| File storage | Local `public` disk (Laravel filesystem) |
| API documentation | L5-Swagger `^12.0` |
| Testing | PHPUnit `^12.0`, SQLite in-memory |
| Frontend tooling (scaffold only) | Vite `^5.0`, Axios `^1.6.4` |

No queue workers, cache server, mail server, or broadcasting service is required by the current code: queues default to `sync`, mail/broadcasting default to `log`, and cache/session can use `file` for the demo container.

## Getting Started

### Prerequisites

- PHP 8.3 or higher with the extensions Laravel 13 requires (including `pdo_mysql`)
- Composer
- MySQL

### Installation

```bash
git clone https://github.com/Fekryelsherif/Restaurant-Management-Ordering-System.git
cd Restaurant-Management-Ordering-System

composer install

cp .env.example .env
php artisan key:generate
```

Configure the database connection in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Then run the migrations, link public storage (required for uploaded images), and start the server:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

The API is then available under `http://localhost:8000/api`.

### Optional: seed admin and demo data

Set `ADMIN_EMAIL` / `ADMIN_PASSWORD` for a private administrator and/or `DEMO_USER_PASSWORD` for the interactive demo accounts in `.env`, then run:

```bash
php artisan db:seed
```

Both seeders are idempotent. The demo seeder creates a restaurant, menu categories/products, admin/client/driver accounts, orders in several states, and a driver location. Demo credentials for the verified live sandbox are published in the Live Interactive Demo section above.

### Swagger

```bash
php artisan l5-swagger:generate
```

Open `/api/documentation` for Swagger UI or `/docs?api-docs.json` for the generated OpenAPI JSON. Log in through the Auth endpoints, copy the returned token, and use **Authorize** with the Sanctum bearer scheme.

### Deployment

The live demo runs on EthioDeploy (free tier, no card) at https://restaurant-management-ordering-system.ethiodeploy.app with an internal MySQL database. EthioDeploy auto-detects the Laravel app and starts it with migrations, demo seeding, and Swagger generation on each deploy; pushes to `main` redeploy automatically. The app sleeps after 30 minutes idle, so the first request may take ~30 seconds to wake it.

The included `Dockerfile` is an alternative for container hosts: it builds one Nginx + PHP-FPM container on PHP 8.3 and exposes port `8080`. Set the database credentials, `APP_KEY`, `APP_URL`, and `L5_SWAGGER_CONST_HOST` in the host's environment settings; never commit real secrets. Uploaded images use the local public disk and may disappear after redeployment unless external object storage is configured.

## Authentication

Authentication uses Laravel Sanctum bearer tokens, with two separate guards:

- **Users** (`users` table, roles such as `client` and `admin`) register and log in through `/api/auth/register` and `/api/auth/login`.
- **Drivers** (`drivers` table) log in through `/api/auth/driver-login` and use the `driver` guard for driver-only endpoints.

Send the token on protected requests:

```http
Authorization: Bearer <token>
Accept: application/json
```

Logout revokes the account's tokens, and the refresh endpoint rotates the current token.

## Main Endpoints

All routes are prefixed with `/api`.

### Auth

| Method | Endpoint | Auth | Description |
| --- | --- | --- | --- |
| POST | `/auth/register` | Public | Register a client account |
| POST | `/auth/login` | Public | Log in as a user |
| POST | `/auth/driver-login` | Public | Log in as a driver |
| POST | `/auth/logout` | User token | Log out (revokes tokens) |
| POST | `/auth/driver-logout` | Driver token | Log out a driver session |
| POST | `/auth/driver-refresh` | Driver token | Rotate the current driver token |
| POST | `/auth/refresh` | User token | Rotate the current token |
| GET | `/user` | User token | Current authenticated user |

### Restaurant, Categories & Products

| Method | Endpoint | Auth | Description |
| --- | --- | --- | --- |
| POST | `/restaurants` | User token + admin policy | Create restaurant profile (logo, phones, images) |
| GET | `/restaurants/{id}` | User token | Restaurant details with phones and images |
| PUT | `/restaurants/{id}` | User token + admin policy | Update restaurant profile |
| GET | `/restaurants` | User token | List restaurants |
| DELETE | `/restaurants/{id}` | User token + admin policy | Delete restaurant and its stored images |
| GET / POST | `/categories` | User token / admin for create | List (paginated) / create categories |
| GET / PUT / DELETE | `/categories/{id}` | User token / admin for writes | Show / update / delete a category |
| GET / POST | `/products` | User token / admin for create | List (paginated, with category) / create products |
| GET / PUT / DELETE | `/products/{id}` | User token / admin for writes | Show / update / delete a product |
| GET | `/categories/{id}/products` | User token | Products belonging to a category |

### Orders

| Method | Endpoint | Auth | Description |
| --- | --- | --- | --- |
| POST | `/orders` | Client/admin token | Place an order for the authenticated user |
| GET | `/orders/track/{number}` | Public limited / owner or admin token for driver location | Track an order by its order number |
| GET | `/orders/{id}` | Owner/admin token | Order details with items |
| PUT / DELETE | `/orders/{id}` | Owner/admin token | Update / delete an order within allowed states |
| GET | `/orders` | Client/admin token | List own orders, or all orders for admin |
| GET | `/orders/type/{type}` | Client/admin token | List own/all orders filtered by type |
| PUT | `/orders/{id}/status` | Admin token | Advance an order's status through the allowed flow |
| PATCH | `/orders/{id}/assign-driver` | User token + admin policy | Assign a driver to a ready delivery order |

Example order payload:

```json
{
  "type": "delivery",
  "customer_name": "Customer Name",
  "phone": "01000000000",
  "address": "Street address",
  "items": [
    { "product_id": 1, "quantity": 2 },
    { "product_id": 3, "quantity": 1 }
  ]
}
```

For `dine_in` orders, send `table_number` instead of delivery details.

### Drivers

| Method | Endpoint | Auth | Description |
| --- | --- | --- | --- |
| GET | `/admin/drivers` | User token + admin policy | List drivers (paginated) |
| GET | `/admin/drivers/available` | User token + admin policy | List available drivers |
| POST | `/admin/drivers` | Admin token | Create a driver account |
| GET / PUT / DELETE | `/admin/drivers/{id}` | Admin token | Show / update / delete a driver |
| GET | `/driver/my-orders` | Driver token | Driver's orders currently out for delivery |
| POST | `/driver/orders/{order}/location` | Driver token | Report current latitude/longitude for an order |
| PUT | `/driver/orders/{orderId}/status` | Driver token | Confirm delivery (`DELIVERED`) |

## Testing

Feature tests cover registration role forcing, token refresh, catalog/admin authorization, owner-scoped orders, server-side price snapshots, conditional order validation, status transitions, driver assignment/location/delivery, privacy-limited tracking, driver guard authentication, and demo-seeder idempotency. Tests use SQLite in-memory.

```bash
php artisan test
```

A GitHub Actions workflow is prepared at `.github/workflows/tests.yml` to install dependencies, generate OpenAPI docs, and run the test suite on PHP 8.3.

## Known Limitations

- **API only** — no customer or admin frontend is included.
- **Single-menu design** — categories and products are not scoped to a restaurant, so the current schema serves one restaurant's menu rather than a multi-restaurant marketplace.
- **No payments** — orders are placed without an online payment step.
- **No real-time updates** — tracking is request/response polling; there are no broadcast events, push notifications, or queued jobs.
- **Ephemeral uploads on container hosts** — local public-disk images may disappear after redeployment unless external object storage is configured.
- **Free-tier sleep** — the live demo sleeps after 30 minutes idle; the first request wakes it (~30s).

## Roadmap

- [x] Verify fresh migrations and owner-scoped order authorization
- [x] Add feature tests for orders, status flow, driver assignment, and auth guards
- [x] Tighten endpoint-level authorization policies
- [x] OpenAPI/Swagger documentation for all endpoints
- [x] Docker setup and CI workflow
- [x] Deploy and verify the interactive demo, then publish its access details
- [ ] Standardize API responses with API Resources
- [ ] Online payments and payment status on orders
- [ ] Real-time order/driver tracking and notifications (broadcasting + queues)
- [ ] Scope menus per restaurant to support multiple restaurants

## Author

**Ahmed Fekry** — Backend Developer (PHP / Laravel)

- GitHub: [github.com/Fekryelsherif](https://github.com/Fekryelsherif)
- LinkedIn: [linkedin.com/in/ahmed-fekry-7b862a217](https://www.linkedin.com/in/ahmed-fekry-7b862a217)
