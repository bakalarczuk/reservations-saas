# RestaurantBook

**SaaS system rezerwacji stolików dla restauracji**

Multi-tenant platform enabling restaurants to manage table reservations online. Guests book 24/7 through a customizable widget embedded on the restaurant's website or via direct link. Restaurant owners manage reservations, tables, staff, and subscriptions through an admin panel.

![Laravel](https://img.shields.io/badge/Laravel-12-red) ![Vue](https://img.shields.io/badge/Vue-3-green) ![Inertia](https://img.shields.io/badge/Inertia.js-2-purple) ![Tailwind](https://img.shields.io/badge/Tailwind-3-blue) ![Tests](https://img.shields.io/badge/Tests-75%20passed-brightgreen)

---

## Features

### Booking Engine
- Real-time availability slots based on opening hours, tables, and existing reservations
- Timezone-aware scheduling (per-restaurant timezone)
- Duplicate booking prevention (same email/phone + time)
- Automatic guest profile creation on every reservation
- Cancellation via email token
- Reconfirmation flow (email with confirm/cancel buttons)
- Past slot filtering (no booking in the past)

### Restaurant Panel
- **Dashboard** with day timeline, hourly reservation grouping, quick status change
- **Reservation statuses**: pending → confirmed → seated → completed / cancelled / no_show
- **Source tracking**: widget, Google, Facebook, Instagram, phone, walk-in, admin
- **Tables** management with plan-based limits
- **Opening hours** (7-day weekly schedule)
- **Blocked periods** (holidays, maintenance)
- **Staff management** with role-based access control
- **Subscription** management with cancel/reactivate flow
- **Widget** page with embed code + social channel links (Google, Facebook, Instagram UTM)
- **Google Integration** instructions page

### Guest CRM
- Automatic guest identification by email (primary) / phone (secondary)
- Visit count, last visit, average party size tracking
- VIP / Blacklist / Regular tags
- Notes per guest
- Blacklisted guests blocked from booking
- Auto-blacklist after configurable no-show threshold
- Plan-gated: view-only on Starter, full management on Pro

### White Label
- Custom primary color, hover color, text color
- Custom widget heading
- Hide/replace "Powered by RestaurantBook" branding
- Live preview in settings
- Gated by subscription plan

### No-Show Management
- Configurable auto-no-show threshold per restaurant (default 60 min)
- Reconfirmation emails sent X hours before reservation
- Guest confirms via link → auto-confirmed status
- No-show count tracked on guest profile
- Auto-blacklist after N no-shows
- Deposit settings (display-only, payment integration ready)

### Super Admin Panel
- **Dashboard**: platform stats, MRR, revenue breakdown
- **Restaurant management**: CRUD, plan assignment/removal, impersonation
- **User management**: CRUD, role assignment, permission editing, block/unblock
- **Role management**: topic-based permissions (8 topics, 22 granular permissions)
- **Plan management**: CRUD with feature flags
- **Subscription management**: view, change plans
- **Invoice management**: list, mark as paid, delete
- **Platform-wide reservations** view

### Billing & Subscriptions
- Two tiers: Starter (79 PLN/mo) and Pro (199 PLN/mo)
- Feature flags per plan: CRM, reconfirmation, Google integration, white label, staff limit
- Automatic invoice generation on subscription creation/renewal
- Subscription lifecycle: active → pending_cancellation → cancelled
- Past due detection and marking
- Daily scheduler for renewals and overdue checks

### RBAC (Role-Based Access Control)
- Spatie Permission integration (22 permissions in 8 groups)
- System roles: super_admin, restaurant_owner, restaurant_staff
- Custom roles created by super admin (topic-based assignment)
- Per-user permission overrides (owner can restrict staff permissions)
- UI adapts to permissions (hidden navigation, disabled buttons)

### API (REST JSON)
- Laravel Sanctum authentication (Bearer tokens)
- Public booking endpoints (`/api/v1/book/{slug}`)
- Authenticated restaurant management endpoints
- API Resources for consistent JSON serialization
- Pagination, filtering, sorting

### Notifications
- Email confirmations (reservation created, cancelled, reminder, reconfirmation)
- Restaurant notification on new reservation
- Real-time polling (30s) with toast notifications
- Auto-refresh of page data on new reservation
- Scheduler: daily reminders, hourly no-show marking, reconfirmation every 15 min

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12 |
| Frontend | Vue 3 + Inertia.js |
| CSS | Tailwind CSS 3 |
| Auth | Laravel Breeze + Sanctum |
| RBAC | Spatie Laravel Permission |
| Database | SQLite (dev) / MySQL 8 (prod) |
| Queue | Laravel Queue (database driver) |
| Email | Laravel Mail (Mailgun/Resend ready) |

---

## Installation

```bash
# Clone
git clone https://github.com/YOUR_USERNAME/reservations-saas.git
cd reservations-saas

# Backend
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link

# Database
touch database/database.sqlite
php artisan migrate:fresh --seed

# Frontend
npm install
npm run build

# Run
php artisan serve
```

### Test accounts

| Role | Email | Password |
|---|---|---|
| Restaurant owner | test@example.com | password |
| Super admin | admin@example.com | password |
| Staff | janek@wisniewski.pl | janek1234 |

### Booking widget
```
http://localhost:8000/book/bella-italia
```

---

## Testing

```bash
php artisan test                          # All 75 tests
php artisan test --filter=BookingTest     # Widget booking flow
php artisan test --filter=Unit            # Unit tests only
```

**75 tests, 167 assertions, ~10 seconds**

---

## Architecture

```
app/
├── Console/Commands/        # Artisan commands (MakeSuperAdmin)
├── Exceptions/              # AvailabilityException
├── Http/
│   ├── Controllers/
│   │   ├── Admin/           # Super admin panel (7 controllers)
│   │   ├── Api/             # REST API (7 controllers)
│   │   └── ...              # Restaurant panel (10 controllers)
│   ├── Middleware/           # HasRestaurant, IsSuperAdmin, CheckPermission, CheckBlocked
│   ├── Requests/            # Form validation (8 request classes)
│   ├── Resources/           # API JSON resources
│   └── Traits/              # ResolvesRestaurant (impersonation support)
├── Jobs/                    # Queue jobs (7 jobs)
├── Mail/                    # Mailable classes (5 mailables)
├── Models/                  # Eloquent models (11 models)
├── Policies/                # Authorization policies (3 policies)
└── Services/                # Business logic (6 services)

resources/js/
├── Components/              # Reusable Vue components
├── Composables/             # usePermissions, usePhoneFormat
├── Layouts/                 # AppLayout, AdminLayout, GuestLayout
└── Pages/                   # 40+ Vue pages
    ├── Admin/               # Super admin pages
    ├── Booking/             # Public widget pages
    ├── Dashboard/           # Restaurant dashboard
    ├── Guests/              # Guest CRM
    ├── Reservations/        # Reservation management
    └── ...
```

### Key Design Decisions
- **Multitenancy**: Single database, `restaurant_id` scoping on all models
- **Business logic in Services**: Controllers delegate to AvailabilityService, ReservationService, GuestService, etc.
- **Timezone handling**: All dates stored in UTC, converted using restaurant's timezone
- **Impersonation**: Super admin can manage any restaurant via session-based impersonation
- **Permission overrides**: Per-user denied permissions on top of role-based permissions

---

## Database Schema

21 tables including: `users`, `restaurants`, `tables`, `opening_hours`, `blocked_periods`, `reservations`, `guests`, `plans`, `subscriptions`, `invoices`, `roles`, `permissions`, `permission_overrides`

---

## Screenshots

> Add screenshots of: booking widget, restaurant dashboard (timeline), reservation list, guest CRM, admin panel, white label settings, subscription page

---

## Roadmap

- [ ] SMS integration (SMSAPI.pl)
- [ ] Payment gateway (Stripe / Przelewy24) for deposits
- [ ] Interactive floor plan (drag & drop tables)
- [ ] Multi-location support
- [ ] Reserve with Google partnership
- [ ] Real-time updates (Laravel Echo + Pusher)
- [ ] Reports & analytics dashboard
- [ ] Mobile app (API ready)

---

## License

This project is for portfolio/demonstration purposes.
