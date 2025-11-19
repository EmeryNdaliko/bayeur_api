BAYEUR - PHP Backend (starter)

Requirements:
- PHP 8+
- Composer (optional)
- MySQL or MariaDB

Structure:
- public/index.php -> front controller
- app/controllers -> controllers
- app/models -> models
- app/views -> optional (not used for API)
- config/database.php -> DB config
- routes.php -> define routes (simple router)
- sql/schema.sql -> DB schema

To run locally (quick way):
1. php -S localhost:8000 -t public
2. Configure config/database.php with your DB credentials
