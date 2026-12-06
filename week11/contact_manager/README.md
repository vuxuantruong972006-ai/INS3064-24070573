# Homework 11 — Contact Manager MVC

Student: Vu Xuan Truong — 24070573

## Setup
1. Start Apache and MySQL in XAMPP (PHP 8.0+ with pdo_mysql and mbstring).
2. Back up the Homework 10 folder and place this contact_manager folder in C:/xampp/htdocs/INS3064/.
3. Reuse the contact_manager database from Homework 10. If missing, import setup.sql in phpMyAdmin. The setup does not drop existing records.
4. Check config/database.php for the local connection settings (default root, empty password, port 3306). Do not commit real credentials.
5. Open http://localhost/INS3064/contact_manager/ (redirects to public/index.php).

## Architecture
- Database: singleton PDO connection; front controller verifies that repeated calls return the same connection.
- Model: abstract base class with protected PDO connection; ContactModel contains all prepared database queries.
- Controller: validates input and CSRF tokens, calls the model and selects views.
- Views: shared layout, contact list, create/edit form and delete confirmation.
- Router: allow-listed request method and route mapping. Classes load with spl_autoload_register.
- public/index.php: single front controller. Root index.php redirects to it for XAMPP convenience.

## Routes
| Method | Route | Action |
| --- | --- | --- |
| GET | / | List and search |
| GET | /create | Create form |
| POST | /store | Insert contact |
| GET | /edit&id=1 | Edit form |
| POST | /update&id=1 | Save changes |
| GET | /delete&id=1 | Confirm deletion |
| POST | /delete&id=1 | Delete contact |

Use query-string routes, e.g. `public/index.php?route=/edit&id=1`. Replace 1 with an existing contact ID.

## Test checklist
- List, search, sort and total count.
- Add contact, duplicate email validation, edit contact and delete with confirmation.
- Verify missing ID returns 404 and flash messages appear only once.
- Test singleton connection check on startup, then list, create, edit and delete routes.
