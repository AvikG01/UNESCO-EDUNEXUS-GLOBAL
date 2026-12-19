# ⚙️ Backend Architecture & Workflow Documentation

This document provides a comprehensive and detailed technical specification of the Backend application architecture, HTTP controllers, routing pipeline, authentication mechanisms, and request lifecycles for the **E-Learning Platform**, located in [`Simple-E-learning-platform-in-laravel`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel).

---

## 1. Technology Stack & Core Dependencies

| Technology / Component | Version / Spec | Purpose & Architectural Responsibility |
| :--- | :--- | :--- |
| **PHP Runtime** | `^7.1.3` (Running on `7.3.33 LTS`) | Server-side execution engine with strict typing and PDO support |
| **Laravel Framework** | `5.6.*` | Full-stack MVC framework providing routing, IoC container, Eloquent ORM, and middleware |
| **Web Server** | PHP Built-in CLI Server / Apache / Nginx | HTTP request handler routing requests to `public/index.php` |
| **Authentication Engine** | `Illuminate\Auth` | Stateful session authentication with BCrypt password hashing |
| **Validation Layer** | `Illuminate\Validation` | Request payload sanitization and constraint enforcement |
| **Filesystem / Storage** | `Illuminate\Filesystem` (Flysystem) | Asset and course thumbnail file storage engine |
| **HTML & Form Helpers** | `laravelcollective/html: ^5.6` | Dynamic form generation with automatic CSRF token binding |
| **Proxy Security** | `fideloper/proxy: ^4.0` | Reverse proxy header normalization (`X-Forwarded-For`, `X-Forwarded-Proto`) |

---

## 2. Server Bootstrapping & Lifecycle Pipeline

The backend request lifecycle follows standard Laravel MVC pipeline processing:

```mermaid
flowchart TD
    Request["Incoming HTTP Request"] --> Entry["public/index.php"]
    Entry --> Autoload["Composer Autoloader (vendor/autoload.php)"]
    Autoload --> Bootstrap["bootstrap/app.php: Create Application Instance"]
    Bootstrap --> Kernel["App\\Http\\Kernel: Handle Request"]
    
    subgraph Middlewares["Global & Route Middleware Pipeline"]
        Kernel --> M1["EncryptCookies"]
        M1 --> M2["AddQueuedCookiesToResponse"]
        M2 --> M3["StartSession"]
        M3 --> M4["ShareErrorsFromSession"]
        M4 --> M5["VerifyCsrfToken"]
        M5 --> M6["SubstituteBindings (Route Model Binding)"]
        M6 --> AuthMW{"Check auth Middleware"}
    end
    
    AuthMW -->|Unauthenticated / Guest| GuestRoutes["Public Routes (Home, Catalog, Login, Register)"]
    AuthMW -->|Authenticated| AuthRoutes["Protected Routes (Dashboard, Course CRUD, User CRUD)"]
    
    GuestRoutes --> RouteHandler["Target Controller Action"]
    AuthRoutes --> RouteHandler
    
    RouteHandler --> DBQuery["Eloquent ORM / SQLite Operations"]
    DBQuery --> Response["Render Blade View / Return HTTP Response"]
    Response --> KernelReturn["Send HTTP Headers & Body to Browser"]
```

### 2.1 Middleware Stack Breakdown
1. **`EncryptCookies`**: Ensures session cookies and user identifiers are AES-256 encrypted against tampering.
2. **`StartSession`**: Initializes server-side file-based sessions (`storage/framework/sessions`), maintaining user persistence across HTTP requests.
3. **`VerifyCsrfToken`**: Validates `_token` parameters on `POST`, `PUT`, `DELETE` requests to prevent cross-site request forgery.
4. **`SubstituteBindings`**: Automatically resolves route model bindings (e.g., converting URL parameter `{course}` directly into an Eloquent `Course` model instance).
5. **`Authenticate` (`auth`)**: Redirects unauthorized visitors directly to `route('login')` when attempting to access restricted actions.

---

## 3. Route Inventory & Controller Architecture

The routing map is defined in [`routes/web.php`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/routes/web.php):

| HTTP Method | URI Pattern | Route Name | Controller & Method | Middleware | Access Level |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | — | Closure (`redirect -> /home`) | `web` | Public |
| `GET` | `/home` | `home` | [`HomeController@index`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/HomeController.php#L26-L37) | `web` | Public / Guest |
| `GET` | `/login` | `login` | [`Auth\LoginController@showLoginForm`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/Auth/LoginController.php) | `web`, `guest` | Guest Only |
| `POST` | `/login` | — | `Auth\LoginController@login` | `web`, `guest` | Guest Only |
| `POST` | `/logout` | `logout` | `Auth\LoginController@logout` | `web` | Authenticated |
| `GET` | `/register` | `register` | [`Auth\RegisterController@showRegistrationForm`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/Auth/RegisterController.php) | `web`, `guest` | Guest Only |
| `POST` | `/register` | — | `Auth\RegisterController@register` | `web`, `guest` | Guest Only |
| `GET` | `/course` | `course.index` | [`CourseController@index`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/CourseController.php#L20-L41) | `web` | Public / Contextual |
| `GET` | `/course/create` | `course.create` | [`CourseController@create`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/CourseController.php#L48-L52) | `web`, `auth` | Author / Admin |
| `POST` | `/course` | `course.store` | [`CourseController@store`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/CourseController.php#L60-L69) | `web`, `auth` | Author / Admin |
| `GET` | `/course/{course}` | `course.show` | [`CourseController@show`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/CourseController.php#L77-L91) | `web` | Public / Contextual |
| `GET` | `/course/{course}/edit` | `course.edit` | [`CourseController@edit`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/CourseController.php#L99-L103) | `web`, `auth` | Author (Owner) |
| `PUT/PATCH` | `/course/{course}` | `course.update` | [`CourseController@update`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/CourseController.php#L146-L154) | `web`, `auth` | Author (Owner) |
| `DELETE` | `/course/{course}` | `course.destroy` | [`CourseController@destroy`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/CourseController.php#L162-L169) | `web`, `auth` | Author / Admin |
| `GET` | `/course/{course}/enroll` | `course.enroll` | [`CourseController@enroll`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/CourseController.php#L105-L119) | `web` | Student |
| `GET` | `/course/{course}/unenroll` | `course.unenroll` | [`CourseController@unenroll`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/CourseController.php#L121-L129) | `web` | Student |
| `GET` | `/course/{course}/complete` | `course.complete` | [`CourseController@complete`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/CourseController.php#L131-L138) | `web` | Student |
| `GET` | `/dashboard` | `dashboard` | [`EnrollmentController@dashboard`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/EnrollmentController.php#L41-L48) | `web`, `auth` | Author / Admin |
| `GET` | `/dashboard/{user}/{course}/approve` | `enrollment.approve` | [`EnrollmentController@approve`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/EnrollmentController.php#L14-L30) | `web` | Author / Admin |
| `GET` | `/dashboard/{user}/{course}/disapprove` | `enrollment.disapprove` | [`EnrollmentController@disapprove`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/EnrollmentController.php#L32-L39) | `web` | Author / Admin |
| `GET` | `/user` | `user.index` | [`UserController@index`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/UserController.php#L21-L25) | `web`, `auth` | Admin Only |
| `GET` | `/user/create` | `user.create` | [`UserController@create`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/UserController.php#L40-L45) | `web`, `auth` | Admin Only |
| `POST` | `/user` | `user.store` | [`UserController@store`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/UserController.php#L53-L61) | `web`, `auth` | Admin Only |
| `GET` | `/user/{user}/edit` | `user.edit` | [`UserController@edit`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/UserController.php#L80-L86) | `web`, `auth` | Admin Only |
| `PUT/PATCH` | `/user/{user}` | `user.update` | [`UserController@update`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/UserController.php#L95-L106) | `web`, `auth` | Admin Only |
| `DELETE` | `/user/{user}` | `user.destroy` | [`UserController@destroy`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/UserController.php#L114-L120) | `web`, `auth` | Admin Only |
| `GET` | `/user/{user}/account` | `user.account` | [`UserController@account`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/UserController.php#L27-L33) | `web` | Authenticated User |

---

## 4. End-to-End Business Logic Lifecycles

### 4.1 Course Enrollment & Approval Workflow

```mermaid
sequenceDiagram
    autonumber
    actor Student as Student User
    actor Author as Course Author / Admin
    participant Server as Laravel App Server
    participant DB as Relational Database

    Student->>Server: GET /course/{course}/enroll
    Server->>Server: Auth check: Auth::id()
    Server->>DB: INSERT INTO enrollments (user_id, course_id, status=0)
    DB-->>Server: Enrollment record saved
    Server-->>Student: 302 Redirect /home (Flash: Request submitted)

    Author->>Server: GET /dashboard
    Server->>DB: Query courses owned by Author (Course::where('user_id', Auth::id()))
    Server->>DB: Query pending enrollments (Enrollments::whereIn('course_id', $courseIds))
    DB-->>Server: Pending enrollment requests
    Server-->>Author: Render dashboard view with pending requests table

    Author->>Server: GET /dashboard/{user}/{course}/approve
    Server->>DB: INSERT INTO user_course (user_id, course_id, course_enrolled=1, course_completed=0)
    Server->>DB: DELETE FROM enrollments WHERE user_id AND course_id
    DB-->>Server: Transaction executed
    Server-->>Author: 302 Redirect /dashboard (Flash: Approved)

    Student->>Server: GET /course/{course}
    Server->>DB: Query user_course WHERE user_id AND course_id
    DB-->>Server: user_course record (enrolled=1)
    Server-->>Student: Render course contents + Unenroll & Complete action buttons
```

### 4.2 Course Creation & File Upload Workflow

```mermaid
sequenceDiagram
    autonumber
    actor Author as Author / Admin
    participant Server as Laravel Backend
    participant Storage as Local Disk (storage/app/images)
    participant DB as SQLite / MySQL Database

    Author->>Server: GET /course/create
    Server-->>Author: Return courses.create Blade Form
    Author->>Server: POST /course (multipart/form-data: title, description, thumbnail)
    Server->>Server: Validate Auth::id()
    Server->>Storage: $request->file('thumbnail')->store('images')
    Storage-->>Server: Stored path (e.g., 'images/abcdef.jpg')
    Server->>DB: INSERT INTO courses (title, thumbnail, user_id, description)
    DB-->>Server: Created Course ID
    Server-->>Author: 302 Redirect /home (Flash: Course created)
```

---

## 5. Security & Authentication Architecture

1. **Password Hashing**: Passwords stored via `Hash::make()` with BCrypt (cost factor 10) in both [`RegisterController`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/Auth/RegisterController.php#L69) and [`UserController`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Http/Controllers/UserController.php#L56).
2. **Role Enforcing & Authorizations**:
   - Platform roles are bound via the `user_role` pivot table.
   - Blade navigation directives gate links based on user roles (`Admin`, `Author`, `Student`).
   - Admin routes for user management are protected by the `auth` middleware.
3. **Mass Assignment Protection**: Fillable white-lists defined in models ([`Course::$fillable`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Course.php#L9-L11), [`User::$fillable`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/User.php#L17-L19), [`Enrollments::$fillable`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/app/Enrollments.php#L9-L11)).
4. **Session Security**: Session tokens are cycled upon login/logout to prevent session fixation attacks.
