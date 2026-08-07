# Changelog: Laravel Spotlight

All notable changes to `manggala/laravel-spotlight` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Unreleased]

### Planned Features for v1.1.0 & v1.2.0
* 🟢 Vue.js adapter support (`<SpotlightModal />` component for Inertia Vue 3 applications).
* 🟢 Custom search fuzzy matching algorithm configuration (FlexSearch / Fuse.js client-side provider option).
* 🟢 Persistent command execution analytics & usage frequency tracking.
* 🟢 Pre-built integration hooks for `manggala/laravel-notifications`.

---

## [1.0.1] - 2026-08-07

### Added & Fixed
* ⚡ **Reactive Inertia Action Execution**: Changed command execution in `SpotlightModal.tsx` from `fetch()` to `router.post()` to ensure flash messages (`back()->with('success', ...)`) and page state update reactively.
* 🔒 **Backend Authorization Protection**: Enforced `$command->isAuthorized($user)` check inside `SpotlightRegistry::executeCommand` and `SpotlightController` to prevent unauthorized execution (aborts with `403 Forbidden`).
* ♿ **Keyboard Focus Trapping**: Added `Tab` and `Shift+Tab` focus trapping inside `SpotlightModal.tsx` for WCAG 2.1 AA compliance.
* 🌐 **Global Open Events**: Added listeners for `'spotlight:open'` and `'spotlight:toggle'` window events.
* 📝 **Facade PHPDoc Updates**: Updated `@method` tag in `Spotlight` facade for full IDE & static analysis support.

---

## [1.0.0] - 2026-08-06

### Summary
Initial production release of **Laravel Spotlight** (`manggala/laravel-spotlight`), bringing a keyboard-first, zero-config Command Palette (`Cmd+K` / `Ctrl+K`) engine to Laravel applications powered by Inertia.js & React.

### Added - Core Schema & Command Engine
* 🚀 **Server-Driven UI (SDUI) Engine**:
  * Added `SpotlightCommand` DTO class located at `Manggala\Spotlight\Commands\SpotlightCommand`.
  * Added fluent builder methods: `make()`, `description()`, `icon()`, `group()`, `keywords()`, `action()`, `can()`, `roles()`, and `when()`.
  * Added `SpotlightGroup` DTO class for visual category organization (*Navigation*, *Settings*, *Actions*, *Models*).
  * Added `SpotlightRegistry` singleton service registered in the Laravel IoC Container (`app('spotlight')`).

### Added - React Component Overlay & Keybindings
* 🎹 **Keyboard Navigation & React UI**:
  * Added `<SpotlightModal />` overlay component in `resources/js/Components/SpotlightModal.tsx` featuring backdrop blur, focus trapping, and dark mode styling.
  * Added `useSpotlight` React hook in `resources/js/Hooks/useSpotlight.ts` listening globally for `Cmd+K` (macOS) and `Ctrl+K` (Windows/Linux).
  * Added full keyboard accessibility support (Arrow Up/Down navigation, Enter execution, Escape dismissal).
  * Added `kbd` shortcut badge components for visual key hints.

### Added - Dynamic Eloquent Model Search Provider
* 🔍 **Model Search Strategy Engine**:
  * Added `Spotlight::search(Model::class)` fluent registration API for streaming database model searches.
  * Added `ModelSearchProvider` strategy handler located at `Manggala\Spotlight\Core\ModelSearchProvider`.
  * Added debounced async search controller (`SpotlightController@query`) listening at route POST `/spotlight/query`.
  * Added built-in rate limiting (`throttle:60,1`) to search endpoints.

### Added - Authorization & Security
* 🔒 **Authorization Subsystem**:
  * Added native integration with Laravel Gates (`Gate::allows()`) and Policies.
  * Added support for Spatie Roles & Permissions (`->roles(['admin', 'super-admin'])`).
  * Added Closure-based custom authorization checks (`->when(fn ($user) => ...)`).
  * Server-side permission filter evaluating payloads before transmission to Inertia shared props.

### Added - Middleware & Inertia Integration
* 🌐 **Inertia Integration**:
  * Added `SpotlightMiddleware` located at `Manggala\Spotlight\Http\Middleware\SpotlightMiddleware`.
  * Automatically hooks into `Inertia::share()` to inject authorized command payloads into global Inertia props.

### Added - Console & Artisan Tools
* 🛠️ **Artisan Generator Commands**:
  * Added `php artisan spotlight:install` interactive setup wizard publishing configuration and Inertia React views.
  * Added `php artisan spotlight:clear` command to purge cached command definitions.
  * Added `php artisan spotlight:doctor` health check diagnostic command.

### Added - Ecosystem Interoperability
* 🔗 **Manggala Ecosystem Hooks**:
  * Added automatic discovery hooks for configuration sections in `manggala/laravel-manifest` (`laravel-settings`).
  * Added quick-link commands for visual dashboards in `manggala/laravel-dashboard-builder`.
  * Added quick system health check commands for `manggala/laravel-status-page`.

### Added - Testing & QA Suite
* 🧪 **Automated Testing & Static Analysis**:
  * Complete Pest PHP test suite covering registry functionality, authorization gates, and model search callbacks.
  * Static analysis compliance at Larastan / PHPStan Level 8.
  * Code formatting compliance at PER CS 2.0 / PSR-12 via Laravel Pint.

---

## [0.9.0-beta] - 2026-08-01

### Summary
Beta release for internal testing within the Manggala Ecosystem.

### Added
* Prototype command registry and basic Inertia React modal component.
* Initial integration with `laravel-settings`.

---

## [0.1.0-alpha] - 2026-07-15

### Added
* Initial proof-of-concept repository initialization.

---

## Versioning Policy & Guidelines

`manggala/laravel-spotlight` follows **Semantic Versioning 2.0.0 (MAJOR.MINOR.PATCH)**:
* **MAJOR**: Breaking changes to PHP API signatures or React component props.
* **MINOR**: New features, new search providers, or ecosystem integrations (backward compatible).
* **PATCH**: Bug fixes, security patches, or documentation updates (backward compatible).

### Deprecation Policy
Features marked as deprecated will emit `E_USER_DEPRECATED` notices for at least one MINOR release cycle before being removed in the next MAJOR release.
