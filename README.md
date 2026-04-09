# Nador Bus Online

Nador Bus Online is a Laravel web portal for urban transport in Nador.  
The current implementation focuses on the public-facing information experience: landing page, services, subscriptions, appointments, contact, about, and FAQ.

## Overview

The current app includes:

- A polished landing page based on the shared Figma structure
- A video-backed hero section using the local `public/video.mp4` asset
- Dedicated portal pages for services, subscriptions, appointments, contact, about, and FAQ
- Shared portal data in `config/vectalia.php`
- A Laravel 13 backend foundation ready for future modules

## Current Routes

- `/` - Landing page
- `/services` - Service categories and network scope
- `/subscriptions` - School and university subscription guidance
- `/appointments` - Appointment flow and verification steps
- `/about` - Official figures and service standards
- `/contact` - Contact details and office information
- `/faq` - Common questions and answers

## Features

- Responsive landing page
- Shared layout for portal pages
- Official Nador transport data surfaced in clean cards
- Contact, appointment, and subscription guidance
- Maintained Blade structure with reusable config-driven content

## Tech Stack

- Backend: Laravel 13 / PHP
- Frontend: Blade, HTML, CSS, JavaScript
- Database: SQLite for local development, ready for MySQL
- Assets: Native Laravel Vite structure

## Project Structure

- `app/` Application logic and providers
- `config/vectalia.php` Shared portal data and contact details
- `database/` Migrations, factories, seeders
- `public/` Public entry point and video asset
- `resources/views/` Landing page, layouts, and portal pages
- `routes/` HTTP routes

## Portal Flow

The home page acts as the entry point. The navigation then routes visitors to the detailed portal pages for services, subscriptions, appointments, contact, about, and FAQ.

## Roadmap

The project can be extended into a full transport platform later. Planned modules may include ticketing, card recharge, route tracking, and user accounts.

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
