# HANSA Aircraft Services PLC — Internal Service Portal (Code Demo)

Clickable Laravel demo modelled on the Aviet Technic portal video. **Demo only — sample data, not real operational data.** No Aviet logo, photo or asset is used.

## What is included

- Login (`GET /`) — HANSA logo, "Please fill in your credentials to login", Username or Email + Password, blue Login button, Forgot Password placeholder page (contact IT — no fake reset flow).
- Stations list (`GET /stations`) — dark navy nav (Home, Approvals, Stations, Manuals), "HANSA Aircraft Services Stations Control", "Request Station Addition" (note only), 12 station cards. DAC/Dhaka is highlighted/selected.
- Station dashboard (`GET /stations/DAC`) — "Welcome to HANSA Aircraft Services Dhaka (DAC) Station Control", tabs Activity / Tools / Chemicals/Consumables / Parts / Staff, glass tiles with "Click Here".
- Activity (`GET /stations/DAC/activity`) — "Dhaka (DAC) (WIP) Activity Report", **217 real seeded rows**, New/Edit/Delete (persist in SQLite), Search, CSV export (real download), Print, pagination 10/page, all 23 columns from the video.
- Tools (`GET /stations/DAC/tools`) — 12 rows incl. AH-001, Stored, Calibration 2026-04-29, Due 2027-04-18, "Tool Store Rack 1-B". New/Edit/Delete work.
- Chemicals/Consumables (`GET /stations/DAC/chemicals`) — exactly **15 rows** incl. Eye Irrigation Fluid, Aircraft Insecticide Spray 400ml, Hand Wash, AEROSHELL FLUID 41. New/Edit/Delete work.
- Parts (`GET /stations/DAC/parts`) — **208 real seeded rows** incl. 3041-10528AC, O-Ring, Serviceable, Qty 6, Due 2027-10-31, Bonded Store Rack 1-4-3, Authorized Release Certificate (8130-3). New/Edit/Delete work; Edit form has Certificate 1 / Certificate 2 file fields (demo stores only the file names).
- Other stations show the same DAC sample data, clearly labelled as sample.

## What is NOT included

Approvals, Manuals and Staff — visible in the nav/tabs but their contents were not shown in the Aviet video, so clicking them shows a "not in demo" note. They are Phase 2. No real user/role management — one hardcoded demo login only.

## Demo login

- Email: `demo@hansa.aero`
- Password: `demo1234`

Hardcoded in `AuthController` for this demo only. Do not use in production.

## Design (per HASAN's update)

- Background image: `public/images/bg-aircraft.jpg` — aircraft wing above clouds at sunset, downloaded from Unsplash (photo ID 1436491865332-7a61a109cc05, freely licensed, served locally — no hotlink, not Aviet's photo). Used full-screen behind the login card, and behind the stations list and station dashboard pages.
- Glassmorphism cards: station cards and dashboard tiles use semi-transparent white `rgba(255,255,255,0.70)`, `backdrop-filter: blur(12px)`, 1px light border, soft shadow, rounded corners, so the background photo shows through. DAC selected card: 2px blue `#0f298f` border, less transparent. Hover: lift + stronger shadow.
- Logo: `public/images/hansa-logo.png` (full, login page) and `public/images/hansa-logo-256.png` (nav) — HANSA's own logo supplied by HASAN.
- Colours: navy `#0a2a5e`, blue `#0f298f`, green `#159a6c`, green-to-blue gradient primary buttons.
- Tailwind is loaded via CDN script in the layout **for this demo only** — the real build should use a proper Tailwind/Vite build.

## Speed — why it loads fast (like the video)

- Server-rendered Blade (no big JS SPA bundle), pagination 10/page — never loads all 217/208 rows at once.
- DB indexes on `station_code`, `flight_date`, `part_no`, `tool_no`.
- Search filters in SQL (`LIKE` on indexed/text columns), only the page's 10 rows are selected.
- One local background image (215 KB), one local logo — no external images, no heavy JS libraries.

## How to run — this VM (Ubuntu)

```sh
PHP=/home/hatch/workspace/php84-build/sapi/cli/php
cd ~/workspace/hansa-portal-demo
$PHP artisan migrate:fresh --seed   # first run only (or if you want fresh sample data)
$PHP artisan serve --port=8000
# open http://127.0.0.1:8000 — login demo@hansa.aero / demo1234
```

Composer (already installed here): `~/workspace/composer.phar` — `$PHP ~/workspace/composer.phar ...`

## How to run — HASAN's Windows Laragon machine

1. Copy this whole `hansa-portal-demo` folder to `C:\laragon\www\hansa-portal-demo`.
2. In Laragon, use PHP 8.4 (the project needs PHP 8.2+; SQLite is built in).
3. In a terminal in that folder:
   ```
   php artisan migrate:fresh --seed
   php artisan serve --port=8000
   ```
   Or serve it via Laragon Apache as `http://hansa-portal-demo.test` — then run `php artisan migrate:fresh --seed` once from that folder.
4. Open the site and log in with `demo@hansa.aero` / `demo1234`.
5. No MySQL needed — the demo uses `database/database.sqlite`. To reset the sample data, re-run `php artisan migrate:fresh --seed`.

## Tests

One targeted feature test only:

```sh
$PHP artisan test --filter=DemoPortalTest
```

It covers login, the activity list showing "Showing 1 to 10 of 217 entries", and the tools/chemicals/parts lists.
