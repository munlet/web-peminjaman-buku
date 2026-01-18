PHP Native Library Project (Bootstrap styled)
Generated: 2025-11-16 14:03:00

How to run:
1. Put this folder into your web server root (e.g., XAMPP's htdocs or LAMP's /var/www/html).
2. Create a MySQL database, e.g., 'library'.
3. Import the SQL file `database/schema.sql`.
4. Edit `config.php` to put your DB credentials.
5. Open the site in browser, go to /login.php
   Admin account: username = admin, password = admin123

Files of interest:
- config.php           : DB connection (PDO) and common helpers
- login.php / logout.php
- index.php            : Dashboard
- books/*.php          : Book CRUD
- borrow/*.php         : Borrow and return flows
- search.php           : Search page
- reports.php          : Borrowing reports

Security:
- Uses PDO prepared statements to prevent SQL Injection.
- Passwords stored hashed (password_hash).
- Server-side validation included.

Enjoy!
