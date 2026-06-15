# CAPTCHA Debug & Fix Report

## Root Cause Analysis
During the audit of the login system, the following issues were identified that contributed to the CAPTCHA not rendering correctly:
1. **Output Buffering Corruption**: The `captcha.php` file lacked an `ob_clean()` call before outputting the PNG headers. Any trailing whitespace or invisible BOM (Byte Order Mark) characters included by previous server configurations or text editors corrupts the raw image data, causing the browser to display a broken image icon (or nothing).
2. **Session Initialization Safety**: `captcha.php` called `session_start()` without verifying if a session was already active via `session_status()`, which can lead to PHP notices that corrupt the image output.
3. **Contrast & UI Conflicts**: The generated CAPTCHA used dark colors (`#1e293b`) and was placed inside a `bg-dark bg-opacity-25` container, reducing visibility.

## Files Affected
- `captcha.php`
- `student_login.php`
- `staff_login.php`
- `login.php`

## Fixes Applied
1. **Image Header Integrity**: Added `ob_clean()` to `captcha.php` right before header generation to flush any accidental whitespace or notices.
2. **Session Safety**: Added `session_status() === PHP_SESSION_NONE` checks.
3. **UI/UX Redesign**: Completely overhauled the authentication interfaces (`login.php`, `student_login.php`, `staff_login.php`) to a **GitHub-inspired** design system.
   - Replaced the Glassmorphism theme with a clean, high-contrast structural design (`#f6f8fa` background, `#ffffff` cards, precise `#d0d7de` borders).
   - Upgraded the Security Code card to a modern, legible layout featuring a monospaced code preview area with an integrated refresh button (`[A7K9X2] ↻ Refresh` style).
   - Updated the CAPTCHA generation to use a clean light theme matching the GitHub aesthetic, ensuring perfect legibility.