# Online Women's Fitness Program System

## 1. Project name and description

Online Women's Fitness Program System is a web application where trainers
create and manage fitness programs, members enrol in programs and track workout
completion, and administrators review users and system activity.

The workout tracker is attached to each member's enrolment. This keeps one
member's workout completion from changing another member's progress.

## 2. Technologies

- PHP 8.1+ handles page requests, sessions, registration and login, role
  permissions, server-side validation, and the application logic in the
  controllers and models.
- MySQL/MariaDB stores users, programs, enrolments, and workouts, including
  their primary-key and foreign-key relationships.
- PDO with prepared statements connects PHP to the database and safely
  runs parameterized queries for reading and changing records.
- HTML5 provides the page structure, navigation, forms, and data tables.
- CSS3 styles the application and adapts layouts for mobile and desktop
  screens.
- Vanilla JavaScript responds to search input and uses Fetch to request
  matching programs without reloading the page.
- JSON API returns program-search results from PHP to JavaScript.

These technologies work together as follows: the browser sends a page request
to PHP; PHP reads or updates data through PDO and MySQL, then returns HTML.
For live search, JavaScript calls the PHP search endpoint, receives JSON, and
updates the results in the page.

## 3. Requirements

- Windows with XAMPP installed
- Apache and MySQL/MariaDB services from XAMPP
- PHP 8.1 or later with the PDO MySQL extension enabled
- A modern web browser
- No Composer or frontend package installation is required

## 4. Create the database in phpMyAdmin

1. Open the XAMPP Control Panel and start Apache and MySQL.
2. Visit [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
3. Select **Import**, choose `database/schema.sql` from this project, and click
   **Import**. This creates the database and application tables.
4. Select **Import** again, choose `database/seed.sql`, and click **Import**.
   This adds the initial administrator account. Import the schema before the
   seed file.

The local database connection is configured in `config/database.php`:

| Setting | Default |
|---|---|
| Host | `127.0.0.1` |
| Database | `online_womens_fitness` |
| Username | `root` |
| Password | Empty |

Change those values if your local MySQL credentials differ. The defaults are
for local XAMPP development only; do not use them as production credentials.

## 5. Start the system in XAMPP

1. Place this project folder inside XAMPP's `htdocs` directory. In this
   workspace, the project path is `A:\XAMPP\htdocs\online_womens_fitness`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Complete the database setup above.
4. Open [http://localhost/online_womens_fitness/](http://localhost/online_womens_fitness/)
   in your browser. The root `index.php` redirects to the public application.

## 6. Using the system

### Administrator account

The seed file creates this administrator account. Its password is `password`
on a fresh setup and in the current local database. The password is stored as
a hash, not as readable text.

| Role | Username | Email |
|---|---|---|
| Admin | Irene Admin | `irenewacu12@gmail.com` |

Change the password before using the account outside a local demonstration.
Running the seed script again promotes the Irene account to admin but does
not reset that account's existing password.

### Administrator

Log in with the Irene Admin account. The admin dashboard provides user and
role management, trainer reports, program reports, and enrolment reports. The
account is created by `database/seed.sql`; public registration does not offer
the admin role.

### Trainer

Register or log in with a trainer account. Trainers can create programs and
update or delete programs they own. They can also review the programs list and
their enrolment counts.

### Member

Register or log in with a member account. Members can browse and search
programs, enrol in a program, view their enrolments, add workouts to their
enrolment, mark workouts complete, and track progress.

## Routes

The front controller is `public/index.php`; requests use the `page` query
parameter. Open pages with GET:

| Route | Access / purpose |
|---|---|
| `?page=home` | Public home page (default) |
| `?page=register` | Public registration for members and trainers |
| `?page=login` | Public login |
| `?page=programs` | Browse/search programs; trainers can manage their own |
| `?page=edit_program&id=<program_id>` | Edit a trainer's own program |
| `?page=dashboard` | Signed-in member or trainer dashboard |
| `?page=enrolments` | Member enrolments and progress |
| `?page=workouts&id=<enrolment_id>` | Workouts for the signed-in member's enrolment |
| `?page=admin_dashboard` | Administrator overview |
| `?page=admin_users` | Administrator user and role management |
| `?page=admin_user&id=<user_id>` | Administrator user details |
| `?page=admin_trainers` | Administrator trainer report |
| `?page=admin_programs` | Administrator program report |
| `?page=admin_enrolments` | Administrator enrolment report |
| `?page=api_search&q=<term>` | JSON program search used by live search |

Form submissions and actions use POST:

| Route | Purpose |
|---|---|
| `?page=register_post`, `?page=login_post` | Register or log in |
| `?page=logout` | End the signed-in session |
| `?page=program_save`, `?page=program_delete` | Create/update or delete a trainer's program |
| `?page=enrol`, `?page=cancel_enrolment` | Enrol in or cancel a program |
| `?page=admin_user_role` | Change a user's role (admin only) |
| `?page=workout_add`, `?page=workout_toggle`, `?page=workout_delete` | Manage workouts for an enrolment |

## Test evidence

Local checks run with the XAMPP services active:

- PHP syntax lint passed for all 16 PHP files using the bundled PHP 7.3.5 CLI.
  This records the lint environment only; the stated project requirement remains
  PHP 8.1 or later.
- `http://localhost/online_womens_fitness/` returned HTTP 200.
- The public home page and programs page returned HTTP 200.
- `?page=api_search&q=fit` returned HTTP 200 with a JSON search result from the
  local database.

No automated test suite is included in the repository; the checks above are
local syntax and HTTP smoke tests.
