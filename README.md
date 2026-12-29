# Coregrazer Technologies website

The public website is `networking.php` (the previous `networking.html` URL redirects to it). Its internet plans, site settings, product listings, and inquiry/order forms are backed by the MySQL tables in `database.sql`.

## Local setup with XAMPP

1. Start Apache and MySQL, then import `database.sql` into MySQL. The connection defaults to XAMPP's `127.0.0.1` / `coregrazer_db` / `root` / empty password only for loopback requests and CLI. If `coregrazer_db` is missing, the local root connection creates it; import `database.sql` to create and seed the application tables.
2. For a non-default local MySQL setup or deployment, configure `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in Apache. Environment values override the local defaults; missing values outside loopback requests are an explicit configuration error. Do not commit real database credentials to the repository.
3. Restart Apache after changing its environment.
4. Create the first admin account from PowerShell. Set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in that process if they differ from the local defaults. Set `ADMIN_INITIAL_PASSWORD` to a unique password of at least 12 characters for the command, then remove it from the process environment:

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

5. Open `http://localhost/loggy/networking.php`. The team request queue is at `http://localhost/loggy/admin.php` (the previous `.html` URLs redirect for compatibility).

The API endpoints are `api/catalog.php`, `api/inquiries.php`, the root-level `get_neighborhoods.php`, `api/orders.php`, and the session-protected `api/admin.php`. The database seed includes the official phone and M-PESA Send Money number (`0725012894`), coverage areas and their neighborhood suggestions, and four monthly fiber plans. Callback submissions store both `coverage_area` and the selected or custom `area` in `service_inquiries`. Product checkout saves an order, selected payment method, and M-PESA transaction code (when applicable) to `orders` and `product_order_items`; it does not process payments online. Use HTTPS when deploying so admin session cookies are marked secure.

## Included features

- Responsive service and business overview for fiber internet, CCTV, electric fencing, and DStv.
- Internet plans, site settings, and in-stock networking products loaded from MySQL.
- Coverage and service inquiry forms stored in `service_inquiries`.
- Product orders stored transactionally in `orders` and `product_order_items`, including payment details.
- A sign-in protected admin queue for reviewing requests and updating their statuses.
