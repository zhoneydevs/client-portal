<template>
  <section>
    <h1 class="text-[1.75rem] font-bold mb-2 tracking-tight text-text">Projects</h1>
    <p v-if="loading">Loading…</p>
    <p v-else-if="error" class="text-danger text-sm">{{ error }}</p>
    <template v-else>
      <div v-if="isManager" class="mb-4">
        <button
          type="button"
          class="px-4 py-2 rounded-radius-sm border border-primary bg-primary text-white text-sm font-medium cursor-pointer transition-colors hover:bg-primary-hover disabled:opacity-60"
          @click="showForm = !showForm"
        >
          {{ showForm ? 'Cancel' : 'New project' }}
        </button>
      </div>
      <div v-if="!projects.length" class="my-4 py-5 px-6 rounded-radius bg-page text-text-muted text-[0.95rem] border border-dashed border-border text-center">
        <p v-if="isManager">No projects yet. Create your first project to start tracking milestones and tasks.</p>
        <p v-else>There are no projects visible to you yet.</p>
      </div>
      <form
        v-if="showForm && isManager"
        class="my-4 p-5 bg-card border border-border rounded-radius shadow-card"
        @submit.prevent="createProject"
      >
        <h3 class="text-lg font-semibold mb-2 text-text mt-0">New project</h3>
        <label class="block my-2 font-medium text-sm text-text">
          Name
          <input
            v-model="form.name"
            required
            class="ml-2 px-2.5 py-2 border border-border rounded-radius-sm font-inherit text-[0.95rem] focus:outline-none focus:border-primary focus:ring-[3px] focus:ring-primary/15 min-w-[140px]"
          />
        </label>
        <label class="block my-2 font-medium text-sm text-text">
          Description
          <textarea
            v-model="form.description"
            rows="2"
            class="ml-2 px-2.5 py-2 border border-border rounded-radius-sm font-inherit text-[0.95rem] focus:outline-none focus:border-primary focus:ring-[3px] focus:ring-primary/15"
          />
        </label>
        <label class="block my-2 font-medium text-sm text-text">
          Status
          <select
            v-model="form.status"
            class="ml-2 px-2.5 py-2 border border-border rounded-radius-sm font-inherit text-[0.95rem] focus:outline-none focus:border-primary focus:ring-[3px] focus:ring-primary/15 min-w-[140px]"
          >
            <option value="on_track">On Track</option>
            <option value="at_risk">At Risk</option>
            <option value="blocked">Blocked</option>
          </select>
        </label>
        <label class="block my-2 font-medium text-sm text-text">
          Due date
          <input
            v-model="form.due_date"
            type="date"
            class="ml-2 px-2.5 py-2 border border-border rounded-radius-sm font-inherit text-[0.95rem] focus:outline-none focus:border-primary min-w-[140px]"
          />
        </label>
        <button
          type="submit"
          class="mt-2 mr-2 px-4 py-2 rounded-radius-sm border border-primary bg-primary text-white text-sm font-medium cursor-pointer hover:bg-primary-hover disabled:opacity-60"
          :disabled="submitting"
        >
          Create
        </button>
        <p v-if="formError" class="text-danger text-sm">{{ formError }}</p>
      </form>
      <div v-if="projects.length">
        <div class="flex flex-wrap gap-4 items-center my-3 mb-4">
          <label class="text-[0.85rem] text-text-muted font-medium">
            Status
            <select
              v-model="statusFilter"
              class="ml-1.5 px-2 py-1.5 rounded-radius-sm border border-border font-inherit"
            >
              <option value="all">All</option>
              <option value="on_track">On Track</option>
              <option value="at_risk">At Risk</option>
              <option value="blocked">Blocked</option>
            </select>
          </label>
          <label class="text-[0.85rem] text-text-muted font-medium">
            Search
            <input
              v-model="search"
              type="search"
              placeholder="Search by name or description…"
              class="ml-1.5 px-2 py-1.5 rounded-radius-sm border border-border font-inherit"
            />
          </label>
        </div>
        <p v-if="!filteredProjects.length" class="my-4 py-5 px-6 rounded-radius bg-page text-text-muted border border-dashed border-border text-center">
          No projects match your current filters.
        </p>
        <ul v-else class="list-none p-0 m-0">
          <li
            v-for="p in filteredProjects"
            :key="p.id"
            class="bg-card border border-border rounded-radius py-4 px-5 mb-3 shadow-card transition-shadow hover:shadow-card-md hover:border-slate-300 flex items-start justify-between gap-3"
          >
            <router-link :to="`/projects/${p.id}`" class="no-underline text-inherit block flex-1 min-w-0">
              <div class="flex items-center justify-between gap-3 flex-wrap">
                <strong class="text-[1.05rem] text-text">{{ p.name }}</strong>
                <span
                  class="inline-block py-1 px-2 rounded-full text-xs font-medium"
                  :class="{
                    'bg-success-bg text-green-800': p.status === 'on_track',
                    'bg-warning-bg text-amber-800': p.status === 'at_risk',
                    'bg-red-100 text-red-800': p.status === 'blocked',
                  }"
                >
                  {{ statusLabel(p.status) }}
                </span>
              </div>
              <p v-if="p.description" class="text-text-muted mt-1.5 text-sm">{{ p.description }}</p>
              <p class="text-[0.85rem] text-text-muted mt-1">
                {{ (p.milestones && p.milestones.length) || 0 }} milestones
                <template v-if="projectTaskCount(p) > 0"> · {{ projectTaskCount(p) }} tasks</template>
              </p>
            </router-link>
            <div v-if="isManager" class="project-row-menu relative shrink-0">
              <button
                type="button"
                class="p-2 rounded-lg text-text-muted hover:bg-page hover:text-text transition-colors"
                aria-label="Project actions"
                @click.stop="openMenuId = openMenuId === p.id ? null : p.id"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" /></svg>
              </button>
              <div
                v-if="openMenuId === p.id"
                class="absolute right-0 top-full mt-1 w-48 rounded-radius shadow-card-md bg-card border border-border py-1 z-50"
              >
                <button type="button" class="w-full text-left px-3 py-2 text-sm text-text hover:bg-page transition-colors" @click.stop="openEditModal(p)">Edit</button>
                <button type="button" class="w-full text-left px-3 py-2 text-sm text-danger hover:bg-page transition-colors" @click.stop="confirmDelete(p)">Delete</button>
              </div>
            </div>
          </li>
        </ul>
        <!-- Edit project modal -->
        <div v-if="editProject" class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-black/40" @click.self="editProject = null">
          <div class="bg-card border border-border rounded-radius shadow-card-md w-full max-w-md p-5" @click.stop>
            <h3 class="text-lg font-semibold text-text mt-0 mb-4">Edit project</h3>
            <form @submit.prevent="saveEdit">
              <label class="block mb-2 font-medium text-sm text-text">Name</label>
              <input v-model="editForm.name" required class="w-full px-2.5 py-2 border border-border rounded-radius-sm text-[0.95rem] focus:outline-none focus:border-primary mb-3" />
              <label class="block mb-2 font-medium text-sm text-text">Description</label>
              <textarea v-model="editForm.description" rows="2" class="w-full px-2.5 py-2 border border-border rounded-radius-sm text-[0.95rem] focus:outline-none focus:border-primary mb-3" />
              <label class="block mb-2 font-medium text-sm text-text">Status</label>
              <select v-model="editForm.status" class="w-full px-2.5 py-2 border border-border rounded-radius-sm text-[0.95rem] focus:outline-none focus:border-primary mb-3">
                <option value="on_track">On Track</option>
                <option value="at_risk">At Risk</option>
                <option value="blocked">Blocked</option>
              </select>
              <label class="block mb-2 font-medium text-sm text-text">Due date</label>
              <input v-model="editForm.due_date" type="date" class="w-full px-2.5 py-2 border border-border rounded-radius-sm text-[0.95rem] focus:outline-none focus:border-primary mb-4" />
              <p v-if="editFormError" class="text-danger text-sm mb-2">{{ editFormError }}</p>
              <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 rounded-radius-sm border border-primary bg-primary text-white text-sm font-medium hover:bg-primary-hover disabled:opacity-60" :disabled="editSubmitting">Save</button>
                <button type="button" class="px-4 py-2 rounded-radius-sm border border-border bg-card text-text text-sm font-medium hover:bg-page" @click="editProject = null">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </template>
  </section>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { useAuth } from '../composables/useAuth';
import { useNotifications } from '../composables/useNotifications';

const apiBase = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8001/api';
const { getAuthHeaders, user } = useAuth();
const { notify } = useNotifications();
const isManager = computed(() => user.value?.role === 'manager');
const projects = ref([]);
const loading = ref(true);
const error = ref('');
const showForm = ref(false);
const submitting = ref(false);
const formError = ref('');
const form = ref({ name: '', description: '', status: 'on_track', due_date: '' });
const statusFilter = ref('all');
const search = ref('');
const openMenuId = ref(null);
const editProject = ref(null);
const editForm = ref({ name: '', description: '', status: 'on_track', due_date: '' });
const editFormError = ref('');
const editSubmitting = ref(false);

function onDocumentClick(e) {
  if (!e.target.closest('.project-row-menu')) openMenuId.value = null;
}

function openEditModal(p) {
  openMenuId.value = null;
  editProject.value = p;
  editForm.value = {
    name: p.name,
    description: p.description || '',
    status: p.status || 'on_track',
    due_date: p.due_date ? (typeof p.due_date === 'string' ? p.due_date.slice(0, 10) : '') : '',
  };
  editFormError.value = '';
}

async function saveEdit() {
  if (!editProject.value) return;
  editFormError.value = '';
  editSubmitting.value = true;
  try {
    const r = await fetch(`${apiBase}/projects/${editProject.value.id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({
        name: editForm.value.name,
        description: editForm.value.description || null,
        status: editForm.value.status,
        due_date: editForm.value.due_date || null,
      }),
    });
    if (!r.ok) throw new Error(await r.text());
    const updated = await r.json();
    const idx = projects.value.findIndex((x) => x.id === editProject.value.id);
    if (idx !== -1) projects.value[idx] = { ...projects.value[idx], ...updated };
    editProject.value = null;
    notify({ type: 'success', message: 'Project updated.' });
  } catch (e) {
    editFormError.value = e.message || 'Failed to update project.';
    notify({ type: 'error', message: editFormError.value });
  } finally {
    editSubmitting.value = false;
  }
}

async function confirmDelete(p) {
  openMenuId.value = null;
  if (!confirm('Delete this project and all its milestones and tasks?')) return;
  try {
    const r = await fetch(`${apiBase}/projects/${p.id}`, { method: 'DELETE', headers: getAuthHeaders() });
    if (!r.ok) throw new Error(await r.text());
    projects.value = projects.value.filter((x) => x.id !== p.id);
    notify({ type: 'success', message: 'Project deleted.' });
  } catch (e) {
    notify({ type: 'error', message: e.message || 'Failed to delete project.' });
  }
}

function statusLabel(s) {
  const map = { on_track: 'On Track', at_risk: 'At Risk', blocked: 'Blocked' };
  return map[s] || s;
}

function projectTaskCount(p) {
  if (!p.milestones || !p.milestones.length) return 0;
  return p.milestones.reduce((sum, m) => sum + (m.tasks ? m.tasks.length : 0), 0);
}

const filteredProjects = computed(() => {
  const q = search.value.trim().toLowerCase();
  return projects.value.filter((p) => {
    const statusOk = statusFilter.value === 'all' || p.status === statusFilter.value;
    const text = `${p.name || ''} ${(p.description || '')}`.toLowerCase();
    const searchOk = !q || text.includes(q);
    return statusOk && searchOk;
  });
});

async function load() {
  try {
    const r = await fetch(`${apiBase}/projects`, { headers: getAuthHeaders() });
    if (!r.ok) throw new Error(r.status);
    projects.value = await r.json();
  } catch (e) {
    error.value = 'Failed to load projects.';
    notify({ type: 'error', message: error.value });
  } finally {
    loading.value = false;
  }
}
async function createProject() {
  formError.value = '';
  submitting.value = true;
  try {
    const r = await fetch(`${apiBase}/projects`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({
        name: form.value.name,
        description: form.value.description || null,
        status: form.value.status,
        due_date: form.value.due_date || null,
      }),
    });
    if (!r.ok) throw new Error(await r.text());
    form.value = { name: '', description: '', status: 'on_track', due_date: '' };
    showForm.value = false;
    await load();
  } catch (e) {
    formError.value = e.message || 'Failed to create project.';
    notify({ type: 'error', message: formError.value });
  } finally {
    submitting.value = false;
  }
}
onMounted(() => {
  load();
  document.addEventListener('click', onDocumentClick);
});
onUnmounted(() => {
  document.removeEventListener('click', onDocumentClick);
});
</script>
