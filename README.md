# Nador Bus Online

Nador Bus Online is a Laravel web portal for urban transport in Nador.  
The current implementation focuses on the public-facing information experience: landing page, lines, tickets, recharge, support, about, and FAQ.

## Overview

The current app includes:

- A polished landing page based on the shared Figma structure
- A video-backed hero section using the local `public/video.mp4` asset
- Dedicated portal pages for lines, tickets, recharge, support, about, and FAQ
- Shared portal data in `config/vectalia.php`
- A Laravel 13 backend foundation ready for future modules
- A Laravel migration schema for users, lines, stops, tickets, recharges, appointments, support requests, and promotions

## Current Routes

- `/` - Landing page
- `/services` - Lines, schedules, and network scope
- `/subscriptions` - Digital tickets and QR purchase flow
- `/appointments` - Card recharge and history
- `/about` - Official figures and service standards
- `/contact` - Support channels, complaints, and office information
- `/faq` - Common questions and answers

## Features

- Responsive landing page
- Shared layout for portal pages
- Official Nador transport data surfaced in clean cards
- Contact, ticketing, recharge, and support guidance
- Maintained Blade structure with reusable config-driven content

## Tech Stack

- Backend: Laravel 13 / PHP
- Frontend: Blade, HTML, CSS, JavaScript
- Database: SQLite for local development, MySQL-ready migrations
- Assets: Native Laravel Vite structure

## Project Structure

- `app/` Application logic and providers
- `config/vectalia.php` Shared portal data and contact details
- `database/` Migrations, factories, seeders
- `public/` Public entry point and video asset
- `resources/views/` Landing page, layouts, and portal pages
- `routes/` HTTP routes

## Portal Flow

The home page acts as the entry point. The navigation then routes visitors to the detailed portal pages for lines, tickets, recharge, support, about, and FAQ.

## Database

The current database schema is documented in [docs/database.md](docs/database.md).

### XAMPP Setup

If you want to use XAMPP/MySQL locally:

1. Start MySQL from the XAMPP control panel.
2. Create a database named `nbo` in phpMyAdmin.
3. Keep these `.env` values:
   - `DB_CONNECTION=mysql`
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=3306`
   - `DB_DATABASE=nbo`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=`
4. Run `php artisan migrate`.
5. Seed the demo transport data with `php artisan db:seed`.

## Roadmap

The project can be extended into a full transport platform later. Planned modules may include user accounts, live route tracking, promotions, and mobile payments.

```mermaid
flowchart LR
    U[Passenger] --> A[Create account]
    U --> B[Login]
    U --> C[Buy ticket]
    U --> D[Recharge card]
    U --> E[Check routes]
    U --> F[Submit complaint]
    U --> G[View promotions]

    Admin[Transport admin] --> H[Manage tickets]
    Admin --> I[Manage routes]
    Admin --> J[Manage complaints]
    Admin --> K[Manage promotions]
```

```mermaid
classDiagram
    class User {
      +id
      +name
      +email
      +password
      +role
    }

    class Ticket {
      +id
      +user_id
      +type
      +price
      +status
      +issued_at
    }

    class Recharge {
      +id
      +user_id
      +card_number
      +amount
      +balance_after
      +created_at
    }

    class Route {
      +id
      +name
      +origin
      +destination
      +schedule
    }

    class Complaint {
      +id
      +user_id
      +subject
      +message
      +status
    }

    class Promotion {
      +id
      +title
      +description
      +start_date
      +end_date
    }

    User "1" --> "many" Ticket
    User "1" --> "many" Recharge
    User "1" --> "many" Complaint
    Route "1" --> "many" Ticket
    Promotion "many" --> "many" User
```

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

## Notes

- The hero video asset is stored in `public/video.mp4`.
- The current project is a portal and presentation layer first; the roadmap diagrams describe future transport modules.
- Temporary analysis screenshots are ignored by Git.
