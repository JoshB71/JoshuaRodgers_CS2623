# CS2623 Final Project — Personal Task / Project Tracker

A PHP/MySQL web application featuring registration, login, session authentication, task creation, editing, deletion, status/priority filters, title search, category selection, and due-date warnings.

## Two editions — IMPORTANT

- `FinalProject_PHP8` implements the PDF's PHP 8 syntax and grading features. Run locally using XAMPP PHP 8, or on an actual PHP 8 host.
- `FinalProject_Apollo_PHP5` has equivalent core functionality implemented with PHP 5.5-compatible syntax for the Apollo server described by the instructor.
- **These are not the same runtime.** The PDF asks for PHP 8 features in all PHP files, which PHP 5.5 cannot parse. The Apollo edition necessarily omits PHP 8-only syntax. Confirm grading expectations with instructor when possible.
- Do NOT upload both folders into the same server folder. Deploy the *contents* of the Apollo edition into `/FinalProject/` on Apollo.

## Local setup using XAMPP

1. Start Apache and MySQL in XAMPP.
2. In phpMyAdmin (`http://localhost/phpmyadmin`), create database `cs2623_final` (utf8mb4 preferred).
3. Select the database → Import → choose `sql/schema.sql` → Go.
4. Copy the **contents** of `FinalProject_PHP8` to `C:\\xampp\\htdocs\\FinalProject\\`.
5. Open `http://localhost/FinalProject/` and register a test account.
6. Try: log in → add task → search/filter → edit → delete → log out.

## Apollo setup using FileZilla

1. Get your instructor-provided **Apollo MySQL** user, password, and database name. These are NOT necessarily your Apollo FTP credentials.
2. Upload the **contents** of `FinalProject_Apollo_PHP5` to your `FinalProject` folder on Apollo via FileZilla.
3. Copy `db_credentials.example.php` to `db_credentials.php` **in that Apollo folder** and fill in the real database values. Do not commit this file to GitHub.
4. Upload the provided `db_import.php` temporarily from the package's `_tools/` folder into `FinalProject/`. Visit `http://apollo.occc.edu/YOUR_USERNAME/FinalProject/db_import.php` (adjust according to your actual Apollo URL), enter the credentials and database name, and select `sql/schema.sql` or your exported `.sql` file.
5. **Delete `db_import.php` from Apollo** immediately after successful import.
6. Open `http://apollo.occc.edu/YOUR_USERNAME/FinalProject/` (replace with actual validated Apollo address) and test register → login → add → edit → delete → logout.
7. If `Database unavailable` appears, verify credentials and whether Apache has the `pdo_mysql` extension. If PHP syntax errors appear, check you uploaded Apollo edition and not PHP8 edition.

## Moodle submission

Insert your VERIFIED Apollo URL using a link that opens a new window: `<a href="http://apollo.occc.edu/.../FinalProject/" target="_blank" rel="noopener noreferrer">CS2623 Final Project</a>`. Substitute the actual user-specific URL and test it. Upload files to Apollo **before** saving the Moodle link. Do not invent an Apollo URL.

## GitHub

Push the `FinalProject_PHP8` application and README, SQL schema, and your genuine `COPILOT_NOTES.md` to your course repo in at least five meaningful commits. Do not push secrets, database dumps containing accounts, or Apache log files. Ensure the correct folder is linked from the repo README.

## Security design

- PDO named placeholders for every SQL operation; no SQL user data concatenated.
- Escaped text and values; session regeneration after authentication; CSRF protection for write actions (including a PHP 5.5-compatible constant-time comparison fallback).
- Ownership restriction on read/update/delete; `filter_input()` for GET/POST.
- Password hashes stored in `users.password_hash`.
- Exceptions logged on server, generic errors shown to user.

## Known grading/deployment conflict

The 9-page rubric demands `declare(strict_types=1)` in every PHP file, plus PHP 8 `match`, `str_contains`, nullsafe, arrow functions, named arguments, and union catch. Apollo is described by the instructor as PHP 5.x. No one codebase can meet both syntactic requirements at runtime on PHP 5.5. Local PHP8 edition meets those PHP8 requirements; Apollo PHP5 edition enables a live working demonstration but cannot demonstrate PHP8 syntax on Apache there.

## Test checklist

- Register valid account; reject bad username/email/password and duplicate username/email.
- Login correctly; wrong password gives generic failure; logout and direct access to dashboard should redirect.
- Create tasks across categories, priorities, statuses, and dates. Check task count.
- Edit task and verify updated values. Verify delete requires confirmation.
- Filter priority/status; search by title; reset filters.
- Overdue task is highlighted using America/Chicago timezone.
- In a second browser/session, verify users cannot edit/delete others' tasks by guessing IDs.
- Validate generated HTML with `https://validator.w3.org/nu/` and CSS with `https://jigsaw.w3.org/css-validator/`; visually check Chrome, Firefox, Edge.
- Inspect all links, include files, Apollo database connectivity, and remove importer.
