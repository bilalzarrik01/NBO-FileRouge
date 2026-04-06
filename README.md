# Nador Bus Online

Nador Bus Online is a Laravel web application for urban transport in Nador.  
The current landing page is populated with official Vectalia Nador portal data: 11 communes, 22 lines, student and university subscriptions, online appointments, support contact details, and a FAQ block.

## Overview

The current implementation includes:

- A polished transport landing page based on the shared Figma structure
- A hero section backed by the local `public/video.mp4` asset
- Official Vectalia Nador service, subscription, appointment, and FAQ sections
- A Laravel 13 backend foundation ready for further modules

## Features

- User authentication foundation
- Online ticket purchase flow
- Bus card recharge flow
- Routes and schedules presentation
- Complaints and support entry points
- Responsive landing page

## Tech Stack

- Backend: Laravel 13 / PHP
- Frontend: Blade, HTML, CSS, JavaScript
- Database: SQLite for local development, ready for MySQL
- Assets: Native Laravel Vite structure

## Project Structure

- `app/` Application logic and providers
- `database/` Migrations, factories, seeders
- `public/` Public entry point and intro video asset
- `resources/views/` Landing page and UI templates
- `routes/` HTTP routes

## Intro Flow

The welcome page plays the intro clip from `1:47` to `1:52`, then transitions into a compact header layout so the video does not behave like an intrusive banner while scrolling.

## Use Case Diagram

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

## Class Diagram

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

- The project is designed to be extended into a full transport platform.
- The hero video asset is stored in `public/video.mp4`.
- Temporary analysis screenshots are ignored by Git.
