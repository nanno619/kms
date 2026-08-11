# Blade View Structure

## Directory Structure

resources/views/
├── auth/
│   ├── login.blade.php
│   ├── register.blade.php
│   └── ...
│
├── dashboard/
│   ├── index.blade.php
│   └── ...
│
├── components/
│   ├── auth/
│   │   └── layout.blade.php
│   │
│   ├── block/
│   │   └── ...
│   │
│   ├── layouts/
│   │   └── app.blade.php
│   │
│   └── ui/
│       └── ...
│
└── welcome.blade.php

## Rules

### auth/

Contains actual authentication pages.

Examples:
- `login.blade.php`
- `register.blade.php`
- `forgot-password.blade.php`
- `reset-password.blade.php`

Do not put reusable UI components here.

### dashboard/

Contains authenticated application pages (post-login).

Examples:
- `index.blade.php`
- `settings.blade.php`

Not an auth concern — do not nest this under `auth/`, even though it's
reached right after logging in. Reusable dashboard sections (stat cards,
activity feed) belong in `components/block/`, not here.

### components/auth/

Contains authentication-specific reusable components.

Examples:
- `layout.blade.php`
- `branding.blade.php`

Do not put generic UI components here.

### components/ui/

Contains small, reusable UI components shared across the application.

Examples:
- button
- input
- select
- modal
- alert
- badge
- dropdown

Prefer existing UI components before creating new ones.

### components/block/

Contains larger reusable page sections or blocks.

Examples:
- page header
- dashboard statistics
- profile section
- summary section

### components/layouts/

Contains application-level layouts, used via `<x-layouts.app>`.

Examples:
- `app.blade.php`
- `guest.blade.php`

Must live under `components/`, not a top-level `layouts/` directory —
Blade's `<x-...>` component tags only resolve paths under
`resources/views/components/`. A layout placed outside `components/`
cannot be referenced with `<x-layouts.app>`.

## General Principle

- Pages describe the screen.
- Layouts provide the overall page structure.
- Blocks provide reusable larger sections.
- UI components provide reusable small UI elements.
- Auth components are only for authentication-specific functionality.