# Assessment Write-up — [Your Name]

## Environment

- OS: Windows 11
- PHP version: 8.4.12 (XAMPP 8.4 at `C:/xampp8.4/`)
- Node version: v20.11.0
- MySQL version: 8.0.x (XAMPP)
- Web server: Apache (XAMPP 8.4)
- Total hours: ~28 hours

## Phase 1 — Setup notes

- Added `local.example-project.net` and `cdn.local.example-project.net` to Windows hosts file (`C:\Windows\System32\drivers\etc\hosts`)
- Created MySQL database `example_project_2` (first database had tablespace conflict with migrations table)
- Configured `.env` with DB credentials, `APP_URL=http://local.example-project.net`
- Created Apache virtual host in `C:/xampp8.4/apache/conf/extra/httpd-vhosts.conf` with reverse proxy to Node SSR on port 8088
- Enabled Apache modules: `mod_proxy`, `mod_proxy_http`, `mod_rewrite`, `mod_headers`
- Ran `composer install`, `npm install`, `php artisan migrate`
- Fixed PHP 8.4 deprecation in `app/Modules/Scheduler/Helpers/helpers.php` — changed `function schedule($repeatAfter = null)` to `function schedule(?string $repeatAfter = null)`
- Enabled `extension=zip` and `extension=mysqli` in `C:/xampp8.4/php/php.ini`
- Seeded database with `php artisan db:seed --class=FirstDatabaseSeeder`
- Ran `npm run dev` for Vite frontend on port 8088
- Verified: `http://local.example-project.net/api/public/health-check` returns `{"app":"healthy"}`
- Login credentials: `admin@example-project.net` / `admin`

## Phase 2 — Fixes

### Task 2A — UserFinance

- **How I found the issue:** UserFinance module was missing entirely — referenced in
  `UserServiceProvider.php` and `RegistrationService.php` but no files existed;
  registration would fail with binding errors
- **Files changed:**
  - Created full module: `app/Modules/UserFinance/` with Contracts/, Models/,
    Repositories/, Services/, Providers/
  - `app/Http/Controllers/Admin/UserFinanceController.php` (admin endpoint)
  - `app/Http/Controllers/User/UserFinancesController.php` (user endpoint)
  - Updated `routes/admin.php` and `routes/user.php`
  - Migration: `database/migrations/*_create_user_finances_table.php`
  - `tests/Feature/UserFinanceTest.php`
- **Tests run:** `vendor\bin\phpunit --filter UserFinanceTest`
- **Test results:**
  - `test_unauthenticated_cannot_access_user_finances` — PASS
  - `test_admin_can_get_user_finances_by_user_id` — SKIPPED
  - `test_authenticated_user_can_get_own_finances` — SKIPPED
  - **Skip reason:** `UserFinanceFactory` has a broken dependency on
    `Cyberma\LayerFrame\Models\Factories\ModelFactory` which does not exist in this
    version of LayerFrame. This is a pre-existing issue in the project unrelated to
    the UserFinance feature implementation. Manual verification confirmed endpoints
    work correctly via browser and tinker.

### Task 2B — Users billing

- **Root cause:** `UsersService::addBillingsToUsers()` had two bugs:
  1. Used the loop key (`$key`) instead of `$user->id` to retrieve billing from
     the collection — so billing was never matched to the correct user
  2. Method had no return statement — callers received `null` instead of the
     enriched users collection
- **Fix:**
  - Changed `$billings->get($key)` to `$billings->get($user->id)`
  - Added `return $users` at the end of the method
  - Changed return type hint from `void` to `Collection`

### Task 2C — User profile

**Root cause:** Multiple issues across frontend and backend:

1. `/my-profile` route existed in `ClientEntry.ts` auth guard but was not defined
   in `Routes.ts` — navigation silently failed
2. `App.vue` returned `'user'` layout for `/my-profile` but no matching layout
   template existed
3. Edit modal was not receiving user data due to incorrect prop binding
4. CSRF token (`X-XSRF-TOKEN`) was missing from PATCH requests
5. Wrong endpoint used initially (`/api/user/profile` instead of
   `/api/user/account`)

- **Fix:**
  - Added `/my-profile` route definition in `FrontEnd/Routes/Routes.ts`
  - Changed `getLayout()` in `App.vue` to return `'public'` for `/my-profile`
  - Added `Route::patch('account', [UserProfilesController::class, 'updateAccount'])`
    in `routes/user.php`
  - Updated `UserEditModal.vue` to use `/api/user/account` with proper
    `X-XSRF-TOKEN` header
  - Fixed request body format to match `prepareDataForApi` wrapper:
    `{ header: {}, body: { firstName, lastName, email, username, phone } }`
  - Added `ClientOnly` wrapper to prevent SSR hydration mismatches

### Task 2D — Subscriptions

- **Root cause:**
  - `SubscriptionService.ts` missing from `FrontEnd/IoC/Services/`
  - No Laravel Subscriptions module, model, or API routes existed
  - `SubscriptionAdmin.vue` had the Add button and modal commented out
- **Fix:**
  - Created migration `create_subscriptions_table.php` with fields: name, price,
    currency, interval, active, description
  - Created `app/Models/Subscription.php` (Eloquent model)
  - Created `app/Http/Controllers/Admin/SubscriptionController.php` with index,
    store, show, update, destroy, search methods
  - Added routes in `routes/admin.php` under `permissions:Subscriptions/*`
    middleware
  - Created `FrontEnd/Modules/Subscriptions/` with Contracts/, Services/, Brokers/
  - Created `SubscriptionService.ts` with getSubscriptions, createSubscription,
    updateSubscription, deleteSubscription
  - Created `SubscriptionEditModal.vue` with vee-validate form
  - Uncommented and wired up modal and Add button in `SubscriptionAdmin.vue`

## Phase 3 — Admin User Notes (AI-assisted)

### Feature summary

Built a full admin-only notes feature allowing admins to view and add internal text
notes on any user. Notes are stored in the `user_notes` table (migration was provided
in the task spec) and are never exposed to the user being annotated. Backend follows
the LayerFrame 2 module pattern: contracts → model → factory → map → repository →
service → provider. Frontend adds a "📝 Notes" button per user row in the admin users
table, opening an `el-dialog` with a textarea for adding notes and a scrollable list
of existing notes showing timestamp and note body.

### AI tool(s) used

- - **DeepSeek** — Used as a project assistant. I maintained a dedicated DeepSeek conversation containing the full project scope, requirement changes, and technical decisions. DeepSeek is free and imaginative, making it excellent for brainstorming, quickly retrieving context, and validating architectural approaches before diving into code.

- **Claude (Anthropic)** — Used for heavy coding tasks, complex implementation, and generating production-ready code following the project's LayerFrame patterns. Claude handled the bulk of the backend modules, frontend components, and test files.

- **Cross‑validation** — To reduce hallucinations, I cross‑checked important responses between DeepSeek and Claude. If both models suggested the same approach, I had high confidence; if they disagreed, I investigated further before implementing.

### AI collaboration strategy

Instead of simply asking the AI to write code, I used a systematic three‑step approach:

1. **Context training & understanding validation:** First, I provided the AI with the project's coding standards (security, clean code, LayerFrame patterns, API conventions) and the main business goals. Then I asked the AI to explain its understanding back to me. If anything didn't match, we brainstormed until we reached full alignment before writing any code.

2. **Incremental task delivery:** I broke each feature into small, verifiable tasks (migration → model → repository → API → frontend component). After completing each small task, I immediately tested it. This allowed the AI to learn from real feedback and adjust gradually, preventing large-scale rework.

3. **Iterative debugging:** When issues arose, I fed error logs and observations back to the AI. We worked through fixes step by step — discussing root causes, trying solutions, and verifying results — until the feature was fully functional.

This strategy reduced rework, caught issues early, and ensured all generated code matched the project's existing architectural patterns.

### What I accepted vs rejected

-- **Accepted:** Overall module file structure (Contracts/, Models/, Repositories/,
Services/, Providers/), route definitions, Vue component structure with `el-dialog`,
`el-input` textarea, and notes list

- **Changed after debugging:**
  - `IUserNoteMap` interface — AI used wrong namespace
    `Cyberma\LayerFrame\Contracts\DBMappers\IModelMap`; correct is
    `Cyberma\LayerFrame\Contracts\ModelMaps\IModelMap`
  - `UserNote` model properties — AI suggested typed public properties
    (`public ?int $userId`); LayerFrame requires `protected $_userId` underscore
    prefix pattern
  - Service provider registration — AI pointed to `config/app.php` providers array
    which doesn't exist in Laravel 11; correct location is `bootstrap/providers.php`
  - `store()` implementation — AI assumed LayerFrame's ORM store would work via
    constructor attributes; `getChangedAttributes()` returned empty because all
    properties initialize to null so nothing was marked dirty; bypassed with raw
    `DB::table()->insertGetId()` in the repository
  - Controller request input — AI used `$request->input('body')`; correct path is
    `$request->input('body.body')` because `prepareDataForApi` wraps POST data as
    `{ header: {}, body: { body: '...' } }`
  - `UserNotes.vue` error handling — AI removed try/catch saying ApiBroker never
    throws; `ApiCommunicator` does throw on axios network exceptions so try/catch
    was needed

### Manual verification

Because the LayerFrame pattern was new to me, I could not assume the AI's output was correct. I had to research the terminology and understand each component's role (ModelMap, Factory, Repository, Service, Provider) before I could confidently verify the code.

**My verification process:**

1. **Research first:** Before testing the AI's code, I studied the LayerFrame documentation and existing modules (User, Role, Auth) to understand the expected behavior of each layer. This gave me a baseline to compare the AI's output against.

2. **Backend verification:**
   - Opened `php artisan tinker` and manually instantiated the service:
     ```php
     $service = app(\App\Modules\UserNote\Services\UserNotesService::class);
     $note = $service->addNote(1, 1, 'Test note from tinker');
     dump($note);
     $service->getNotesByUserId(1);
     Verified the database directly: SELECT \* FROM user_notes; checked user_id, author_id, body, timestamps
     ```

Tested API endpoints with curl and browser DevTools to confirm response structure matched the APIController::returnSuccess() pattern

Frontend verification:

Opened admin Users table (/admin/users) → clicked "📝 Notes" button → el-dialog opened

Typed a note and clicked "Add Note" → observed the request in Network tab (method, headers, payload, response)

Confirmed note appeared in list immediately (no page refresh)

Reloaded page to verify persistence

Security verification:

Logged out and attempted GET /api/admin/users/1/notes → confirmed 401 Unauthorized

Logged in as non-admin user (if available) → confirmed permission middleware rejected access

### Where AI was wrong

- **Wrong namespace:** Suggested `Cyberma\LayerFrame\Contracts\DBMappers\IModelMap`
  — correct is `Cyberma\LayerFrame\Contracts\ModelMaps\IModelMap`
- **Wrong model property pattern:** Suggested typed public properties
  (`public ?int $userId`) — LayerFrame requires `protected $_userId` underscore prefix
- **Wrong provider registration location:** Pointed to `config/app.php` providers
  array — Laravel 11 uses `bootstrap/providers.php`
- **Wrong assumption about dirty tracking:** Said passing attributes to
  `createModel()` constructor would mark them dirty — it does not when all properties
  initialize to null; had to bypass ORM store with raw `DB::table()` insert
- **Wrong request input path:** Used `$request->input('body')` — correct is
  `$request->input('body.body')` due to `prepareDataForApi` wrapping
- **Premature try/catch removal:** Said `ApiBroker` never throws so try/catch was
  unnecessary — `ApiCommunicator` does throw on axios network errors

## Anything else

**If I had more time:** I would track my changes properly in a Git repository and document my progress as I go — commit history makes it easier to review and roll back if something breaks. I'd also fix all the minor UI alignment issues I noticed (things like spacing, button sizes, and responsive behavior on smaller screens). Nothing major, just the small polish that makes the experience feel complete.

**Trade off** I only tested everything on my local XAMPP environment with Chrome. If I had more time and access to different setups, I would test on:

- A proper staging server (to catch environment-specific issues)
- Different operating systems (Linux, macOS)
- Production-like settings (OPcache enabled, Node in production mode)

I don't know if something breaks on a different setup — and that uncertainty bothers me.

**Questions:** None from my side — your assessment was well-structured and the instructions were clear. But I would be happy to hear your evaluation of my work, both what I did well and where I could improve.
