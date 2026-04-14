Project Management Module (Laravel)

Setup Instructions:

1. Clone or extract the project
2. Run: composer install
3. Create a .env file and configure your database
4. Run: php artisan key:generate
5. Run: php artisan migrate
6. (Optional) Seed users manually or via tinker
7. Run: php artisan serve

Features:

- Web CRUD for Projects (Create, Read, Update, Delete)
- Assign project to users via dropdown
- UUID used as primary key for projects
- Form and API validation implemented
- REST APIs for project CRUD operations
- API for assigning user to a project

API Endpoints:

GET    /api/projects
POST   /api/projects
GET    /api/projects/{uuid}
PUT    /api/projects/{uuid}
DELETE /api/projects/{uuid}
POST   /api/projects/{uuid}/assign-user

Sample JSON for creating a project:

{
  "name": "Test Project",
  "description": "Sample project",
  "start_date": "2026-04-14",
  "end_date": "2026-04-20",
  "status": "pending",
  "user_id": 1
}

Notes:

- UUID is used instead of auto-increment ID
- User assignment is handled via user_id
- Basic validation is applied for both web and API
- Passwords are hashed using Laravel Hash

Postman Collection:

A Postman collection is included for easy API testing.

Location:
postman/collection.json

Steps to use:
1. Open Postman
2. Click on "Import"
3. Select the file: postman/collection.json
4. Execute the requests directly