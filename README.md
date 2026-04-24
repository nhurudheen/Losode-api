# Losode Assessment API

A RESTful API builtby **FANIYI NURUDEEN OLUWAPELUMI** with **Laravel** and **MySQL**, featuring JWT authentication, Redis caching, and Swagger documentation.

---

## Setup Instructions

1. **Clone the repository** and install dependencies:
   ```bash
   composer install
   npm install
   ```

2. **Configure environment** — copy `.env.example` to `.env` and update your database and Redis credentials. The application API key is `30032026`.

3. **Run migrations and seed data:**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Start the application:**
   ```bash
   php artisan serve
   # or run everything at once with:
   npm run start
   ```

5. **Generate Swagger documentation:**
   ```bash
   php artisan l5-swagger:generate
   ```
   Then visit: `http://localhost:8000/api/documentation#/`

---

## Modules

**Authentication** — Vendor registration and login/logout using JWT.

**Vendor** — Authenticated vendors can create, read, update, and delete products, toggle product active/inactive status, and view their orders.

**User** — Authenticated users can list, fetch, search, and order products. Only active products are visible.

---

## Design Decisions & Assumptions

- **JWT** was used for stateless, token-based authorization across all protected routes.
- **Redis caching** and **pagination** were applied to product listings to optimize performance and manage data load.
- **Swagger (L5-Swagger)** provides interactive API documentation generated from code annotations.
- Vendors are assigned a vendor role upon registration; regular users have no vendor privileges.
- Inactive products are hidden from users but retained in the database.
- **Laravel** and **MySQL** were used as the core framework and database respectively.

---

## Contact

For any questions or enquiries, feel free to reach out:

📧 ifaniyioluwapelumi@gmail.com
