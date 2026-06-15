# Phase 16: Security Audit Report

## 1. Authentication & Session Management
- **Strengths**: `session_regenerate_id(true)` is executed upon successful login, protecting against session fixation. Logouts properly destroy the session cookie and session data.
- **Vulnerabilities Found**: 
  - `failed_login_attempts` and `lockout_until` columns exist in the database but are not actively enforced during the login flow. This leaves the system vulnerable to brute-force credential stuffing.

## 2. Authorization & Access Control (RBAC)
- **Strengths**: Core routes properly map through `requireRole()`, securely isolating endpoints.
- **Vulnerabilities Found**: 
  - **Privilege Escalation**: `admin/users.php` allows an `admin` to promote another user (or themselves) to `superadmin`. It also allows an `admin` to suspend a `superadmin`.

## 3. Data Validation & Injection
- **Strengths**: 
  - **SQLi**: Excellent use of PDO Prepared Statements universally. No concatenated variables in raw SQL commands.
  - **XSS**: Strict use of `htmlspecialchars()` on data output (e.g., `community/view_post.php`) and robust sanitization via `sanitizeInput()` on inputs.
  - **CSRF**: Tokenized forms with strong session validation are consistently utilized.

## 4. File Upload Security
- **Strengths**: Upload files map to randomized hex strings (`bin2hex`), preventing directory traversal and execution overrides via predictable filenames.
- **Vulnerabilities Found**: 
  - `community/create_post.php` strictly relied on `$ext = pathinfo(...)` for validation. Relying only on file extensions without evaluating the MIME type or establishing a file size limit leaves the server vulnerable to disguised malicious scripts (`.php` renamed to `.png`).

## 5. Exam & Academic Security
- **Strengths**: 
  - Direct question/result manipulation is prevented natively by validating `$_SESSION['user_id']` ownership against attempts.
  - Attempt isolation ensures users cannot bypass single-take exams if `attempt_status === 'submitted'`.

## Summary
The core architecture is highly resilient. The primary fixes required to reach strict production readiness involve enforcing the Brute Force Lockout mechanism, patching horizontal privilege escalation in the User Management UI, and securing the file upload mechanism with MIME-type validation.