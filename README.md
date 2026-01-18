# UNIPeer

**UNIPeer** is a web-based **Peer Tutoring Management System** built as a **Final Year Project (FYP)** by students from **UniKL MIIT**.  
It connects students who need academic help (**learners**) with students who can teach (**tutors**), and provides a structured way to manage tutoring sessions, feedback, and administration.

Demo: https://unipeer.my

---

## Features

### Shared (All Users)
- Authentication (login/register)
- Notifications (view, mark as read, mark all as read)
- Account settings (update profile details)
- Password settings (change password)
- Role switching (for users with multiple roles)
- Account status enforcement (active/deactivated/suspended via middleware)

### Learner
- Learner dashboard
- Learning goals (create/update/delete)
- Tutor application (apply to become a tutor)
- Tutoring requests (create/view/cancel)
- Tutor matching (select/accept a matched tutor)
- Find tutors (browse/filter, view tutor details)
- My sessions (view list & details)
- Feedback & rating (submit after session)
- My subjects (view enrolled subjects + sessions per subject)

### Tutor
- Tutor dashboard (stats + upcoming sessions)
- Availability management (add/update/delete/toggle)
- Session requests (view matched requests, confirm slot to create session)
- My sessions (view, cancel, mark completed with attendance status)
- Feedback & rating
- My subjects (view subjects + sessions per subject)

### Admin
- Admin dashboard (reporting & overview)
- Subject management (CRUD)
- Tutor application management (review/approve/reject with remarks)
- User management (list/search/filter users, view user details, manage roles, deactivate accounts)
- Tutoring Session Management (Manual Match, etc)
  
---

## Tech Stack

- **Backend:** PHP (Laravel 12)
- **Frontend:** Blade templates
- **Styling:** Bootstrap 5
- **Build tools:** Vite (Laravel Vite plugin)
- **Database:** Tested with MySQL

---

## Project Structure

- `app/` — application logic (Models, Controllers, Middleware, etc.)
- `routes/web.php` — web routes (role-based route groups: learner/tutor/admin)
- `resources/views/` — Blade templates (UI)
- `public/` — public assets (compiled CSS/JS, images, etc.)
- `database/` — migrations/seeders
- `config/` — Laravel configuration

---

## Roles & Access

UNIPeer is organized around roles:
- **Learner**
- **Tutor**
- **Admin** | *Super Admin is only planned for the future implementation at the moment.*

After login, users are redirected to the appropriate dashboard based on their active role.

---

## Team

Developed by a group of Diploma in IT students from **UniKL MIIT** as a Final Year Project.

> Team Members:
- Ahmad Haziq bin Nor Hassan
- Ahmad Nusral Danial bin Amran
- Ahmad Amirul Aqmal bin Mohd Zaini
- Aariz Ryan bin Akhtar Razul

---

## Acknowledgements

- UniKL MIIT (supervisors/lecturers)
- Laravel community & open-source packages used in this project

---

*We acknowledge that further improvements are still required before the system can be deployed for real-world use. Ultimately, this project reflects our effort to bring the ideas formed during our academic journey into practice as part of our Final Year Project. Moving forward, we remain committed to learning, improving our skills, and continuing to refine the system as we gain more experience in the future.*
