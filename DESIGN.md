# Design Notes – Bytown Bistro Website

This document explains how the site is structured, the design principles I applied, why I chose each approach, and the problems I ran into while building and testing it.

## 1. Architecture

```mermaid
flowchart LR
    V[Visitor] --> IDX["index.php<br/>specials + events"]
    V --> CON[contact.php<br/>newsletter form]
    CON -->|PDO prepared INSERT| DB[(MySQL)]
    A[Admin] --> LOG[login.php]
    LOG -->|password_verify| DB
    LOG -->|session| INT[internal.php]
    INT --> ML[mailing_list.php]
    ML -->|SELECT| DB
    H["helpers.php<br/>session, e(), require_admin"] -.-> CON & LOG & INT & ML
```

Each page is a PHP script that does its work in two steps:
1. **Handle the request:** validate the input, run any queries, and redirect if needed.
2. **Render the page** using the shared `header.php`, `menu.php`, and `footer.php`.

## 2. Design Principles Applied

### Separation of concerns
- **Shared layout:** the header, menu, and footer each live in one file, so a change to the navigation happens in one place.
- **Database connection:** `db_config.php` is the only file that knows how to connect.
- **Common helpers:** `helpers.php` holds the session setup, the `e()` escaping function, and `require_admin()`.
- **Event data:** the `EventItem` class keeps each event's data together instead of in loose variables.

### Handle the request before rendering, then redirect (Post/Redirect/Get)
Every page finishes its logic **before** printing any HTML. That's what lets `login.php` send a `Location:` redirect after a successful login. PHP can only send headers before any output has started, so a page that has already begun printing can't redirect.

### Secure by default
- **SQL injection:** every query uses **PDO prepared statements**, so user input is never pasted into SQL.
- **Cross-site scripting (XSS):** all dynamic output goes through `e()`, a wrapper around `htmlspecialchars`.
- **Passwords:** stored as **bcrypt hashes** with `password_hash` and checked with `password_verify`. The site never stores or compares plain-text passwords.
- **Session fixation:** the session ID is regenerated with `session_regenerate_id(true)` at login, so an attacker can't plant a session ID ahead of time.
- **Error messages:** the database error details go to the server log. Visitors only see a generic message, so the site never reveals its internal structure.

### Least privilege
The mailing list holds personal data (names, emails, and phone numbers), so `mailing_list.php` and `internal.php` both call `require_admin()`. The menu shows those links only to a signed-in admin. Before this change, anyone who knew the URL could see the whole list.

### Validation on both the client and the server
The HTML form uses `required`, `type="email"`, and `maxlength` to give instant feedback. The **server re-checks every field** anyway, because browser checks are easy to bypass:
- The email format is validated with `filter_var`.
- The phone number is checked with a pattern.
- The referral must be one of the allowed options.

If a submission fails, the form keeps what the visitor typed (a "sticky" form), so they only fix the field that was wrong.

### Let the database enforce the rules it owns
`emailAddress` and `userName` are `UNIQUE` in the schema. If a duplicate gets through, the code catches the database error code (SQLSTATE `23000`) and shows a friendly "already on the list" message. Because the database itself enforces the rule, two signups submitted at the same moment still can't both get in.

### Twelve-factor style configuration
The database connection settings come from **environment variables** (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`), with defaults that work in XAMPP. The same code can run locally, in a test, or on a host without editing any files.

## 3. Problems I Ran Into and How I Solved Them

### Login rejected the correct password
**Symptom:** with the right username and password, the login still said "Invalid username or password," and the form showed the username as `root`.
**Cause:** PHP's `require_once` runs the included file in the **same variable scope**. `login.php` read `$username` and `$password` from the form, then included `db_config.php`, which **overwrote both** with the database login (`root` and an empty password).
**Fix:** I gave the database settings their own names (`$dbUser`, `$dbPass`, and so on). **Lesson:** an included PHP file shares variables with the file that includes it, so give config values distinct names.

### Plain-text passwords
The original schema stored admin passwords as plain text and compared them directly in SQL. I changed the column to `PasswordHash` and moved the check into PHP with `password_verify`, which is also safe against timing attacks.

### Customer data was public
The mailing list page had no login check, so anyone could see every subscriber's email and phone number. I added the `require_admin()` guard and hid the link from visitors.

### Wrong day for the specials
**Symptom:** at 7 PM on a Thursday, the page showed "Friday's Specials."
**Cause:** PHP defaulted to UTC time.
**Fix:** I set `date_default_timezone_set("America/Toronto")` once in `helpers.php`.

### No database setup script
The project relied on a database that had been set up by hand. I wrote `schema.sql`, which creates both tables with sensible column sizes, the unique keys, and a demo admin account with a hashed password. Anyone can now set up the database with one command.

## 4. How I Tested It

I started a throwaway MariaDB server on a separate port, loaded `schema.sql`, ran the site on PHP's built-in server, and drove it with scripted HTTP requests (curl with a cookie jar):

| Area | Checks |
|---|---|
| Public pages | Home page renders with events |
| Newsletter | Valid signup saved; duplicate email rejected; missing and invalid fields each show the right error |
| Authentication | Wrong password rejected; correct password redirects to admin; login page redirects if already signed in; logout ends the session |
| Access control | Mailing list and admin pages redirect to login when signed out |
| XSS | A `<script>` name comes back escaped in the admin list |

## 5. What I Would Do Next

- Add CSRF tokens to the forms and rate-limit login attempts.
- Move the events into a database table with an admin page to manage them.
- Replace the fixed-width layout with a responsive one for mobile.
- Add PHPUnit tests and run them in GitHub Actions.
