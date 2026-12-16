# CIPHER — Phase 7: PHP team setup

The PHP homepage reads featured missions from MySQL. The other pages remain HTML previews until their owners convert them. Preview statistics and the demo identity come from `cipher/js/data.js`, not the session. Login and registration are still previews.

## Run locally (each teammate)

1. Use PHP 8.1+ with PDO MySQL and MySQL 8 or XAMPP MariaDB. Start MySQL in XAMPP. For phpMyAdmin start Apache too.
2. On a **fresh** local setup, import `database/schema.sql` then `database/seed.sql` once using phpMyAdmin's Import tab. Both target `cipher`. If that database exists, check its contents first. Do not overwrite other work.
3. In PowerShell from the repository root run `C:\xampp\php\php.exe -S 127.0.0.1:8000 -t cipher`. Open http://127.0.0.1:8000/ and expect three featured missions. Serve only `cipher/` so private PHP files and SQL stay outside the web root. Do not open PHP files directly.
4. Default local connection: `127.0.0.1:3306`, user `root`, empty password. Override `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASSWORD` in your shell before starting PHP if needed. Never commit personal credentials.

Local test accounts (for use when login is implemented): `admin` / `AdminDemo7`, `0xK3Y_N0D3` / `AgentDemo7`, `shadow_byte` / `LockedDemo7` (locked). The demo agent already solved C-101. Use L-302 for a fresh solve. These fixtures are only for local coursework.

Check the fresh setup with `C:\xampp\php\php.exe tests/foundation.php` from the repository root.

## Phase 8: work in parallel

Follow `cipher/index.php` → `controllers/home.php` → `models/Mission.php` → `views/home.php`. Keep public entry points in `cipher/`, SQL in models and presentation in views. Use `page('missions')` with fixed page names for links; it chooses PHP when available and HTML during conversion. Remove preview scripts from converted pages.

| Person | Branch | Deliverables |
| --- | --- | --- |
| 1 | `feature/auth-profile` | Welcome, registration, login and profile updates. Use `password_hash` and `password_verify`, reject locked accounts before `signIn($id)`. The shared logout POST already exists. |
| 2 | `feature/missions-market` | Mission list, details, admin CRUD, AJAX answer submission with JSON results. Coordinate shared code and schema. |
| 3 | `feature/admin-community` | Leaderboard, personal logs, admin dashboard, agent listing and locking. Protect admin requests with `requireAdmin()` and prevent locking the built-in admin. |

- Load `includes/bootstrap.php` before output. Set `$user = currentUser()` for public pages, `requireUser()` for members or `requireAdmin()` for admins. Roles and locked status are read from the database. Set `$title` and optional `$stylesheet` before including the shared header. Escape HTML with `h()`.
- Use `db()->prepare()` for input. On changes, call `requirePost()` with a hidden `csrf` field from `csrfToken()` or send it as `X-CSRF-Token`. For AJAX, handle HTTP error statuses before reading JSON.
- `mission.php?id=C-101` uses `missions.code`; `mission_solves.mission_id` references numeric `missions.id`. Archive by setting `archived_at`. In one transaction insert the unique solve, increment XP/coins and add a `Mission Solved` log. Roll back on any error. Never send answers or password hashes to the browser.
- Keep market features, password changes/recovery, role promotion and manual account creation as previews. Coordinate changes to shared files. Each teammate merges the updated `dev` into their feature branch before starting.

## Where to work

All paths below are relative to `cipher/`. Start new work from the cleaned `dev` branch. If your feature branch predates the cleanup, integrate `dev` first. Coordinate shared-file edits before merging back into `dev`.

| Area | Pages | Scripts |
| --- | --- | --- |
| Home | `index.php` | PHP view `../views/home.php` |
| Accounts | `login.html`, `register.html`, `forgot.html`, `profile.html` | `js/login.js`, `js/register.js`, `js/profile.js`; reset is a static preview |
| Admin and community | `agents.html`, `dashboard.html`, `leaderboard.html`, `logs.html` | `js/admin.js`, `js/logs.js` |
| Missions | `missions.html`, `mission.html`, `create.html` | `js/missionfiles/` — `missions.js`, `mission.js`, `create.js` |
| Market | `blackmarket.html`, `shop.html`, `bounties.html`, `bounty.html` | `js/missionfiles/` — `shop.js`, `bounties.js`; bounty details and creation reuse `mission.js` and `create.js` |

Static previews load `js/data.js` before `js/common.js`. Shared styles are in `css/style.css` and `css/extra.css`; `css/dark.css` covers the market. Use `includes/header.php` and `includes/footer.php` on PHP pages.

## Static preview checks

1. Open the page directly and through navigation. Check for console errors and missing files.
2. Filter missions by **Solved**. The sample agent has solved C-101. Compare the profile and leaderboard with the mission list: 1 solve, 50 XP, 115 coins and rank #8.
3. Open `mission.html?id=C-101`, toggle the hint and follow **Edit mission**. Check `mission.html?id=bad` for a missing-record message.
4. Try `bounty.html?id=1` and `create.html?type=bounty`. Verify the bounty form shows the reward field and hides mission-only inputs.
5. Try unmatched searches and clear the filters. Check invalid form inputs and confirm valid submissions show preview notices without saving anything.
