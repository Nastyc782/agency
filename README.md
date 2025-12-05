## Digital Marketing Agency Web App

This workspace contains a **PHP backend API** and a **Java (Spring Boot) frontend** for your Digital Marketing Agency investment platform.

### Structure

- `backend-php/` – PHP REST API (authentication, packages, wallet, cron-style script)
- `frontend-java/` – Spring Boot app with Thymeleaf views that consume the PHP API

### Prerequisites

- PHP 8.1+ with PDO and OpenSSL extensions
- MySQL (or MariaDB)
- Java 17+
- Maven 3.8+

---

### 1. Backend (PHP)

1. Create a database (e.g. `dma_db`) and import `backend-php/db.sql`.
2. Copy `backend-php/config.example.php` to `backend-php/config.php` and adjust DB credentials.
3. From `backend-php` directory, start the PHP dev server:

```bash
php -S localhost:8000 -t public
```

The API will be available at `http://localhost:8000`.

Core endpoints implemented:

- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/user/dashboard` (requires Authorization: Bearer `<token>`)

You can extend more endpoints later (packages, deposits, withdrawals, admin, etc.).

---

### 2. Frontend (Java / Spring Boot)

1. Go to `frontend-java`:

```bash
cd frontend-java
mvn spring-boot:run
```

2. Open `http://localhost:8080/auth/login` in your browser.

3. The login form will call the PHP backend (`/api/auth/login`), store the JWT in the HTTP session, and redirect:

- Admin users → `/admin/dashboard` (stub)
- Normal users → `/user/dashboard`

From there, you can progressively enhance the UI and wire more API endpoints.

---

### 3. Next Steps

- Flesh out package purchase, deposits, withdrawals, referrals, and admin features in the PHP API.
- In the Java app, replace simple JSON strings with proper DTOs and views.
- Add security hardening, validation, and production-ready configs as you grow.


