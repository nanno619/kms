# Blade View Structure

## Directory Structure

resources/views/
├── auth/
│   ├── login.blade.php
│   ├── register.blade.php
│   └── ...
│
├── components/
│   ├── auth/
│   │   └── layout.blade.php
│   │
│   ├── block/
│   │   └── ...
│   │
│   └── ui/
│       └── ...
│
├── layouts/
│   └── app.blade.php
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

### layouts/

Contains application-level layouts.

Examples:
- `app.blade.php`
- `guest.blade.php`

## General Principle

- Pages describe the screen.
- Layouts provide the overall page structure.
- Blocks provide reusable larger sections.
- UI components provide reusable small UI elements.
- Auth components are only for authentication-specific functionality.