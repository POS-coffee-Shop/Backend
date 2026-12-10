# Product Requirements Document - POS Coffee Shop Backend

## 1. Document Status

- **Product:** POS Coffee Shop Backend
- **Repository:** `POS-coffee-Shop/Backend`
- **Framework:** Laravel 12
- **Runtime:** PHP 8.2+
- **Document state:** MVP specification based on the current repository and the intended coffee-shop POS domain
- **Important:** The current repository is a Laravel starter application. POS-specific modules, API routes, and domain models are not yet implemented.

## 2. Product Summary

The POS Coffee Shop Backend is the server-side system for a coffee-shop point-of-sale application. It manages authentication, staff roles, menu products and modifiers, orders and checkout, payments, inventory, shifts, customers, discounts, and operational reports.

The backend will provide a versioned HTTP JSON API for a future POS web or desktop client. The API must support fast counter transactions, accurate totals, role-based access, transactional order creation, inventory adjustments, shift accountability, and auditable operational records.

## 3. Goals

- Create orders quickly and reliably during busy service periods.
- Keep product, modifier, tax, discount, and payment totals accurate.
- Restrict administrative and financial operations to authorized roles.
- Track stock movements and provide low-stock visibility.
- Support end-of-shift cash reconciliation.
- Provide searchable order history and daily sales reports.
- Preserve an immutable audit trail for important business actions.
- Establish a secure, testable Laravel API foundation for future POS clients.

## 4. Non-Goals

- Building a customer-facing e-commerce storefront.
- Integrating a real payment processor in the MVP.
- Building the POS frontend or mobile application.
- Supporting franchises, multi-company accounting, or consolidated enterprise reporting.
- Implementing offline synchronization or a native print protocol in the MVP.
- Replacing a general accounting system.

## 5. Users and Roles

| Role | Responsibilities |
|---|---|
| Admin | Full configuration and reporting access |
| Manager | Menus, inventory, discounts, shifts, refunds, and reports |
| Cashier | Create orders, take payments, open/close assigned shifts, and view own shift/order activity |

An authenticated user may belong to only one primary role in the MVP. Role checks must be enforced on both routes and mutation services.

## 6. Current Repository Baseline

The repository currently includes:

- Laravel 12 application bootstrapping and health route.
- A `/` web route returning the Laravel welcome view.
- A `User` Eloquent model and user migration.
- Password-reset-token, database-session, cache, and queue tables.
- Database and in-memory session/cache configurations.
- A `UserFactory` and a default test user seeder.
- Feature and unit test scaffolding.
- Vite 6, Tailwind CSS 4, and Axios.
- PHPUnit 11 test configuration.
- Database, queue, mail, session, cache, filesystem, logging, and third-party service configuration.

No POS routes, controllers, API middleware, product models, order models, policies, or domain services exist yet.

## 7. MVP Functional Requirements

### FR-1 Authentication and Staff Accounts

- Users must authenticate using email and password.
- Protected API routes must require an authenticated session or bearer token.
- Passwords must be hashed and never returned by API responses.
- Authentication must support logout and password reset.
- Admin or Manager users must be able to create, update, deactivate, and assign roles to staff.
- Deactivated users must not authenticate or perform mutations.

### FR-2 Categories and Product Catalog

- Create, update, activate/deactivate, and list categories.
- Create, update, activate/deactivate, and list products.
- Products must include name, optional SKU/barcode, description, category, base price, tax configuration, and active status.
- Products may be unavailable temporarily without deletion.
- Product results must support pagination and filtering by name, category, SKU, and active status.
- Base prices must be represented as integer minor units or fixed-point database values and must never use floating-point arithmetic.

### FR-3 Modifiers

- Categories or products may define modifier groups.
- Modifier groups may be required or optional.
- Modifier options must have a name, price adjustment, activation status, display order, and maximum selection count.
- An order item must snapshot the selected modifier names and price adjustments.
- Invalid or unavailable modifier selections must be rejected.

### FR-4 Inventory

- Track stock on hand for inventory-managed products and recipe ingredients.
- Record every stock change as an inventory movement with type, quantity, before quantity, after quantity, reason, related order, staff user, and timestamp.
- Supported adjustment types include sale, manual addition, manual removal, waste, and inventory count correction.
- Prevent negative stock unless stock-negative transactions are explicitly enabled.
- Show low-stock items when available quantity is at or below the configured reorder threshold.
- An inventory movement must be atomic with the sale or adjustment that created it.

### FR-5 Customers

- Create, update, search, deactivate, and optionally attach a customer to an order.
- Customer fields include name, email, phone, and optional notes.
- Email and phone values must be unique only when present.
- Customer contact information must not be included in sales reports unless authorized.

### FR-6 Discounts

- Support fixed and percentage discounts.
- Apply discounts by authorized user, order, or line item.
- Percentage discounts must use integer basis points or an equivalent fixed-point representation.
- Fixed discounts must not reduce a line or order below zero.
- Discount eligibility and totals must be calculated server-side.

### FR-7 Orders and Checkout

- Create an order with one or more line items.
- A line item must include product, quantity, unit price snapshot, modifier selections, line discount, tax snapshot, and totals.
- An order must support dine-in, takeaway, and delivery status/payment context as MVP-appropriate variants.
- Order statuses are `open`, `paid`, `cancelled`, and `refunded`.
- Only authorized users may cancel or refund an unpaid or paid order.
- Cancelled, refunded, and voided items must be recorded and not silently removed.
- Submit one checkout request atomically:
  - validate catalog and modifier availability,
  - calculate all prices and taxes,
  - create order and line records,
  - record payments,
  - apply inventory movements,
  - assign order number and order totals,
  - return a complete order receipt.
- Repeated checkout requests must be rejected using an idempotency key.
- No payment or order mutation may leave partially committed state.

### FR-8 Payments

- The MVP must support cash and card as payment methods.
- Payment records must include method, amount, change returned, status, processor reference if applicable, and timestamp.
- Cash payments must not be accepted below the payable amount.
- Multiple tender types may be used for a split payment.
- Refunds must create explicit refund records and update order status consistently.
- External processor integration is deferred; processor fields may remain adapter-ready.

### FR-9 Shifts and Cash Reconciliation

- A cashier or manager can open a shift with an opening cash amount.
- A shift can have only one open instance per staff terminal or assigned workstation.
- Shift totals must include opening cash, cash sales, cash refunds, paid-outs, and closing cash.
- Users must be able to record cash in/cash out reasons while a shift is open.
- Closing requires a counted closing amount and optional variance note.
- Closing must calculate and persist the expected, counted, and variance amounts.
- Access to a shift's financial totals must be role restricted.

### FR-10 Reports

- Provide daily sales summaries by date range.
- Summaries must include gross sales, discounts, refunds, net sales, taxes, and payment totals.
- Reports must group sales by product/category and payment method.
- Report queries must exclude cancelled orders but include refunded orders according to configured accounting semantics.
- Large report results must support pagination or bounded date ranges.

### FR-11 Audit Logging

- Record authentication-sensitive events and privileged mutations.
- Audit entries must capture actor, action, entity type and ID, before/after values, IP address, timestamp, and reason where applicable.
- Deleting reference data must prefer deactivation to preserve historical integrity.

## 8. API Requirements

### General

- Use Laravel JSON routes under `/api/v1`.
- Use conventional REST resource naming.
- Return consistent JSON success and error structures.
- Use standard HTTP status codes and validation error details.
- Support pagination for list endpoints.
- Support CORS configuration for approved POS client origins.
- Use API rate limits for authentication and checkout endpoints.
- Generate an OpenAPI specification as the implementation evolves.

### Proposed Core Endpoints

| Area | Endpoints |
|---|---|
| Auth | `POST /api/v1/auth/login`, `POST /api/v1/auth/logout`, `POST /api/v1/auth/password/reset`, `GET /api/v1/me` |
| Staff | `GET/POST /api/v1/users`, `GET/PATCH/DELETE /api/v1/users/{id}` |
| Categories | `GET/POST /api/v1/categories`, `GET/PATCH/DELETE /api/v1/categories/{id}` |
| Products | `GET/POST /api/v1/products`, `GET/PATCH/DELETE /api/v1/products/{id}` |
| Modifiers | `GET/POST /api/v1/modifier-groups`, `GET/PATCH/DELETE /api/v1/modifier-groups/{id}` |
| Customers | `GET/POST /api/v1/customers`, `GET/PATCH/DELETE /api/v1/customers/{id}` |
| Inventory | `GET /api/v1/inventory`, `POST /api/v1/inventory/adjustments`, `GET /api/v1/inventory/movements` |
| Orders | `GET/POST /api/v1/orders`, `GET /api/v1/orders/{id}`, `POST /api/v1/orders/{id}/cancel`, `POST /api/v1/orders/{id}/refund` |
| Checkout | `POST /api/v1/checkout` |
| Shifts | `POST /api/v1/shifts/open`, `GET /api/v1/shifts/current`, `POST /api/v1/shifts/{id}/cash-movement`, `POST /api/v1/shifts/{id}/close` |
| Reports | `GET /api/v1/reports/daily-sales`, `GET /api/v1/reports/products`, `GET /api/v1/reports/payments` |

Endpoint names are a proposed contract and may be refined during implementation.

## 9. Data Requirements

Core entities for MVP implementation:

- User
- Role
- Category
- Product
- ModifierGroup
- ModifierOption
- Customer
- InventoryItem
- InventoryMovement
- Order
- OrderItem
- OrderItemModifier
- Payment
- Refund
- Shift
- CashMovement
- Discount
- AuditLog

Required data integrity behavior:

- Foreign keys must be enforced where supported.
- Unique constraints must protect SKU/barcode and user email values.
- Monetary fields must use integer minor units or a decimal type with an explicit currency precision.
- Quantities must use fixed decimal values where fractional inventory is permitted.
- Timestamps must be immutable and consistently UTC at storage level.
- Historical order lines must snapshot product and modifier values.
- Soft deactivation must be preferred for catalog and staff records.

## 10. Security and Privacy

- Passwords must use Laravel hashing.
- Sessions or tokens must rotate safely after login.
- CSRF protection must remain enabled for browser-session routes.
- API authorization must use policies and/or role middleware.
- Sensitive configuration and credentials must remain environment-only.
- Payment processor secrets must never be written to database audit values.
- API responses must not expose password hashes or unrelated personal data.
- Validation must prevent mass assignment and invalid status transitions.
- Logs must not include passwords, tokens, card numbers, or other secrets.

## 11. Performance and Reliability

- Checkout requests must complete within 2 seconds at normal load.
- Catalog and order list endpoints must use indexed queries and pagination.
- Checkout and inventory mutations must use database transactions and row locking where needed.
- The database must remain consistent if queue or notification jobs fail.
- Backups must be defined before production use.
- Queue workers must be separated from web requests for background work.

## 12. Non-Functional Acceptance Criteria

- Unit and feature tests cover domain calculation and authorization behavior.
- Checkout is transactional and idempotent.
- Database migrations are reversible.
- Seeders create deterministic development roles and test data.
- API errors use a consistent response shape.
- All privileged mutations are authorized and audited.
- `php artisan test` passes.
- `npm run build` passes.
- Laravel Pint produces no required formatting changes.

## 13. Release Assumptions

- SQLite may support local development and testing only; production should use a supported server database.
- A single shop and currency are assumed for MVP.
- One active POS application instance can operate against the database initially.
- Cash, card, and manual refunds are the initial supported methods.
- Reports use the configured shop timezone, while database timestamps remain UTC.
- Printer integration is out of scope for the MVP.

## 14. Open Decisions

The following decisions must be confirmed before implementation:

1. API authentication mechanism: cookie/session, Sanctum token, or another bearer-token system.
2. Single-currency and tax configuration behavior.
3. Whether ingredients and recipe-based stock deductions are required in MVP.
4. Whether split tender, tips, or delivery orders are required in MVP.
5. Supported refund accounting rules.
6. POS terminal/workstation identity model.
7. Production database engine.
