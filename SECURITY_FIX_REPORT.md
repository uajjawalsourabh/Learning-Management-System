# Phase 16: Security Fix Report

## Patches Applied

1. **Brute Force Protection (`staff_login.php`, `student_login.php`)**
   - Implemented logic to check the `lockout_until` timestamp.
   - Failed attempts now increment `failed_login_attempts`.
   - Crossing 5 failed attempts automatically suspends the login capability for 15 minutes.
   - Successful login resets the counter to 0.

2. **Admin Privilege Escalation Prevented (`admin/users.php`)**
   - Added cross-checks verifying the `role_id` of the target user.
   - Standard `admin` accounts are now strictly blocked from editing, suspending, or modifying `superadmin` accounts.
   - Standard `admin` accounts are strictly blocked from granting the `superadmin` role to anyone.

3. **File Upload Hardening (`community/create_post.php`)**
   - Upgraded file validation from basic extension checks to rigorous MIME-type detection using `finfo_file()`.
   - Added a strict 5MB upload size limit to prevent Denial of Service (DoS) via disk exhaustion.