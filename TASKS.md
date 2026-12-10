# Implementation Tasks - POS Coffee Shop Backend

## Conventions

- `[ ]` means not started.
- `[x]` means complete.
- Tasks should be implemented in dependency order.
- Each task should include focused tests before it is considered done.

## Phase 0 - Baseline Verification

- [ ] T0.1 Verify PHP 8.2+ and Composer are available.
- [ ] T0.2 Verify Node.js and npm are available.
- [ ] T0.3 Copy `.env.example` to `.env` and generate an application key.
- [ ] T0.4 Create the local SQLite database and run migrations.
- [ ] T0.5 Run the existing unit and feature tests.
- [ ] T0.6 Run `npm run build`.
- [ ] T0.7 Document the confirmed database, authentication, currency, tax, and terminal decisions.

**Exit criteria:** the baseline application boots, tests pass, and the local environment is reproducible.

## Phase 1 - API Foundation

- [ ] T1.1 Add `/api/v1` route group and API health/version smoke endpoint.
- [ ] T1.2 Add a JSON exception/response convention.
- [ ] T1.3 Add stable validation error formatting.
- [ ] T1.4 Configure CORS for approved POS client origins.
- [ ] T1.5 Add authentication rate limiting.
- [ ] T1.6 Choose and implement session or bearer-token authentication.
- [ ] T1.7 Implement login, logout, current-user, and password-reset routes.
- [ ] T1.8 Add authentication feature tests.
- [ ] T1.9 Replace or supplement the default welcome README with project setup documentation.

**Exit criteria:** unauthenticated protected endpoints are rejected and authentication flows pass feature tests.

## Phase 2 - Roles and Staff

- [ ] T2.1 Create role and staff schema migrations.
- [ ] T2.2 Create Role and role relationship models.
- [ ] T2.3 Add role seeders for Admin, Manager, and Cashier.
- [ ] T2.4 Create staff list, create, update, deactivate, and role assignment endpoints.
- [ ] T2.5 Add staff Form Requests and API Resources.
- [ ] T2.6 Add staff policies.
- [ ] T2.7 Prevent deactivated users from authenticating.
- [ ] T2.8 Add staff and authorization feature tests.

**Exit criteria:** users can be managed only by authorized staff roles and all role checks are tested.

## Phase 3 - Categories and Products

- [ ] T3.1 Create category migration and model.
- [ ] T3.2 Add category CRUD endpoints.
- [ ] T3.3 Create product migration and model.
- [ ] T3.4 Add product fields for SKU, price, tax, category, description, and active status.
- [ ] T3.5 Add product CRUD endpoints.
- [ ] T3.6 Add product pagination and filters.
- [ ] T3.7 Prevent deletion of referenced catalog records; prefer deactivation.
- [ ] T3.8 Add factories, seeders, and catalog feature tests.

**Exit criteria:** authorized staff can manage and filter a complete MVP product catalog.

## Phase 4 - Modifiers

- [ ] T4.1 Create modifier group and option migrations.
- [ ] T4.2 Create modifier models and relationships.
- [ ] T4.3 Implement modifier group CRUD.
- [ ] T4.4 Implement modifier option CRUD.
- [ ] T4.5 Associate modifier groups with products or categories.
- [ ] T4.6 Enforce required, optional, and maximum-selection rules.
- [ ] T4.7 Reject inactive and invalid modifier selections.
- [ ] T4.8 Add modifier unit and feature tests.

**Exit criteria:** product modifiers are configurable and validated server-side.

## Phase 5 - Customers

- [ ] T5.1 Create customer migration and model.
- [ ] T5.2 Implement customer CRUD endpoints.
- [ ] T5.3 Implement customer search and pagination.
- [ ] T5.4 Add unique handling for optional email and phone values.
- [ ] T5.5 Add customer privacy authorization.
- [ ] T5.6 Add customer feature tests.

**Exit criteria:** customers can be found and attached to orders without exposing sensitive fields broadly.

## Phase 6 - Inventory

- [ ] T6.1 Create inventory item and movement migrations.
- [ ] T6.2 Create inventory models and relationships.
- [ ] T6.3 Implement inventory adjustment endpoint.
- [ ] T6.4 Record before/after quantities and actor metadata.
- [ ] T6.5 Implement sale, addition, removal, waste, and count-adjustment types.
- [ ] T6.6 Implement low-stock and reorder-threshold queries.
- [ ] T6.7 Add negative-stock and row-lock behavior.
- [ ] T6.8 Add inventory movement history endpoint.
- [ ] T6.9 Add inventory unit and concurrency tests.

**Exit criteria:** all stock mutations are explicit, auditable, and cannot silently become inconsistent.

## Phase 7 - Pricing and Discounts

- [ ] T7.1 Define a money value object or fixed-point calculation utility.
- [ ] T7.2 Implement product subtotal calculation.
- [ ] T7.3 Implement modifier price adjustments.
- [ ] T7.4 Implement line and order discount calculation.
- [ ] T7.5 Implement tax calculation.
- [ ] T7.6 Implement rounding and change rules.
- [ ] T7.7 Add percentage and fixed-discount boundaries.
- [ ] T7.8 Add money and pricing unit tests.

**Exit criteria:** pricing calculations are repeatable, precise, and covered by edge-case tests.

## Phase 8 - Orders and Payments

- [ ] T8.1 Create order, order item, modifier snapshot, payment, and refund migrations.
- [ ] T8.2 Create order and payment models.
- [ ] T8.3 Implement order number generation.
- [ ] T8.4 Implement order list/detail endpoints.
- [ ] T8.5 Implement order state-transition policies.
- [ ] T8.6 Implement cash and card payment records.
- [ ] T8.7 Implement split-payment validation.
- [ ] T8.8 Implement cancellation and void records.
- [ ] T8.9 Implement authorized refund records.
- [ ] T8.10 Add order and payment feature tests.

**Exit criteria:** order history and payment state are accurate and all privileged transitions are tested.

## Phase 9 - Transactional Checkout

- [ ] T9.1 Add checkout Form Request with idempotency key.
- [ ] T9.2 Implement checkout service and database transaction.
- [ ] T9.3 Validate products and modifier selections server-side.
- [ ] T9.4 Snapshot product, modifier, discount, and tax values.
- [ ] T9.5 Deduct inventory atomically.
- [ ] T9.6 Create order, lines, payments, and totals together.
- [ ] T9.7 Store and enforce idempotency keys.
- [ ] T9.8 Lock inventory-sensitive records during checkout.
- [ ] T9.9 Roll back every partial checkout failure.
- [ ] T9.10 Add checkout success, rollback, duplicate, and concurrency tests.

**Exit criteria:** checkout is atomic, idempotent, and safe from overselling.

## Phase 10 - Shifts and Cash

- [ ] T10.1 Create shift and cash-movement migrations.
- [ ] T10.2 Implement open-shift endpoint and open-shift restrictions.
- [ ] T10.3 Implement current-shift endpoint.
- [ ] T10.4 Implement cash in/cash out movements.
- [ ] T10.5 Implement close-shift calculations.
- [ ] T10.6 Persist expected, counted, and variance amounts.
- [ ] T10.7 Restrict shift financial data to authorized roles.
- [ ] T10.8 Add shift unit and feature tests.

**Exit criteria:** shifts reconcile cash accurately and cannot conflict or close twice.

## Phase 11 - Reports and Audit

- [ ] T11.1 Implement daily sales summary.
- [ ] T11.2 Implement product/category sales reports.
- [ ] T11.3 Implement payment-method report totals.
- [ ] T11.4 Apply configured timezone and date boundaries.
- [ ] T11.5 Bound and paginate report queries.
- [ ] T11.6 Create audit-log migration and model.
- [ ] T11.7 Audit authentication-sensitive events and privileged mutations.
- [ ] T11.8 Ensure audit logs omit secrets and payment-card data.
- [ ] T11.9 Add report and audit tests.

**Exit criteria:** authorized reports reconcile to order/payment data and privileged actions are auditable.

## Phase 12 - Hardening and Release

- [ ] T12.1 Add role, payment, refund, inventory, and checkout policies.
- [ ] T12.2 Add API rate limiting for sensitive endpoints.
- [ ] T12.3 Add and review OpenAPI documentation.
- [ ] T12.4 Configure production database and queue settings.
- [ ] T12.5 Configure HTTPS cookies and secure session defaults.
- [ ] T12.6 Remove or secure development seed credentials.
- [ ] T12.7 Add deployment, backup, and rollback documentation.
- [ ] T12.8 Run migrations and seeders on a clean database.
- [ ] T12.9 Run `php artisan test`.
- [ ] T12.10 Run Laravel Pint.
- [ ] T12.11 Run `npm run build`.
- [ ] T12.12 Verify `/up` and the public health endpoint.

**Exit criteria:** a clean production-like environment passes tests, migrations, formatting, and builds.
