# PapaPriza HCI & Accessibility Audit (v1 Baseline -> v2 Verification)

## Audit Scope & Tools Used
- **Branch:** `feature/hci-accessibility`
- **Pages Audited:**
  - Public: `resources/views/home.blade.php`, `resources/views/menu.blade.php`, `resources/views/contact.blade.php`, `resources/views/components/customer-nav.blade.php`, `resources/views/components/customer-footer.blade.php`, `public/css/style.css`, `resources/js/components/MenuAssistant.vue`
  - Customer Auth & Tracking: `resources/views/customer/login.blade.php`, `resources/views/customer/register.blade.php`, `resources/views/customer/orders.blade.php`
  - Admin: `resources/views/auth/login.blade.php`, `resources/views/admin/orders.blade.php`, `resources/views/admin/logs.blade.php`, `resources/views/admin/users/index.blade.php`, `resources/views/admin/users/create.blade.php`, `resources/views/admin/users/edit.blade.php`, `resources/views/components/admin-nav.blade.php`
- **Tools Actually Run:**
  1. Direct source code inspection of all Blade templates, CSS stylesheets, JavaScript, and Vue 3 component markup.
  2. Node.js WCAG 2.1 relative-luminance & contrast ratio calculation script across all foreground/background color pairs before and after changes.
  3. Laravel PHPUnit test runner (`php artisan test tests/Feature/PapaPrizaAuditTest.php tests/Feature/MenuAssistantTest.php`).
  4. Vite production asset build (`npm run build`).
- **Tools / Checks Not Run (Limitations):**
  - Headless Chrome screenshot capture (`chrome.exe --headless=new --screenshot=...`) was probed and did not produce output files in this Windows environment; therefore, live Lighthouse / axe-core CLI audits and automated screenshots at 375px, 768px, and 1280px could not be captured automatically.
  - No live screen reader session (NVDA/JAWS/VoiceOver), real mobile device test, or human user testing / SUS scoring was conducted.

---

## Audit Findings Table (v1 -> v2)

Severity scale (Nielsen): **0** = Not a problem, **1** = Cosmetic, **2** = Minor, **3** = Major, **4** = Catastrophe.

| ID | Page / Location | Heuristic or WCAG Criterion | Problem | Severity | Recommendation | Status | Fixed in Commit |
|---|---|---|---|---|---|---|---|
| HCI-01 | `public/css/style.css`, `admin/*.blade.php`, `customer/orders.blade.php` | WCAG 1.4.3 Contrast (Minimum) (AA) | Primary pink `#d85b87` button background with `#ffffff` text has a contrast ratio of **3.64:1** (below 4.5:1 for normal text). | 3 | Darken primary button background to `#a83f68` (**5.87:1** with `#ffffff`) and hover `#8f3257` (**7.60:1**). | Fixed | `c1a0d63`, `ebe1e0b`, `c430b07`, `2a4dabf` |
| HCI-02 | `admin/*.blade.php`, `customer/orders.blade.php` | WCAG 1.4.3 Contrast (Minimum) (AA) | Links using `#c44776` on `#fff5f8` background have **4.36:1** contrast (below 4.5:1). | 2 | Darken link color to `#923153` (**7.06:1** on `#fff5f8`). | Fixed | `c1a0d63`, `c430b07`, `2a4dabf` |
| HCI-03 | `public/css/style.css` (`.price`), `menu.blade.php` (`.selected-pizza strong`) | WCAG 1.4.3 Contrast (Minimum) (AA) | `#d14d7c` on white has **4.15:1** contrast (below 4.5:1 for 16px modal text). | 2 | Darken price/highlight color to `#a83f68` (**5.87:1** on `#ffffff`). | Fixed | `c1a0d63`, `ebe1e0b` |
| HCI-04 | `admin/users/index.blade.php` | WCAG 1.4.3 Contrast (Minimum) (AA) | `"Protected"` label uses `#999` on `#fff` (**2.85:1** contrast). | 3 | Replace with `.protected-label` using `#4a3038` on `#fff5f8` (**11.11:1**). | Fixed | `2a4dabf` |
| HCI-05 | `public/css/style.css` (`.hero`) | WCAG 1.4.3 Contrast (Minimum) (AA) | `.hero h1` (`#dd6090`) over `home-bg.jpg` with light `0.35` overlay has low contrast (**3.87:1**). | 3 | Darken hero scrim (`rgba(38, 14, 24, 0.66)`) and use `#ffe0ec` (`12.11:1` against `#401c28`) + `#ffffff` subtitle. | Fixed | `c1a0d63` |
| HCI-06 | `home.blade.php`, `menu.blade.php`, `contact.blade.php`, `customer/*`, `admin/*` | WCAG 1.3.1 Info and Relationships, 2.4.1 Bypass Blocks | Pages lack `<header>`, `<main>` landmarks and a `"Skip to main content"` link; `home.blade.php` uses `<h3>` in `<footer>` directly after `<h2>`. | 3 | Add `<header>`, `<main id="main-content">`, `<footer>`, skip links on all active pages, and sequential heading hierarchy (`<h1>` -> `<h2>`). | Fixed | `c1a0d63`, `ebe1e0b`, `c430b07`, `2a4dabf` |
| HCI-07 | `menu.blade.php` (`#orderModal`) | WCAG 2.1.1 Keyboard, 2.4.3 Focus Order, 4.1.2 Name Role Value | Order modal lacks `role="dialog"`, `aria-modal="true"`, `aria-labelledby`, focus move on open, `Tab` focus trap, `Esc` to close, and focus return to triggering `"Order Now"` button. | 4 | Add dialog ARIA attributes, trap `Tab`/`Shift+Tab` focus inside modal, close on `Esc`, set `inert` on background regions, and restore focus to trigger button. | Fixed | `ebe1e0b` |
| HCI-08 | `menu.blade.php` (`submitOrder()`) | Nielsen H1 (Visibility of System Status), WCAG 4.1.3 Status Messages | Order submission uses blocking browser `alert()` dialogs for login redirect, success, and errors. | 3 | Replace `alert()` with inline `#menuOrderStatus` (`role="status"`) and `#orderModalStatus` (`role="alert"`) banners with icons. | Fixed | `ebe1e0b` |
| HCI-09 | `components/customer-nav.blade.php`, `public/css/style.css` | WCAG 1.4.10 Reflow, 2.5.8 Target Size, Nielsen H7 | Navbar has no mobile hamburger toggle; at 320px–700px links stack unpredictably; nav links lack 44x44px minimum touch targets. | 3 | Add hamburger toggle `<button>` with `aria-expanded` & `aria-controls`, collapse links below `768px`, and enforce `min-height: 44px`. | Fixed | `c1a0d63` |
| HCI-10 | `components/customer-nav.blade.php`, `components/admin-nav.blade.php` | Nielsen H1 (Visibility of System Status) | Logged-in user identity is not displayed in the customer or admin navbars. | 2 | Show signed-in user badge (`👤 Name`) and `aria-current="page"` in navbars. | Fixed | `c1a0d63`, `2a4dabf` |
| HCI-11 | `home.blade.php`, `menu.blade.php`, `contact.blade.php` | Nielsen H4 (Consistency and Standards) | `home.blade.php` footer differs from `menu.blade.php` and `contact.blade.php`; `contact.blade.php` heading says `"Order / Contact Us"`. | 2 | Standardize shared `<x-customer-footer />` across public pages and `customer/orders.blade.php`; clarify `Contact Us` heading. | Fixed | `c1a0d63`, `ebe1e0b`, `c430b07` |
| HCI-12 | `public/css/style.css`, `admin/users/create.blade.php`, `admin/users/edit.blade.php` | WCAG 2.4.7 Focus Visible (AA) | `admin/users/create.blade.php` and `edit.blade.php` set `input:focus { outline: none; }`; public/admin CSS lacks consistent `:focus-visible` outlines. | 3 | Remove `outline: none` and add `3px solid` `:focus-visible` focus rings across all interactive controls. | Fixed | `c1a0d63`, `2a4dabf` |
| HCI-13 | `contact.blade.php`, `customer/login.blade.php`, `customer/register.blade.php`, `auth/login.blade.php`, `admin/users/*.blade.php` | WCAG 3.3.1, 3.3.2, 4.1.3; Nielsen H9 (Error Recovery) | Required fields are not marked; validation errors are not linked via `aria-describedby`/`aria-invalid`; focus does not move to first error; auth inputs <16px (`Arial`). | 3 | Mark required fields (`*` + legend), link inline errors with `aria-describedby` & `aria-invalid="true"`, include `⚠` icons, focus first error on reload, use `Poppins` and `16px` inputs. | Fixed | `ebe1e0b`, `c430b07`, `2a4dabf` |
| HCI-14 | `customer/login.blade.php`, `customer/register.blade.php`, `auth/login.blade.php` | Nielsen H3 (User Control and Freedom) | Login and registration pages have no navigation link back to the Home or Menu pages. | 2 | Add `"← Back to Menu"` / `"← Back to Home"` links inside the auth card (`min-height: 44px`). | Fixed | `c430b07` |
| HCI-15 | `customer/orders.blade.php` | WCAG 2.2.1 Timing Adjustable, 2.2.2 Pause Stop Hide, Nielsen H1 | `<meta http-equiv="refresh" content="15">` forces unconditional full reload; alerts render below orders; status relies heavily on color. | 3 | Replace `<meta http-equiv="refresh">` with pauseable JS auto-refresh (`Pause Auto-Refresh` button + `Refresh Now` link); move flash banners to top of `<main>` with icons; add status icons. | Fixed | `c430b07` |
| HCI-16 | `customer/orders.blade.php`, `admin/orders.blade.php` | Nielsen H5 (Error Prevention), WCAG 1.3.1, 4.1.2 | Customer cancel confirmation does not name the order/pizza; admin status `<select>` has no `<label>`; tables lack `scope="col"` and `<caption>`. | 3 | Name order # and pizza in cancel/delete `confirm()`; add visually-hidden `<label>` per status `<select>`; add `scope="col"` and `<caption>` to all data tables. | Fixed | `c430b07`, `2a4dabf` |
| HCI-17 | `public/css/style.css`, `MenuAssistant.vue`, `admin-nav.blade.php` | WCAG 2.3.3 Animation from Interactions, Nielsen H7 | Hover scale/translate transitions run without `prefers-reduced-motion` safeguards. | 2 | Add `0.2s` smooth transitions and disable animations/transforms under `@media (prefers-reduced-motion: reduce)`. | Fixed | `c1a0d63`, `2a4dabf`, `158c4b8` |
| HCI-18 | `admin/orders.blade.php`, `admin/logs.blade.php`, `admin/users/index.blade.php`, `MenuAssistant.vue` | WCAG 1.4.10 Reflow, 2.5.8 Target Size | Reports grid uses `minmax(450px, 1fr)`; admin/AI buttons & chips are `< 44px` tall (`32px`–`36px`); AI input uses `14px` font. | 2 | Use `minmax(min(100%, 380px), 1fr)` in reports grid; set `min-height: 44px` on buttons/chips/inputs and `16px` input font in `MenuAssistant.vue`. | Fixed | `2a4dabf`, `158c4b8` |
| HCI-19 | `admin/orders.blade.php`, `admin/users/index.blade.php`, `customer/orders.blade.php` | WCAG 2.1.1 / Styling Consistency (Cosmetic) | Destructive delete/cancel confirmations still rely on native `window.confirm()` dialogs rather than styled HTML `<dialog>` modals (browser-controlled UI). | 1 | Native `confirm()` provides keyboard accessibility and clear Cancel/OK options; optionally upgrade to `<dialog>` in a future UI polish sprint. | Open | — |
| HCI-20 | All views | Verification Gap | Live browser rendering at `320px`/`375px`/`768px`/`1280px`, Lighthouse accessibility score, and screen-reader testing could not be executed automatically in this CLI environment. | 0 | Run manual keyboard, mobile device, and Lighthouse checks in Chrome DevTools during final QA. | Open | — |

---

## After Summary (v2 Verification)
- **Issues Found in v1 Baseline:** 18 code-level HCI/accessibility issues (`1` Catastrophe [Severity 4], `9` Major [Severity 3], `8` Minor [Severity 2]).
- **Issues Fixed in v2:** **18 / 18** code-level issues resolved across 5 commits (`c1a0d63`, `ebe1e0b`, `c430b07`, `2a4dabf`, `158c4b8`).
- **Remaining Open Items:**
  - `HCI-19` (Severity 1 — Cosmetic): Destructive confirmations use native `confirm()` (accessible, functional, names the item, includes Cancel) rather than custom styled `<dialog>`.
  - `HCI-20` (Verification): Live browser screenshots, Lighthouse/axe-core scores, and real phone testing remain to be verified manually in a browser.
- **Re-Verified Color Contrast (Node.js WCAG 2.1 calculation):**
  - Primary button `#a83f68` on `#ffffff`: **5.87:1** (Pass AA)
  - Primary button hover `#8f3257` on `#ffffff`: **7.60:1** (Pass AAA)
  - Links `#923153` on `#fff5f8`: **7.06:1** (Pass AAA)
  - Price/highlight `#a83f68` on `#ffffff`: **5.87:1** (Pass AA)
  - Body text `#4a3038` on `#fff5f8` / `#ffffff`: **11.11:1** / **11.86:1** (Pass AAA)
  - Danger/Error `#8a1c13` on `#fde8e8`: **7.93:1** (Pass AAA)
  - Success `#1e5b2c` on `#e8f7eb`: **7.32:1** (Pass AAA)
  - Footer `#ffffff` on `#7d3f56`: **7.73:1** (Pass AAA)
- **Automated Regression Verification:**
  - `php artisan test tests/Feature/PapaPrizaAuditTest.php tests/Feature/MenuAssistantTest.php` -> **13 passed (57 assertions)**.
  - `npm run build` -> **Succeeded** (Vite 8.3.4 build completed cleanly).
