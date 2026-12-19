# 🏛️ System Architecture & Modernized End-to-End Workflow (v2.0)

**Platform Master Identity**: **UNESCO EDUNEXUS GLOBAL**  
*Next-Generation Open Knowledge & Inclusive Learning Infrastructure (UN SDG-4 Initiative)*  
*Decoupled Architecture*: React 19 + Vite 6 SPA (`:5173`) <==> Laravel 5.6 MVC Engine (`:8000`) <==> SQLite 3 Database  

---

## 1. High-Level Modernized System Architecture

```mermaid
flowchart TB
    subgraph ClientTier["Client / Presentation Tier (React 19 + Vite - Port 5173)"]
        UI["Aero-Glassmorphic UI Engine<br/>(Bento Cards, Course Player, Glass Modals)"]
        State["Client State & Auth Context<br/>(Session sync, optimistic mutations, role state)"]
        Router["Client Declarative Router<br/>(Public, Student, Instructor, Governance routes)"]
    end

    subgraph ReverseProxyTier["Reverse Proxy & Gateway Tier (Vite Proxy Layer)"]
        Proxy["Transparent HTTP Proxy (:5173 -> :8000)<br/>Preserves session cookies, CSRF tokens, & eliminates CORS"]
    end

    subgraph ServerTier["Server & Backend API Tier (Laravel 5.6 / PHP 7.3 - Port 8000)"]
        Kernel["Laravel HTTP Kernel & Middlewares<br/>(EncryptCookies, StartSession, VerifyCsrfToken, Authenticate)"]
        
        subgraph Controllers["Domain Controllers Layer"]
            HomeCtrl["HomeController<br/>(Catalog Discovery)"]
            CourseCtrl["CourseController<br/>(CRUD, Enroll, Unenroll, Complete)"]
            EnrollCtrl["EnrollmentController<br/>(Dashboard, Approve, Disapprove)"]
            UserCtrl["UserController<br/>(User Management, Role Assignments)"]
            AuthCtrl["Auth Controllers<br/>(Login, Register, Passwords)"]
        end

        FileStore["Flysystem Local Storage<br/>(public/images, storage/app/images)"]
    end

    subgraph DataTier["Data Persistence Tier (SQLite 3 / MySQL)"]
        ORM["Eloquent ORM Models<br/>(User, Role, Course, UserCourse, Enrollments)"]
        DB[("Relational Database Engine<br/>database/database.sqlite")]
    end

    ClientTier -->|Async HTTP Requests with credentials=true| ReverseProxyTier
    ReverseProxyTier -->|Internal Loopback on Port 8000| Kernel
    Kernel --> Controllers
    CourseCtrl --> FileStore
    Controllers --> ORM
    ORM --> DB
```

---

## 2. Tier Boundary Invariants & Responsibilities

1. **Client Tier (Port 5173)**:
   - Completely replaces legacy server-side Blade templates with a reactive, decoupled Single Page Application.
   - Embodies the **UNESCO EDUNEXUS GLOBAL** visual identity: UN Blue (`#0072CE`), Cyber Cyan (`#00D2FF`), and pristine white glassmorphism.
   - Provides instant responsive transitions, role-protected routes, interactive learning player, and real-time form validation.

2. **Backend Engine (Port 8000 — 100% Preserved & Unaltered)**:
   - Continues executing standard Laravel 5.6 MVC controller logic on PHP 7.3.
   - Manages user authentication, session security, password hashing, and business validation.
   - Unaltered routing table in [`routes/web.php`](file:///D:/PROJECT_S/sunny0910/Simple-E-learning-platform-in-laravel/routes/web.php).

3. **Database Tier (SQLite 3 — 100% Preserved & Unaltered)**:
   - Maintains exact relational table structures, foreign key constraints (`onDelete('cascade')`), and Eloquent relationships.
   - Zero modifications to existing database migrations or seeders.
