# 🎨 Modernized Frontend Architecture & Decoupled SPA Workflow (v2.0)

**Project Identity**: **UNESCO EDUNEXUS GLOBAL**  
*Next-Generation Open Knowledge & Inclusive Learning Infrastructure (UN SDG-4 Initiative)*  
*Client Tier*: React 19 + Vite 6 Decoupled Single Page Application (`http://localhost:5173`)  
*Target Backend Engine*: Laravel 5.6 MVC Framework (`http://localhost:8000`)  

---

## 1. Executive Modernization Overview

This document specifies the modernized frontend architecture completely replacing the legacy Laravel Blade templates, Bootstrap 4, and jQuery stack. The client is re-architected as **UNESCO EDUNEXUS GLOBAL**, establishing an enterprise-grade Single Page Application (SPA) that operates seamlessly against the existing, unaltered Laravel 5.6 backend.

```mermaid
flowchart TD
    subgraph ClientSPA["Modern Client Tier (React 19 + Vite - Port 5173)"]
        Router["React Router v6 / Navigational Engine"]
        Theme["Aero Glass Theme (UN Blue #0072CE, Crystalline White, Cyan #00D2FF)"]
        AuthCtx["Auth Context (Session & Role Management)"]
        
        subgraph UIModules["UI Modules & Viewports"]
            Hero["UNESCO SDG-4 Hero & Metrics"]
            Catalog["Bento Grid Course Catalog"]
            Player["Interactive Learning Player & Syllabus"]
            AuthorConsole["Instructor Studio & Enrollment Approvals"]
            AdminConsole["Governance Console & User Directory"]
        end
    end

    subgraph ReverseProxy["Vite Development & Production Reverse Proxy"]
        Proxy["Proxy Layer (:5173 -> :8000)<br/>Preserves First-Party Cookies & CSRF State"]
    end

    subgraph BackendAPI["Existing Laravel 5.6 MVC Engine (:8000 - Unchanged)"]
        Controllers["CourseController | EnrollmentController | UserController | Auth"]
        SessionStore["Laravel Session File Storage"]
        DB[("SQLite 3 Database")]
    end

    ClientSPA --> Proxy
    Proxy --> BackendAPI
    BackendAPI --> DB
```

---

## 2. Rebranded Identity: UNESCO EDUNEXUS GLOBAL

### 2.1 Mission & Vision (UN SDG-4 Mandate)
- **Universal Education Equity**: Designed in direct alignment with United Nations Sustainable Development Goal 4 to eliminate socioeconomic barriers to quality education.
- **Global Accreditation & Trust**: Official UN Blue corporate identity (`#0072CE`) paired with arctic cyan data telemetry (`#00D2FF`), signaling institutional legitimacy, safety, and technological leadership.
- **Open-Access Knowledge Commons**: Seamless self-service enrollment workflows for students and frictionless pedagogical creation tools for educators worldwide.

---

## 3. UI/UX Design System: "Aero-Glassmorphism"

### 3.1 Design Tokens & Palette

| Token Name | Hex / Value | Semantic Role & Surface Application |
| :--- | :--- | :--- |
| `--un-blue-primary` | `#0072CE` | Official United Nations Blue; primary buttons, brand logos, active states |
| `--un-blue-dark` | `#005A9E` | Deep naval tone; hover elevations, focused borders, hero overlays |
| `--cyber-cyan` | `#00D2FF` | Interactive cyan; telemetry indicators, progress dials, highlight badges |
| `--crystalline-white` | `#FFFFFF` | Pristine white typography, specular card reflections, pristine modal surfaces |
| `--glass-surface` | `rgba(255, 255, 255, 0.78)` | Frosted glass cards with `backdrop-filter: blur(20px)` |
| `--glass-border` | `rgba(255, 255, 255, 0.45)` | 1px specular highlight edge on all card and modal containers |
| `--cosmic-void` | `#0B132B` | Dark elevation anchor for contrast elements and high-tier governance views |
| `--sdg-emerald` | `#10B981` | Approved status, completed course indicators, success alerts |
| `--amber-warning` | `#F59E0B` | Pending review status, enrollment approval queues |

### 3.2 Typography Hierarchy
- **Primary Display & Titles**: `'Plus Jakarta Sans'`, sans-serif — geometric clarity, modern humanist proportions.
- **Body & Data Tables**: `'Inter'`, sans-serif — exceptional legibility across dense data arrays.
- **Telemetry & Numbers**: `'JetBrains Mono'`, monospace — technical accuracy for timestamps, progress gauges, and identifiers.

---

## 4. Decoupled Communication Pipeline with Laravel 5.6

The decoupled SPA communicates with the existing Laravel backend without modifying backend controllers or routes:

1. **First-Party Cookie Isolation**: The Vite proxy routes requests originating from `localhost:5173` through to `127.0.0.1:8000`. Browsers treat cookies (`laravel_session`, `XSRF-TOKEN`) as first-party, preventing third-party cookie restrictions.
2. **CSRF Token Handshake**: On initialization, the SPA performs a lightweight GET request (`/login` or `/home`) to obtain the `XSRF-TOKEN` cookie, injecting it into all subsequent mutation requests.
3. **Form Payload Compatibility**: Course creation, edits, and user mutations send standard `multipart/form-data` and URL-encoded bodies matching the Laravel controller `$request->all()` expectations.
4. **Optimistic UI Updates**: State changes (such as approving an enrollment or marking a course completed) update the UI immediately with rollback capabilities on network exceptions.

---

## 5. Modern Component & View Matrix

```mermaid
classDiagram
    class UNESCOEduNexusApp {
        +AuthContext authState
        +NotificationCenter toastQueue
        +renderGlobalNav()
        +renderRoute()
        +renderGlobalFooter()
    }

    class CourseCatalogView {
        +Course[] courses
        +string searchFilter
        +string categoryFilter
        +renderBentoGrid()
        +handleEnrollRequest(courseId)
    }

    class InteractivePlayerView {
        +Course activeCourse
        +bool isEnrolled
        +bool isCompleted
        +renderCurriculum()
        +toggleMarkComplete()
        +triggerUnenroll()
    }

    class InstructorStudioView {
        +Enrollment[] pendingRequests
        +Course[] ownedCourses
        +handleApprove(userId, courseId)
        +handleDisapprove(userId, courseId)
        +handleCreateCourse(formData)
    }

    class GovernanceConsoleView {
        +User[] platformUsers
        +handleUpdateRole(userId, newRole)
        +handleDeleteUser(userId)
    }

    UNESCOEduNexusApp --> CourseCatalogView
    UNESCOEduNexusApp --> InteractivePlayerView
    UNESCOEduNexusApp --> InstructorStudioView
    UNESCOEduNexusApp --> GovernanceConsoleView
```
