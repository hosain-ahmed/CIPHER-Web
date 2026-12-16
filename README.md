# CIPHER — frontend handover

Open [cipher/index.html](cipher/index.html) in a desktop browser. No installation, server, database or login is required. Use sample details when trying forms.

This is a static HTML, CSS and vanilla JavaScript preview. Search, filters, pagination, hints and form validation work locally. Accounts, sessions, answer checking, purchases, rewards and saved changes are unavailable. The admin pages are open for design review. Browser storage is not used.

## Where to work

All paths below are relative to `cipher/`. Start new work from the cleaned `dev` branch. If your feature branch predates the cleanup, integrate `dev` first. Coordinate shared-file edits before merging back into `dev`.

| Area | Pages | Scripts |
| --- | --- | --- |
| Home | `index.html` | Shared scripts only |
| Accounts | `login.html`, `register.html`, `forgot.html`, `profile.html` | `js/login.js`, `js/register.js`, `js/profile.js`; reset is a static preview |
| Admin and community | `agents.html`, `dashboard.html`, `leaderboard.html`, `logs.html` | `js/admin.js`, `js/logs.js` |
| Missions | `missions.html`, `mission.html`, `create.html` | `js/missionfiles/` — `missions.js`, `mission.js`, `create.js` |
| Market | `blackmarket.html`, `shop.html`, `bounties.html`, `bounty.html` | `js/missionfiles/` — `shop.js`, `bounties.js`; bounty details and creation reuse `mission.js` and `create.js` |

Pages using the shared header load `js/data.js` (sample records), then `js/common.js` (navigation, formatting, alerts and pagination), then their page script. Keep that order. Shared styles are in `css/style.css` and `css/extra.css`; `css/dark.css` covers the market. Page-specific stylesheets match their HTML filenames. Header and footer markup is repeated in the HTML files.

## Checks before handing off changes

1. Open the page directly and through navigation. Check for console errors and missing files.
2. Filter missions by **Solved**. The sample agent has solved C-101. Compare the profile and leaderboard with the mission list: 1 solve, 50 XP, 115 coins and rank #8.
3. Open `mission.html?id=C-101`, toggle the hint and follow **Edit mission**. Check `mission.html?id=bad` for a missing-record message.
4. Try `bounty.html?id=1` and `create.html?type=bounty`. Verify the bounty form shows the reward field and hides mission-only inputs.
5. Try unmatched searches and clear the filters. Check invalid form inputs and confirm valid submissions show preview notices without saving anything.
