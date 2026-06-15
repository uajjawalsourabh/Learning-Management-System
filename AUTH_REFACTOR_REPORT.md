# Authentication & RBAC Refactor Report

## 1. Current Issues Found
- Inconsistent and redundant role checks across page controllers instead of utilizing the core `requireRole()` method properly.
- Redirection fallback in the dashboard router defaulted to 'student' leading to incorrect routing.
- The `redirectDashboard()` used a `match` statement which lacked the explicit clarity and extensibility of an `if / elseif` block.
- Login controllers were missing session variables for the user's email.
- The `users` table lacked security tracking columns such as `last_login_ip`, `failed_login_attempts`, and `locked_until`.
- Moderator pages only allowed the `moderator` role, blocking higher-level access (like `admin` and `superadmin`).

## 2. Database Changes
Created a migration file (`docs/database/database_auth_refactor.sql`) to add missing security tracking columns to the `users` table:
- `last_login_ip` (Tracks the IP address of the last successful login)
- `failed_login_attempts` (Tracks brute force attempts - Handled in Phase 10 migration)
- `lockout_until` (Allows temporary account lockouts - Handled in Phase 10 migration)
(Note: `last_login` was already present in the existing schema).

## 3. Session Variables Used
Standardized session variables applied globally upon successful authentication:
- `$_SESSION['user_id']`
- `$_SESSION['role_id']`
- `$_SESSION['role_name']`
- `$_SESSION['full_name']`
- `$_SESSION['email']`
Removed compatibility fallbacks (e.g., `$_SESSION['role']`).

## 4. RBAC Changes
- Upgraded controller pages (`admin/*`, `moderator/*`) to use `requireRole(['role1', 'role2'])` array syntax for cleaner access control.
- Updated `redirectDashboard()` to use explicit `if / elseif` routing. If an invalid role is detected, it triggers a forced logout.
- Moderator pages now properly cascade access, allowing `superadmin` and `admin` alongside `moderator`.

## 5. Login Flow Changes
- **Staff Login**: Allows `superadmin`, `admin`, and `moderator`. Rejects `student`. Updates `last_login_ip`. Sets the new standard session variables.
- **Student Login**: Allows only `student`. Rejects staff roles. Updates `last_login_ip`. Sets the new standard session variables.
- Implemented robust `session_regenerate_id(true)` to prevent session fixation across the board.

## 6. Testing Checklist
- [ ] Run `docs/database/database_auth_refactor.sql` to update the database schema.
- [ ] Verify `superadmin` and `admin` can access `admin/`, `moderator/`, and community pages.
- [ ] Verify `moderator` can access `moderator/` and community pages, but is blocked from `admin/`.
- [ ] Verify `student` can access `student/` and community pages, but is blocked from all staff pages.
- [ ] Verify incorrect or corrupted roles force a safe logout and display an error.