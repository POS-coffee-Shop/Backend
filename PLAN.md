# Implementation Plan - POS Coffee Shop Backend

## 1. Plan Goals

Build the POS Coffee Shop Backend incrementally, starting with foundations and domain calculations, then adding transactional checkout and operational reporting. Each milestone must leave the application runnable and tested.

## 2. Architecture

Use a conventional Laravel application structure:

- **Routes:** thin endpoint definitions.
- **Controllers:** HTTP parsing, request validation, and response mapping.
- **Form Requests:** request validation and authorization.
- **Services:** checkout, pricing, inventory, shift, and report orchestration.
- **Actions/Domain classes:** isolated calculation rules for orders, totals, discounts, taxes, and refunds.
- **Models:** persistence and relationships.
- **Policies/Gates:** staff permissions.
- **Events and listeners:** optional audit and notification side effects.
- **Jobs:** background report, export, or notification work only.

Keep database transactions inside application services. Do not place financial mutations in controllers or model observers.

## 3. API and Domain Boundaries

### Public HTTP boundary

- `/api/v1/*` JSON routes.
- Consistent success and error payloads.
- Validation errors in a stable response shape.
- Idempotency support for checkout and refund operations.

### Application boundary

- Price calculations return integer minor units.
- Checkout validates catalog snapshots and availability.
- Inventory and payment mutations occur in the same transaction.
- Report queries are separate from mutation services.

### Persistence boundary

- Use migrations for every schema change.
- Use foreign keys and database constraints for referential integrity.
- Use row locks or conditional updates for stock-sensitive operations.
- Snapshot historical product, modifier, and tax values.

## 4. Proposed Data Model

### Staff and authorization

- `users`
- `roles`
- `role_user`

### Catalog

- `categories`
- `products`
- `modifier_groups`
- `modifier_options`
- `product_modifier_group`

### Sales

- `customers`
- `orders`
- `order_items`
- `order_item_modifiers`
- `discounts`
- `payments`
- `refunds`

### Operations

- `inventory_items`
- `inventory_movements`
- `shifts`
- `cash_movements`
- `audit_logs`

Foreign-key and snapshot relationships must be explicit in migrations and models.

## 5. Implementation Milestones

### Milestone 1 - Environment and API Foundation

- Confirm the local environment and database strategy.
- Decide and configure authentication.
- Add API exception and response conventions.
- Add role-based authorization.
- Replace default seed data with roles and a development administrator.
- Add smoke and health tests.
- Set production-safe environment defaults.

### Milestone 2 - Catalog and Staff

- Implement staff CRUD and role assignment.
- Implement categories and products.
- Implement modifiers and product-modifier associations.
- Add filtering, pagination, activation, and soft deactivation.
- Add policy tests and CRUD feature tests.
- Add factories and seeders for domain test data.

### Milestone 3 - Inventory and Customers

- Implement inventory items and movements.
- Implement adjustments and low-stock queries.
- Implement customer CRUD and search.
- Add inventory locking and negative-stock rules.
- Test every inventory movement type.

### Milestone 4 - Pricing and Checkout

- Implement product and modifier snapshots.
- Implement integer/decimal money calculations.
- Implement discounts and taxes.
- Implement order creation and state transitions.
- Implement payment and refund records.
- Implement idempotent, transactional checkout.
- Integrate inventory deductions with checkout.
- Test concurrency and rollback behavior.

### Milestone 5 - Shifts and Reports

- Implement shifts and cash movements.
- Implement close-shift reconciliation.
- Implement sales summary, product, and payment reports.
- Add date-range and timezone handling.
- Add report authorization and query bounds.

### Milestone 6 - Hardening and Release

- Add audit logging for privileged operations.
- Add rate limiting and security headers.
- Generate and review OpenAPI documentation.
- Run migrations from a clean database.
- Run full unit and feature tests.
- Run formatter and frontend build.
- Document deployment and backup procedures.

## 6. Recommended Technical Decisions

1. Use integer minor units for all persisted and calculated monetary values.
2. Use Laravel database transactions for all checkout, refund, and inventory mutations.
3. Use pessimistic row locks for order and inventory-sensitive records where supported.
4. Use Form Requests for validation and authorization.
5. Use Policies for role and ownership checks.
6. Use API Resources for stable response shapes.
7. Use factories and `RefreshDatabase` for tests.
8. Use queue-backed jobs only for work that is safely asynchronous.

## 7. Testing Strategy

### Unit tests

- Money and percentage calculation.
- Discount limits.
- Tax calculation.
- Inventory quantity updates.
- Shift variance calculation.
- State-transition rules.

### Feature tests

- Authentication and logout.
- Role authorization.
- Catalog CRUD.
- Checkout success and rollback.
- Idempotent checkout.
- Refund and cancellation authorization.
- Shift open, cash movement, and close.
- Report date ranges and summaries.

### Concurrency tests

- Two checkouts cannot oversell constrained inventory.
- Duplicate checkout keys return no duplicate order.
- Payment and inventory updates remain atomic.

### Regression checks

- Full migration rollback.
- Full database seed.
- Existing `/` route.
- Health route `/up`.
- Frontend assets build.

## 8. Suggested Delivery Sequence

1. API foundation and authentication.
2. Roles and staff.
3. Categories, products, and modifiers.
4. Customers and inventory.
5. Checkout and payments.
6. Refunds and cancellation.
7. Shifts.
8. Reports and audit.
9. Documentation and deployment hardening.

## 9. Risks and Mitigations

| Risk | Mitigation |
|---|---|
| Floating-point money errors | Use integer minor units or fixed-decimal values |
| Overselling | Lock inventory rows and revalidate within checkout transaction |
| Duplicate checkout | Require idempotency keys and enforce unique keys |
| Partial writes | Wrap order, payment, inventory, and refund mutations in transactions |
| Stale catalog prices | Snapshot product, modifier, and tax values on order creation |
| Unauthorized refunds | Enforce policies and log every privileged action |
| Report inconsistency | Establish refund semantics and calculate all report values server-side |
| Configuration drift | Keep environment examples and deployment documentation synchronized |

## 10. Definition of Done

A milestone is done only when:

- migrations and rollback behavior are complete,
- models, policies, services, and routes are implemented,
- API responses and validation are consistent,
- focused tests pass,
- the full relevant test suite passes,
- formatter and build checks pass,
- and documentation and OpenAPI definitions are updated.
