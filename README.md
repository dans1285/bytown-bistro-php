# Bytown Bistro – Restaurant Website (PHP & MySQL)

A small dynamic website for a fictional Ottawa restaurant. Visitors can browse the specials and upcoming events and sign up for the newsletter. Staff log in to a protected admin area to view the mailing list.

**[Design notes: principles, decisions, and problems solved](DESIGN.md)**

![Home page](docs/index.png)

## Features

- **Dynamic home page:** shows the specials for the current day, and lists upcoming events built from a small `EventItem` PHP class.
- **Newsletter signup:**
  - Checks every field on the server and keeps the entered values when something is wrong.
  - Rejects invalid emails, phone numbers, and referral choices.
  - Stops duplicate emails and usernames with unique database keys.
- **Admin login:**
  - Passwords are stored as bcrypt hashes and checked with `password_verify`.
  - The session ID is regenerated on login.
  - The admin pages redirect to the login page when nobody is signed in.
- **Private mailing list:** subscriber names, emails, and phone numbers are visible only to logged-in admins.
- **Safe database access:** every query is a PDO prepared statement, and all output is escaped with `htmlspecialchars` to block cross-site scripting (XSS).

![Contact page](docs/contact.png)

## Tech

PHP 8, MySQL / MariaDB (PDO), HTML5, and CSS.

## Project Layout

| File | Purpose |
|------|---------|
| `index.php` | Home page with daily specials and upcoming events |
| `contact.php` | Contact details and the newsletter signup form, including its validation |
| `login.php` / `logout.php` | Admin sign-in and sign-out |
| `internal.php` | Admin dashboard (login required) |
| `mailing_list.php` | Subscriber list (login required) |
| `class_lib.php` | `EventItem` class |
| `helpers.php` | Session start, the `e()` output-escaping helper, and the admin check |
| `db_config.php` | PDO connection; settings come from environment variables |
| `header.php`, `menu.php`, `footer.php` | Shared page layout |
| `schema.sql` | Creates the database, the tables, and a demo admin account |

## Running Locally

1. Install PHP 8 and MySQL or MariaDB (XAMPP works).
2. Create the database:
   ```bash
   mysql -u root < schema.sql
   ```
3. Start the site from the project folder:
   ```bash
   php -S localhost:8000
   ```
4. Open http://localhost:8000. To reach the admin area, sign in with the demo account **admin / bistro2026**.

By default the site connects to `localhost:3306` as `root` with no password. To use a different database, set the `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables.

## Testing

I tested the site against a local MariaDB server with scripted HTTP requests:

- **Home page:** renders with the events listed.
- **Signup:** a valid signup is saved, a duplicate email is rejected, and missing or invalid fields each show the right error.
- **Login:** a wrong password is rejected, a correct password signs in, and the login page redirects you if you're already signed in.
- **Protected pages:** blocked when logged out, and still blocked after logging out.
- **XSS:** a name containing a `<script>` tag shows up escaped in the admin list.
