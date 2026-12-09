<div align="center">

# WorkNest

**Modern Meeting Room & Coworking Space Booking Platform**

[![Laravel 13](https://img.shields.io/badge/Laravel-13-0284C7?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-0369A1?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4-0EA5E9?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Vite 8](https://img.shields.io/badge/Vite-8-F97316?style=for-the-badge&logo=vite&logoColor=white)](https://vite.dev)
[![Tests](https://img.shields.io/badge/Tests-21%20Passed-16A34A?style=for-the-badge&logo=phpunit&logoColor=white)](#testing--code-quality)
[![License: MIT](https://img.shields.io/badge/License-MIT-475569?style=for-the-badge)](https://opensource.org/licenses/MIT)

<p>
  <strong>English</strong> &nbsp;&middot;&nbsp; <a href="README.id.md">Bahasa Indonesia</a>
</p>

</div>

---

## Table of Contents

- [Overview](#overview)
- [Key Features](#key-features)
- [Tech Stack](#tech-stack)
- [Database Schema & Business Rules](#database-schema--business-rules)
- [Project Structure](#project-structure)
- [Prerequisites & Installation](#prerequisites--installation)
- [Demo Accounts & Seeded Spaces](#demo-accounts--seeded-spaces)
- [Route Overview](#route-overview)
- [Testing & Code Quality](#testing--code-quality)
- [License](#license)

---

## Overview

**WorkNest** is a full-stack meeting room and coworking space reservation web application built with **Laravel 13**, **Tailwind CSS v4**, and **MariaDB / MySQL**. Designed with a clean, approachable **Ocean Sky & Warm Coral** visual identity and self-hosted **Google Sans** typography, it delivers a smooth, transparent booking experience for both members and workspace administrators.

Key engineering priorities include:
- **Zero Double-Booking:** Atomic database transactions with row-level locking (`lockForUpdate()`) paired with live client-side slot checks.
- **Transparent Hourly Pricing:** Server-verified pricing calculated from exact session duration (`07:00–22:00 WIB`).
- **Role-Based Access Control:** Strict separation between Guests, Members, and Admins with Laravel Policies and middleware.
- **Smooth & Accessible Motion:** Subtle GSAP 3 transitions, Lenis smooth scrolling, Curtain Iris & Clip-Wipe navigation transitions, and full `prefers-reduced-motion` support.

---

## Key Features

### Public Space Discovery
- **Floating Search & Filter Bar:** Search by space name, floor, or description; filter by room type, date, minimum capacity, and sort by lowest price, highest price, or largest capacity.
- **Live Daily Occupancy Indicator:** Displays how many sessions are already booked on the selected date for each space.
- **Category Showcase:** Quick-jump category cards (`Meeting Room`, `Private Office`, `Focus Pod`, `Event Space`) with room counts and starting hourly rates.

### Interactive Space Detail & Booking
- **Hourly Slot Grid (`07:00–21:00`):** Visual slot picker showing available, occupied, and elapsed same-day hours in real time—with smart next-hour defaults and a read-only date picker for guests.
- **Instant Overlap Checker & Submit Guard:** Queries `GET /spaces/{room}/availability` whenever the date changes, warns immediately on past/conflicting ranges, and locks submission until a valid slot is chosen.
- **Live Price Estimator:** Automatically calculates session duration and total cost in IDR (`Rp`) as you adjust start and end times.

### Member Area (*Booking Saya*)
- **KPI Summary & Nearest Upcoming Pass:** Highlights pending, approved, and completed booking counts alongside your next confirmed upcoming session.
- **Printable E-Ticket / Booking Pass:** Opens a clean modal pass with booking code, room details, schedule, and admin notes—ready for print or PDF export.
- **Self-Service Management:** Filter bookings by status, reschedule `Pending` bookings, or cancel upcoming `Pending`/`Approved` bookings (automatically locked once a session has started).

### Admin Studio
- **Executive Dashboard:** Real-time metrics (total rooms, pending requests, today's bookings, confirmed revenue), a live approval queue, and today's chronological room schedule.
- **Complete Space CRUD:** Add, edit, and organize spaces with a drag-and-drop photo uploader, live IDR price formatting, and atomic photo cleanup on update/delete failure.
- **Archive & Restore (Soft Delete):** Spaces with existing bookings are safely archived instead of permanently deleted so historical booking records remain intact, with 1-click restore from the Archived tab.
- **Booking Moderation:** Filter requests by status, date, or keyword; approve, complete, cancel, or reject bookings with a custom note shown directly to the member.

### Security & Polish
- **IDOR Protection:** `BookingPolicy` enforces strict ownership and session-start checks on editing and cancellation.
- **Authentication Rate Limiting:** `POST /login` and `POST /register` are protected with `throttle:6,1`.
- **Safe Calendar Date Handling:** `Booking::parseSafeDate()` safely validates query dates (`Y-m-d`) to prevent invalid calendar inputs (e.g. `2026-99-99`) from causing server errors.
- **Custom Friendly Error Pages & Localization:** Branded Indonesian error pages (`403`, `404`, `429`, `500`), localized Indonesian pagination & dates (`lang/id/`), and non-intrusive floating toast notifications.

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (`laravel/framework ^13.17`) |
| **Language** | PHP 8.3+ (tested on PHP 8.4) |
| **Database** | MariaDB / MySQL (XAMPP) or SQLite |
| **Templating** | Laravel Blade |
| **Styling** | Tailwind CSS v4 (`@tailwindcss/vite`) |
| **Typography** | Self-hosted **Google Sans** Variable Font via `laravel-vite-plugin/fonts` |
| **Icons** | Lucide Icons (`lucide`, tree-shaken) |
| **Motion & Scroll** | GSAP 3 (`gsap`) + Lenis (`lenis`) |
| **Build Tool** | Vite 8 (`vite ^8.0`) |
| **Testing & Formatting** | PHPUnit 12 (`phpunit ^12.5`) & Laravel Pint (`laravel/pint`) |

---

## Database Schema & Business Rules

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : places
    ROOMS ||--o{ BOOKINGS : receives

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "member | admin"
        timestamp created_at
    }

    ROOMS {
        bigint id PK
        string name
        string slug UK
        string type "meeting_room | private_office | focus_pod | event_space"
        int capacity
        string floor_location
        json facilities
        int price_per_hour
        text description
        string photo_path
        string status "available | maintenance"
        timestamp deleted_at "nullable (soft delete)"
    }

    BOOKINGS {
        bigint id PK
        string booking_code UK
        bigint user_id FK
        bigint room_id FK
        date booking_date
        time start_time
        time end_time
        string purpose
        int total_price
        string status "pending | approved | rejected | cancelled | completed"
        text admin_note "nullable"
    }
```

### Core Scheduling Rules
- **Operating Hours:** `07:00 – 22:00 WIB` in 30-minute increments; minimum duration is **1 hour**.
- **Exact Conflict Detection:** Two bookings overlap if and only if:
  ```sql
  existing.start_time < new.end_time AND existing.end_time > new.start_time
  ```
  Adjacent back-to-back sessions (e.g., `09:00–11:00` and `11:00–13:00`) are **allowed**.
- **Blocking Statuses:** Only `pending` and `approved` bookings block a time slot. Once `rejected` or `cancelled`, the slot immediately becomes bookable again.
- **No Past Bookings:** Same-day bookings cannot start in the past, and non-admin members cannot edit or cancel a booking after its start time has passed.
- **Valid Admin Transitions:**
  - `pending` → `approved` or `rejected`
  - `approved` → `completed` or `cancelled`

---

## Project Structure

```text
worknest/
├── app/
│   ├── Enums/                  # BookingStatus, RoomStatus, RoomType
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # DashboardController, RoomController, BookingController
│   │   │   ├── Auth/           # AuthController
│   │   │   ├── BookingController.php
│   │   │   └── SpaceController.php
│   │   ├── Middleware/         # EnsureUserIsAdmin
│   │   └── Requests/           # Admin (RoomRequest, Store/Update), Auth, Booking
│   ├── Models/                 # User, Room, Booking
│   ├── Policies/               # BookingPolicy
│   ├── Providers/              # AppServiceProvider (shared pending count composer)
│   └── Services/               # BookingService, RoomPhotoService
├── database/
│   ├── migrations/             # users (+role), rooms (soft deletes), bookings
│   └── seeders/                # DatabaseSeeder (3 accounts, 6 spaces, 4 sample bookings)
├── lang/                       # Indonesian validation & pagination translations (id/, id.json)
├── resources/
│   ├── css/app.css             # Tailwind v4 theme, Google Sans typography, component classes
│   ├── js/
│   │   ├── app.js              # Modular entrypoint
│   │   └── modules/            # booking.js, curtains.js, icons.js, motion.js, ui.js
│   └── views/
│       ├── admin/              # dashboard, rooms (index/create/edit/_form), bookings
│       ├── auth/               # Split-screen Login & Register switcher
│       ├── bookings/           # Member My Bookings & Reschedule view
│       ├── components/         # page-curtains, toast
│       ├── errors/             # Custom branded 403, 404, 429, 500 pages
│       ├── layouts/            # app, auth
│       └── spaces/             # Catalog (index) & Room Detail (show)
├── routes/web.php              # Public, Auth, Member, and Admin routes
└── tests/Feature/              # WorkNestBookingTest, AdminRoomCrudTest, AuthFlowTest, ExampleTest
```

---

## Prerequisites & Installation

### Requirements
- **PHP >= 8.3** (with `pdo_mysql` or `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`)
- **Composer >= 2.6**
- **Node.js >= 20** & **npm**
- **MariaDB / MySQL** (e.g., via XAMPP) or **SQLite**

> **Windows + XAMPP Note:** Standard XAMPP bundles Apache with PHP 8.2, whereas **Laravel 13 requires PHP 8.3+**. Start **MySQL / MariaDB** in the XAMPP Control Panel, then serve the application using PHP 8.3/8.4 CLI via `php artisan serve`.

### Step-by-Step Setup

1. **Navigate to the project directory**
   ```bash
   cd worknest
   ```

2. **Install PHP and JavaScript dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment variables**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Update `.env` for **MySQL / MariaDB (XAMPP)**:
   ```env
   APP_NAME=WorkNest
   APP_LOCALE=id
   APP_TIMEZONE=Asia/Jakarta
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=worknest
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Create an empty database named `worknest` in phpMyAdmin or MariaDB first. Alternatively, keep `DB_CONNECTION=sqlite` to run without MariaDB.)*

4. **Link public storage, migrate, and seed demo data**
   ```bash
   php artisan storage:link
   php artisan migrate --seed
   ```

5. **Build frontend assets** (bundles Tailwind CSS v4, Lucide icons, GSAP, Lenis, and self-hosted Google Sans)
   ```bash
   npm run build
   ```

6. **Start the local development server**
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```
   Open **[http://127.0.0.1:8000](http://127.0.0.1:8000)** in your browser.
   *(For hot-reloading during frontend edits, run `npm run dev` in a second terminal.)*

---

## Demo Accounts & Seeded Spaces

Running `php artisan migrate --seed` creates 3 ready-to-use accounts and 6 workspace listings:

### Demo Credentials

| Role | Name | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | Alya Pratama (Admin) | `admin@worknest.test` | `password` |
| **Member** | Raka Wijaya | `member@worknest.test` | `password` |
| **Member** | Nadia Kusuma | `nadia@worknest.test` | `password` |

### Seeded Workspaces

| Space Name | Category | Capacity | Floor / Location | Rate / Hour |
| :--- | :--- | :---: | :--- | ---: |
| **Skyline Boardroom** | Meeting Room | 12 | Lantai 3, Sayap Utara | Rp 250.000 |
| **Aurora Huddle Room** | Meeting Room | 6 | Lantai 2, Studio Timur | Rp 140.000 |
| **Cloud Studio Office** | Private Office | 8 | Lantai 4, Sky Deck | Rp 220.000 |
| **Breeze Duo Pod** | Focus Pod | 2 | Lantai 1, Atrium Taman | Rp 75.000 |
| **Solaris Solo Booth** | Focus Pod | 1 | Lantai 2, Zona Tenang | Rp 50.000 |
| **Horizon Event Lounge** | Event Space | 35 | Lantai 5, Paviliun Rooftop | Rp 450.000 |

---

## Route Overview

| Access | Method | URI | Description |
| :--- | :---: | :--- | :--- |
| **Public** | `GET` | `/` | Space catalog with search, filters, sorting, and category cards |
| **Public** | `GET` | `/spaces/{room}` | Space details, hourly slot grid, and booking form |
| **Public** | `GET` | `/spaces/{room}/availability` | JSON endpoint returning occupied slots for a given date |
| **Guest** | `GET` / `POST` | `/login`, `/register` | Split-screen authentication (rate-limited `6/min` on `POST`) |
| **Auth** | `POST` | `/logout` | Sign out |
| **Member** | `GET` | `/my-bookings` | Member bookings dashboard, status filters & printable E-Ticket |
| **Member** | `POST` | `/bookings` | Submit a new booking with conflict & price validation |
| **Member** | `GET` / `PUT` | `/my-bookings/{booking}/edit` | Reschedule an upcoming `Pending` booking |
| **Member** | `PATCH` | `/my-bookings/{booking}/cancel` | Cancel an upcoming `Pending` or `Approved` booking |
| **Admin** | `GET` | `/admin/dashboard` | KPI overview, pending queue & today's chronological schedule |
| **Admin** | `RESOURCE` | `/admin/rooms` | Create, list, filter, edit, archive, or delete spaces |
| **Admin** | `PATCH` | `/admin/rooms/{roomId}/restore` | Restore a soft-deleted space back to active listings |
| **Admin** | `GET` / `PATCH` / `DELETE` | `/admin/bookings` | Filter requests, approve/reject/complete/cancel, or delete records |

---

## Testing & Code Quality

The application includes **21 automated feature tests** (`132 assertions`) covering public catalog sorting & date safety, overlap & adjacent slot math, same-day past-time guards & smart defaults, custom `403`/`404` error pages, IDOR authorization, login rate limiting, room CRUD with photo cleanup, soft-delete archiving & restoration, and admin dashboard schedules.

Run the test suite:
```bash
php artisan test
```

Check code style with Laravel Pint:
```bash
./vendor/bin/pint --test
```

Auto-format PHP files:
```bash
./vendor/bin/pint
```

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
