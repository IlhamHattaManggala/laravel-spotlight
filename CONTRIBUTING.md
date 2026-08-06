# Contributing to Laravel Spotlight 🤝

Thank you for your interest in contributing to **Laravel Spotlight** (`manggala/laravel-spotlight`)! We welcome contributions from developers of all skill levels. Whether you are fixing a bug, improving documentation, adding new feature capabilities, or writing unit tests, your efforts help make this package better for the entire Laravel & Inertia.js ecosystem.

Please take a moment to read this comprehensive guide before getting started.

---

## 📜 Code of Conduct

By participating in this project, you agree to abide by our [Code of Conduct](CODE_OF_CONDUCT.md). We expect all contributors to maintain a respectful, welcoming, and inclusive environment.

---

## 🎯 Ground Rules & Design Philosophy

When contributing code to **Laravel Spotlight**, please align with our core design principles:

1. **Server-Driven Architecture (SDUI)**: Logic, authorization, and model queries belong in PHP. The React/Vue frontend should remain a clean, responsive presentation overlay.
2. **Keyboard-First Accessibility**: Every feature added to the command palette MUST be 100% operable via keyboard navigation without requiring mouse interaction.
3. **Zero Boilerplate**: Developer friction must be minimal. Features should be plug-and-play with zero required custom JS setup.
4. **Performance & Low Footprint**: Static command checks must execute in < 10ms; dynamic search queries must be debounced and complete in < 150ms.
5. **No AI Slop UI**: Keep interfaces clean, restrained, high-contrast, and focused on usability. Avoid unnecessary decorative icons or arbitrary gradients.

---

## 🛠️ Step-by-Step Development Environment Setup

### 1. Prerequisites
Ensure your local environment meets the following software specifications:
* **PHP**: `^8.2`, `^8.3`, or `^8.4`
* **Laravel Framework**: `^10.0`, `^11.0`, `^12.0`, or `^13.0`
* **Composer**: `^2.2+`
* **Node.js**: `^18.0+` & `npm`

### 2. Forking and Cloning
1. Fork the official repository on GitHub: `https://github.com/IlhamHattaManggala/laravel-spotlight`
2. Clone your fork locally:
   ```bash
   git clone https://github.com/YOUR_USERNAME/laravel-spotlight.git
   cd laravel-spotlight
   ```

### 3. Installing Dependencies
Install Composer PHP dependencies:
```bash
composer install
```

Install NPM frontend dependencies (if modifying React views):
```bash
npm install
```

---

## 🌿 Branching Strategy & Git Workflow

Always create a dedicated feature branch off the `main` branch before making changes:

```bash
git checkout main
git pull origin main
git checkout -b feat/your-descriptive-feature-name
```

### Branch Naming Conventions
* `feat/` — New features or API additions (e.g. `feat/custom-shortcut-keys`)
* `fix/` — Bug fixes (e.g. `fix/inertia-shared-props-memory-leak`)
* `docs/` — Documentation improvements (e.g. `docs/update-installation-guide`)
* `test/` — Adding or updating test suites (e.g. `test/add-spatie-permission-tests`)
* `refactor/` — Code refactoring without behavioral changes (e.g. `refactor/optimize-registry-lookups`)

---

## 🧪 Local Testing & Quality Assurance Pipeline

Before submitting any Pull Request, you MUST run and pass our complete local verification pipeline:

### 1. Running Pest Test Suite
All new features and bug fixes must include corresponding tests using Pest PHP.

```bash
# Run all Pest tests
vendor/bin/pest

# Run a specific test file
vendor/bin/pest tests/Feature/ModelSearchTest.php

# Run tests with code coverage report
vendor/bin/pest --coverage
```

### 2. Code Formatting with Laravel Pint
We strictly adhere to **PER Coding Style 2.0 / PSR-12**. Run Laravel Pint to format code automatically:

```bash
# Check formatting without modifying files
vendor/bin/pint --test

# Fix formatting automatically
vendor/bin/pint
```

### 3. Static Analysis with Larastan / PHPStan
All PHP code must pass static analysis at **Level 8** with 0 errors:

```bash
vendor/bin/phpstan analyse
```

---

## 📝 Commit Message Specification

We follow the [Conventional Commits](https://www.conventionalcommits.org/) specification:

```
<type>(<scope>): <short descriptive summary>

[optional body explaining WHY the change was made]

[optional footer(s)]
```

### Examples
* `feat(spotlight): add support for custom category icons`
* `fix(middleware): resolve route permission check on guest users`
* `docs(readme): add detailed configuration options table`
* `test(registry): add unit coverage for duplicate command registration`

---

## 🚀 Submitting a Pull Request (PR)

1. Push your branch to your GitHub fork:
   ```bash
   git push origin feat/your-descriptive-feature-name
   ```
2. Navigate to the main repository and click **New Pull Request**.
3. Complete the PR template, providing:
   * A clear summary of the changes made.
   * Motivation & context (referencing any related issue numbers).
   * Confirmation that all Pest tests, Pint formatting, and PHPStan checks pass.

---

## 🤝 Review Process & Merge Criteria

* A maintainer will review your PR within 48 hours.
* Feedback or requested adjustments should be addressed promptly in the PR branch.
* Once approved and verified by CI/CD workflows, your PR will be merged into the `main` branch!

Thank you for helping build **Laravel Spotlight**! 🎉
