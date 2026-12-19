# 🏛️ System Architecture & Unified Workflow Documentation

This document serves as the master architectural specification for the **E-Learning Platform**, consolidating the **Frontend Tier**, **Backend Tier**, and **Database Tier** specifications located in [`D:/PROJECT_S/sunny0910`](file:///D:/PROJECT_S/sunny0910).

---

## 📑 Dedicated Workflow Documents
- **Frontend Architecture & Workflow**: [`FRONTEND_WORKFLOW.md`](file:///D:/PROJECT_S/sunny0910/FRONTEND_WORKFLOW.md)
- **Backend Architecture & Workflow**: [`BACKEND_WORKFLOW.md`](file:///D:/PROJECT_S/sunny0910/BACKEND_WORKFLOW.md)
- **Database Architecture & Workflow**: [`DATABASE_WORKFLOW.md`](file:///D:/PROJECT_S/sunny0910/DATABASE_WORKFLOW.md)

---

## 1. High-Level Multi-Tier Architecture

```mermaid
flowchart TB
    subgraph ClientTier["Client / Presentation Tier (:8000)"]
        Blade["Blade Rendering Engine<br/>(layouts/index, layouts/header, layouts/footer)"]
        UIComp["UI Modules<br/>(Catalog, Course Detail, Author Dashboard, User Admin)"]
        BootstrapUI["Bootstrap 4 & Custom SCSS<br/>(public/css/app.css)"]
        ClientAuth["Session Auth State & CSRF Tokens"]
    end

    subgraph ServerTier["Application & Backend Tier (Laravel 5.6 / PHP 7.3)"]
        Router["HTTP Kernel & Router<br/>(routes/web.php & routes/api.php)"]
        MW["Middleware Pipeline<br/>(EncryptCookies, StartSession, VerifyCsrfToken, Authenticate)"]
        
        subgraph Controllers["Domain Controllers"]
            HomeCtrl["HomeController<br/>(Catalog Discovery)"]
            CourseCtrl["CourseController<br/>(Course CRUD, Enroll, Unenroll, Complete)"]
            EnrollCtrl["EnrollmentController<br/>(Dashboard, Approve, Disapprove)"]
            UserCtrl["UserController<br/>(User Management, Role Assignments)"]
            AuthCtrl["Auth Controllers<br/>(Login, Register, Password Reset)"]
        end

        StorageSys["Flysystem Local Storage<br/>(storage/app/images)"]
    end

    subgraph DataTier["Data Persistence Tier (SQLite / MySQL)"]
        ORM["Eloquent ORM Models<br/>(User, Role, Course, UserCourse, Enrollments)"]
        DB[("Relational Database<br/>database/database.sqlite")]
    end

    ClientTier -->|HTTP Requests / Form Posts| Router
    Router --> MW
    MW --> Controllers
    CourseCtrl --> StorageSys
    Controllers --> ORM
    ORM --> DB
```

---

## 2. End-to-End Persona Journey Matrix

| Persona | Core Responsibilities | Entry Point | Primary Interfaces & Capabilities |
| :--- | :--- | :--- | :--- |
| **Guest / Visitor** | Public discovery & account onboarding | [`/home`](http://127.0.0.1:8000/home) | Browse courses, inspect title/author metadata, register with choice of Author/Student role |
| **Student** | Active learning & course enrollment | [`/course`](http://127.0.0.1:8000/course) | Request course enrollment, view approved course syllabi, mark progress as complete, unenroll |
| **Author (Instructor)** | Curriculum creation & enrollment governance | [`/dashboard`](http://127.0.0.1:8000/dashboard) | Create courses with thumbnail uploads, manage owned courses, approve/reject student enrollment requests |
| **Admin** | Platform governance & user lifecycle control | [`/user`](http://127.0.0.1:8000/user) | Full CRUD access to user accounts, role reconfiguration (Admin/Author/Student), course oversight |

---

## 3. Live Server Runtime Information

- **Backend & Web Application Endpoint**: [http://127.0.0.1:8000](http://127.0.0.1:8000)
- **Active PHP Engine**: PHP 7.3.33 LTS via [`D:\PROJECT_S\tools\php73\php.exe`](file:///D:/PROJECT_S/tools/php73/php.exe)
- **Database Engine**: SQLite 3 at [`database/database.sqlite`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/database/database.sqlite)
- **Default Admin Account**:
  - Email: `sunny.ramrakhiani@wisdmlabs.com`
  - Password: `123456`
