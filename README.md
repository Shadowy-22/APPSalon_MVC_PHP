# AppSalon

**Appointment booking for a hair salon.** Clients pick their services, a day and a time in three steps, and the salon sees its appointments for each day.

A practice project written in PHP without a framework, from the database to the screen.

> The interface is in Spanish.

![Choosing services](docs/img/services.webp)

| 1. Date and time | 2. Summary | 3. Confirmation |
|---|---|---|
| ![Date and time](docs/img/date.webp) | ![Summary](docs/img/summary.webp) | ![Confirmation](docs/img/confirmed.webp) |

| Appointments of the day (admin) | Services (admin) |
|---|---|
| ![Appointments](docs/img/admin-appointments.webp) | ![Services](docs/img/admin-services.webp) |

*Screenshots use made-up test data.*

## What it does

| Role | What they can do |
|---|---|
| **Client** | Signs up, confirms the account by email, recovers the password and books appointments with one or more services |
| **Administrator** | Sees the appointments of any day with the client's details and the total, cancels them, and manages services and prices |

Appointments can be booked from the next day on, Monday to Friday, from 10:00 to 18:59.

## Tech stack

- **Backend:** PHP 8, MySQL, PHPMailer
- **Frontend:** JavaScript, SASS, Gulp

## How it is built

- **MVC without a framework.** The router, the controllers and the data access with Active Record are part of the project.
- **The booking page talks to a JSON API.** It loads the services and saves the appointment without leaving the page.
- **The server has the last word.** The browser checks the date, the time and the services to help the user, and the server checks them again before saving.

## Data model

```mermaid
erDiagram
    usuarios ||--o{ citas : books
    citas ||--|{ citas_servicios : includes
    servicios ||--o{ citas_servicios : "is in"

    usuarios {
        int id
        string nombre
        string email
        bool admin
        bool confirmado
        string token
    }
    citas {
        int id
        date fecha
        time hora
        int usuarioId
    }
    servicios {
        int id
        string nombre
        decimal precio
    }
    citas_servicios {
        int citaId
        int servicioId
    }
```

An appointment (`citas`) belongs to one client and can include several services.

## Security

- Every query keeps the SQL and the user's data apart, which prevents SQL injection.
- Appointments are saved for the logged-in user, never for an ID sent by the browser, and only administrators can delete them.
- Passwords are stored hashed, and the links sent by email carry a random token that works only once.
- Everything typed by a user is escaped before being shown.

## Run it locally

You need PHP 8.2 or later, Composer and MySQL 8. The compiled CSS and JavaScript are included, so Node.js is only needed to change them.

1. Install the dependencies:

   ```bash
   composer install
   ```

2. Create the database and load the sample data:

   ```bash
   mysql -u root -p --default-character-set=utf8mb4 -e "source database/schema.sql"
   mysql -u root -p --default-character-set=utf8mb4 -e "source database/seed.sql"
   ```

3. Copy `includes/.env.example` to `includes/.env` and fill in the database user and password. The email settings are only needed to create accounts and recover passwords, and can come from a test inbox such as Mailtrap.

4. Start the server and open http://localhost:3000:

   ```bash
   php -S localhost:3000 -t public
   ```

## Try it

The sample data includes these accounts, all with the password `demo1234`:

| Account | Role |
|---|---|
| `admin@example.com` | Administrator |
| `cliente@example.com` | Client |

1. Log in as the client, pick one or more services, choose a weekday from tomorrow on and confirm the appointment.
2. Log out and log in as the administrator.
3. Search for the day you chose: the appointment is there, with the client's details and the total.
4. Open **Ver Servicios** to add, edit or delete services.

To change the styles or scripts, run `npm install` and `npm run dev`, which rebuilds them on every change.

## Known limits

- It does not check whether two appointments overlap: the salon sees them all and sorts them out.
- It has no automated tests yet.
