# Student Course Pivot Table Crud

Laravel 13 API project with:

- Sanctum authentication
- Swagger documentation
- Student CRUD
- Course CRUD
- Many-to-many pivot table (`course_student`)
- No Blade files, API only

## Setup

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan l5-swagger:generate
php artisan serve
