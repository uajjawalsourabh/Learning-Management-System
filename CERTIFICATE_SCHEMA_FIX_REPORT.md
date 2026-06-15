# Certificate Schema Fix Report

## Issue Identified
The previous code base was incorrectly querying columns that didn't exist in the current database schema for the `certificates` table. The mismatch included incorrect column names (`certificate_id` instead of `certificate_code`, `student_id` instead of `user_id`, `verification_code`, and missing `trade_id`). The code also expected `score`, `percentage`, and `result_id` to be stored in the `certificates` table instead of fetching them relationally from the `results` table.

## Fixes Applied
1. **`student/certificates.php`**:
   - Refactored the `JOIN` condition to map `c.exam_id = r.exam_id AND c.user_id = r.student_id` since `result_id` is not present in the certificate table.
   - Updated `c.certificate_id` to `c.certificate_code`.

2. **`student/certificate_view.php`**:
   - Updated the `SELECT` query to lookup via `exam_id` and `user_id`.
   - Adapted the generation `INSERT` statement to only use `user_id`, `trade_id`, `exam_id`, and `certificate_code`.
   - Used the percentage value from the joined `results` query instead of fetching it from `certificates`.
   - Replaced `verification_code` with `certificate_code` in the verification URL block.

3. **`admin/certificates.php`**:
   - Updated search query references to `c.certificate_code`.
   - Adjusted `JOIN` relations to use `c.user_id` instead of `c.student_id`.
   - Added a `LEFT JOIN` on `results` to correctly load the `percentage` and `result_id` variables required for the admin display.