SAGIPCONNECT – LOCAL INSTALLATION

Requirements: XAMPP with PHP 8+, MySQL/MariaDB, PDO MySQL, Fileinfo.
1. Extract SagipConnect into C:\xampp\htdocs\SagipConnect.
2. Start Apache and MySQL in XAMPP Control Panel.
3. Visit http://localhost/phpmyadmin/ and import database/sagipconnect.sql.
4. Check includes/config.php. Default XAMPP is host 127.0.0.1, database sagipconnect, user root, blank password. Change if your MySQL setup differs.
5. Ensure uploads/ is writable by Apache. Keep PHP execution disabled in uploads.
6. Create the first administrator from a terminal in the project folder:
   php tools/create_admin.php
   This script refuses web execution. Use a strong unique password and remove/restrict the script after administrator creation.
7. Visit http://localhost/SagipConnect/.
8. Register a resident at /signup.php and sign in at /login.php.

SECURITY AND OPERATING NOTES
- Do not deploy with the default blank MySQL password or expose phpMyAdmin.
- Use HTTPS in production, a dedicated least-privilege database account, backups, rate limiting, audit logging, and a maintained PHP version.
- Administrator account creation is CLI-only. Never add a public role selector.
- Reports and evacuation information may be unverified until reviewed by authorized officials.
- A submitted request does not guarantee immediate rescue. This platform does not replace emergency responders.
- Use verified official hotline numbers before adding them to public pages.
- The system is a student/local-development starter and requires security review and operational approval before real public deployment.

MODULE SCOPE
- Missing-person reporting and management are not included in this version.
