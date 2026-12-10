# Online School Event Management System

**Student:** UMUHIRE SANDRINE 
**Reg No:** 224015881
**Repo name:** `BIT-Y3-G1-224015881-SchoolEvents`
**Stack:** Vanilla PHP 8 (MVC, PDO), MySQL, HTML5, CSS3 (lavender theme), JavaScript (Fetch/AJAX)

## Demo Video
Watch the demonstration of the Online School Event Management System:
https://drive.google.com/file/d/1MNW54ANA9-g0R3ueVBW04LTSyG7wCNq9/view?usp=sharing


Schools publish events; students register, RSVP and view their personal schedule.


## Features
- Registration / login with `password_hash()` and `password_verify()`
- Roles: `admin`, `school`, `student`
- Public home page introducing the platform
- Full CRUD on **all 4 entities** (users, schools, events, rsvps)
- School and admin RSVP dashboard for viewing and removing student RSVPs
- Live event search + one-click RSVP through a JSON API (Fetch)
- Responsive lavender UI (mobile menu, scrollable tables)
- Security: prepared statements (PDO), `htmlspecialchars()` on all output, CSRF tokens, server-side validation, session ID regeneration, role checks

## Folder structure
```
schema.sql / seed.sql
app/
  config.php            DB credentials
  bootstrap.php         session + autoload
  core/                 Database.php (PDO), helpers.php (e(), CSRF, flash, auth)
  models/               User, School, Event, Rsvp
  controllers/          Auth, Event, School, Rsvp, User, Api
  views/                layout, auth, events, schools, rsvps, users, errors
public/                 web root
  index.php             front controller
  assets/css/style.css  lavender theme
  assets/js/app.js      validation, live search, RSVP via Fetch
```

## Setup
1. Install PHP 8.0+ and MySQL/MariaDB (or XAMPP/WAMP).
2. Import the database:
   ```bash
   mysql -u root -p < schema.sql
   mysql -u root -p < seed.sql
   ```
   (or import both files with phpMyAdmin, `schema.sql` first)
3. Edit **DB credentials** in `app/config.php`:
   ```php
   const DB_HOST = 'localhost';
   const DB_NAME = 'school_events';
   const DB_USER = 'root';
   const DB_PASS = '';
   ```
4. Start the app:
   ```bash
   php -S localhost:8000 -t public
   ```
   Open <http://localhost:8000>. (With XAMPP, copy the project to `htdocs` and open `/…/public/`.)

## Demo accounts (from seed.sql)
| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `Admin@1234` |
| Student | `alice`, `bob`, `claire` | `Student@1234` |

## Database (3NF)
```
users(user_id PK, username UQ, email UQ, password_hash, role, school_id FK→schools, created_at)
schools(school_id PK, name UQ, location, contact_email)
events(event_id PK, school_id FK→schools, title, event_date, venue, description)
rsvps(rsvp_id PK, event_id FK→events, user_id FK→users, status, responded_at, UNIQUE(event_id,user_id))
```
Every non-key attribute depends only on its table's key. 
School details live only in `schools`, so events never repeat them. 
The unique pair `(event_id, user_id)` stops duplicate RSVPs.

## Routes (`index.php?r=controller/action`)
| Route | Method | Access | Purpose |
|---|---|---|---|
| `events/index` | GET | public | List + search events |
| `events/show&id=` | GET | public | Event details, student/admin RSVP, attendees (staff) |
| `events/create` | GET/POST | admin, school | Create event |
| `events/edit&id=` | GET/POST | admin, own school | Update event |
| `events/delete` | POST | admin, own school | Delete event |
| `schools/index` | GET | public | List schools |
| `schools/create` | GET/POST | admin | Create school |
| `schools/edit&id=` | GET/POST | admin, own school | Update school |
| `schools/delete` | POST | admin | Delete school |
| `auth/register` | GET/POST | public | Create student account |
| `auth/login`, `auth/logout` | GET/POST | public / logged in | Session login / logout |
| `auth/profile`, `auth/delete` | GET/POST | logged in | Read / update or permanently delete own profile |
| `rsvps/mine` | GET | student, admin | My schedule |
| `rsvps/index` | GET | admin, school | View RSVPs for all events / the school's own events |
| `rsvps/save` | POST | student, admin | Create/update RSVP (no-JS fallback) |
| `rsvps/delete` | POST | owner / staff | Delete RSVP |
| `users/index`, `users/edit&id=` | GET/POST | admin | List / update users |
| `users/delete` | POST | admin | Delete user |
| `api/events` | GET | public | **JSON** live search (`q`, `school`) |
| `api/rsvp` | POST | student, admin | **JSON** save RSVP (CSRF header) |

## CRUD coverage
| Entity | Create | Read | Update | Delete |
|---|---|---|---|---|
| users | register | admin list, profile | profile, admin edit | admin delete |
| schools | new school | list | edit | delete |
| events | new event | list, details | edit | delete |
| rsvps | student RSVP button | my schedule, attendees | change status | cancel RSVP |

## Security notes
- **SQL injection:** every query uses PDO prepared statements, with `ATTR_EMULATE_PREPARES = false`.
- **XSS:** all output goes through `e()` (`htmlspecialchars`), and JS builds the DOM with `textContent`.
- **CSRF:** a per-session token in every POST form and in the `X-CSRF-Token` header for Fetch, checked with `hash_equals()`.
- **Passwords:** `password_hash(PASSWORD_DEFAULT)` and `password_verify()`.
- **Sessions:** `session_regenerate_id(true)` on login, HttpOnly + SameSite cookies, destroyed on logout.
- **Authorization:** `require_login()` / `require_role()` on every protected action. Public sign-up always creates a `student`.
- **Validation:** done on the server in controllers and mirrored in JS for convenience.

