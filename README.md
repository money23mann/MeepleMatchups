# MeepleMatchups

> A board-game community platform. Members keep wishlists, find people to play with and log plays; staff monitor activity from a server-rendered analytics portal.

[![CI](https://github.com/money23mann/MeepleMatchups/actions/workflows/ci.yml/badge.svg)](https://github.com/money23mann/MeepleMatchups/actions/workflows/ci.yml)
![PHP](https://img.shields.io/badge/PHP-8.x-777bb4?logo=php&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-3-003b57?logo=sqlite&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-vanilla-f7df1e?logo=javascript&logoColor=black)
![License](https://img.shields.io/badge/license-all%20rights%20reserved-lightgrey)

MeepleMatchups was built as the capstone project for a third-year web development course. It has two halves that share one SQLite database:

- **Public app:** a mobile-first single-page app in vanilla JavaScript, with no frameworks and no libraries.
- **Admin portal:** a PHP site with session-based authentication and an analytics dashboard, with no client-side JavaScript.

## GIF Demos

![Public app demo](docs/gifs/public-app-demo.gif)
![Admin portal demo](docs/gifs/admin-portal-demo.gif)

## Screenshots

**Admin portal**

![Admin dashboard](docs/screenshots/admin-dashboard.png)

**Public app** (375px-wide phone layout)

<p align="center">
  <img src="docs/screenshots/public-dashboard.png" alt="Member dashboard with wishlist" width="260">
  <img src="docs/screenshots/public-find-player.png" alt="Find a Player results" width="260">
  <img src="docs/screenshots/public-log-play.png" alt="Log a Play dialog" width="260">
</p>

<details>
<summary>All pages</summary>

| Public app | Admin portal |
| --- | --- |
| ![Login](docs/screenshots/public-login.png) | ![Login](docs/screenshots/admin-login.png) |
| ![Add a game](docs/screenshots/public-add-game.png) | ![Members](docs/screenshots/admin-members.png) |
| | ![Venues](docs/screenshots/admin-venues.png) |
| | ![Featured games](docs/screenshots/admin-venue-featured-games.png) |

</details>

## Table of contents

- [Features](#features)
- [Tech stack](#tech-stack)
- [Getting started](#getting-started)
- [Configuration](#configuration)
- [Usage](#usage)
- [API reference](#api-reference)
- [Project structure](#project-structure)
- [Testing and code quality](#testing-and-code-quality)
- [Design decisions](#design-decisions)
- [Known limitations and next steps](#known-limitations-and-next-steps)
- [Troubleshooting](#troubleshooting)
- [Acknowledgements](#acknowledgements)
- [License](#license)
- [Contact](#contact)

## Features

**Public app (members)**

- Log in with an email address or a cell number. No password: members identify themselves, as the project brief specified.
- Dashboard with profile, plan badge and preferred venues.
- Wishlist with game search (suggestions start at three characters), add and remove, cached per member in `localStorage`.
- **Find a Player:** see which of your connections also want a game, with their contact details, preferred contact method and venues.
- **Log a Play:** choose a game, venue and date, add players with scores, and save. The winner (or a tie) is announced, and the play and its players are written in one database transaction.
- Designed for a 375px-wide screen first.

**Admin portal (staff)**

- Secure login with bcrypt digests and session-based authorization on every admin route.
- "Last login" notice, shown once after signing in.
- **Dashboard:** plays this month vs. last month with percentage change, average plays per member by plan, plays by day of week, and the top games this month, all drawn with CSS only.
- **Member data:** filter by plan and sort by name.
- **Venue listings:** venues grouped by province, with featured games that can be added and removed.

## Tech stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8 with a small micro-framework (router, PDO helper, view/partial system) |
| Database | SQLite 3, built from `database/schema.sql` and `database/seed.sql` |
| Frontend | Vanilla JavaScript (ES modules, `fetch`, `async`/`await`), HTML `<template>` and `<dialog>`, CSS custom properties |
| Tooling | Node 20.19+ for ESLint, Prettier and the check scripts |
| CI | GitHub Actions |

No Composer, no frameworks, no CDN scripts, and no build step.

## Getting started

### Prerequisites

- **PHP 8.x** with the `pdo_sqlite` extension (developed on PHP 8.5)
- **Node 20.19 or newer**, only for linting and the test scripts; the app does not need it
- Git

No web server, Docker or database server is required.

```bash
php --version          # 8.x
php -m | grep sqlite   # should list pdo_sqlite and sqlite3
node --version         # v20.19 or newer (optional)
```

On Windows PowerShell, use `php -m | Select-String sqlite`. On macOS, `brew install php` includes `pdo_sqlite`.

### Installation

```bash
git clone https://github.com/money23mann/MeepleMatchups.git
cd MeepleMatchups

# Optional: development tooling (linting, formatting, checks)
npm install

# Build the SQLite database from schema.sql and seed.sql
php database/build.php

# Start the development server
npm run serve
# or, without npm:
php -S localhost:8000 -t www/public www/public/index.php
```

Then open:

- Public app: <http://localhost:8000/>
- Admin portal: <http://localhost:8000/admin>

The database file (`database/app.db`) is generated and git-ignored. Run `php database/build.php` again at any time to reset to the seed data; the previous file is kept as `app.db.bak`.

## Configuration

| Setting | How | Notes |
| --- | --- | --- |
| Port | `-S localhost:8001` in the server command | Use any free port. |
| Database file | `COMP3512_DB` environment variable | A bare filename lives in `database/`; a full path is used as-is. See [`database/README.md`](database/README.md). |
| Admin credentials | `administrators` row in `database/seed.sql` | Stored as a bcrypt digest, never as plain text. |
| Seed data | `database/seed.sql` | Members, games, venues, wishlists, connections and 300 sample plays. |
| Colours | `www/public/styles/theme.css` | One palette shared by both apps. |

`COMP3512_DB` keeps the name it had in the course starter; it is simply the "which database file" setting.

### Seed dates stay current

The seed data ends in December 2026. So that the dashboard never looks empty, the end of `seed.sql` shifts every play forward in whole weeks each time the database is built, so the newest play always lands within a week of the build date. This changes only the `played_on` column.

### Changing the admin password

Generate a digest, paste it into the `administrators` row of `database/seed.sql`, then rebuild:

```bash
php scripts/hash-password.php 'your-new-password'
php database/build.php
```

## Usage

### Demo accounts (fictional, for the seed data only)

| App | Login |
| --- | --- |
| Admin portal | `admin@meeplematchups.example` / `MeepleDemo!Admin` |
| Public app | email `aidan.mckenzie@example.test` (no password) |
| Public app | cell number `780-555-0106` (dashes required) |

Change the admin password before exposing any instance to a network.

### Quick tour

1. In the public app, log in as the demo member, search for a game (try `Car`), and add it to the wishlist.
2. Press **Find a Player** on a wishlist game to see which connections want it too.
3. Press **Log a Play**, pick a game, venue and date, add players with scores, and save.
4. In the admin portal, log in and watch the dashboard numbers change. Then try the member filter and the venue listings.

## API reference

All endpoints return `application/json`.

| Method | Endpoint | Purpose |
| --- | --- | --- |
| `POST` | `/api/login` | Look up a member by email or cell number |
| `GET` | `/api/member?id=` | Member profile, preferred venues and connections |
| `GET` | `/api/wishlist?member_id=` | A member's wishlist, with featured venues per game |
| `GET` | `/api/games?search=` | Search games by title |
| `POST` | `/api/wishlist` | Add a game to a member's wishlist |
| `DELETE` | `/api/wishlist/:game_id?member_id=` | Remove a game from the wishlist |
| `GET` | `/api/players/:game_id?member_id=` | Connections who also want a game |
| `POST` | `/api/plays` | Validate and save a play, with its players, in a transaction |

Admin pages (session required, except the login page):

| Method | Route | Purpose |
| --- | --- | --- |
| `GET` / `POST` | `/admin` | Login form and submission |
| `GET` | `/admin/dashboard` | Analytics dashboard |
| `GET` | `/admin/members` | Member list (`?plan=` and `?sort=`) |
| `GET` | `/admin/venues` | Venue list (`?venue=` for featured games) |
| `POST` | `/admin/venues/add` | Add a featured game to a venue |
| `GET` | `/admin/venues/remove` | Remove a featured game from a venue |
| `GET` | `/admin/logout` | End the session |

## Project structure

```
www/
  public/        Document root: index.php front door, js/app.js, styles/
  routes/        web.php (pages) and api.php (JSON endpoints)
  controllers/   admin/, api/ and app/: one file per route
  views/         app/ (public), admin/ (restricted), partials/ (shared fragments)
  queries/       DatabaseQueries.php: one method per question asked of the database
  core/          Router and DatabaseHelper (from the course starter)
  config/        Database location
  coretools.php  Global helpers: e(), view(), redirect(), ...
database/        schema.sql, seed.sql, build.php (kept outside the web root)
scripts/         Repository checks (also run in CI) and hash-password.php
docs/            Screenshots (and GIFs)
.github/         CI workflow
```

A request travels: `index.php` → router (`routes/`) → controller → query methods → view.

## Testing and code quality

```bash
npm run check         # framework rules: no dependencies, output escaping, core untouched
npm run lint:php      # php -l on every PHP file
npm run smoke         # boots the server and checks responses
npm run lint          # ESLint on the JavaScript
npm run format:check  # Prettier check on JS and CSS
```

CI runs the framework check and the smoke test on every push. The smoke test expects that no database file exists yet, so delete `database/app.db` before running it locally.

## Design decisions

- **Security:** every database value is a bound parameter; every value echoed into a view goes through `e()`; admin routes are session-restricted; passwords are stored as bcrypt digests (cost 15); the database lives outside the web root.
- **State:** the public app keeps its view state in memory and caches only the wishlist in `localStorage`. The admin portal keeps authentication in the server session and shows "last login" once through a cookie.
- **No client-side JavaScript in the admin portal:** the charts are pure CSS driven by a `--pct` custom property set from PHP.
- **Atomic writes:** logging a play inserts into `plays` and `play_players` inside one transaction, rolled back on any failure.
- **One design system:** `theme.css` holds the palette and tokens loaded by both apps, so a colour change happens in one place.

## Known limitations and next steps

- The public API is unauthenticated by design (members log in by email or cell number only), and the admin "remove featured game" action is a plain link, so there are no CSRF tokens. A production version would add real member authentication and POST/DELETE actions with tokens.
- There is no login rate limiting.
- PHP's built-in server is for development only: it handles one request at a time and shows full errors in the browser. A deployed version would sit behind Apache or nginx with PHP-FPM and error display switched off.
- SQLite suits a single-server demo; a multi-server deployment would move to a client-server database.

## Troubleshooting

| Symptom | Fix |
| --- | --- |
| `could not find driver` | Enable `extension=pdo_sqlite` in `php.ini` (`php --ini` shows where). |
| `No SQLite database file here` | Run `php database/build.php`. |
| `Failed to listen on localhost:8000` | The port is busy; use `-S localhost:8001`. |
| Page loads without styling | The static-file check at the top of `www/public/index.php` was changed. |
| Smoke test fails about a database file | Delete `database/app.db` and run it again. |

## Acknowledgements

The PHP micro-framework (router, database helper, view helpers), the check scripts and the CI setup come from a small starter template supplied with the course, released under the MIT License (see [`LICENSE-STARTER-TEMPLATE`](LICENSE-STARTER-TEMPLATE)). The application built on top of it is my own work: the database design and queries, the admin portal, the public app, the styling and the documentation.

## License

Copyright (c) 2026 Money Mann. All rights reserved. The source is public for review and local evaluation; see [`LICENSE`](LICENSE) for exactly what is and isn't permitted. The starter-template files remain under their MIT license.

## Contact

Money Mann · [LinkedIn](https://www.linkedin.com/in/money-mann) · [GitHub](https://github.com/money23mann) · mannmoney282@gmail.com
