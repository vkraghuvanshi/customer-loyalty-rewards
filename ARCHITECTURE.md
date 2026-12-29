# ARCHITECTURE.md

## Stack and reasons
- **PHP 8+:** server-side request handling and session-based authentication; works in common XAMPP installations.
- **MySQL/MariaDB:** relational storage for users, codes, rewards, redemptions, and point transactions.
- **PDO:** prepared statements and transaction support.
- **HTML/CSS:** server-rendered pages with a responsive layout and no frontend build step.

## Main data model
- `users`: account identity, role, password hash, current points balance.
- `product_codes`: unique SHA-256 code hash, points value, claim state, claimant and timestamp.
- `rewards`: title, description, point cost, active state.
- `redemptions`: customer reward request, point cost snapshot, status and timestamps.
- `point_transactions`: append-only record of point changes and reasons.

## Request flow
1. Browser requests `index.php?page=...`.
2. `includes/bootstrap.php` starts the session, connects to MySQL using PDO, and defines common helpers.
3. For POST requests, the CSRF token is verified before the action runs.
4. The route checks authentication and, for management routes, administrator role.
5. Prepared SQL statements perform changes. Claims and redemptions use transactions to keep points and status updates consistent.
6. The app redirects after a successful POST to avoid accidental repeat submission on refresh.

## Diagram
```mermaid
flowchart TD
    A[Customer or Factory Admin] --> B[Browser: HTML and CSS]
    B --> C[index.php route handler]
    C --> D[Session and CSRF checks]
    D --> E[Authentication and role checks]
    E --> F[PDO prepared statements]
    F --> G[(MySQL / MariaDB)]
    G --> H[Users, Product Codes, Rewards]
    G --> I[Redemptions and Point Transactions]
```

## Security decisions
- Passwords are stored as PHP password hashes.
- Product codes are shown once and only hashes are stored.
- Prepared statements are used for variable values.
- CSRF tokens are checked on POST actions.
- Admin routes verify the authenticated role.
- Points are adjusted inside transactions and recorded in a transaction ledger.

## Known design trade-offs
The application is a small server-rendered coursework project. Routing and view generation share `index.php` to reduce setup complexity. A larger application should separate controllers, templates, and services, add automated integration tests, set hardened session-cookie options, add rate limiting, and keep a more detailed admin audit log.
