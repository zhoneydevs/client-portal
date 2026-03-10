# Client Project Portal – How to use

This document is focused on running and using the app, not scaffolding Laravel.

## 1. Backend setup (Docker)

From the repo root:

```bash
cd client-portal

docker compose run --rm backend composer install
docker compose run --rm backend php artisan migrate --force
docker compose run --rm backend php artisan db:seed --force
```

The seeder creates:

- **Manager:** `manager@example.com` / `password`
- **Client:** `client@example.com` / `password`
- **Employees (assignees):** `alice@example.com`, `bob@example.com`, `carol@example.com` (all `password`)

## 2. Start the stack

```bash
cd client-portal
docker compose up -d --build
```

- **API:** http://localhost:8001  
- **Portal:** http://localhost:5174  

## 3. Use the portal

1. Open **http://localhost:5174**. You’ll be redirected to the login page.
2. Sign in as:
   - **Manager** to create/edit projects, milestones, tasks, assign work, and manage status.
   - **Client** to view projects and add comments only.
3. From the project list:
   - Managers can click **“New project”** to create a project.
   - Click a project to see milestones, tasks (including Kanban board), comments, and the activity feed.
4. Under a project:
   - **Milestones:** managers add milestones and then tasks underneath.
   - **Tasks:** managers can create tasks, assign them, change status via dropdowns or drag‑and‑drop on the Kanban.
   - **Comments:** any authenticated user can comment on the project; managers and employees can also comment on individual tasks.
   - **Activity:** see a simple stream of changes (project/milestone/task updates, comments, etc.).
5. Use **“My Tasks”** in the top navigation to see all tasks assigned to the logged‑in user, with filters and quick status updates.

## API overview

All routes are under `/api` and protected by Sanctum (except `POST /login`).

- **Auth & user**
  - `POST /api/login`
  - `GET /api/user`
  - `POST /api/logout`
- **Projects**
  - `GET /api/projects`
  - `POST /api/projects`
  - `GET /api/projects/{project}`
  - `PUT /api/projects/{project}`
  - `DELETE /api/projects/{project}`
- **Milestones**
  - `GET /api/projects/{project}/milestones`
  - `POST /api/projects/{project}/milestones`
  - `GET /api/milestones/{milestone}`
  - `PUT /api/milestones/{milestone}`
  - `DELETE /api/milestones/{milestone}`
- **Tasks**
  - `GET /api/milestones/{milestone}/tasks`
  - `POST /api/milestones/{milestone}/tasks`
  - `GET /api/tasks/{task}`
  - `PUT /api/tasks/{task}`
  - `DELETE /api/tasks/{task}`
  - `GET /api/my/tasks` – all tasks assigned to the authenticated user
- **Comments**
  - `GET /api/projects/{project}/comments`
  - `POST /api/projects/{project}/comments` (body: `body`)
  - `GET /api/tasks/{task}/comments`
  - `POST /api/tasks/{task}/comments` (body: `body`)

Project status: `on_track`, `at_risk`, `blocked`.  
Task status: `todo`, `in_progress`, `done`.
