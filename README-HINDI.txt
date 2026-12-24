DAILY RESULT CHART - SETUP (ANDROID + INFINITYFREE)

Is ZIP mein:
- index.php: public chart aur date search
- admin.php: results add/update/delete karne ka admin panel
- config.php: MySQL aur admin login settings
- database.sql: table aur screenshot ke sample results
- assets/style.css: mobile-friendly design

STEP 1 - DATABASE BANAYEIN
1. InfinityFree account mein Control Panel kholein.
2. MySQL Databases par jaakar naya database banayein.
3. Jo MySQL Hostname, Database Name, Username aur Password mile, unhe note karein.
4. phpMyAdmin kholein, apna database select karein.
5. Import tab mein database.sql file import karein.

STEP 2 - CONFIG.PHP SET KAREIN
config.php mein ye values badlein:
DB_HOST = InfinityFree ka MySQL Hostname
DB_NAME = Database Name
DB_USER = Database Username
DB_PASS = Database Password

Admin password hash:
1. PHP-supported local/online trusted PHP environment mein password_hash('YOUR_PASSWORD', PASSWORD_DEFAULT) run karein.
2. Output ko ADMIN_PASSWORD_HASH mein paste karein.
3. ADMIN_USERNAME ko apne pasand ke username se badal sakte hain.
Security ke liye strong, unique password use karein. Hash ko public share na karein.

STEP 3 - WEBSITE UPLOAD
1. ZIP extract karein.
2. InfinityFree File Manager kholein.
3. htdocs folder ke andar is project ki files/folders upload karein.
4. Ensure karein index.php, admin.php, config.php aur assets folder seedhe htdocs ke andar hon.

STEP 4 - OPEN
Public website: https://YOUR-DOMAIN/
Admin panel: https://YOUR-DOMAIN/admin.php

NOTES
- Screenshot se 12-12-2026 ke dikh rahe 22 results sample ke roop mein dale gaye hain.
- Admin panel se date/time aur six result columns add/update kar sakte hain.
- Ek hi date aur time dobara save karne par us row ko update kiya jayega.
- Ye display-only result chart template hai; ismein ticket purchase, payment ya betting feature nahi hai.
- Public website par database credentials ya admin password kabhi share na karein.
