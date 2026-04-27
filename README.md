# CRM Custom Fields — Senior Full Stack Engineer Assignment

A Laravel-based system that allows CRM users to extend the data model of core entities (Customers, Projects, Appointments) with custom fields — without requiring schema migrations for each new field.

---

## Table of Contents

1. [Design Choices](#design-choices)
2. [Assumptions](#assumptions)
3. [Setup Instructions](#setup-instructions)
4. [API Endpoint Reference](#api-endpoint-reference)
5. [Example Request / Response Payloads](#example-request--response-payloads)
6. [Searching & Filtering by Custom Fields](#searching--filtering-by-custom-fields)
7. [Next Steps & Potential Improvements](#next-steps--potential-improvements)
8. [System Limitations](#system-limitations)

---

## Design Choices

### 1. EAV (Entity–Attribute–Value) Pattern

The core challenge is letting users define arbitrary fields on existing entities without touching the database schema each time. The chosen approach uses two tables:

- **`custom_field_schemas`** — defines what fields exist (name, type, validation rules, options)
- **`custom_field_values`** — stores the actual values per entity

**Why EAV over JSON columns?**

| Concern | EAV | JSON column |
|---|---|---|
| Filtering / search | `WHERE` on a row — indexable | Requires JSON path operators, harder to index |
| Type-level validation | Enforced in service layer per schema | No schema to validate against |
| Listing all fields for an entity type | Simple query on `custom_field_schemas` | No centralised schema |
| Multi-tenant isolation | `entity_type` column | Same |

A JSON column per entity (`customers.custom_data`) is simpler but makes filtering, validation, and schema evolution harder. For this use case, where searchability is a first-class requirement, EAV is the right trade-off.

### 2. Schema-Driven Validation

Each schema row carries `field_type` (`text`, `select`, `number`, `boolean`, `date`), `options` (JSON array for select fields), `is_required`, and `is_searchable`. When a value is submitted, the service layer validates it against these rules **before** writing — numbers must be numeric, dates must match `Y-m-d`, select values must be in the defined options list.

### 3. Repository Pattern + Service Layer

Every entity follows the same three-layer stack:

```
Controller  →  Service  →  Repository  →  Eloquent Model
```

- **Controller**: HTTP boundary only — validates the request shape, calls the service, returns JSON
- **Service**: business logic (type enforcement, cross-field validation, entity existence checks)
- **Repository**: all database access, injected via an interface (swappable for testing)

### 4. Generic Custom-Field-Value Endpoint

Rather than duplicating controllers per entity type, a single controller handles all entity types via a URL parameter:

```
POST /api/v1/{entityType}/{entityId}/custom-field-values
```

A route constraint enforces `entityType ∈ {customers, projects, appointments}`. The service maps the plural URL segment to the singular value stored in the database (`customers → customer`).

### 5. `is_searchable` Flag

Custom field filtering uses `whereHas` subqueries. To signal which fields are intended for search (and should be indexed), each schema carries an `is_searchable` flag. The repository silently ignores filter requests for non-searchable fields — preventing unindexed full-table scans.

### 6. Upsert Semantics

Setting a custom value is idempotent — `POST` either creates or updates the value for that `(schema_id, entity_type, entity_id)` triple. Callers do not need to check whether a value already exists.

---

## Assumptions

1. **Authentication is out of scope** for this sample — all endpoints return `authorize() → true`.
2. **The B2B "company" use case** (one company linked to many customers) is best modelled as a first-class `companies` table with a `company_id` FK on `customers`, not as an EAV field. It requires relational integrity and deduplication logic. Architecturally straightforward but intentionally left as a next step.
3. **Values are stored as strings.** Type coercion (casting a number back to `int`) happens at the application layer when reading.
4. **Select options** are a flat JSON string array: `["within a month", "2-3 months", "> 3 months"]`.
5. Pagination defaults to **10 records per page**.

---

## Setup Instructions

### Requirements
- PHP 8.2+
- Composer
- MySQL 8+

### Steps

```bash
# 1. Clone the repository
git clone <repo-url>
cd new-task

# 2. Install dependencies
composer install

# 3. Copy environment file and configure your database
cp .env.example .env
# Edit .env: set DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 4. Generate application key
php artisan key:generate

# 5. Run migrations
php artisan migrate

# 6. Start the development server
php artisan serve
```

The API is then available at `http://localhost:8000/api/v1/`.

---

## Database Schema

```
customers
  id, name, email (unique), phone, timestamps

projects
  id, customer_id (FK→customers), title, description, status, timestamps

services
  id, name (unique), description, timestamps

appointments
  id, project_id (FK→projects), service_id (FK→services),
  scheduled_at, status, notes, timestamps

custom_field_schemas
  id, entity_type (enum: customer|project|appointment),
  field_key, field_type (enum: text|select|date|number|boolean),
  label, options (JSON), is_required, is_searchable, timestamps
  UNIQUE (entity_type, field_key)

custom_field_values
  id, schema_id (FK→custom_field_schemas, cascade),
  entity_type, entity_id, value (text), timestamps
  UNIQUE (schema_id, entity_type, entity_id)
```

---

## API Endpoint Reference

Base URL: `http://localhost:8000/api/v1`

### Services (service catalog)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/services` | List all services (paginated) |
| POST | `/services` | Create a service |
| GET | `/services/{id}` | Show a service |
| PUT | `/services/{id}` | Update a service |
| DELETE | `/services/{id}` | Delete a service |

**Body fields:**

| Field | Type | Rules |
|-------|------|-------|
| `name` | string | required, max:255, unique |
| `description` | string | nullable |

---

### Customers

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/customers` | List — supports `?name=&email=&custom_fields[key]=value` |
| POST | `/customers` | Create a customer |
| GET | `/customers/{id}` | Show customer (includes custom field values) |
| PUT | `/customers/{id}` | Update a customer |
| DELETE | `/customers/{id}` | Delete a customer |

**Body fields:**

| Field | Type | Rules |
|-------|------|-------|
| `name` | string | required, max:255 |
| `email` | string | required, email, unique |
| `phone` | string | nullable, max:50 |

---

### Projects

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/projects` | List — supports `?customer_id=&status=&title=&custom_fields[key]=value` |
| POST | `/projects` | Create a project |
| GET | `/projects/{id}` | Show project (includes custom field values) |
| PUT | `/projects/{id}` | Update a project |
| DELETE | `/projects/{id}` | Delete a project |

**Body fields:**

| Field | Type | Rules |
|-------|------|-------|
| `customer_id` | integer | required, exists:customers |
| `title` | string | required, max:255 |
| `description` | string | nullable |
| `status` | string | nullable, in:`active`,`inactive`,`completed` |

---

### Appointments

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/appointments` | List — supports `?project_id=&service_id=&status=&scheduled_from=&scheduled_to=&custom_fields[key]=value` |
| POST | `/appointments` | Create an appointment |
| GET | `/appointments/{id}` | Show appointment (includes custom field values) |
| PUT | `/appointments/{id}` | Update an appointment |
| DELETE | `/appointments/{id}` | Delete an appointment |

**Body fields:**

| Field | Type | Rules |
|-------|------|-------|
| `project_id` | integer | required, exists:projects |
| `service_id` | integer | required, exists:services |
| `scheduled_at` | datetime | required, valid date |
| `status` | string | nullable, in:`pending`,`confirmed`,`completed`,`cancelled` |
| `notes` | string | nullable, max:2000 |

---

### Custom Field Schemas

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/custom-field-schemas` | List all schemas (paginated) |
| POST | `/custom-field-schemas` | Define a new custom field |
| GET | `/custom-field-schemas/{id}` | Show a schema |
| PUT | `/custom-field-schemas/{id}` | Update a schema |
| DELETE | `/custom-field-schemas/{id}` | Delete a schema (cascades to all values) |

**Body fields:**

| Field | Type | Rules |
|-------|------|-------|
| `entity_type` | string | required, in:`customer`,`project`,`appointment` |
| `field_key` | string | required, alpha_dash, max:255, unique per entity_type |
| `field_type` | string | required, in:`text`,`select`,`date`,`number`,`boolean` |
| `label` | string | required, max:255 |
| `options` | array | required when `field_type=select` |
| `is_required` | boolean | nullable, default false |
| `is_searchable` | boolean | nullable, default false |

---

### Custom Field Values

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/{entityType}/{entityId}/custom-field-values` | List all custom values on an entity |
| POST | `/{entityType}/{entityId}/custom-field-values` | Set (create or update) a custom value |

`entityType` must be one of: `customers`, `projects`, `appointments`.

**Body fields (POST):**

| Field | Type | Rules |
|-------|------|-------|
| `schema_id` | integer | required, exists:custom_field_schemas |
| `value` | string | nullable, max:1000 |

---

## Example Request / Response Payloads

### Use Case 1 — Add an urgency select field to Projects

**Step 1: Define the schema**

```http
POST /api/v1/custom-field-schemas
Content-Type: application/json

{
  "entity_type": "project",
  "field_key": "urgency",
  "field_type": "select",
  "label": "Urgency",
  "options": ["within a month", "2-3 months", "> 3 months"],
  "is_required": false,
  "is_searchable": true
}
```

Response `201`:
```json
{
  "message": "Custom field created successfully.",
  "data": {
    "id": 1,
    "entity_type": "project",
    "field_key": "urgency",
    "field_type": "select",
    "label": "Urgency",
    "options": ["within a month", "2-3 months", "> 3 months"],
    "is_required": false,
    "is_searchable": true,
    "created_at": "2026-04-27T12:00:00.000000Z",
    "updated_at": "2026-04-27T12:00:00.000000Z"
  }
}
```

**Step 2: Set the urgency on project #5**

```http
POST /api/v1/projects/5/custom-field-values
Content-Type: application/json

{
  "schema_id": 1,
  "value": "within a month"
}
```

Response `201`:
```json
{
  "message": "Custom field value saved successfully.",
  "data": {
    "id": 12,
    "schema_id": 1,
    "entity_type": "project",
    "entity_id": 5,
    "value": "within a month",
    "schema": {
      "id": 1,
      "field_key": "urgency",
      "label": "Urgency",
      "field_type": "select",
      "options": ["within a month", "2-3 months", "> 3 months"]
    }
  }
}
```

**Validation error — invalid select option:**

```http
POST /api/v1/projects/5/custom-field-values
Content-Type: application/json

{ "schema_id": 1, "value": "next year" }
```

Response `422`:
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "value": ["Invalid option. Allowed values: within a month, 2-3 months, > 3 months"]
  }
}
```

---

### Use Case 2 — Add an address text field to Customers

**Step 1: Define the schema**

```http
POST /api/v1/custom-field-schemas
Content-Type: application/json

{
  "entity_type": "customer",
  "field_key": "address",
  "field_type": "text",
  "label": "Address",
  "is_required": false,
  "is_searchable": false
}
```

**Step 2: Set the address on customer #3**

```http
POST /api/v1/customers/3/custom-field-values
Content-Type: application/json

{
  "schema_id": 2,
  "value": "123 Main St, Berlin, Germany"
}
```

**Step 3: Show the customer — custom values included automatically**

```http
GET /api/v1/customers/3
```

Response `200`:
```json
{
  "id": 3,
  "name": "Acme GmbH",
  "email": "contact@acme.de",
  "phone": "+49 30 12345",
  "created_at": "2026-04-27T10:00:00.000000Z",
  "updated_at": "2026-04-27T10:00:00.000000Z",
  "custom_field_values": [
    {
      "id": 4,
      "schema_id": 2,
      "entity_type": "customer",
      "entity_id": 3,
      "value": "123 Main St, Berlin, Germany",
      "schema": {
        "id": 2,
        "field_key": "address",
        "label": "Address",
        "field_type": "text"
      }
    }
  ]
}
```

---

### Use Case 3 — Create a full booking flow

```http
# 1. Create a customer
POST /api/v1/customers
{ "name": "Jane Doe", "email": "jane@example.com", "phone": "+49 170 000000" }

# 2. Create a project for that customer
POST /api/v1/projects
{ "customer_id": 1, "title": "Kitchen Renovation", "status": "active" }

# 3. Create a service type
POST /api/v1/services
{ "name": "Plumbing Consultation", "description": "Initial on-site assessment" }

# 4. Book an appointment
POST /api/v1/appointments
{
  "project_id": 1,
  "service_id": 1,
  "scheduled_at": "2026-05-10 09:00:00",
  "status": "pending",
  "notes": "Bring pipe diagrams"
}
```

---

## Searching & Filtering by Custom Fields

Only fields with `is_searchable: true` are eligible for filtering. Non-searchable fields are silently ignored to prevent unindexed full-table scans.

```http
# Filter projects by urgency
GET /api/v1/projects?custom_fields[urgency]=within+a+month

# Combine custom field filter with standard filter
GET /api/v1/projects?status=active&custom_fields[urgency]=within+a+month

# Filter customers by a custom region field
GET /api/v1/customers?custom_fields[region]=north

# Filter appointments with date range + custom field
GET /api/v1/appointments?scheduled_from=2026-05-01&scheduled_to=2026-05-31&custom_fields[priority]=high
```

---

## Next Steps & Potential Improvements

### 1. B2B Company Entity
Model shared company information as a first-class `companies` table with `company_id` on `customers`. This needs relational integrity and deduplication logic — it is not a custom field.

### 2. Database Indexes for Custom Field Search
Add a compound index to make `whereHas` subqueries efficient:

```sql
ALTER TABLE custom_field_values
  ADD INDEX idx_cfv_search (entity_type, entity_id, schema_id, value(191));
```

The `is_searchable` flag is the application-level hint for which schemas should have dedicated indexes.

### 3. Schema Caching
`custom_field_schemas` is read on every value write for validation. Cache the schema by ID in Redis with a short TTL; bust the cache on schema update/delete.

### 4. Authentication & Multi-tenancy
Add Sanctum token middleware to all `v1` routes. For a multi-tenant CRM, add `tenant_id` to schemas and values and scope all queries accordingly.

### 5. Soft Deletes
Deleting a schema currently cascades to all values. In production, soft-delete schemas so historical data and audit trails are preserved.

### 6. Retroactive Validation
Changing a schema's `options` or `is_required` does not retroactively validate existing values. A background job should re-validate and flag stale values on schema change.

### 7. Value Versioning / Audit Log
Track who changed a custom field value and when. A `custom_field_value_history` table with `changed_by`, `old_value`, `new_value`, `changed_at` satisfies compliance requirements.

### 8. Typed Value Columns
Range queries (`number > 100`, `date between X and Y`) require typed storage. Add `value_text`, `value_number`, `value_date` columns and write to the correct one based on `field_type`.

### 9. Bulk Value Upsert
Setting 10 custom fields on one entity currently requires 10 requests. A `POST /{entityType}/{entityId}/custom-field-values/bulk` endpoint accepting an array of `{schema_id, value}` pairs would solve this.

---

## System Limitations

| Limitation | Impact | Mitigation |
|---|---|---|
| All values stored as text | No DB-level range queries on numbers/dates | Typed columns (Next Step #8) |
| EAV makes deep joins expensive | Reports filtering 3+ custom fields can be slow | Materialised views or Elasticsearch |
| No schema versioning | Renaming `field_key` breaks existing API consumers | Treat `field_key` as immutable; use `label` for display |
| `is_searchable` is advisory | Developers can set it without creating the index | Enforce via migration job when `is_searchable` toggled on |
| No bulk value upsert | 10 fields = 10 requests | Add bulk endpoint (Next Step #9) |
| Schema changes are not retroactive | Existing values may violate updated options | Background re-validation job on schema mutation |
