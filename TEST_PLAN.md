# TEST_PLAN.md

Run these tests on a local PHP/MySQL installation after importing `schema.sql` and running the one-time setup script. Record actual results in the Result column; the project has not been verified against a live database in the generation environment.

| ID | Test | Steps | Expected result | Result |
|---|---|---|---|---|
| T01 | Home page | Open the project URL | Home page and navigation render | Not run |
| T02 | Customer registration | Register with a valid name, email, and 8+ character password | Account created and user redirected to login | Not run |
| T03 | Duplicate email | Register a second account with the same email | Registration is rejected without duplicate account | Not run |
| T04 | Invalid login | Enter a wrong password | Generic login error; no session is created | Not run |
| T05 | Valid login | Sign in with a registered customer | Customer dashboard appears | Not run |
| T06 | Admin access control | Sign in as customer and open `?page=admin` | Access denied | Not run |
| T07 | Generate codes | As admin generate 3 codes worth 10 points each | Three unique readable codes shown once; hashes saved in DB | Not run |
| T08 | Claim valid code | As customer claim a generated code | Points balance increases by that code's value | Not run |
| T09 | Reuse claimed code | Submit the same code again or from another account | Rejected; no additional points | Not run |
| T10 | Invalid code | Submit a made-up code | Rejected; balance unchanged | Not run |
| T11 | Add reward | Admin creates a reward with title, description, and cost | Reward appears in catalogue | Not run |
| T12 | Insufficient points | Attempt a reward costing more than balance | Request rejected; no points deducted | Not run |
| T13 | Redeem reward | Customer with enough points requests a reward | Points deducted once; request is pending | Not run |
| T14 | Reject redemption | Admin marks a pending request rejected | Points refunded and ledger entry created | Not run |
| T15 | CSRF protection | Remove/change hidden `csrf` token and submit | Request rejected with HTTP 403 | Not run |
| T16 | Transaction consistency | Attempt a redemption with invalid reward ID | No points change or partial redemption | Not run |
| T17 | History | View customer history after claim and redemption | Point changes and request status are visible | Not run |
| T18 | Responsive layout | Open pages on desktop and narrow/mobile viewport | Content remains readable and tables can scroll | Not run |

## Syntax checks
Run `php -l index.php`, `php -l config.php`, `php -l includes/bootstrap.php`, and `php -l setup_admin.php`. Record the output and PHP version here before submission.
