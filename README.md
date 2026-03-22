# Task Manager Web Application

A modern, feature-rich task management web application built with Laravel 11 and PHP 8.3+. Organize your tasks with project support, drag-and-drop reordering, and priority management.

## Features

✅ **Create, Read, Update, Delete (CRUD) Tasks** - Manage tasks with ease  
✅ **Task Priority System** - Automatically assign priorities based on order  
✅ **Drag & Drop Reordering** - Intuitive task reordering with live priority updates  
✅ **Project Management** - Organize tasks by projects  
✅ **Project Filtering** - View tasks for a specific project  
✅ **Timestamp Tracking** - Track when tasks are created and modified  
✅ **Responsive Design** - Works seamlessly on desktop and mobile devices  
✅ **Modern UI** - Built with Tailwind CSS for a clean, professional interface

## Tech Stack

- **Laravel** 11.x
- **PHP** 8.3+
- **MySQL** Database
- **Tailwind CSS** for styling
- **SortableJS** for drag and drop functionality
- **Blade** templating engine

## System Requirements

- PHP 8.3 or higher
- MySQL 5.7+
- Composer
- Node.js & npm (optional, for development)

## Installation

### 1. Clone the Repository

```bash
cd /path/to/your/projects/directory
git clone <repository-url> task-manager
cd task-manager
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Set Up Environment Configuration

```bash
cp .env.example .env
```

Edit the `.env` file and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Create the Database

Create a MySQL database named `task_manager`:

```sql
CREATE DATABASE IF NOT EXISTS task_manager;
```

Or use your preferred database management tool (phpMyAdmin, MySQL Workbench, etc.)

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Seed Sample Data

```bash
php artisan db:seed
```

This will create three sample projects:

- Personal Projects
- Work Tasks
- Home Improvements

### 8. Start the Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Getting Started

### Creating a Task

1. Open the application in your browser
2. Select a project from the dropdown
3. Enter a task name in the input field
4. Click "Add Task"
5. Your task will be automatically assigned priority #1

### Editing a Task

1. Click the "Edit" button next to any task
2. Modify the task name in the modal dialog
3. Click "Save Changes"

### Deleting a Task

1. Click the "Delete" button next to any task
2. Confirm the deletion when prompted

### Reordering Tasks (Drag & Drop)

1. Click and hold on any task
2. Drag it to the desired position
3. Release to drop it in the new position
4. Priorities automatically update (1st position = priority 1, etc.)

### Filtering by Project

1. Use the project dropdown at the top of the page
2. Select a project to view only its tasks
3. Your selection is remembered during your session

## Project Structure

```
task-manager/
├── app/
│   ├── Models/
│   │   ├── Project.php          # Project model with relationships
│   │   └── Task.php             # Task model with relationships
│   └── Http/
│       └── Controllers/
│           ├── TaskController.php     # Task CRUD & reordering logic
│           └── ProjectController.php  # Project management logic
├── database/
│   ├── migrations/
│   │   ├── create_projects_table.php
│   │   └── create_tasks_table.php
│   └── seeders/
│       └── ProjectSeeder.php    # Sample project data
├── resources/
│   └── views/
│       └── tasks/
│           └── index.blade.php  # Main application UI
├── routes/
│   └── web.php                  # Application routes
└── .env                         # Environment configuration

```

## API Endpoints

### Task Routes

| Method | URL              | Action          | Purpose                           |
| ------ | ---------------- | --------------- | --------------------------------- |
| GET    | `/`              | `tasks.index`   | Display all tasks                 |
| POST   | `/tasks`         | `tasks.store`   | Create a new task                 |
| PUT    | `/tasks/{id}`    | `tasks.update`  | Update a task                     |
| DELETE | `/tasks/{id}`    | `tasks.destroy` | Delete a task                     |
| POST   | `/tasks/reorder` | `tasks.reorder` | Update priorities via drag & drop |
| POST   | `/tasks/filter`  | `tasks.filter`  | Filter tasks by project           |

### Project Routes

| Method | URL              | Action             | Purpose              |
| ------ | ---------------- | ------------------ | -------------------- |
| POST   | `/projects`      | `projects.store`   | Create a new project |
| PUT    | `/projects/{id}` | `projects.update`  | Update a project     |
| DELETE | `/projects/{id}` | `projects.destroy` | Delete a project     |

## Database Schema

### Projects Table

| Column      | Type      | Notes                        |
| ----------- | --------- | ---------------------------- |
| id          | bigint    | Primary key, auto-increment  |
| name        | string    | Project name (max 255 chars) |
| description | text      | Optional project description |
| created_at  | timestamp | Creation timestamp           |
| updated_at  | timestamp | Last update timestamp        |

### Tasks Table

| Column     | Type      | Notes                         |
| ---------- | --------- | ----------------------------- |
| id         | bigint    | Primary key, auto-increment   |
| project_id | bigint    | Foreign key to projects table |
| name       | string    | Task name (max 255 chars)     |
| priority   | integer   | Task priority (1 = highest)   |
| created_at | timestamp | Creation timestamp            |
| updated_at | timestamp | Last update timestamp         |

## Deployment Guide

### Deploying to Production

#### Option 1: Shared Hosting

1. **Upload Files**

    ```bash
    # Upload via FTP/SFTP, excluding:
    node_modules/
    .git/
    .env.local
    .env.*.local
    ```

2. **Configure Environment**
    - Create `.env` file with production settings
    - Set `APP_ENV=production`
    - Set `APP_DEBUG=false`

3. **Set Permissions**

    ```bash
    chmod -R 755 storage bootstrap/cache
    chmod -R 775 storage bootstrap/cache
    ```

4. **Run Migrations**
    ```bash
    php artisan migrate --force
    php artisan db:seed --force
    ```

#### Option 2: VPS/Dedicated Server

1. **Clone Repository**

    ```bash
    git clone <repository-url> /var/www/task-manager
    cd /var/www/task-manager
    ```

2. **Install Dependencies**

    ```bash
    composer install --no-dev --optimize-autoloader
    ```

3. **Configure Environment**

    ```bash
    cp .env.example .env
    # Edit .env with production settings
    php artisan key:generate
    ```

4. **Set Permissions**

    ```bash
    sudo chown -R www-data:www-data /var/www/task-manager
    chmod -R 755 storage bootstrap/cache
    chmod -R 775 storage bootstrap/cache
    ```

5. **Configure Web Server**

    **Nginx Configuration Example:**

    ```nginx
    server {
        listen 80;
        server_name yourdomain.com;
        root /var/www/task-manager/public;

        add_header X-Frame-Options "SAMEORIGIN";
        add_header X-Content-Type-Options "nosniff";

        index index.php;

        charset utf-8;

        location / {
            try_files $uri $uri/ /index.php?$query_string;
        }

        location = /favicon.ico { access_log off; log_not_found off; }
        location = /robots.txt  { access_log off; log_not_found off; }

        error_page 404 /index.php;

        location ~ \.php$ {
            fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
            fastcgi_index index.php;
            fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
            include fastcgi_params;
        }

        location ~ /\.(?!well-known).* {
            deny all;
        }
    }
    ```

6. **Enable HTTPS (Recommended)**

    ```bash
    # Use Let's Encrypt for free SSL
    sudo certbot certonly --webroot -w /var/www/task-manager/public -d yourdomain.com
    ```

7. **Run Migrations**

    ```bash
    php artisan migrate --force
    php artisan db:seed --force
    ```

8. **Set Up Background Job Processing (Optional)**
    ```bash
    # Add to crontab
    * * * * * cd /var/www/task-manager && php artisan schedule:run >> /dev/null 2>&1
    ```

#### Option 3: Docker Deployment

1. **Create Dockerfile**

    ```dockerfile
    FROM php:8.3-fpm

    RUN apt-get update && apt-get install -y mysql-client

    WORKDIR /app

    COPY . .
    RUN composer install --no-dev --optimize-autoloader

    RUN chown -R www-data:www-data /app
    ```

2. **Create docker-compose.yml**

    ```yaml
    version: "3.8"
    services:
        web:
            build: .
            ports:
                - "8000:8000"
            environment:
                DB_HOST: db
                DB_DATABASE: task_manager
            depends_on:
                - db

        db:
            image: mysql:8.0
            environment:
                MYSQL_DATABASE: task_manager
                MYSQL_ROOT_PASSWORD: password
            volumes:
                - db-data:/var/lib/mysql

    volumes:
        db-data:
    ```

3. **Deploy**
    ```bash
    docker-compose up -d
    docker-compose exec web php artisan migrate
    docker-compose exec web php artisan db:seed
    ```

### Performance Optimization

1. **Cache Configuration**

    ```bash
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    ```

2. **Database Indexing**
    - Indexes are already set up on foreign keys
    - Consider adding indexes on frequently filtered columns

3. **Enable OPcache**
    - Configure in `php.ini`:
    ```ini
    opcache.enable=1
    opcache.enable_cli=1
    opcache.memory_consumption=128
    ```

## Troubleshooting

### Database Connection Error

**Issue:** `PDOException: SQLSTATE[HY000]: General error`

**Solution:**

1. Verify MySQL is running
2. Check `.env` database credentials
3. Ensure database exists: `CREATE DATABASE task_manager;`

### Permission Denied Errors

**Solution:**

```bash
chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data /path/to/app
```

### Drag & Drop Not Working

**Issue:** Tasks can't be reordered

**Solution:**

1. Clear browser cache
2. Check browser console for JavaScript errors
3. Ensure SortableJS library is loading correctly

### CSRF Token Errors

**Solution:**

1. Clear session: `php artisan tinker` then `Cache::flush()`
2. Verify CSRF token in forms
3. Check session configuration in `.env`

## Best Practices Implemented

✅ **MVC Architecture** - Clean separation of models, views, and controllers  
✅ **Eloquent ORM** - Type-safe database interactions with relationships  
✅ **Blade Templating** - Reusable, readable view syntax  
✅ **CSRF Protection** - All forms protected against CSRF attacks  
✅ **Validation** - Input validation on all create/update operations  
✅ **RESTful Routes** - Clean, predictable API endpoints  
✅ **Error Handling** - Comprehensive error handling and user feedback  
✅ **Responsive Design** - Mobile-first approach with Tailwind CSS  
✅ **Code Organization** - Logical file structure and clear separation of concerns  
✅ **Security** - SQL injection prevention, XSS protection, proper authorization

## Development

### Running Tests

```bash
php artisan test
```

### Creating New Migrations

```bash
php artisan make:migration migration_name
```

### Tinker Shell

```bash
php artisan tinker
```

## License

This project is open source and available under the MIT license.

## Support & Contributing

For issues, questions, or improvements, please open an issue or submit a pull request.

## Authors

Built as a professional Laravel task management demonstration application.

---

**Last Updated:** March 2026  
**Laravel Version:** 11.x  
**PHP Version:** 8.3+
