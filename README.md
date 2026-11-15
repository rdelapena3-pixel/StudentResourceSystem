# Student Resource Management System — Role-Based Access Control (RBAC)

A Laravel web application for managing student organization equipment, venues, resource requests, and allocations, secured with server-side **Role-Based Access Control (RBAC)** using custom middleware.

---

## Roles & Access Control Matrix

| Role | Description | Allowed Routes & Actions | Restricted Routes & Actions |
| :--- | :--- | :--- | :--- |
| **Guest** *(Unauthenticated)* | Visitors not logged into the system | `GET /`, `GET /login`, `POST /login`, `GET /register`, `POST /register` | All `/admin/*` and `/user/*` routes (redirected to `/login`) |
| **User** *(Student)* | Regular student organization member (default role upon registration) | `/user/dashboard`, `/user/requests` (`GET`, `POST`, `DELETE`), `/user/allocations`, `POST /logout` | All `/admin/*` pages and state-changing actions (`403 Forbidden`) |
| **Admin** *(Administrator)* | System administrator with full management privileges | All `/admin/*` routes (`dashboard`, `organizations`, `resources`, `requests`, `allocations`, `reports`) and shared `/user/*` routes | None |

---

## RBAC Architecture & Implementation

1. **Database Schema (`database/migrations/*_add_role_to_users_table.php`)**
   - Added a `role` string column to the `users` table with a default value of `'user'`.
   - New accounts created via `/register` are automatically assigned the `'user'` role server-side in `RegisteredUserController` to prevent privilege escalation.

2. **Custom Role Middleware (`app/Http/Middleware/CheckRole.php`)**
   - Implemented a reusable variadic middleware (`string ...$roles`) that checks:
     1. Whether the request has an authenticated user (`$request->user()`), redirecting guests to `login`.
     2. Whether `$request->user()->role` matches the allowed roles for the route, returning an HTTP **`403 Forbidden`** response (`abort(403, 'Unauthorized access.')`) if unauthorized.

3. **Middleware Registration (`bootstrap/app.php`)**
   - Registered `CheckRole::class` under the `'role'` alias inside `withMiddleware()`.

4. **Server-Side Route Protection (`routes/web.php`)**
   - **Admin Group (`['auth', 'role:admin']`)**: Protects all `/admin/*` `GET`, `POST`, `PUT/PATCH`, and `DELETE` endpoints across `DashboardController`, `OrganizationsController`, `ResourceController`, `RequestController`, `AllocationController`, and `ReportController`.
   - **User Group (`['auth', 'role:admin,user']`)**: Protects `/user/dashboard`, `/user/requests`, and `/user/allocations`.

5. **Native Authentication (`app/Http/Controllers/AuthController.php`)**
   - Uses `Auth::attempt()` with session regeneration (`$request->session()->regenerate()`) and redirects authenticated users to `admin.dashboard` or `user.dashboard` based on their server-side database role.

---

## Local Setup Instructions

1. **Clone the repository and install dependencies**
   ```bash
   git clone <your-repository-url>
   cd StudentResourceSystem
   composer install
