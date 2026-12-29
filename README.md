# Coregrazer Technologies website

The public website is `networking.html`. Its package and product listings and the inquiry/order forms are backed by the MySQL tables in `database.sql`.

## Local setup with XAMPP

1. Start Apache and MySQL, then import `database.sql` into MySQL.
2. Configure these environment variables for Apache (for example with Apache `SetEnv` directives):
   - `DB_HOST` — normally `localhost`
   - `DB_NAME` — `coregrazer_technologies`
   - `DB_USER` — your MySQL user
   - `DB_PASS` — that user's password (set it to an empty value if the local MySQL account has no password)

   These settings must also be present in the PowerShell process when running the one-time admin setup script below. Do not commit real database credentials to the repository.
3. Restart Apache after changing its environment.
4. Create the first admin account from PowerShell. Set `ADMIN_INITIAL_PASSWORD` to a unique password of at least 12 characters for the command, then remove it from the process environment:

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

5. Open `http://localhost/loggy/networking.html`. The team request queue is at `http://localhost/loggy/admin.html`.

The API endpoints are `api/catalog.php`, `api/inquiries.php`, `api/orders.php`, and the session-protected `api/admin.php`. The site does not take online payments: product orders are saved as inquiries for the team to confirm. Use HTTPS when deploying so admin session cookies are marked secure.

## Included features

- Responsive service and business overview for fiber internet, CCTV, electric fencing, and DStv.
- Internet packages and in-stock networking products loaded from MySQL.
- Coverage and service inquiry forms stored in `service_inquiries`.
- Product cart and order inquiries stored transactionally in `product_orders` and `product_order_items`.
- A sign-in protected admin queue for reviewing requests and updating their statuses.
