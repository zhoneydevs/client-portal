# Client Portal – Vue 3 SPA

Vue 3 + Vue Router frontend for the Client Project Portal. Lists projects and project detail (milestones, tasks, comments).

## Run with Docker

From `client-portal`: `docker compose up --build`. Portal: http://localhost:5174.

## Local

```bash
npm install
npm run dev
```

Set `VITE_API_BASE_URL=http://localhost:8001/api` if the API is elsewhere.
