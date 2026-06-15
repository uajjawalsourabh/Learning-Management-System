# Analytics Progress Module Fix Report

## Issue Identified
The codebase incorrectly assumed the `material_progress` table tracked completion via an `is_completed` boolean column. The actual schema uses a `completed_at` timestamp column to mark when a student finishes a study material.

## Files Affected
- `student/progress.php`

## Broken Queries Found
```sql
(SELECT COUNT(*) FROM material_progress mp JOIN study_materials sm2 ON mp.material_id = sm2.id WHERE sm2.subject_id = s.id AND mp.user_id = ? AND mp.is_completed = 1)
```

## Fixed Queries Applied
Refactored the condition from `mp.is_completed = 1` to `mp.completed_at IS NOT NULL` to match the active schema.

```sql
(SELECT COUNT(*) FROM material_progress mp JOIN study_materials sm2 ON mp.material_id = sm2.id WHERE sm2.subject_id = s.id AND mp.user_id = ? AND mp.completed_at IS NOT NULL)
```