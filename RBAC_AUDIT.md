# Role-Based Access Control (RBAC) Audit & Fix Report

## 1. Root Cause
The primary issue originates from a mismatch and inconsistency in how roles are stored and verified in the session.
Older session structures (or conflicting login logic) stored the user's role in `$_SESSION['role']`, while the core RBAC function `hasRole()` strictly checks for `$_SESSION['role_name']`. 
If an Admin user's session lacked `$_SESSION['role_name']` (but had `$_SESSION['role']`), `hasRole()` would return `false`. Subsequently, `requireRole()` triggers a fallback redirection: `redirectDashboard($_SESSION['role_name'] ?? 'student')`. Because `role_name` was missing, it defaulted to `'student'`, inappropriately redirecting the Admin to the student dashboard (`/student/index.php`).
Additionally, `hasRole()` only accepted a single string, failing when pages required multiple overlapping roles (e.g., `'superadmin'` accessing an `'admin'` protected page without an array check).

## 2. Files Affected
- `includes/functions.php`
- `staff_login.php`
- `student_login.php`

## 3. Session Variables Found
- **Expected by Core Logic**: `$_SESSION['role_name']`
- **Found in Login Controllers**: `$_SESSION['role_name']` and a legacy fallback `$_SESSION['role']`.
- **Missing in Login Controllers**: `$_SESSION['role_id']` (was completely missing from the login queries).

## 4. Role Logic Found
- `hasRole()`: Strictly checked for a single string match against `$_SESSION['role_name']`.
- `requireRole()`: Redirected unauthorized users utilizing a coalesce operator defaulting to `'student'`, triggering the incorrect routing behavior.
- **Database Storage**: Roles are properly maintained in a normalized `roles` table (with `id` and `name`), linked via `role_id` in the `users` table. There is no `designation` column affecting authentication.

## 5. Exact Fixes Applied
1. **Session Standardization**: 
   - Added `u.role_id` to the database selection queries in both `staff_login.php` and `student_login.php`.
   - Assigned `$_SESSION['role_id']` upon login.
   - Removed the legacy `$_SESSION['role']` variable entirely to prevent future conflicting logic.
2. **Function Enhancements**:
   - Updated `hasRole()` and `requireRole()` in `functions.php` to accept `string|array $roles`. This natively supports multi-role authorization (e.g., `requireRole(['admin', 'superadmin'])`).