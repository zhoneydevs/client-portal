<template>
  <section>
    <h1 class="text-[1.75rem] font-bold mb-2 tracking-tight text-text">My Tasks</h1>
    <p class="text-text-muted text-[0.95rem] mb-4">Your assigned work across all projects.</p>
    <p v-if="loading">Loading your tasks…</p>
    <p v-else-if="error" class="text-danger text-sm">{{ error }}</p>
    <template v-else>
      <div v-if="!tasks.length" class="my-4 py-5 px-6 rounded-radius bg-page text-text-muted border border-dashed border-border text-center">
        <p class="m-0">You don't have any tasks assigned yet.</p>
        <p class="m-0 mt-2">Managers assign tasks from project boards.</p>
      </div>
      <div v-else>
        <div class="flex flex-wrap gap-4 items-center my-3 mb-4">
          <label class="text-[0.85rem] text-text-muted font-medium">
            Status
            <select
              v-model="statusFilter"
              class="ml-1.5 px-2 py-1.5 rounded-radius-sm border border-border font-inherit"
            >
              <option value="all">All</option>
              <option value="todo">To Do</option>
              <option value="in_progress">In Progress</option>
              <option value="done">Done</option>
            </select>
          </label>
          <label class="text-[0.85rem] text-text-muted font-medium">
            Search
            <input
              v-model="search"
              type="search"
              placeholder="Search by task or project…"
              class="ml-1.5 px-2 py-1.5 rounded-radius-sm border border-border font-inherit"
            />
          </label>
        </div>
        <p v-if="!filteredTasks.length" class="my-4 py-5 px-6 rounded-radius bg-page text-text-muted border border-dashed border-border text-center">
          No tasks match your current filters.
        </p>
        <ul v-else class="list-none p-0 mt-2">
          <li
            v-for="t in filteredTasks"
            :key="t.id"
            class="flex items-start justify-between gap-4 flex-wrap bg-card border border-border rounded-radius py-4 px-5 mb-3"
          >
            <router-link :to="`/projects/${t.milestone.project.id}`" class="no-underline text-inherit flex-1 min-w-0">
              <div class="flex items-center gap-2 flex-wrap">
                <strong class="text-text">{{ t.title }}</strong>
                <span
                  class="inline-block py-0.5 px-2 rounded-full text-[0.75rem] font-medium"
                  :class="{
                    'bg-slate-100 text-slate-600': t.status === 'todo',
                    'bg-primary-light text-primary': t.status === 'in_progress',
                    'bg-success-bg text-green-800': t.status === 'done',
                  }"
                >
                  {{ statusLabel(t.status) }}
                </span>
              </div>
              <div class="text-[0.85rem] text-text-muted mt-1">
                <span>{{ t.milestone.project.name }}</span>
                <span> · {{ t.milestone.name }}</span>
              </div>
            </router-link>
            <div class="flex-shrink-0">
              <label class="text-sm text-text-muted">
                Status
                <select
                  :value="t.status"
                  class="ml-0 px-2 py-1 border border-border rounded-radius-sm text-sm"
                  @change="updateStatus(t, $event.target.value)"
                >
                  <option value="todo">To Do</option>
                  <option value="in_progress">In Progress</option>
                  <option value="done">Done</option>
                </select>
              </label>
            </div>
          </li>
        </ul>
      </div>
    </template>
  </section>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useAuth } from '../composables/useAuth';
import { useNotifications } from '../composables/useNotifications';

const apiBase = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8001/api';
const { getAuthHeaders } = useAuth();
const { notify } = useNotifications();

const tasks = ref([]);
const loading = ref(true);
const error = ref('');
const statusFilter = ref('all');
const search = ref('');

function statusLabel(s) {
  const map = { todo: 'To Do', in_progress: 'In Progress', done: 'Done' };
  return map[s] || s;
}

const filteredTasks = computed(() => {
  const q = search.value.trim().toLowerCase();
  return tasks.value.filter((t) => {
    const statusOk = statusFilter.value === 'all' || t.status === statusFilter.value;
    const text = `${t.title || ''} ${t.milestone?.project?.name || ''} ${t.milestone?.name || ''}`.toLowerCase();
    const searchOk = !q || text.includes(q);
    return statusOk && searchOk;
  });
});

async function load() {
  loading.value = true;
  error.value = '';
  try {
    const r = await fetch(`${apiBase}/my/tasks`, { headers: getAuthHeaders() });
    if (!r.ok) throw new Error(r.status);
    tasks.value = await r.json();
  } catch (e) {
    error.value = 'Failed to load tasks.';
    notify({ type: 'error', message: error.value });
  } finally {
    loading.value = false;
  }
}

async function updateStatus(task, newStatus) {
  try {
    const r = await fetch(`${apiBase}/tasks/${task.id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({ status: newStatus }),
    });
    if (!r.ok) throw new Error(await r.text());
    notify({ type: 'success', message: 'Task updated.' });
    await load();
  } catch (e) {
    notify({ type: 'error', message: e.message || 'Failed to update task.' });
  }
}

onMounted(load);
</script>
