# ResearchWebApp: SQLi and XSS Before-and-After Study

Research artefact for the paper:

N. Nepali, F. U. Din, A. H. M. Mashud, S. Jokhio and A. K C,
"Enhancing Secure Coding Practices Against SQL Injection and Cross-Site
Scripting: A Controlled Before-and-After Study," ICETE 2027.

## WARNING: For local research use only

The `vulnerable/` folder is DELIBERATELY INSECURE. It contains SQL
injection and cross-site scripting weaknesses for research and teaching.
Never deploy this application on a public server. Run it only on your own
computer (localhost).

## What is included

- `vulnerable/`: baseline version (string-built SQL, no output encoding)
- Root PHP files: hardened version (PDO prepared statements, HTML output
  encoding with htmlspecialchars, CSRF tokens, password hashing)
- `database/schema.sql`: database script (drops and recreates the tables)
- `speed_test.ps1`: response-time test script (PowerShell)
- `speed_results.csv`: raw timing results used in the paper (1,200 requests)

## How to run

1. Install XAMPP (Apache, PHP 8.1, MySQL/MariaDB).
2. Copy this folder to `C:\xampp\htdocs\ResearchWebApp`.
3. Start Apache and MySQL in the XAMPP Control Panel.
4. In phpMyAdmin, create a database named `research_webapp` and import
   `database/schema.sql`.
5. Open http://localhost/ResearchWebApp/
6. Test account: student@example.com / password123 (synthetic data only)

## Re-running the speed test

    cd <this folder>
    powershell -ExecutionPolicy Bypass -File speed_test.ps1

The script logs in, sends 30 warm-up and 300 timed requests per version
to the search and comments pages, alternating versions, and writes
speed_results.csv.

## Licence

Provided for research and educational purposes. See the paper for details.
