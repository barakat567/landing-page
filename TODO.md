# Convert Laravel Project from SQLite to MySQL

## Completed Steps
- Updated `config/database.php` to set default connection to 'mysql'
- Removed SQLite database creation from `composer.json`

## Remaining Steps
1. **Install MySQL Server** (if not already installed):
   - Download and install MySQL from https://dev.mysql.com/downloads/mysql/
   - Or use XAMPP/WAMP for Windows

2. **Create MySQL Database**:
   - Open MySQL command line or phpMyAdmin
   - Create a database: `CREATE DATABASE laravel;`

3. **Configure Environment**:
   - Copy `.env.example` to `.env`: `copy .env.example .env`
   - Edit `.env` and set:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=laravel
     DB_USERNAME=root
     DB_PASSWORD=your_password
     ```

4. **Generate Application Key**:
   - Run: `php artisan key:generate`

5. **Run Migrations**:
   - Run: `php artisan migrate`

6. **Seed Database (if needed)**:
   - Run: `php artisan db:seed`

7. **Run the Application**:
   - Run: `php artisan serve`
   - Access at http://localhost:8000

## Notes
- If you have existing data in SQLite, you may need to export/import it manually.
- Ensure MySQL service is running.
- Update credentials in `.env` as per your MySQL setup.
