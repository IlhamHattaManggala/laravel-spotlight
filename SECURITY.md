# Security Policy: Laravel Spotlight 🛡️

The maintainers of **Laravel Spotlight** (`manggala/laravel-spotlight`) are committed to ensuring the highest level of security for applications consuming this package. We take all security vulnerabilities seriously and appreciate the open-source community's help in responsibly identifying and disclosing security issues.

---

## 🔒 Supported Versions

Security updates and patches are actively provided for the following versions:

| Version | Supported          | Security Maintenance Status |
| ------- | ------------------ | --------------------------- |
| 1.0.x   | :white_check_mark: | Active Security Maintenance |
| < 1.0   | :x:                | End of Life (EOL)           |

If you are using an older version, we strongly recommend upgrading to the latest release to ensure you receive critical security patches.

---

## 🚨 Threat Model & Vulnerability Classifications

When reviewing code or reporting issues, we specifically evaluate vulnerabilities against the following threat vectors:

### 1. Authorization Bypass & Data Exposure
* **Threat**: Unauthorized exposure of administrative commands or sensitive model data to low-privilege users.
* **Mitigation**: `SpotlightRegistry` evaluates Laravel `Gate::allows()`, Policies, and Spatie Roles/Permissions server-side before transmitting command payloads to Inertia shared props. Un-authorized commands are strictly stripped from the JSON response.

### 2. SQL Injection & Dynamic Search Vulnerabilities
* **Threat**: Malicious search terms passed into dynamic Eloquent model search callbacks.
* **Mitigation**: `ModelSearchProvider` utilizes parameterized Eloquent queries (`where('name', 'like', "%{$term}%")`). Raw SQL string concatenation is strictly prohibited in core search drivers.

### 3. Cross-Site Scripting (XSS)
* **Threat**: Malicious scripts injected into command titles, descriptions, or model search result attributes.
* **Mitigation**: React's JSX auto-escaping engine sanitizes all rendered titles, subtitles, and search highlight tags.

### 4. Denial of Service (DoS) & Endpoint Exhaustion
* **Threat**: Automated scripts spamming the dynamic search endpoint (`/spotlight/query`) to exhaust database resources.
* **Mitigation**: The search endpoint is throttled by default using Laravel's `RateLimiter` (`throttle:60,1`).

---

## 📢 Responsible Disclosure Protocol

**Please DO NOT report security vulnerabilities through public GitHub issues, pull requests, or public forums.**

If you discover a potential security flaw in **Laravel Spotlight**:

1. **Email Notification**: Send a detailed report directly to our security team at **ilham@manggala.dev**.
2. **Report Details**: Include as much information as possible to help us triage the issue:
   * Package version affected (`e.g. v1.0.0`)
   * Description of the vulnerability and potential impact
   * Step-by-step reproduction instructions or a Proof of Concept (PoC)
   * Any proposed fix or mitigation suggestions

---

## ⏱️ Response & Remediation Timeline

When a security report is received, we adhere to the following strict timeline:

```
┌─────────────────────────────────────────────────────────────┐
│ 1. Initial Acknowledgement (Within 48 hours)               │
│    - Confirm receipt of security report                     │
│    - Assign primary security engineer for triage             │
└──────────────┬──────────────────────────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────────────────────────┐
│ 2. Triage & Risk Assessment (Within 3 business days)        │
│    - Validate vulnerability & assess CVSS v3.1 score        │
│    - Determine severity rating (Critical, High, Medium, Low) │
└──────────────┬──────────────────────────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────────────────────────┐
│ 3. Patch Development & Private Testing (Within 7 days)       │
│    - Develop security fix in private repository             │
│    - Run complete Pest test suite & regression checks       │
└──────────────┬──────────────────────────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────────────────────────┐
│ 4. Coordinated Release & Advisory                           │
│    - Publish patch release (e.g. v1.0.1) on Packagist       │
│    - Publish GitHub Security Advisory with full credit       │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔒 Security Best Practices for Implementers

When consuming `laravel-spotlight` in production applications, developers should follow these best practices:

* **Always Specify Authorization Abilities**: Always attach `->can('ability-name')` or `->roles(['role'])` to sensitive commands.
* **Limit Model Search Projections**: Do NOT select sensitive columns (such as `password`, `two_factor_secret`, or `remember_token`) in model search queries.
* **Enable Rate Limiting**: Ensure rate limiting remains enabled on the `/spotlight/query` endpoint in production.

---

## 📜 Security Bug Bounty & Credit

While we do not operate a financial bug bounty program at this time, valid security disclosures will be publicly acknowledged in our **GitHub Security Advisories** and release notes with full credit to the researcher.
