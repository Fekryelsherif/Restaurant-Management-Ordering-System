# Restaurant Management & Ordering System API

A Laravel REST API for running a restaurant's menu and order operations: restaurant profile management, categories and products with image uploads, dine-in / take-away / delivery orders with a guarded status workflow, driver assignment and availability, driver location updates, and public order tracking by order number.

The project is API-first. There is no customer-facing frontend in this repository beyond Laravel's default welcome page; the API is designed to be consumed by a separate web or mobile client.

## Highlights

- **Three order types** — `dine_in`, `take_away`, and `delivery`, each with its own validated status flow (`NEW → CONFIRMED → PREPARING → READY → RECEIVED` for dine-in/take-away, and `READY → OUT_FOR_DELIVERY → DELIVERED` for delivery; cancellation is possible from `NEW`).
- **Server-side pricing with price snapshots** — order totals are calculated on the server from current product prices inside a database transaction, and each order item stores a `price_snapshot`, so later menu price changes do not alter existing orders.
- **Generated order numbers** — every order receives a unique `ORD-XXXXXXXX` number used for tracking.
- **Driver workflow** — an admin assigns an available driver to a `READY` delivery order, which moves it to `OUT_FOR_DELIVERY` and marks the driver unavailable; when the driver confirms delivery, availability is restored.
- **Order tracking** — tracking by order number returns status, items, and total, plus the assigned driver's name and latest reported location for delivery orders.
- **Separate user and driver authentication** — users and drivers are distinct authenticatable models with their own Sanctum guards and token flows.
- **Layered architecture** — controllers, form requests, services, and repositories are separated behind contracts bound in the service container, with policies for role-based authorization on key operations.
- **Image handling** — restaurant logo/gallery images and category/product images are uploaded, replaced, and deleted through a dedicated image service on Laravel's `public` disk.
- **Status-guarded edits** — orders in terminal or in-progress states cannot be freely updated or deleted; the service layer enforces which states allow each operation.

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
| Language | PHP `^8.1` |
| Framework | Laravel `^10.10` |
| API authentication | Laravel Sanctum `^3.3` |
| HTTP client | Guzzle `^7.2` |
| Database | MySQL (default connection in configuration) |
| File storage | Local `public` disk (Laravel filesystem) |
| Testing | PHPUnit `^10.1` |
| Frontend tooling (scaffold only) | Vite `^5.0`, Axios `^1.6.4` |

No queue workers, cache server, mail server, or broadcasting service is required by the current code: queues default to `sync`, cache/session to `file`, and there are no custom jobs, events, or notifications.

## Getting Started

### Prerequisites

- PHP 8.1 or higher with the extensions Laravel 10 requires (including `pdo_mysql`)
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

> **Note:** the migration history for the `driver_locations` table contains overlapping definitions and should be consolidated before relying on a completely fresh install; review that table's migrations if `php artisan migrate` stops there.

### Optional: seed an admin account

```bash
php artisan db:seed
```

This runs an admin seeder that creates an initial administrator account. Review the seeder and change the seeded credentials before using it anywhere beyond local development.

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
| POST | `/auth/driver-logout` | User token | Log out a driver session |
| POST | `/auth/refresh` | User token | Rotate the current token |
| GET | `/user` | User token | Current authenticated user |

### Restaurant, Categories & Products

| Method | Endpoint | Auth | Description |
| --- | --- | --- | --- |
| POST | `/restaurants` | User token + admin policy | Create restaurant profile (logo, phones, images) |
| GET | `/restaurants/{id}` | User token | Restaurant details with phones and images |
| PUT | `/restaurants/{id}` | User token + admin policy | Update restaurant profile |
| DELETE | `/restaurants/{id}` | User token | Delete restaurant and its stored images |
| GET / POST | `/categories` | User token | List (paginated) / create categories |
| GET / PUT / DELETE | `/categories/{id}` | User token | Show / update / delete a category |
| GET / POST | `/products` | User token | List (paginated, with category) / create products |
| GET / PUT / DELETE | `/products/{id}` | User token | Show / update / delete a product |
| GET | `/categories/{id}/products` | User token | Products belonging to a category |

### Orders

| Method | Endpoint | Auth | Description |
| --- | --- | --- | --- |
| POST | `/orders` | Public | Place an order |
| GET | `/orders/track/{number}` | Public | Track an order by its order number |
| GET | `/orders/{id}` | Public | Order details with items |
| PUT / DELETE | `/orders/{id}` | Public | Update / delete an order (status-guarded in the service layer) |
| GET | `/orders` | User token + admin policy | List orders (paginated, with items) |
| GET | `/orders/type/{type}` | User token + admin policy | List orders filtered by type |
| PUT | `/orders/{id}/status` | User token + policy | Advance an order's status |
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
| POST | `/admin/drivers` | User token | Create a driver account |
| GET / PUT / DELETE | `/admin/drivers/{id}` | User token | Show / update / delete a driver |
| GET | `/driver/my-orders` | Driver token | Driver's orders currently out for delivery |
| POST | `/driver/orders/{order}/location` | Driver token | Report current latitude/longitude for an order |
| PUT | `/driver/orders/{orderId}/status` | Driver token | Confirm delivery (`DELIVERED`) |

## Testing

PHPUnit is configured (`phpunit.xml`) with Unit and Feature suites, but the repository currently contains only Laravel's scaffold example tests — there is no domain test coverage yet. Adding feature tests for the order lifecycle, status transitions, and driver assignment is a priority item on the roadmap below.

```bash
php artisan test
```

## Known Limitations

- **API only** — no customer or admin frontend is included.
- **Single-menu design** — categories and products are not scoped to a restaurant, so the current schema serves one restaurant's menu rather than a multi-restaurant marketplace.
- **No payments** — orders are placed without an online payment step.
- **No real-time updates** — tracking is request/response polling; there are no broadcast events, push notifications, or queued jobs.
- **Response format is not yet standardized** — responses are built inline in controllers/services without API Resources, and some auth payloads still need normalization.
- **Authorization coverage is partial** — policies protect key operations, but endpoint-level authorization should be reviewed and tightened before any production deployment.
- **Migration history** — the `driver_locations` migrations overlap and need consolidation (see the setup note above).
- **No domain tests yet** — only scaffold example tests are present.

## Roadmap

- [ ] Consolidate the `driver_locations` migrations and verify a clean fresh install
- [ ] Standardize API responses with API Resources and a consistent error format
- [ ] Add feature tests for orders, status flow, driver assignment, and auth guards
- [ ] Tighten and complete endpoint-level authorization policies
- [ ] OpenAPI/Swagger documentation for all endpoints
- [ ] Online payments and payment status on orders
- [ ] Real-time order/driver tracking and notifications (broadcasting + queues)
- [ ] Scope menus per restaurant to support multiple restaurants
- [ ] Docker setup and CI pipeline

## Author

**Ahmed Fekry** — Backend Developer (PHP / Laravel)

- GitHub: [github.com/Fekryelsherif](https://github.com/Fekryelsherif)
- LinkedIn: [linkedin.com/in/ahmed-fekry-7b862a217](https://www.linkedin.com/in/ahmed-fekry-7b862a217)
