# Authentication Schema Sync Report

## Issue
Code references to the brute-force lockout column were using the incorrect name (`locked_until`), whereas the `users` table schema formally defines this column as `lockout_until` (introduced in Phase 10). This mismatch caused a fatal database error during login flows.

## Files Changed
- `student_login.php`
- `staff_login.php`
- `SECURITY_AUDIT_REPORT.md`
- `SECURITY_FIX_REPORT.md`
- `PROJECT_HANDOVER.md`

## Changes
- **Incorrect References Found**: `locked_until`
- **Correct References Applied**: `lockout_until`

## Actions Taken
1. Replaced all occurrences of `locked_until` in SQL `SELECT` and `UPDATE` statements within the authentication files.
2. Corrected PHP variable assignments from `$locked_until` to `$lockout_until`.
3. Verified alignment with the Phase 10 database migration without altering the database schema itself.