# Castilla Admin Portal

The **Administrative Portal** of the LGU digital platform, duplicated from the
Esperanza Web Platform (`Upupapp/Esperanza-Web-Platform-frontend-`, commit
`43c8132`, 2 Dec 2026) as the starting point for Castilla. LGU personnel use it
to:

- process document requests (Dokyu) and assistance requests (Tulong)
- manage constituents, households and resident profiling, and the Papeles
  document repository
- publish Balita posts, banners, occasions and events
- run Sakuna, the disaster-management module (incidents, casualties, evacuation
  centres, evacuees, relief, damage assessment, BDRRMC forms, alerts, reports)
- manage personnel, roles, permissions, departments, reports and settings

Every admin screen is Esperanza's, unchanged. Branding, place names and sample
data are still **Esperanza, Masbate**; rebranding to Castilla comes next.
There is no citizen portal in this repository.

## Run it locally

Requirements: PHP 8.3, Composer, Node 20.

```bash
composer install
cp .env.example .env
php artisan key:generate
npm ci
npm run build          # required: without the Vite manifest every route 500s
php artisan serve --port=8001
```

Open http://127.0.0.1:8001 — it lands on the LGU personnel sign-in. For live
reload while editing, run `npm run dev` beside `php artisan serve`.

### Demo mode (default, no backend needed)

`VITE_DEMO_MODE=true` runs the whole portal on sample data inside the browser:
`resources/js/api/demo/` answers every API call the pages make, so every screen,
tab, window and form is clickable.

- Sign in with **any password**. The Employee ID picks the role:

  | Employee ID | Role | Scope |
  | --- | --- | --- |
  | `SA-001` | Super Administrator | Municipal |
  | `MA-001` | Municipal Administrator | Municipal |
  | `DH-001` | Department Head (MSWDO) | Municipal |
  | `DS-002` | Department Staff (MSWDO) | Municipal |
  | `FD-002` | Front Desk | Brgy. Poblacion |
  | `RO-001` | Records Officer | Municipal |
  | `IO-001` | Information Officer | Municipal |
  | `BS-001` … `BS-020` | Barangay Secretary | one barangay each |

  All personnel are in `config/esperanza_rbac.php`.
- Changes you make (approvals, new records, edits) are kept in this browser's
  localStorage. To start over, run `esperanzaDemoReset()` in the browser
  console and reload.
- The demo reads config fixtures from `resources/js/api/demo/fixtures.json`.
  After editing `config/esperanza*.php` or `resources/data/admin/*.php`, run
  `php scripts/demo-fixtures.php`, then `npm run build`.

### With a real backend

Set `VITE_DEMO_MODE=false` and `VITE_API_BASE_URL` to the API (for a local
Laravel API, `http://localhost:8000/api/v1`), then `npm run build` again,
because Vite bakes both into the bundle.

## Where each screen lives

Change a detail in the file below, then `npm run build` (or keep `npm run dev`
running) and reload.

| Address | File (`resources/views/…`) | Its tabs and windows |
| --- | --- | --- |
| `/`, `/admin/login` | `auth/admin-login.blade.php` | |
| `/admin/dashboard` | `admin/dashboard.blade.php` | `components/admin/dashboards/` |
| `/admin/notifications` | `admin/notifications.blade.php` | `components/notifications/` |
| `/admin/appointments` | `admin/appointments.blade.php` | |
| `/admin/document-requests` (Dokyu) | `admin/document-requests.blade.php` | `lazy/dokyu-prepared-document.blade.php`, `lazy/request-import-dokyu.blade.php` |
| `/admin/assistance-requests` (Tulong) | `admin/assistance-requests.blade.php` | `admin/tulong/`, `lazy/tulong-*.blade.php` |
| `…/types` | `admin/request-types.blade.php` | `admin/partials/type-catalog.blade.php` |
| `…/staff-access` | `admin/staff-access.blade.php` | |
| `/admin/payments` | `admin/payments.blade.php` | |
| `/admin/constituents/*` | `admin/constituents.blade.php` | `admin/constituents/` (tabs, views, modals), `lazy/constituents-*.blade.php` |
| `/admin/papeles` | `admin/papeles.blade.php` | |
| `/admin/communications/*` (Balita) | `admin/communications.blade.php` | `admin/communications/` |
| `/admin/reports`, `/admin/reports/analytics` | `admin/reports.blade.php` | `components/admin/report-sheet.blade.php` |
| `/admin/users/*` | `admin/users.blade.php` | `admin/users/` |
| `/admin/internal-forms` | `admin/internal-forms.blade.php` | `components/admin/internal-forms/` |
| `/admin/sakuna/*` | `admin/sakuna.blade.php` | `admin/partials/sakuna/tab-*.blade.php` |
| `/admin/settings/*` | `admin/settings.blade.php` | `admin/settings/` |
| `/verify` | `verify.blade.php` | |

- The sidebar is `components/admin/sidebar.blade.php`, the top bar and page
  frame `components/layouts/admin.blade.php`.
- Shared pieces (buttons, cards, badges, tables, modals, stat cards) are in
  `components/ui/`.
- Page behaviour (Alpine) is in `resources/js/` — `scope-admin-requests.js`,
  `scope-admin-records.js`, `scope-admin-settings.js`, `dashboards.js`,
  `sakuna-*.js` and the rest, loaded per page from `resources/js/app.js`.
- Colours and type: `resources/css/app.css`.
- Municipality, barangays and reference data: `config/esperanza*.php`.
- Routes: `routes/web.php`. A new route is exported automatically.

## Building the deployable site

```bash
npm run build && php export.php    # writes dist/ (static HTML, no PHP at runtime)
```

In production there is no PHP: `export.php` renders every route to flat HTML in
`dist/`. On Netlify, `netlify.toml` does this on every push (demo mode on; set
`APP_KEY` as an environment variable in the Netlify UI).

The SheetJS (`xlsx`) package installs from `cdn.sheetjs.com`, as in Esperanza;
a network that blocks that host will fail `npm ci`.

## Tests

```bash
php artisan test
bash scripts/gate.sh   # full check (build, tests, static export) before an important push
```

There is no pre-push hook: the gate is run by hand.

## Stack

Laravel 12 (routes and views only) · Blade · TailwindCSS 4 · Alpine.js ·
Chart.js · Lucide · Vite.
