# Architecture


## Overview

Laravel Quiz Studio is designed as an extensible quiz engine rather than a hardcoded quiz script. The assignment requires support for multiple question types, media, scoring, and future extensibility, so the project separates HTTP flow, data modeling, evaluation logic, and presentation into clear layers.

The core architectural goal is:

> Adding a new question type should not require rewriting controllers or duplicating scoring logic across the application.

To achieve this, the project uses:

- Laravel MVC
- Service Layer
- Factory Pattern
- Strategy Pattern
- Enum-based question type management
- Blade + vanilla JavaScript frontend

## Technology Choices

### Laravel

Laravel is used as the required framework. The project follows Laravel conventions for:

- Routes
- Controllers
- Eloquent models
- Migrations
- Seeders
- Blade views
- Storage
- Feature tests

### SQLite / MySQL Compatibility

The application works with SQLite by default and can also run with MySQL by changing the `.env` database configuration.

### Blade Frontend

Blade is used because the assignment allows Blade or simple JavaScript. This keeps the project Laravel-native and easy to review.

### Local Storage

Laravel local public storage is used for uploaded question images and option images.

## Folder Structure

Important folders:

```text
app/
├── Enums/
├── Evaluators/
├── Factories/
├── Http/Controllers/
├── Models/
└── Services/

database/
├── migrations/
└── seeders/

resources/views/
├── attempts/
├── dashboard/
├── layouts/
├── questions/
└── quizzes/

public/
├── css/
└── js/

routes/
└── web.php

tests/
└── Feature/

