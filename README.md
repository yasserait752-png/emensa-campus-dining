# E-Mensa | Campus Dining

A full-stack campus dining application that brings cafeteria menus, dietary information, user accounts and meal suggestions together in one place.

Built with **PHP 8.2+**, **MariaDB/MySQL**, **BladeOne** and **Monolog**. The project demonstrates how a relational database, an MVC application and a server-rendered interface work together to solve a practical problem.

## Application preview

Screenshots from the running E-Mensa application with sample menu data.

![E-Mensa homepage and campus dining menu](docs/screenshots/menu.png)

| Account login | Meal suggestion |
| --- | --- |
| ![E-Mensa login screen](docs/screenshots/login.png) | ![E-Mensa meal suggestion form](docs/screenshots/meal-suggestion.png) |

## What the application does

| Feature | Description |
| --- | --- |
| **Explore the menu** | Browse meals with photos, descriptions, student and guest prices, allergens and dietary labels. |
| **Filter dishes** | Narrow the menu by category using relational queries. |
| **Manage a session** | Sign in and out, with successful and failed login events recorded in the database. |
| **Suggest a meal** | Send a dish proposal through a validated form; the system stores the submitter and suggestion together. |

## Architecture

E-Mensa uses **Model–View–Controller (MVC)** with a single entry point. The router maps HTTP requests to controllers, models encapsulate SQL operations, and BladeOne templates render HTML. The database enforces relationships and stores persistent records while PHP sessions maintain the signed-in state.

```mermaid
flowchart LR
    Browser[Browser] <-->|HTTP requests and responses| Front[PHP front controller]
    Front --> Router[Route definitions]
    Router --> Controller[Menu, Auth and Suggestion controllers]
    Controller --> Model[Data access models]
    Model <-->|Prepared SQL and transactions| Database[(MariaDB / MySQL)]
    Controller --> Session[PHP session]
    Controller --> View[BladeOne templates]
    View -->|Rendered HTML| Front
    Controller --> Logs[Monolog]
```

### Database design

Dishes can belong to multiple categories and contain multiple allergens. Junction tables represent these many-to-many relationships. Meal suggestions belong to a submitter, while user records store account credentials and login statistics separately.

```mermaid
erDiagram
    DISH ||--o{ DISH_CATEGORY : categorized_as
    CATEGORY ||--o{ DISH_CATEGORY : groups
    DISH ||--o{ DISH_ALLERGEN : contains
    ALLERGEN ||--o{ DISH_ALLERGEN : identified_by
    SUBMITTER ||--o{ MEAL_SUGGESTION : submits
    DISH {
        int id PK
        string name
        decimal student_price
        decimal guest_price
    }
    ACCOUNT {
        bigint id PK
        string email UK
        string password_hash
        int login_count
        datetime last_login
        datetime last_failed_login
    }
    MEAL_SUGGESTION {
        bigint id PK
        bigint submitter_id FK
        string name
        datetime created_at
    }
```

The diagram presents the domain entities in English. The database retains the original German table names in [`database/schema.sql`](database/schema.sql).

### Engineering decisions

- **Separation of concerns.** Controllers coordinate requests, models own persistence, and views own presentation. This makes changes easier to isolate and review.
- **Relational integrity.** Foreign keys, unique constraints and junction tables keep categories, allergens and meal suggestions consistent.
- **Transactional writes.** Login statistics and successful credential verification are handled together. Meal suggestions also use a transaction so related records remain consistent when a write fails.
- **Application security.** Prepared statements, PHP password hashing, session ID regeneration and CSRF tokens protect the key input and authentication flows. Legacy university password hashes are upgraded on successful authentication.
- **Reproducible setup.** Composer defines dependencies, configuration reads database environment variables, and SQL scripts create a fresh database populated with fictional demonstration data.

## Technology stack

| Layer | Technologies |
| --- | --- |
| Application | PHP 8.2+, lightweight MVC router |
| Presentation | BladeOne, HTML5, CSS3 |
| Database | MariaDB/MySQL, MySQLi, SQL views and stored procedure |
| Tooling | Composer, Monolog, Git |

## Run locally

You will need PHP 8.2 or newer with `mysqli`, Composer, and a running MariaDB/MySQL server.

```bash
git clone https://github.com/yasserait752-png/emensa-campus-dining.git
cd emensa-campus-dining
composer install
```

Create a fresh local database and application user. Open your database shell as an administrator (`mariadb -u root -p` or `mysql -u root -p`) and run the following SQL.

```sql
CREATE DATABASE emensa CHARACTER SET utf8mb4;
CREATE USER 'emensa'@'127.0.0.1' IDENTIFIED BY 'local-demo-only';
GRANT SELECT, INSERT, UPDATE, EXECUTE ON emensa.* TO 'emensa'@'127.0.0.1';
```

Import the schema and sample data as an administrator, then start the PHP server from the repository root.

```bash
mariadb -u root -p emensa < database/schema.sql
mariadb -u root -p emensa < database/seed.sql

DB_PASSWORD=local-demo-only php -S 127.0.0.1:8080 -t public
```

Open [http://127.0.0.1:8080](http://127.0.0.1:8080). The sample account is `demo@example.test` with password `DemoMensa2026!`. These fictional credentials are intended for local evaluation.

The default database configuration can be overridden with `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` and `DB_PASSWORD`.

## Project structure

```text
├── config/          Environment-based database configuration
├── controllers/     Request handling and application workflows
├── database/        Relational schema, SQL views, procedure and demo data
├── models/          Database queries and transactions
├── public/          HTTP entry point, stylesheet and images
├── routes/          Explicit HTTP method and URL mappings
├── storage/         Template cache and application logs
├── views/           BladeOne page templates and layout
├── composer.json    PHP dependency configuration
└── composer.lock    Reproducible dependency versions
```

## Verification

The portfolio version was exercised locally with PHP 8.4 and MariaDB using a clean database. The checks included menu rendering and filtering, successful/failed authentication, login-statistics persistence, logout, duplicate submitter handling, meal-suggestion persistence and rejection of invalid CSRF tokens.

## Project background

Originally developed as a collaborative Databases and Web Technologies project at FH Aachen University of Applied Sciences by **[Yasser Ait Jillali](https://github.com/yasserait752-png)** and **[Yasser Katayfji](https://github.com/yasserkatayfji-dotcom)**. The project grew from a procedural web prototype into a database-backed MVC application. This portfolio edition reorganizes the final implementation, brings the earlier meal-suggestion workflow into MVC, and provides a reproducible local demonstration.

The university-provided routing template informed the front-controller design. The project includes the original educational assets.
