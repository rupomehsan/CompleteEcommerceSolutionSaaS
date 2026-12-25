# Project Architecture

> **Stack**: Laravel · Vue 3 · TypeScript · Pinia · Inertia.js · Vite

---

## Table of Contents

1. [Overview](#overview)
2. [Directory Structure](#directory-structure)
3. [Backend Architecture](#backend-architecture)
4. [Artisan Code Generator](#artisan-code-generator)
5. [Frontend Architecture](#frontend-architecture)
6. [Shared Pinia Store Factory](#shared-pinia-store-factory)
7. [Module Setup Config](#module-setup-config)
8. [Reactive Form Fields](#reactive-form-fields)
9. [Global Infrastructure](#global-infrastructure)
10. [Professional Storefront](#professional-storefront-themesbusiness)
11. [Existing Modules](#existing-modules)

---

## Overview

This is a **code-generator-driven modular admin panel**. Every feature is a self-contained **Management Module** that is fully scaffolded by a single Artisan command — backend (Laravel) and frontend (Vue 3 + Pinia) together.

```
php artisan make:module BlogManagement/Blog [title:string-150,content:longtext] --vue
```

One command → full-stack CRUD module, fully wired.

---

## Directory Structure

```
project-root/
├── Modules/                          # All backend logic
│   ├── Commands/                     # Artisan generators
│   │   ├── ModelingDirectory.php     # make:module command
│   │   ├── TableModelingCommand.php  # make:table command
│   │   ├── RunModuleCommands.php     # run:modules command
│   │   └── DeleteModuleCommand.php
│   ├── Controllers/
│   │   ├── Backend/BackendController.php   # Inertia SPA shell
│   │   └── Frontend/Auth/AuthController.php
│   ├── Helpers/
│   │   ├── CommandFiles/             # Stub templates for code generator
│   │   │   ├── BackendModule/        # PHP stubs
│   │   │   └── FrontendModule/       # Vue stubs
│   │   └── HelperFiles/              # FileUploader, HelperFunctions, ResponseMessage
│   ├── Mail/OTPSendMail.php
│   ├── Management/                   # All feature modules live here
│   │   ├── Auth/
│   │   ├── Dashboard/
│   │   ├── UserManagement/
│   │   ├── BlogManagement/
│   │   ├── Contact/
│   │   └── ...
│   └── Routes/
│       ├── Backend/
│       │   ├── ApiRoutes.php         # Aggregates all module routes
│       │   └── WebRoutes.php         # Single Inertia entry: GET /admin
│       └── Frontend/
│
├── resources/js/
│   ├── backend/                      # Admin panel SPA
│   │   ├── Config/app_config.ts      # api_host, api_version globals
│   │   ├── GlobalComponents/         # Reusable form & UI components
│   │   ├── GlobalStore/              # auth_store, global_store, site_settings_store
│   │   ├── Views/
│   │   │   ├── Layouts/              # App shell, sidebar, partials
│   │   │   ├── Management/           # All Vue module views live here
│   │   │   └── Routes/routes.js      # Central Vue Router config
│   │   ├── shared/
│   │   │   ├── components/           # all_data_page, canvas, dropdown, meta_component
│   │   │   ├── helpers/              # debounce, export csv, filify, table_active_row
│   │   │   ├── setup/                # setup_type.ts interface
│   │   │   └── store/                # createCrudStore factory + all shared actions
│   │   ├── plugins/                  # axios_setup, sweet_alert, moment, enToBn
│   │   └── utils/                    # kebabize, themeManager
│   └── frontend/                     # Public-facing SPA
│
├── docs/
├── .deploy_tools/                    # VPS deploy scripts
├── vite.config.js
└── package.json
```

---

## Backend Architecture
## Backend Architecture
## Backend Architecture

### Module Folder Shape

Every module under `Modules/Management/{Group}/{Module}/` follows the same structure:

```
{Module}/
├── Actions/
│   ├── GetAllData.php        ← paginated list with search / filter / sort
│   ├── StoreData.php         ← create record (+ file upload handling)
│   ├── UpdateData.php        ← update record (+ file upload handling)
│   ├── GetSingleData.php     ← single record by slug
│   ├── UpdateStatus.php      ← toggle active / inactive
│   ├── SoftDelete.php        ← move to trash
│   ├── DestroyData.php       ← permanent delete
│   ├── RestoreData.php       ← restore from trash
│   ├── ImportData.php        ← CSV import via queue job
│   └── BulkActions.php       ← bulk activate / deactivate / delete / restore
│
├── Controller/
│   └── Controller.php        ← thin controller, delegates to Actions
│
├── Validations/
│   ├── DataStoreValidation.php
│   └── BulkActionsValidation.php
│
├── Database/
│   ├── Migrations/
│   ├── Models/Model.php
│   └── Seeders/Seeder.php
│
├── Routes/Route.php          ← module API routes (auto-included on generation)
│
└── Others/
    ├── Api.http               ← REST client documentation
    ├── ImportJob.php
    └── COMMAND_GUIDE.md
```

### Controller Pattern

Controllers are maximally thin — all logic lives in single-responsibility **Action classes** with a static `execute()` method:

```php
class Controller extends ControllersController
{
    public function index()        { return GetAllData::execute(); }
    public function store($req)    { return StoreData::execute($req); }
    public function show($slug)    { return GetSingleData::execute($slug); }
    public function update($req, $slug) { return UpdateData::execute($req, $slug); }
    public function updateStatus() { return UpdateStatus::execute(); }
    public function softDelete()   { return SoftDelete::execute(); }
    public function destroy($slug) { return DestroyData::execute($slug); }
    public function restore()      { return RestoreData::execute(); }
    public function import()       { return ImportData::execute(); }
    public function bulkAction($req) { return BulkActions::execute($req); }
}
```

### Route Registration

Each module's `Routes/Route.php` is **automatically appended** as an `include_once` line into `Modules/Routes/Backend/ApiRoutes.php` when the module is generated. The single Inertia entry point is:

```php
// Modules/Routes/Backend/WebRoutes.php
Route::get('/admin', [BackendController::class, 'AdminPanel'])->name('admin.dashboard');
```

---

## Artisan Code Generator

### Commands

| Command | Description |
|---|---|
| `php artisan make:module {Group/Module} {[fields]} --vue` | Generate full-stack CRUD module |
| `php artisan make:table {Module} {[fields]}` | Generate only DB migration + model |
| `php artisan run:modules` | Batch-execute commands from `command.txt` |

### `make:module` — What It Generates

```
Step 1  Create PHP directory structure
Step 2  Generate all Action classes
Step 3  Generate Controller, Validations, Model, Migration, Seeder, Routes, Others
Step 4  Run php artisan migrate
Step 5  Run module Seeder
Step 6  Append include_once to Modules/Routes/Backend/ApiRoutes.php
Step 7  Inject permissions into PermissionSeeder → re-seed
──── if --vue flag ────
Step 8  Copy Vue page templates (All, Form, Details, Layout)
Step 9  Generate setup/index.ts, setup/routes.js, setup/form_fields.js
Step 10 Generate store/index.ts (3-line factory call)
Step 11 Append import + child route to resources/js/backend/Views/Routes/routes.js
Step 12 Append sidebar menu entry to Layouts/Partials/Sidebar/Index.vue
```

### Field Type Syntax

```
php artisan make:module Group/Module [field:type-options,...] --vue
```

| Field Syntax | DB Column | Generated Input |
|---|---|---|
| `name:string-150` | `varchar(150)` | `<input type="text">` |
| `desc:text` | `text` | `<textarea>` |
| `body:longtext` | `longtext` | `<textarea>` |
| `qty:integer` | `int` | `<input type="number">` |
| `date:datetime` | `datetime` | `<input type="datetime-local">` |
| `img:image-150` | `varchar(150)` | file input — single image |
| `imgs:images` | `json` | file input — multiple images |
| `type:enum-a.b.c` | `enum('a','b','c')` | `<select>` with 3 options |
| `link:url` | `varchar` | `<input type="url">` |
| `flag:boolean-yes.no` | `tinyint` | `<select>` yes / no |
| `data:json` | `json` | `<textarea>` (JSON) |
| `ref:bigint` | `bigint` FK | `<select>` (empty, fill via `data_list`) |

### Full Example

```bash
php artisan make:module BlogManagement/Blog \
  [blog_category_id:bigint,title:string-150,description:text,content:longtext,
   reading_time:integer,publish_date:datetime,thumbnail_image:image-150,
   images:images,blog_type:enum-news.tutorial.opinion,url:url,
   show_top:boolean-yes.no,contributors:json,is_featured:boolean,is_published:boolean] \
  --vue
```

### Batch Execution

Write multiple `make:module` commands in `command.txt` at the project root, then:

```bash
php artisan run:modules
```

Lines starting with `//`, `/*`, `|`, `*`, `*/` are treated as comments and skipped.

---

## Frontend Architecture
## Frontend Architecture
## Frontend Architecture

### Vue Module Folder Shape

```
resources/js/backend/Views/Management/{Group}/{Module}/
├── pages/
│   ├── All.vue         ← list table — search, filter, sort, export, bulk actions
│   ├── Form.vue        ← create + edit (same component, driven by form_fields.js)
│   ├── Details.vue     ← record detail view / canvas
│   └── Layout.vue      ← module layout wrapper (router-view)
│
├── setup/
│   ├── index.ts        ← module config — single source of truth
│   ├── routes.js       ← Vue Router child routes
│   └── form_fields.js  ← field definitions for Form.vue
│
└── store/
    └── index.ts        ← 3 lines: createCrudStore(setup)
```

### Vue Router Registration

Each module's `setup/routes.js` defines a nested route object:

```js
const routes = {
    path: "contact",        // /admin#/contact
    component: Layout,
    children: [
        { path: "all",          name: "AllContact",     component: All },
        { path: "create",       name: "CreateContact",  component: Form },
        { path: "details/:id",  name: "DetailsContact", component: Details },
        { path: "edit/:id",     name: "EditContact",    component: Form },
    ],
};
```

This is auto-imported and registered in `resources/js/backend/Views/Routes/routes.js`.

---

## Shared Pinia Store Factory

**File**: [resources/js/backend/shared/store/createStore.ts](../resources/js/backend/shared/store/createStore.ts)

### Usage — Every Module Store Is 3 Lines

```ts
import { createCrudStore } from "@/shared/store/createStore";
import setup from "../setup";

export const contact_store = createCrudStore(setup);
```

### What The Factory Provides

**Async Actions** (HTTP calls via Axios):

| Action | Description |
|---|---|
| `get_all()` | Fetch paginated list with current filters |
| `create(event)` | POST new record |
| `update(event)` | PUT/PATCH existing record |
| `details(id)` | GET single record |
| `update_status()` | PATCH status toggle |
| `soft_delete()` | DELETE → trash |
| `restore()` | POST restore from trash |
| `destroy()` | DELETE permanent |
| `bulk_action(action, ids)` | POST bulk operation |
| `import_data(event)` | POST CSV file |

**Sync Actions**:

| Action | Description |
|---|---|
| `set_page(n)` | Change current page |
| `set_paginate(n)` | Change per-page limit |
| `set_status(s)` | Switch active / inactive / trashed |
| `set_filter_criteria(obj)` | Apply filter params |
| `reset_filter_criteria()` | Clear all filters |
| `set_item(obj)` | Set selected item |
| `set_show_details_canvas(bool)` | Open/close details panel |
| `set_show_filter_canvas(bool)` | Open/close filter panel |
| `set_import_csv_modal(bool)` | Open/close import modal |
| `set_only_latest_data(bool)` | Toggle latest-only mode |
| `clear_selected()` | Clear checkbox selections |

**State**:

```ts
{
    // Data
    all: {},               // paginated list response
    item: {},              // single selected record
    is_loading: false,
    url: '',

    // API config (from setup)
    api_host, api_version, api_end_point,

    // Filters
    page: 1,
    paginate: 10,
    search_key: '',
    sort_by_col: 'id',
    sort_type: 'DESC',
    start_date: '',
    end_date: '',
    status: 'active',      // 'active' | 'inactive' | 'trashed'
    filter_criteria: {},
    select_fields: [],
    sort_by_cols: [],

    // Counts
    all_data_count: 0,
    active_data_count: 0,
    inactive_data_count: 0,
    trased_data_count: 0,

    // Selection
    selected: [],

    // UI toggles
    show_filter_canvas: false,
    show_create_canvas: false,
    show_edit_canvas: false,
    show_details_canvas: false,
    show_quick_view_canvas: false,
    import_csv_modal_show: false,

    // Export
    is_exporting: false,
    export_progress: 0,

    // Cache
    cached: 0,
    only_latest_data: false,
}
```

> **Code savings**: Traditional approach ~500+ lines per module. Factory approach: 3 lines. Every module is 100% consistent.

---

## Module Setup Config

**File**: `resources/js/backend/Views/Management/{Group}/{Module}/setup/index.ts`

This is the **single source of truth** for a module. All pages, the store, and the router derive their config from it.

```ts
import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const setup: setup_type = {
    // Identity
    prefix: "Contact",
    module_name: "contact",
    store_prefix: "contact",          // Pinia store ID (must be unique)
    route_prefix: "Contact",          // Route name prefix → AllContact, CreateContact...
    route_path: "contact",            // URL segment  → /admin#/contact/all

    // Permissions
    permission: ["admin", "super_admin"],

    // API
    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "contacts",        // → /api/v1/contacts

    // Table / list config
    select_fields:     ["id", "full_name", "email", "phone", "status", "slug", "created_at"],
    sort_by_cols:      ["id", "full_name", "email", "status", "created_at"],
    table_header_data: ["id", "full_name", "email", "phone", "status", "created_at"],
    table_row_data:    ["id", "full_name", "email", "phone", "status", "created_at"],
    quick_view_data:   ["id", "full_name", "email", "phone", "status", "created_at"],

    // UI labels
    layout_title:        "Contact Management",
    page_title:          "Contact Management",
    all_page_title:      "All Contact",
    create_page_title:   "Create Contact",
    edit_page_title:     "Edit Contact",
    details_page_title:  "Details Contact",
};

export default setup;
```

---

## Reactive Form Fields

### `setup/form_fields.js`

Each field object drives `Form.vue` rendering. To trigger a Vue method when a field changes, set `onchangeAction`:

```js
// setup/form_fields.js
export default [
    {
        name: "category_id",
        label: "Select Category",
        type: "select",
        data_list: [],
        onchangeAction: "loadSubCategories",   // method name in Form.vue
    },
    // ...
]
```

### `Form.vue`

```js
methods: {
    // Generic dispatcher — calls this[actionTitle](...)
    changeAction(actionTitle, event, ref) {
        this[actionTitle](actionTitle, event, ref);
    },

    // Named handler called by the dispatcher
    loadSubCategories(actionTitle, event, ref) {
        // custom logic — e.g. fetch sub-categories based on selected category
    }
}
```

This pattern lets any field trigger any method by name without per-field hardcoded event handlers.

---

## Global Infrastructure

### Backend Helpers

| File | Purpose |
|---|---|
| `Modules/Helpers/HelperFiles/FileUploader.php` | Centralized file/image upload handler |
| `Modules/Helpers/HelperFiles/HelperFunctions.php` | Shared utility functions |
| `Modules/Helpers/HelperFiles/ResponseMessage.php` | Standardized API response format |
| `Modules/Mail/OTPSendMail.php` | OTP email mailable |

### Frontend Global Stores

| Store | Purpose |
|---|---|
| `GlobalStore/auth_store.js` | Authenticated user state |
| `GlobalStore/global_store.js` | App-wide reactive state |
| `GlobalStore/site_settings_store.js` | Website settings from API |

### Frontend Global Components

| Component | Purpose |
|---|---|
| `GlobalComponents/FormComponents/CommonInput.vue` | Universal input field wrapper |
| `GlobalComponents/FormComponents/ImageComponent.vue` | Image upload + preview |
| `GlobalComponents/FormComponents/MultiChipInput.vue` | Tag / chip multi-input |
| `GlobalComponents/FormComponents/SelectInput.vue` | Searchable select dropdown |
| `GlobalComponents/FormComponents/TextEditor.vue` | Rich text editor |
| `GlobalComponents/Pagination.vue` | Paginator component |

### Frontend Shared Utilities

| Path | Purpose |
|---|---|
| `shared/helpers/debounce.js` | Debounce for search inputs |
| `shared/helpers/export_all_csv.js` | Export all records to CSV |
| `shared/helpers/export_selected_csv.js` | Export selected rows to CSV |
| `shared/helpers/export_demo_csv.js` | Export CSV import template |
| `shared/helpers/filify/` | File handling utilities |
| `shared/helpers/table_active_row.ts` | Track active row in table |

### Frontend Plugins

| Plugin | Purpose |
|---|---|
| `plugins/axios_setup.js` | Axios instance + interceptors + CSRF |
| `plugins/sweet_alert.js` | SweetAlert2 global setup |
| `plugins/moment_setup.js` | Moment.js global setup |
| `plugins/enToBn.js` | English to Bangla numeral converter |
| `plugins/number_to_text.js` | Number to words |

### Config

```ts
// resources/js/backend/Config/app_config.ts
export default {
    api_host: "http://127.0.0.1:8000",
    api_version: "api/v1",
}
```

Every module's `setup/index.ts` reads from this — change it once to point to production.

---

## Professional Storefront (`Themes/Business`)

The Professional package serves its own storefront. Routes: `Modules/Routes/Frontend/WebRoutes.php` (middleware `storefront:business`, 404 on other packages). Controller: `Modules/Controllers/Frontend/BusinessController.php`. Pages and components: `resources/js/frontend/Pages/Themes/Business/`.

| Part | Where |
|---|---|
| Pages | `Home`, `Shop` (also serves categories), `Product`, `Cart`, `Checkout`, `Blog`, `Post` |
| Shell (announcement bar, header, search, mini-cart drawer, footer, WhatsApp button) | `Components/Shell.vue` |
| Design tokens and all styles (`bz-*` classes) | `theme.css` - one brand colour variable, everything else is derived from it |
| Cart (kept in the browser, prices re-read from the server) | `cart.js`, `useFreshCart.js` |
| Small helpers (contrast colour, placeholder-image test, icons) | `helpers.js` |

**What the shop owner controls (nothing is hard coded)**

| Setting (Settings > Site Settings) | Effect |
|---|---|
| `marquee` | Announcement bar. Separate several messages with `\|` |
| `brand_color` | Buttons, links, badges, hero. The text colour on top of it is picked automatically (WCAG contrast) |
| `courier_partners` | Comma separated chips in the footer |
| `whatsapp` | Floating chat button and the product-page chat button. A local `01712-345678` and a `wa.me` link both work |
| `phone_numbers`, `email`, `address`, social links, `bkash_account_number`, ... | Header hotline, footer contact and payment chips |

The product page extras live on the product form: `short_description`, `tags`, `video_url`, `weight`, `specification`, `size_chart`, `warranty_policy`, SEO title and description. The form shows them only when `packages: ["pro"]` matches (`Product/setup/form_fields.js`), and `Product/Validations/DataStoreValidation.php` accepts them.

**Rules worth knowing**

- A setting title can exist twice (the seeder lists `whatsapp` under contact and under social media). The storefront keeps the first value that is filled in.
- A visitor review (`POST /api/v1/public/products/{slug}/reviews`) is saved with `is_published = 0` and appears only after the owner publishes it under Reviews. A hidden `website` field catches bots.
- A product without a real photo (`default.png` and similar) gets a coloured placeholder with a category icon, so a new shop never shows a broken image or the platform logo.
- New Pro shops start with three plain-colour hero slides (`Tenant/Database/Seeders/Pro/HeroSeeder.php`). `Database\Seeders\ProStorefrontDemoSeeder` fills the demo shop's settings and product details and only writes fields that are still empty.
- **Product page.** Photos: a vertical thumbnail strip on the left, the main photo (4:5, portrait fashion photos are not cropped), and on big screens with a mouse a lens on the photo plus the zoomed part in a pane beside it (`ProductGallery.vue`; phones and tablets zoom in place, tap opens the lightbox). Details are *vertical tabs* — Description, Additional information, Size chart, Warranty & return, Reviews — and a scrolling tab strip on phones; one tab is open at a time (`bz-vt` in `theme.css`).
- **The demo shop is a borka store.** `Database\Seeders\BorkaDemoSeeder` (called by `DatabaseSeeder` for the Pro demo, or alone: `SHOP=demo-pro php artisan db:seed --class="Database\Seeders\BorkaDemoSeeder"`) turns the generic demo content into "Shokher Borka": one product per photo pair in `public/uploads/ProductManagement/borka` (file name `NN Product name - 1.jpg`, `- 2.jpg` → serial number, name, two photos), six categories, a size option per product, settings, hero slides, banners, FAQs, blog posts, testimonials, reviews and re-pointed demo orders. Existing rows are rewritten in place (ids stay valid), so running it twice changes nothing. The 2–4 MB originals are shrunk once into `public/uploads/demo-borka`. `public/uploads` is not in git: copy the photo folder to a server before seeding there. Tests: `BorkaDemoSeederTest` (skipped when the photos are missing).
- **Languages (Bangla + English).** The storefront is bilingual. `resources/js/frontend/Shared/i18n.js` is a tiny gettext-style helper: the **Bangla sentence is the key** (`$t("কার্ট")` in templates, `t("…", { n })` in scripts, `{n}` placeholders). Bangla returns the key itself; English comes from `Pages/Themes/Business/lang/en.js`, and a missing English line falls back to the Bangla text. The visitor's choice (EN | বাং switch in the header and mobile menu) is kept in the `lang` cookie + localStorage; the owner picks the first language in Site Settings → *Website Language* (`default_language`). Messages from the public API (`PublicOrderController`, `PublicReviewController`) go through `__()`; `App\Http\Middleware\SetLocale` (alias `locale`, only on `api/v1/public`) reads the `X-Lang` header or the cookie and `lang/en.json` holds the English text. Product names, hero text and everything else the owner types stays in the language they typed it. **Adding a string:** write it in Bangla with `$t()`, add the English line to `en.js`. Tests: `StorefrontLanguageTest`.
- **Admin panel language (English default + Bangla).** The admin has ~470 screens, so it is translated at the DOM instead of wrapping every string: `resources/js/backend/plugins/i18n/` (installed in `Views/app.js`). A `MutationObserver` swaps known phrases for the chosen language and remembers the original text on the node, so switching back, or a Vue re-render, always starts from the real source. `phrases.js` holds `[English, Bangla]` pairs (exact match; for English → Bangla the first pair wins, for Bangla → English the last wins); `rules.js` builds the generated labels from a small glossary (`Enter/Select/Upload X`, `Search X…`, `X Management`, `Browse, search and manage X.`, relative times, dates, greetings). Unknown text stays as it is, so nothing is ever blank. Skipped: inputs/textareas (but placeholders and aria-labels are translated), `code/pre`, rich-text editors, anything inside `[translate=no]` or `.notranslate` — owner data (names, the footer copyright) is not touched. The screens written in Bangla (billing, onboarding, domains, landing-page editor, invoice) are shown in English by the reverse map; short Bangla words are only replaced inside a sentence on those routes (`BANGLA_SCREENS` in `index.js`). The choice is kept in localStorage `admin_lang` (default `en`), switched with the EN | বাং control in the header (`GlobalComponents/UI/LanguageSwitch.vue`). **Adding a string:** add its pair to `phrases.js` (write the English exactly as the screen shows it); to check coverage open the screen in Bangla and look for English left over. The storefront language is separate (Site Settings → *Website Language*).
- **Pro checkout places and product fields.** Checkout asks Division › District › Station (+ a free address). The charge comes from the shop's delivery areas (Delivery areas module: division / district / station are picked from Configuration, a blank one means "any"): `DeliveryArea::match()` takes the most specific active area, so "Dhaka › Dhaka" wins over a catch-all "Outside Dhaka"; a place no area covers is refused (`PublicOrderController::placeOrder` recalculates it on the server, the order keeps `delivery_division/district/thana`). `DeliveryArea::places()` is the nested list (checkout page prop `geo`, admin `GET delivery-areas/places`). Country and Union are hidden in the admin and *Upazila* is called **Station** (`humanize` alias). `Pro\GeoSeeder` gives every Pro shop the 8 divisions, 64 districts and the main Dhaka/Chattogram stations (owner adds the rest; safe to re-run; `tidy = true` soft-deletes made-up places, used for the demo). The product table now carries every field of `docs/Command.txt` (`product_pro_columns_more.php`: measurements, fabric, costing, flags); the Pro product form has Brand / Model / Unit / Warranty / Flag selects (with links to add them in a new tab) and ticks for Size and Colour options (`Attribute` seeder gives each Pro shop both). Product details are shown in horizontal tabs. **Existing shops after deploy:** run the two new migrations (`product_pro_columns_more.php`, `order_delivery_division.php`) and, per Pro shop, `GeoSeeder` (e.g. `tenancy()->runAs($shop, fn () => (new \Modules\Management\SaaSManagement\Tenant\Database\Seeders\Pro\GeoSeeder)->run())`). Tests: `ProCheckoutAndProductFieldsTest`.
- **Storefront customer accounts (Professional).** Guests can still order; a shopper may also sign up and sign in. A customer is a row of the normal `users` table whose role is **Customer** (`roles.serial_no = 9999`, one per shop, no permissions, made on first use and hidden from the admin role list — `App\Support\CustomerRole`) plus a CRM profile in `customers` (`user_id`: name, email, phone, saved division/district/station/address, `total_orders`, `total_spent`, `last_order_date`, refreshed by `CustomerAccount::refreshTotals()` whenever an order is placed or its status changes). `users` got `phone` (unique per shop) and `last_login_at`; `name` / `email` were widened (`user_customer_columns.php`). **Safety:** `App\Scopes\ExcludeCustomers` is a global scope on the admin users model, so a customer never appears in the admin user list, cannot log in at the admin login and an API token of one cannot even be resolved — they only exist for `App\Models\CustomerAccount` (extends the users model, guard `customer`, session based). One shop's account never works in another shop (`BelongsToTenant`). Login by mobile number (BD format, normalised to `01XXXXXXXXX`) or email + password; an inactive customer (set in the admin Customers list: status → `users.status`) cannot log in. Pages (Inertia, `CustomerAccountController extends BusinessController`, middleware `storefront:business`): `/account/login`, `/account/register`, `/account/forgot` + `/account/reset/{id}` (signed link, 60 min, single use — it carries a fingerprint of the current password hash; sent to the account's e-mail with the shop's own mail settings; the answer never says whether an account exists), `/account` (dashboard), `/account/orders`, `/account/orders/{number}` (items, totals, address, **timeline**; owner only, else 404; the owner may cancel while `pending`), `/account/profile`, `/wishlist`, and public `/track` (**order number only**; shows items, status timeline, first name and area — no phone, street address or note). Alias `customer` = `EnsureCustomer`. Checkout posts to the web route `POST /checkout/place-order` (same `PublicOrderController::placeOrder`; the stateless API route stays for the other themes): a signed-in buyer's order gets `orders.customer_account_id` and prefilled checkout; a guest may tick "create an account" (+ password) and is created and signed in with the order. Guest orders are **not** auto-attached to an account by phone (unverified). After a login or logout the session's CSRF token changes, so storefront `fetch` calls send the `XSRF-TOKEN` cookie (`csrfHeaders()` in `cart.js`), not the page's meta tag. The timeline is built from `order_logs`: `Order::updated` writes a `status_change` row (old/new status, time, `action_source` admin/system, or `customer` via `Order::$actor`). **Wishlist (login required):** the list lives only in the `wishlists` table (per customer, per shop); there is no guest/browser copy. A visitor who taps a heart gets a toast and is sent to `/account/login?next=…`; `/wishlist`, `/wishlist/items` and `/account/wishlist/sync|toggle` all sit behind the `customer` middleware (guest → redirect / 401); the same storefront also has a quick-view window (`GET /quick/{slug}`), recently viewed products (browser only), colour dots on cards and a phone bottom bar. The admin **Customers** list shows registered customers (name, email, phone, orders, spent). Order details show "Registered account / Guest". Not built: SMS reset / phone verification. **Existing shops after deploy:** run the module migrations `user_customer_columns.php`, `customer_division.php`, `order_customer_account.php`, `create_wishlists_table.php` and `npx vite build`. Tests: `CustomerAccountTest`.
- Tests: `tests/Feature/Saas/StorefrontThemeTest.php`.

---

## Shop Read Cache (`App\Support\ShopCache`)

Shop-wide data that is the same for every visitor is cached per shop, so a page costs ~2 queries instead of 30–70.

- **Where:** Pro storefront (`BusinessController`: header/footer `shop-info`, home, shop/category lists, product page, checkout places, blog, best sellers, category counts), the root view's SEO settings (`resources/views/app.blade.php`, one cached map instead of ~18 queries), public endpoints (`website-settings`, `delivery-areas`, `faqs`, `marketing-config` — guest answers only, via `ShopCache::response()`), the admin dashboard counts (60 s) and **every module's list** (`Actions/GetAllData::execute()` is a thin wrapper around `run()` that calls `ShopCache::list()` — admin tables with search/sort/paging and `?get_all=1` drop-downs, 2 min). It runs inside the action, i.e. after auth and the permission check, so a cached list is never shown to someone the route would refuse; the key holds the full query string. A visitor without a login only gets plain queries cached (no search text, limit ≤ 200, page ≤ 20).
- **Storefront browser side:** `resources/js/frontend/Shared/apiCache.js` (imported in `app.js`) keeps a fixed list of public, same-for-everybody GETs (homepage-cms, faqs, delivery-areas, marketing-config, website-settings, product/category/testimonial/hero lists, `/quick/{slug}`) in memory for 60 s — patches `fetch` and the storefront axios; never anything with a login token, cart/account/wishlist, and any non-GET empties it (`fetch(url,{cache:'no-store'})` / `axios.get(url,{noCache:true})` opt out). The same public endpoints also send `Cache-Control: private, max-age=60` (route middleware `public.cache:60`, `PublicCacheHeaders`), so a page reload reuses them too. Pro (Inertia) page visits of home / shop / category / product / blog are kept 60 s too (Inertia uses this same axios, so `inertiaVisit()` in `apiCache.js` serves them): never search/price-filter URLs, partial reloads, cart/checkout/account/wishlist/track, or an answer with validation errors; every non-GET (login, logout, profile, order) empties it because the page props carry the signed-in customer.
- **Admin browser side:** `resources/js/backend/plugins/axios_setup.js` keeps every admin GET (tables, edit forms, drop-downs) in memory — 60 s, 15 s for fast-changing data (orders, leads, reports), 2 min for `get_all=1` drop-downs; never for billing/auth/onboarding — so visiting a page again makes no API call. Identical calls made at once are merged, the cache empties on every write (POST/PUT/PATCH/DELETE), the key holds the login token, max 150 entries. Opt out per call with `axios.get(url, { noCache: true })`; `window.clear_api_cache()` empties it by hand.
- **Keys:** `t{shop}:sc:{version}:{name}[:{hash of variation}]`. The shop id keeps shops apart; the per-shop **version** drops the whole shop cache at once (`ShopCache::bump()`) without cache tags or key lists, so it behaves the same on the file, database and Redis drivers. Moving to Redis later is only `.env` (`CACHE_DRIVER/SESSION_DRIVER/QUEUE_CONNECTION=redis`); no query changes.
- **Invalidation:** (1) `FlushTenantCache` middleware bumps after every successful admin API write; (2) trait `BumpsShopCache` on the models behind the cached data (product, category, review, banner, hero, blog, settings, delivery area, order, customer, user, lead …) bumps on save/delete/restore, so commands, imports and customer orders are covered; (3) TTLs (1–10 min) cover time-based data (banner dates). Bulk query-builder `->update()` bypasses model events — use model saves, or call `ShopCache::bump()`.
- **Never cached:** anything that depends on who is looking (cart, account, wishlist, orders, track, checkout products, `HandleInertiaRequests` shared props), permissions/roles, free-text search, price ranges, pages > 20, and error answers (`ShopCache::once()`). Public endpoints only cache plain query strings (`ShopCache::plainQuery()`). Single-record `show` calls are not cached.
- **Switch off:** `SHOP_CACHE=false` (the test suite does; `ShopCacheTest` turns it on and checks isolation, staleness, permissions, guests vs customers, secrets).
- **Adding a cache:** `ShopCache::remember('name', $seconds, fn () => …, [$variation])`; return plain data; put `use \App\Support\BumpsShopCache;` on the model whose rows feed it.

## Website Templates (home page looks)

Every package (Basic, Medium, Pro) has five home page templates: **t1 Classic** (the original design), **t2 Boutique**, **t3 Minimal**, **t4 Bold**, **t5 Market**. The owner picks one in *Settings → Website Template*; only the **home page** changes (look + order of sections, never the content).

| Piece | Where |
|---|---|
| Template list (name, tagline, best-for, swatch) | `config/templates.php` |
| Saved choice, preview, validation | `App\Support\HomeTemplate` (setting `home_template`, cached through `ShopCache`, bumped on save) |
| Admin API | `Modules/Management/SettingManagement/WebsiteTemplate` → `GET v1/website-templates`, `POST v1/website-templates/activate` (`settings-edit`) |
| Reaches the storefront | Inertia shared prop `homeTemplate` (`HandleInertiaRequests`), `null` outside a shop |
| Storefront | root gets class `tpl-tN`; sections are wrapped in `[data-sec="…"]` inside a flex column (`.tpl-stack` / `.bz-home`) so CSS `order` re-arranges them |
| Styles | `Themes/{SingleProduct,MultiProduct}/Css/Templates.css`, `Themes/Business/templates.css` |
| Admin page | `Settings/pages/Templates.vue`, route `website-template`, sidebar "Website Template" |

- Preview: `/?tpl=t3` shows a template without saving it (the admin's Preview button); an unknown or non-string value is ignored.
- Basic/Medium override the theme's CSS variables on `:root:has(.theme-… .tpl-tN)`; Pro overrides them on `.theme-business.tpl-tN` and keeps the shop's own `--brand` colour.
- t1 has no overrides, so a shop that never chose a template looks exactly as before.
- A new theme section must get a `data-sec` wrapper, otherwise templates cannot move it.
- Test: `tests/Feature/Saas/WebsiteTemplateTest.php`.

## Existing Modules

| Group | Module | API Endpoint |
|---|---|---|
| — | Auth | `/api/v1/auth/*` |
| — | Dashboard | `/api/v1/dashboard` |
| UserManagement | User | `/api/v1/users` |
| UserManagement | Role + Permission | `/api/v1/roles`, `/api/v1/permissions` |
| BlogManagement | Blog | `/api/v1/blogs` |
| BlogManagement | BlogCategory | `/api/v1/blog-categories` |
| BlogManagement | BlogTag | `/api/v1/blog-tags` |
| BlogManagement | BlogWriter | `/api/v1/blog-writers` |
| — | Contact | `/api/v1/contacts` |
| CredentialManagement | Credential | `/api/v1/credentials` |
| PersonalNoteManagement | PersonalNote | `/api/v1/personal-notes` |
| ProductManagement | DigitalProduct | `/api/v1/digital-products` |
| ProjectManagement | Project | `/api/v1/projects` |
| SettingManagement | WebsiteSettings | `/api/v1/website-settings` |
| TodoListManagement | TodoList | `/api/v1/todo-lists` |

---

## Adding a New Module (Quickstart)

```bash
# 1. Generate full-stack module
php artisan make:module ProductManagement/ProductCategory \
  [name:string-150,description:text,thumbnail:image-150,is_active:boolean] \
  --vue

# 2. Done. The following are auto-handled:
#    ✔ Migration created + run
#    ✔ Model, Actions, Controller, Validations created
#    ✔ API route appended to ApiRoutes.php
#    ✔ Permissions seeded
#    ✔ Vue pages created (All, Form, Details, Layout)
#    ✔ Pinia store wired (3 lines, createCrudStore)
#    ✔ Vue Router route registered
#    ✔ Sidebar menu entry added
```

The new module is immediately available at `/admin#/product-category/all`.
