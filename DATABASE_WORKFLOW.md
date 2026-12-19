# 🗄️ Database Architecture & Workflow Documentation

This document provides a comprehensive and detailed specification of the Relational Database schema, Eloquent ORM mappings, entity relationships, migration ordering, and seed datasets for the **E-Learning Platform**, located in [`Simple-E-learning-platform-in-laravel/database`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/database).

---

## 1. Database Paradigm & Engine Overview

- **Database Paradigm**: Relational Database Management System (RDBMS)
- **Active Engine (Development / Zero-Config)**: **SQLite 3** (`database/database.sqlite`) via `pdo_sqlite`
- **Supported Production Engine**: **MySQL 5.7+ / MariaDB 10.3+** via `pdo_mysql`
- **ORM / Data Access Layer**: Laravel Eloquent ORM
- **Migration & Seeding Tooling**: Laravel Artisan (`php artisan migrate`, `php artisan db:seed`)

---

## 2. Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ COURSES : "authors / owns"
    USERS ||--o{ USER_ROLE : "has assigned"
    ROLES ||--o{ USER_ROLE : "assigned to"
    ROLES ||--o{ ROLE_PERMISSION : "contains"
    PERMISSIONS ||--o{ ROLE_PERMISSION : "granted to"
    
    USERS ||--o{ USER_COURSE : "enrolls in"
    COURSES ||--o{ USER_COURSE : "enrolled by"

    USERS ||--o{ ENROLLMENTS : "requests enrollment"
    COURSES ||--o{ ENROLLMENTS : "requested for"

    USERS ||--o{ PASSWORD_RESETS : "recovers via email"

    USERS {
        int id PK "auto-increment"
        string name "Full Name"
        string email UK "Unique Email Address"
        string password "BCrypt 60-char hash"
        datetime created_at
        datetime updated_at
    }

    ROLES {
        int id PK "auto-increment"
        string name "Admin | Author | Student"
        datetime created_at
        datetime updated_at
    }

    PERMISSIONS {
        int id PK "auto-increment"
        string name "Granular privilege title"
        datetime created_at
        datetime updated_at
    }

    USER_ROLE {
        int user_id PK, FK "ref: users.id (cascade)"
        int role_id PK, FK "ref: roles.id (cascade)"
    }

    ROLE_PERMISSION {
        int role_id PK, FK "ref: roles.id (cascade)"
        int permission_id PK, FK "ref: permissions.id (cascade)"
    }

    COURSES {
        int id PK "auto-increment"
        string title "Course Title"
        string thumbnail "Disk path to thumbnail"
        int user_id FK "ref: users.id (Author, cascade)"
        string description "Course overview & curriculum text"
        datetime created_at
        datetime updated_at
    }

    USER_COURSE {
        int user_id PK, FK "ref: users.id (cascade)"
        int course_id PK, FK "ref: courses.id (cascade)"
        boolean course_enrolled "1 = Approved & Active"
        boolean course_completed "0 = In-Progress, 1 = Finished"
        datetime created_at
        datetime updated_at
    }

    ENROLLMENTS {
        int user_id PK, FK "ref: users.id (cascade)"
        int course_id PK, FK "ref: courses.id (cascade)"
        boolean status "0 = Pending Review"
        datetime created_at
        datetime updated_at
    }

    PASSWORD_RESETS {
        string email "User email address"
        string token "Hashed reset token"
        datetime created_at
    }
```

---

## 3. Table Schema & Relational Specifications

### 3.1 `users` Table
Primary user identity registry for all personas (Admins, Authors, Students).
- Defined in [`database/migrations/2014_10_12_000000_create_users_table.php`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/database/migrations/2014_10_12_000000_create_users_table.php).

| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INTEGER` | Primary Key, Auto-increment | Unique identifier of the user |
| `name` | `VARCHAR(255)` | NOT NULL | User's displayed name |
| `email` | `VARCHAR(255)` | NOT NULL, UNIQUE | Authentication login identifier |
| `password` | `VARCHAR(255)` | NOT NULL | BCrypt encrypted password hash |
| `created_at` | `DATETIME` | Nullable | Record creation timestamp |
| `updated_at` | `DATETIME` | Nullable | Record last modification timestamp |

### 3.2 `roles` Table
Defines authorization ranks.
- Defined in [`database/migrations/2018_04_10_132546_create_roles_table.php`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/database/migrations/2018_04_10_132546_create_roles_table.php).

| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INTEGER` | Primary Key, Auto-increment | Unique role identifier |
| `name` | `VARCHAR(255)` | NOT NULL | Role designation (`Admin`, `Author`, `Student`) |
| `created_at` | `DATETIME` | Nullable | Creation timestamp |
| `updated_at` | `DATETIME` | Nullable | Modification timestamp |

### 3.3 `user_role` Pivot Table
Many-to-Many association binding users to roles.
- Defined in [`database/migrations/2018_04_11_112843_user_role.php`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/database/migrations/2018_04_11_112843_user_role.php).

| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `user_id` | `INTEGER UNSIGNED` | Composite PK, FK -> `users.id` | Foreign key referencing user (onDelete: cascade) |
| `role_id` | `INTEGER UNSIGNED` | Composite PK, FK -> `roles.id` | Foreign key referencing role (onDelete: cascade) |

### 3.4 `courses` Table
Stores learning modules and course content authored by instructors.
- Defined in [`database/migrations/2018_04_05_123542_create_course_table.php`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/database/migrations/2018_04_05_123542_create_course_table.php).

| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INTEGER` | Primary Key, Auto-increment | Unique course identifier |
| `title` | `VARCHAR(255)` | NOT NULL | Headline of the course |
| `thumbnail` | `VARCHAR(255)` | NOT NULL | Relative path to image file in storage (`images/...`) |
| `user_id` | `INTEGER UNSIGNED` | NOT NULL, FK -> `users.id` | Foreign key to authoring user (onDelete: cascade) |
| `description` | `VARCHAR(255)` | NOT NULL | Full syllabus / course description content |
| `created_at` | `DATETIME` | Nullable | Creation timestamp |
| `updated_at` | `DATETIME` | Nullable | Modification timestamp |

### 3.5 `user_course` Pivot Table
Tracks accepted student enrollments and educational completion status.
- Defined in [`database/migrations/2018_04_12_055420_user_course_table.php`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/database/migrations/2018_04_12_055420_user_course_table.php).

| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `user_id` | `INTEGER UNSIGNED` | Composite PK, FK -> `users.id` | Enrolled student identifier (onDelete: cascade) |
| `course_id` | `INTEGER UNSIGNED` | Composite PK, FK -> `courses.id` | Enrolled course identifier (onDelete: cascade) |
| `course_enrolled` | `BOOLEAN` | NOT NULL | Flag indicating enrollment approval (`1 = true`) |
| `course_completed` | `BOOLEAN` | NOT NULL | Flag indicating course completion (`1 = completed`) |
| `created_at` | `DATETIME` | Nullable | Timestamp when approved |
| `updated_at` | `DATETIME` | Nullable | Timestamp when completion toggled |

### 3.6 `enrollments` Table
Stage gate holding pending enrollment requests awaiting author/admin review.
- Defined in [`database/migrations/2018_04_17_134002_enrollments.php`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/database/migrations/2018_04_17_134002_enrollments.php).

| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `user_id` | `INTEGER UNSIGNED` | Composite PK, FK -> `users.id` | Requesting student identifier (onDelete: cascade) |
| `course_id` | `INTEGER UNSIGNED` | Composite PK, FK -> `courses.id` | Target course identifier (onDelete: cascade) |
| `status` | `BOOLEAN` | NOT NULL | Status indicator (`0 = pending review`) |
| `created_at` | `DATETIME` | Nullable | Submission timestamp |
| `updated_at` | `DATETIME` | Nullable | Review timestamp |

---

## 4. Eloquent ORM Model Mappings

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string password
        +role() BelongsToMany Roles
        +courses() BelongsToMany Courses (via user_course)
        +enrollements() HasMany Enrollments
        +userCourse() HasMany UserCourse
    }

    class Role {
        +int id
        +string name
        +users() BelongsToMany Users (via user_role)
        +permissions() HasMany Permissions
    }

    class Course {
        +int id
        +string title
        +string thumbnail
        +int user_id
        +string description
        +users() BelongsToMany Users (via user_course)
        +enrollments() HasMany Enrollments
        +userCourse() HasMany UserCourse
    }

    class UserCourse {
        +int user_id
        +int course_id
        +bool course_enrolled
        +bool course_completed
        +User() BelongsTo User
        +course() BelongsTo Course
    }

    class Enrollments {
        +int user_id
        +int course_id
        +bool status
        +user() BelongsTo User
        +course() BelongsTo Course
    }

    User "1" --> "*" Role : via user_role
    User "1" --> "*" Course : authors / user_course
    Course "1" --> "*" UserCourse : tracks
    User "1" --> "*" Enrollments : submits
    Course "1" --> "*" Enrollments : receives
```

---

## 5. Migration Execution Pipeline & Seeding Sequence

Database initialization executes in the following strict order to satisfy foreign key dependencies:

```mermaid
flowchart TD
    Step1["1. 2014_10_12_000000_create_users_table"] --> Step2["2. 2014_10_12_100000_create_password_resets_table"]
    Step2 --> Step3["3. 2018_04_05_123542_create_course_table (FK -> users)"]
    Step3 --> Step4["4. 2018_04_10_132546_create_roles_table"]
    Step4 --> Step5["5. 2018_04_11_095507_create_permissions_table"]
    Step5 --> Step6["6. 2018_04_11_112843_user_role (FK -> users, roles)"]
    Step6 --> Step7["7. 2018_04_11_112858_role_permission (FK -> roles, permissions)"]
    Step7 --> Step8["8. 2018_04_12_055420_user_course_table (FK -> users, courses)"]
    Step8 --> Step9["9. 2018_04_17_134002_enrollments (FK -> users, courses)"]
    
    subgraph Seeding["DatabaseSeeder Execution Chain"]
        Step9 --> S1["RolesTableSeeder: Insert [Admin, Author, Student]"]
        S1 --> S2["PermissionsSeeder: Granular crud operations"]
        S2 --> S3["UsersTableSeeder: Default admin (sunny.ramrakhiani@wisdmlabs.com / 123456)"]
        S3 --> S4["CoursesTableSeeder: Baseline sample courses"]
        S4 --> S5["RolePermissionSeeder: Bind permissions to roles"]
        S5 --> S6["UserRoleSeeder: Attach Admin role to user_id=1"]
        S6 --> S7["UserCourseSeeder: Initialize baseline demo enrollments"]
    end
```
