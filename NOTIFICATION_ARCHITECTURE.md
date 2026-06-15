# LMS Notification Architecture

## Data Flow Model
Notifications use a one-to-many relationship optimized for database sizing.
1. A singular event generates an entry in the `notifications` table containing the payload (title, message, icon, routing URL).
2. Distribution happens immediately via an `INSERT ... SELECT` operation inside `notification_recipients`, tying the notification ID to matching target groups (`target_type`).

## Routing Endpoints
For real-time functionality from the client side, AJAX requests are parsed by structured controllers:
- `api/notifications/get_notifications.php` (Fetches 10 most recent)
- `api/notifications/mark_read.php` (Updates specific notification boolean)
- `api/notifications/mark_all_read.php` (Bulk clears unread statuses)

## Dynamic Mentions Parsing
The community system natively tracks `@UserFullName` mentions seamlessly using `preg_match_all` during comment generation. It matches the stripped lowercase full name against the `users` table directly.

## Target Mapping Definitions
- `all` -> Every active user.
- `role` -> Superadmin, admin, moderator, or student.
- `trade` -> Students enrolled inside specific course parameters.
- `subject` -> Maps backwards to find students assigned to the trade that contains the subject.
- `user` -> Specific targeted user ID.