# Practical Assessment — Example Project

This is a **paid practical task** for the AI-Assisted Full Stack Developer role (Laravel / Vue 3 / TypeScript).

The codebase is a simplified copy of our production architecture (**Marketing Mindset / Layer Frame 2**). Your job is to run it locally the same way we run MM, fix broken areas, and add a small feature using AI as part of your workflow.

**Time budget:** 6–10 hours (spread over a few days is fine)  
**Deliverable:** Working local setup + fixes + new feature + short write-up

---

## What you are working with

| Layer | Tech |
|---|---|
| Backend | PHP 8.2+, Laravel 11, Layer Frame 2 (`cyberma/laravel-layer-frame`) |
| Frontend | Vue 3, Vite, TypeScript, Pinia, Element Plus |
| SSR | Express dev server on port **8088** (`FrontEnd/Server/`) |
| Data | MySQL, session/cache in database |
| Local routing | Apache (or nginx) proxies `/api/*` → Laravel, everything else → Node SSR |

### Architecture (same idea as production MM)

```
Browser → Apache (local.example-project.net)
            ├─ /api/*     → Laravel (public/)
            └─ /*         → Node SSR (port 8088)

Laravel modules: app/Modules/{Module}/
  - Contracts, Models, Repositories, Services, ModelMaps, ApiMaps
  - Controllers in app/Http/Controllers/

Frontend modules: FrontEnd/Modules/{Module}/
  - Views, components, Services, Models, Brokers/ApiEndPoints.ts
  - Shared IoC aliases: #IoC/Services/*, #Modules/*
```

**Important:** This repo uses the **older central routing style** (`routes/admin.php`, `routes/user.php`, `routes/public.php`). Production MM auto-loads routes from `app/Modules/*/Routes/`. Follow the patterns already in this repo.

---

## Phase 1 — Local environment setup

Get the app running end-to-end like MM. Document any blockers you hit.

### Prerequisites

- PHP 8.2+ with extensions: curl, fileinfo, openssl, zip
- Composer
- Node.js LTS + npm (or pnpm)
- MySQL 8+
- Apache **or** nginx with reverse proxy
- Windows: edit `C:\Windows\System32\drivers\etc\hosts` as Administrator

### Steps

1. **Clone / unzip** the project and install dependencies:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

2. **Database**
   - Create database: `example_project`
   - Update `.env` DB credentials
   - Run migrations and seed:
     ```bash
     php artisan migrate
     php artisan db:seed --class=Database\\Seeders\\FirstDatabaseSeeder
     ```

3. **Frontend**
   ```bash
   cd FrontEnd
   cp .env.example .env
   npm install
   npm run dev
   ```
   SSR dev server should listen on **8088**.

4. **Hosts file**
   ```
   127.0.0.1   local.example-project.net
   127.0.0.1   cdn.local.example-project.net
   ```

5. **Apache virtual host** (adjust paths to your machine)
   - See `README.md` for the full `httpd-vhosts.conf` snippet
   - `DocumentRoot` must point to this project's `public/` folder
   - Proxy non-`/api` traffic to `http://local.example-project.net:8088`

6. **Verify**
   - `http://local.example-project.net/api/public/health-check` → JSON healthy
   - `http://local.example-project.net` → Vue SSR app loads
   - Login works (see credentials below)

### Test credentials (after seed)

| User | Email | Password |
|---|---|---|
| Admin | `admin@example-project.net` | `admin` |

Admin area: `/admin/users` after login.

### Phase 1 deliverable

Short notes (bullet list is fine):

- OS, PHP/Node/MySQL versions
- Apache or nginx config you used
- Any `.env` changes beyond the example
- Screenshots or confirmation that login + admin users page load

---

## Phase 2 — Fix broken features

The project is **intentionally incomplete**. Do not rewrite unrelated code. Fix the issues below using existing Layer Frame patterns.

Work through these in order. Later tasks depend on earlier ones.

### Task 2A — UserFinance module (backend boot blocker)

`app/Modules/UserFinance/` is **missing**, but the app references it in:

- `app/Modules/User/Providers/UserServiceProvider.php`
- `app/Modules/Auth/Services/RegistrationService.php`
- `routes/admin.php` and `routes/user.php` (controllers missing)

**Goal:** Implement the `UserFinance` module so Laravel can resolve routes and registration works.

Suggested approach:

1. Study `UserBilling` in `app/Modules/User/` as a reference
2. Use `Generators/generator-lf2/app` if helpful
3. Create migration for `user_finances` (at minimum: `id`, `user_id`, `balance` decimal, `currency`, timestamps)
4. Implement contracts, model, factory, map, repository, service provider bindings
5. Add `UserFinanceController` (admin) and `UserFinancesController` (user) with:
   - `GET api/admin/user-finances/{userId}/by-user-id`
   - `GET api/user/user-finances/by-current-user`

Add at least **one PHPUnit feature test** for the user endpoint.

### Task 2B — Admin users list: billing not attached

**Symptom:** Admin → Users list shows users but billing data is missing/wrong even though `user_billings` has seed data.

**Hint:** `UsersService::addBillingsToUsers()` has a logic bug. Fix it and verify the admin users API returns billing for user id 2.

### Task 2C — User profile page broken

**Symptom:** `/profile` (or My Account) does not work correctly.

Known issues (you may find more):

- `FrontEnd/Modules/Users/Views/UserProfile.vue` — API response handling / error handling (`// ToDo` comments)
- Missing components referenced by the view:
  - `FrontEnd/Modules/Users/components/UserEditModal.vue`
  - `FrontEnd/Modules/Users/components/UserInvoices.vue`

**Goal:** Profile page loads for the logged-in user, shows billing info from seed, edit modal opens (can be minimal UI), invoices tab renders a sensible placeholder or real data if you wire it.

### Task 2D — Subscriptions admin page

**Symptom:** Admin → Users → Subscriptions crashes or shows nothing useful.

Known gaps:

- `FrontEnd/IoC/Services/SubscriptionService.ts` is **missing** (imported by `SubscriptionAdmin.vue`)
- No Laravel `Subscriptions` module / API routes (endpoints exist in `ApiEndPoints.ts` only)
- Add/Edit subscription UI is incomplete (modal component commented out; button wiring issue)

**Goal:**

1. Create backend `Subscriptions` module (migration `subscriptions` table: `id`, `name`, `price`, `currency`, `interval`, `active`, timestamps)
2. Admin CRUD API under `api/admin/subscriptions`
3. `SubscriptionService.ts` on the frontend
4. Subscriptions admin page lists, searches, and opens add/edit modal

Add at least **one API feature test** for list or create.

### Phase 2 deliverable

- List of files changed per task
- How you found each bug
- Test commands you ran and results

---

## Phase 3 — AI-assisted new feature

Use **Claude Code, Cursor, or similar** to help build this — we want to see *how* you use AI, not whether you avoid it.

### Feature: Admin User Notes

Add an internal admin-only notes feature:

- An admin can view and add text notes on a user (not visible to the user)
- Data model: `user_notes` (`id`, `user_id`, `author_id`, `body`, `created_at`, `updated_at`)
- Backend: full LF2-style module with service layer (business rules in service, not controller)
- API:
  - `GET api/admin/users/{userId}/notes`
  - `POST api/admin/users/{userId}/notes`
- Frontend: notes panel on admin user detail or a small modal from the users table
- Permission: reuse `Users/get` and `Users/update` or add explicit permission — justify your choice in the write-up
- Tests: at least one feature test

### AI usage write-up (required)

In `ASSESSMENT-WRITEUP.md` (create this file in the project root), include:

1. Which AI tool(s) you used
2. Exact prompts or prompt strategy for Phase 3 (paste 2–3 representative prompts)
3. What you accepted vs rejected from AI output
4. What you verified manually
5. One place AI was wrong and how you caught it

---

## Submission

Send back:

1. Git repo link **or** zip (exclude `vendor/`, `node_modules/`, `.env`)
2. `ASSESSMENT-WRITEUP.md`
3. Instructions to run your final setup (if different from above)
4. Total hours spent

### We will evaluate

| Area | Weight |
|---|---|
| Environment setup (Apache/SSR/API split) | 15% |
| Layer Frame architecture adherence | 25% |
| Bug fixing quality (root cause, minimal diff) | 25% |
| New feature completeness | 20% |
| Tests + AI workflow documentation | 15% |

### Rules

- You may use AI, Stack Overflow, and docs freely
- Do not paste production secrets into the repo
- Keep changes focused — no drive-by refactors
- Ask clarifying questions if blocked > 30 minutes

Good luck.
