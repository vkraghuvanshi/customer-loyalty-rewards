# AI_LOG.md

This log records representative AI-assisted design and implementation decisions for the assignment. It should be updated with the student's actual prompts, observations, and edits before submission; do not claim an AI interaction happened unless it did.

## Interaction 1: Convert the assignment into a feature list
- **Prompt/goal:** Build a customer loyalty rewards system for a factory that sells products in boxes.
- **Decision:** Customer account, one-time product code, points ledger, reward catalogue, redemption workflow, and factory admin panel.
- **Why:** These features map directly to the assignment's purchase proof, fraud prevention, and owner monitoring requirements.

## Interaction 2: Select the stack
- **Prompt/goal:** Implement the application in PHP.
- **Decision:** PHP 8+, MySQL/MariaDB, PDO, HTML, CSS.
- **Why:** PHP/MySQL is straightforward to run with XAMPP and is suitable for a server-rendered coursework project.

## Interaction 3: Prevent password disclosure
- **Prompt/goal:** Implement account login and registration.
- **Decision:** Use `password_hash()` and `password_verify()` instead of storing plain-text passwords.
- **Verification:** Review the user table and confirm the password field is a hash, not the submitted password.

## Interaction 4: Prevent code reuse
- **Prompt/goal:** Design a product-code claim workflow.
- **Decision:** Generate random codes, store only SHA-256 hashes, enforce a unique database constraint, and mark each code claimed in a transaction.
- **Verification:** Claim the same code from two accounts and confirm only the first claim can award points.

## Interaction 5: Prevent unsafe SQL construction
- **Prompt/goal:** Connect PHP pages to MySQL.
- **Decision:** Use PDO prepared statements for user-provided values.
- **Verification:** Inspect queries involving email, code, reward ID, and redemption status to ensure inputs are bound as parameters.

## Interaction 6: Prevent forged form submissions
- **Prompt/goal:** Add protection to forms that change data.
- **Decision:** Include a session CSRF token in POST forms and verify it before processing.
- **Verification:** Submit a form with a missing or incorrect token and confirm the request is rejected.

## Interaction 7: Avoid double-spending points
- **Prompt/goal:** Redeem rewards safely.
- **Decision:** Lock the customer and reward rows and deduct points within a database transaction.
- **Verification:** Try redeeming a reward costing more points than the current balance and confirm no redemption is created.

## Interaction 8: Review an implementation limitation
- **Issue to review:** The application does not include login rate limiting, account lockout, or a full password-change workflow.
- **Resolution/documentation:** Record these as production limitations in README.md and ASSUMPTIONS.md rather than claiming the application is production-ready.

## AI error review records to complete before submission
The assignment specifically asks for at least two cases where AI was wrong, how the error was noticed, and how it was fixed. Add real examples from your own testing here. Suggested format:

### Error case A
- **AI suggestion or output:** [Paste the actual incorrect suggestion.]
- **How I noticed:** [Record the failing test or mismatch you observed.]
- **Fix I made:** [Describe the code or design change and retest result.]

### Error case B
- **AI suggestion or output:** [Paste the actual incorrect suggestion.]
- **How I noticed:** [Record the failing test or mismatch you observed.]
- **Fix I made:** [Describe the code or design change and retest result.]

Do not invent these two cases. Fill them after running the app and reviewing the AI-assisted code yourself.
