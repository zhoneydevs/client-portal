# Client Project Portal (Project 2)

A web portal where project managers and clients see projects, milestones, tasks, and comments. Focus: PM workflow, status (On Track / At Risk / Blocked), roles (Manager vs Client), Kanban tasks, assignees, and a small activity log.

**Spec:** [docs/02-client-project-portal.md](../docs/02-client-project-portal.md)  
**Usage:** [docs/USAGE.md](docs/USAGE.md)

## Problem

Teams need a single place to track project progress and communicate with clients. Otherwise, updates live in email or ad‑hoc tools and clients have no clear view of milestones or tasks. This portal gives project managers a structured way to create and update work, and gives clients visibility plus a place to comment.

## Key features

- **Authentication & roles**
  - Email/password login via Laravel Sanctum.
  - **Manager** role: full CRUD on projects, milestones, and tasks.
  - **Client** role: read‑only plus comments.

- **Projects, milestones, tasks**
  - Projects with description, status (On Track / At Risk / Blocked), optional due date.
  - Milestones under each project with their own status and due date.
  - Tasks under milestones with status (To Do / In Progress / Done) and assignee.

- **Kanban board with drag & drop**
  - Project detail page shows all tasks in a 3‑column Kanban (To Do / In Progress / Done).
  - Managers can drag tasks between columns to change status, or use dropdowns.

- **Assignees & “My Tasks”**
  - Mock employees seeded as users to serve as assignees.
  - **My Tasks** view listing everything assigned to the logged‑in user, with filters and quick status updates.

- **Comments & activity**
  - Project‑level and task‑level comments, always attributed to the authenticated user.
  - Lightweight activity feed per project (project/milestone/task changes, comments, status/assignee changes).

- **UX polish**
  - Global toast notifications for errors/success.
  - Empty states, loading messages, and basic filtering/search on the project list.

## User stories

1. **As a** PM, **I want** to create projects with milestones and tasks **so that** work is trackable.
2. **As a** client, **I want** to see my projects and milestones **so that** I know progress.
3. **As a** PM, **I want** to set status (On Track / At Risk / Blocked) **so that** clients see transparency.
4. **As a** client, **I want** to add comments on a project or task **so that** I can give feedback.
5. **As a** team member, **I want** a “My Tasks” view **so that** I can focus on what’s assigned to me.

## Sample workflow (project lifecycle)

1. **PM creates a project** – Name, description, status (On Track / At Risk / Blocked), optional due date.
2. **PM adds milestones** – Each project has milestones (e.g. “Design”, “Build”, “Launch”) with optional due dates and status.
3. **PM adds tasks** – Under each milestone, tasks with title, status (To Do / In Progress / Done), and optional assignee.
4. **PM updates status** – As work progresses, the PM sets project/milestone/task status, or drags tasks on the Kanban board.
5. **Client views the project** – Opens the project to see milestones, tasks, and current status.
6. **Client adds comments** – Posts comments on the project or on specific tasks.
7. **Everyone reviews activity** – The activity section shows a simple audit trail of recent changes.

## Demo accounts

Seeded by `DatabaseSeeder`:

- **Manager:** `manager@example.com` / `password`
- **Client:** `client@example.com` / `password`
- **Mock employees (assignees):**
  - `alice@example.com` / `password`
  - `bob@example.com` / `password`
  - `carol@example.com` / `password`

## Screenshots

_Add screenshots here (e.g. project list, project detail with milestones/tasks/comments/Kanban/My Tasks) or place them in `docs/screenshots/` and link to them._

## Structure

| Folder      | Purpose                              |
|------------|--------------------------------------|
| `backend/` | Laravel REST API (Sanctum auth)      |
| `frontend/`| Vue 3 SPA (routing, Kanban, My Tasks)|

## Quick start (with Docker)

From the repo root:

```bash
cd client-portal

# First time: ensure dependencies and database are ready
docker compose run --rm backend composer install
docker compose run --rm backend php artisan migrate --force
docker compose run --rm backend php artisan db:seed --force

# Start the stack
docker compose up -d --build
```

- **API:** http://localhost:8001  
- **Portal:** http://localhost:5174  

Then open `http://localhost:5174`, log in as `manager@example.com` / `password`, and start creating projects.

## Without Docker

### Backend

```bash
cd client-portal/backend
composer install
php artisan migrate --force
php artisan db:seed --force
php artisan serve --host=0.0.0.0 --port=8001
```

### Frontend

```bash
cd client-portal/frontend
npm install
npm run dev -- --host --port 5174
```

Open `http://localhost:5174` and log in with the demo credentials above.
