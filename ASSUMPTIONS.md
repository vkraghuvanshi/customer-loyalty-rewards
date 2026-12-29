# ASSUMPTIONS.md

The assignment leaves some business rules open. This implementation uses the following assumptions and reasons.

1. **Customer accounts are required.** A customer must register with a unique email address and sign in before claiming codes or redeeming points. This gives the factory a stable account to credit.
2. **Product boxes contain one unique code.** The factory generates random codes and inserts only a SHA-256 hash into the database. The readable code is displayed once to the administrator for printing or packaging.
3. **A code is valid only once.** The database marks a code as claimed and stores the claiming customer and time. A transaction and row lock help prevent two simultaneous claims from both receiving points.
4. **Each code has a fixed point value.** The administrator chooses the points when generating a batch. The default is 10 points, but the admin can select another value.
5. **Only factory administrators manage the programme.** An admin can generate codes, add rewards, see dashboard counts, and change redemption statuses. Customers cannot access these routes.
6. **Rewards have a fixed points cost.** The admin defines the cost when creating a reward. Customers can redeem only active rewards and only if their balance is sufficient.
7. **Redemption points are deducted when requested.** The request begins as `pending`. If an administrator rejects it, the points are returned and a transaction is recorded. This avoids allowing customers to spend the same points twice while a request is waiting.
8. **The initial reward list is sample data.** The one-time setup script creates three example rewards. The factory can add its actual rewards in the admin panel.
9. **A rejection refunds points.** Moving a redemption away from `rejected` deducts the points again if the customer has enough points. This is a simple demo rule; a production system should define a stricter status transition policy.
10. **Codes do not independently prove a real sale.** A valid code is evidence that a code from the factory's generated batch was submitted, not definitive proof of purchase. Packaging controls and batch reconciliation are recommended.
11. **The database is MySQL/MariaDB.** PDO is used so queries are parameterized. The included schema creates the database and required tables.
12. **The demo is intended for local coursework.** It includes CSRF checks, prepared statements, hashed passwords, and transaction handling, but it is not a complete production deployment. HTTPS, rate limiting, security headers, hardened sessions, and audit logging should be added before real customer use.
13. **Admin setup is one-time.** `setup_admin.php` creates the demo admin and sample rewards only if that email does not already exist. It must be deleted after use.
14. **No external payment gateway is needed.** The assignment is a loyalty-points workflow and does not require customers to pay inside the app.
