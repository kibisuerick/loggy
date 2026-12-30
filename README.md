# Coregrazer Technologies website

The public website is `networking.php` (the previous `networking.html` URL redirects to it). Its internet plans, site settings, product listings, and inquiry/order forms are backed by the MySQL tables in `database.sql`.

## Local setup with XAMPP

1. Start Apache and MySQL, then import `database.sql` into MySQL. The connection defaults to XAMPP's `127.0.0.1` / `coregrazer_db` / `root` / empty password only for loopback requests and CLI. If `coregrazer_db` is missing, the local root connection creates it; import `database.sql` to create and seed the application tables.
2. For a non-default local MySQL setup or deployment, configure `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in Apache. Environment values override the local defaults; missing values outside loopback requests are an explicit configuration error. Do not commit real database credentials to the repository.
3. Restart Apache after changing its environment.
4. Open `http://localhost/loggy/login.php` to sign in to the team console. The authentication bootstrap creates `admin_users` and seeds the initial super admin if the table is empty:
   - Email: `kibisuerick20@gmail.com`
   - Temporary password: `Coregrazer@2026`
   - **Change the temporary password after the first login.**

   To create or reset a super admin from PowerShell, set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` if they differ from the local defaults. Set `ADMIN_INITIAL_PASSWORD` to a unique password of at least 12 characters for the command, then remove it from the process environment:

   ```powershell
   $secure = Read-Host "Initial admin password" -AsSecureString
   $pointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure)
   try {
       $env:ADMIN_INITIAL_PASSWORD = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($pointer)
       C:\xampp\php\php.exe C:\xampp\htdocs\loggy\scripts\create_admin.php "Coregrazer Admin" admin@example.com
   } finally {
       Remove-Item Env:\ADMIN_INITIAL_PASSWORD
       [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($pointer)
       $secure.Dispose()
   }
   ```

5. Open `http://localhost/loggy/networking.php`. The protected team request queue is at `http://localhost/loggy/admin.php` (the previous `.html` URLs redirect for compatibility). Admin roles are `super_admin`, `sales_billing`, and `technician`; inactive accounts are denied on every authenticated request.

The API endpoints are `api/catalog.php`, `api/inquiries.php`, the root-level `get_neighborhoods.php`, `api/orders.php`, `api/notifications.php`, and the session-protected `api/admin.php`. The database seed includes the official phone and M-PESA Send Money number (`0759506718`), contact email (`kibisuerick20@gmail.com`), coverage areas and their neighborhood suggestions, and four monthly fiber plans. Callback submissions store both `coverage_area` and the selected or custom `area` in `service_inquiries`. Product checkout saves an order, payment choice, optional M-PESA transaction code, delivery zone, and address to `orders` and `product_order_items`; it does not process payments online. WhatsApp actions only open after the corresponding record is saved.

Email notifications are dispatched separately from order and inquiry saves and recorded in `notification_outbox`; a mail failure does not undo a saved request. To enable them, configure an outbound transport for PHP `mail()` in XAMPP / Apache and set `COREGRAZER_MAIL_FROM` to a valid sender address in the Apache environment. Do not put SMTP credentials or app passwords in source control. The notification recipient comes from the `support_email` site setting. Use HTTPS when deploying so admin session cookies are marked secure.

On loopback XAMPP requests, the catalog and checkout APIs also apply the idempotent order-address and notification-outbox schema migration for an existing database. Non-local deployments should import the updated `database.sql` before enabling the APIs.

## Included features

- Responsive service and business overview for fiber internet, CCTV, electric fencing, and DStv.
- Internet plans, site settings, and in-stock networking products loaded from MySQL.
- Coverage and service inquiry forms stored in `service_inquiries`.
- Product orders stored transactionally in `orders` and `product_order_items`, including payment details.
- A sign-in protected admin queue for reviewing requests and updating their statuses.
