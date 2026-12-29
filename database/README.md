# Database

MeepleMatchups stores everything in a single SQLite file, `database/app.db`. That file is generated and is not committed. What is committed is the recipe for building it, so anyone who clones the repository gets the same schema and the same demo data.

## Files

| File | Purpose |
| --- | --- |
| `schema.sql` | Table and index definitions. The source of truth for the design. |
| `seed.sql` | Fictional demo data: members, games, venues, wishlists, connections, featured games and 300 sample plays. |
| `build.php` | Builds `app.db` from the two files above. |
| `app.db` | The generated database. Git-ignored. |
| `app.db.bak` | The previous database, kept automatically on each rebuild. |

## Tables

| Table | What it holds |
| --- | --- |
| `members` | People who use the public app, with their plan, contact details and preferred contact method. |
| `games` | The game catalogue: title, play time and player counts. |
| `venues` | Places to play, grouped by province. |
| `featured_games` | Which games each venue features. Managed from the admin portal. |
| `preferred_venues` | The venues each member likes to play at. |
| `wishlist_items` | The games each member wants to play. |
| `connections` | Links between members, used by Find a Player and Log a Play. |
| `plays` | One row per logged play: game, venue and date. |
| `play_players` | Who took part in each play, and their score. |
| `administrators` | Admin portal accounts, with bcrypt password digests and login timestamps. |

Foreign keys are switched on for every connection, so a row can't point at something that doesn't exist.

## Building the database

```bash
php database/build.php
```

Run it after any change to `schema.sql` or `seed.sql`, or whenever you want to reset to a clean state. If a database already exists it is renamed to `app.db.bak` before the new one is built, so a rebuild never destroys anything by accident. The script prints each table it created and how many rows it holds.

### Dates in the seed data

The seed plays are dated September to December 2026. The last statements in `seed.sql` do two things so the demo always looks current:

1. They move a few plays between months, so the dashboard shows a visible month-over-month change.
2. They shift every play forward in whole weeks so the newest play lands within a week of the day the database is built.

Only the `played_on` column changes. Rebuild the database to get a fresh set of dates.

### Demo accounts

The admin account is the `administrators` row in `seed.sql`. Its password is stored as a bcrypt digest. To set a different password, generate a new digest and paste it into that row:

```bash
php scripts/hash-password.php 'your-new-password'
```

The demo logins are listed in the main [README](../README.md#demo-accounts-fictional-for-the-seed-data-only).

## Editing the schema

Edit `schema.sql`, not the `.db` file. A database tool such as DB Browser for SQLite is great for looking at data and testing queries, but any change made there only goes into `app.db`. The next rebuild would quietly throw it away. Treat `app.db` as disposable output.

## Using a different database file

Set the `COMP3512_DB` environment variable. Both `build.php` and the application read it. The name is left over from the course starter this project was built on.

```bash
# PowerShell
$env:COMP3512_DB="scratch.db"
php database/build.php

# macOS / Linux
COMP3512_DB=scratch.db php database/build.php
```

A bare filename is created inside `database/`; a full path is used as it is. This is handy for experimenting without touching your main data.
