<template>
  <section>
    <p v-if="loading">Loading project…</p>
    <p v-else-if="error" class="text-danger text-sm">{{ error }}</p>
    <template v-else-if="project">
      <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
        <h2 class="text-xl font-semibold mt-0 mb-0 text-text">Tasks (Kanban)</h2>
        <label class="flex items-center gap-2 text-sm text-text-muted">
          <span>Milestone</span>
          <select v-model="kanbanMilestoneFilter" class="px-2.5 py-1.5 rounded-radius-sm border border-border bg-card text-text focus:outline-none focus:border-primary min-w-[160px]">
            <option :value="null">All milestones</option>
            <option v-for="m in project.milestones" :key="m.id" :value="m.id">{{ m.name }}</option>
          </select>
        </label>
      </div>
      <p v-if="!kanbanColumns.length" class="my-4 py-5 px-6 rounded-radius bg-slate-100/60 text-text-muted text-sm border border-dashed border-border text-center">
        No tasks yet.
        <span v-if="isManager">Add a milestone and tasks below to see them appear here.</span>
      </p>
      <div v-else class="kanban flex gap-4 my-4 overflow-x-auto pb-2 min-w-0">
        <div
          v-for="col in kanbanColumns"
          :key="col.status"
          class="kanban-column flex-1 min-w-[360px] shrink-0 bg-slate-100/40 rounded-radius border border-border transition-all"
          :class="[{ 'ring-2 ring-primary': isManager && dragOverStatus === col.status }]"
          @dragover.prevent="isManager && (dragOverStatus = col.status)"
          @dragleave="isManager && (dragOverStatus === col.status ? (dragOverStatus = null) : null)"
          @drop.prevent="isManager && onDropColumn(col.status)"
        >
          <div class="kanban-column-header flex items-center justify-between gap-2 py-3 px-4 border-b border-border rounded-t-radius">
            <h4
              class="m-0 text-[0.95rem] font-semibold text-text pb-1 border-b-[3px]"
              :class="columnAccent[col.status]?.header"
            >
              {{ col.label }}
            </h4>
            <span
              class="kanban-column-count text-xs font-semibold py-1 px-2 rounded-full"
              :class="columnAccent[col.status]?.count"
            >
              {{ col.tasks.length }}
            </span>
          </div>
          <div class="kanban-cards flex flex-col gap-3 p-3 min-h-[100px]">
            <div
              v-for="t in col.tasks"
              :key="t.id"
              class="kanban-card bg-white/70 backdrop-blur-lg border border-gray-200 rounded-xl p-4 overflow-hidden transition-all duration-200 ease-out hover:shadow-md min-h-[100px]"
              :class="[{ 'cursor-grab active:cursor-grabbing shadow-card-md': isManager }]"
              v-bind="isManager ? { draggable: true } : {}"
              @dragstart="isManager && onDragStart(t)"
              @dragend="isManager && onDragEnd()"
            >
              <div
                class="kanban-card-accent h-[3px] shrink-0"
                :class="columnAccent[col.status]?.accent"
              />
              <div class="kanban-card-body py-4 px-5">
                <div class="kanban-card-title-row flex items-start gap-2 mb-2">
                  <span
                    class="kanban-card-icon w-7 h-7 rounded-full inline-flex items-center justify-center text-sm font-bold shrink-0 text-white"
                    :class="columnAccent[col.status]?.icon"
                    :title="milestoneName(t.milestone_id)"
                  >
                    {{ col.status === 'done' ? '✓' : taskIconLabel(t) }}
                  </span>
                  <span class="kanban-card-title flex-1 font-semibold text-base text-text leading-tight m-0 min-w-0">{{ t.title }}</span>
                  <span v-if="t.priority === 'high'" class="shrink-0 text-danger text-sm" title="High priority">⚠</span>
                </div>
                <p v-if="taskSubtitle(t)" class="kanban-card-desc text-sm text-text-muted mb-2 leading-snug truncate">{{ taskSubtitle(t) }}</p>
                <div class="kanban-card-footer flex items-center justify-between gap-2 flex-wrap mt-2 pt-2 border-t border-border">
                  <span v-if="t.assignee" class="kanban-card-assignee flex items-center gap-1.5 text-sm text-text-muted min-w-0">
                    <span class="avatar-chip inline-flex items-center justify-center w-7 h-7 rounded-full bg-primary text-white text-[0.7rem] font-semibold uppercase shrink-0" :title="t.assignee.name">{{ initials(t.assignee.name) }}</span>
                    <span class="truncate">{{ t.assignee.name }}</span>
                  </span>
                  <span v-else class="kanban-card-assignee" />
                  <div class="flex items-center gap-1.5 shrink-0">
                    <span v-if="taskTimeLabel(t)" class="inline-flex items-center py-1 px-2 rounded-full bg-slate-100/80 text-text-muted text-xs">{{ taskTimeLabel(t) }}</span>
                    <button
                      type="button"
                      class="kanban-card-comments-chip inline-flex items-center gap-1 py-1 px-2 rounded-full bg-slate-100/80 text-text-muted text-sm border-none cursor-pointer text-primary hover:underline"
                      @click="openTaskCommentsModal(t)"
                    >
                      {{ taskCommentCountLabel(t) }}
                    </button>
                  </div>
                </div>
                <template v-if="isManager">
                  <select :value="t.status" class="mt-2 block w-full max-w-[140px] text-xs py-1 px-2 border border-border rounded-radius-sm" @change="updateTaskStatus(t, $event.target.value)">
                    <option value="todo">Backlog</option>
                    <option value="in_progress">In Progress</option>
                    <option value="review">Review</option>
                    <option value="done">Done</option>
                  </select>
                  <select :value="t.assignee_id ?? ''" class="mt-2 block w-full max-w-[140px] text-xs py-1 px-2 border border-border rounded-radius-sm" @change="updateTaskAssignee(t, $event.target.value)">
                    <option value="">No assignee</option>
                    <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
                  </select>
                </template>
              </div>
            </div>
          </div>
        </div>
      </div>

      <h2 class="text-xl font-semibold mt-6 mb-4 text-text">Milestones</h2>
      <button v-if="isManager" type="button" class="px-4 py-2 rounded-radius-sm border border-primary bg-primary text-white font-medium cursor-pointer hover:bg-primary-hover" @click="openMilestoneModal('create')">+ Add milestone</button>

      <p v-if="!project.milestones?.length" class="my-4 py-5 px-6 rounded-radius bg-slate-100/60 text-text-muted border border-dashed border-border text-center">
        No milestones yet.
        <span v-if="isManager">Use “+ Add milestone” to create your first one, then add tasks under it.</span>
      </p>
      <div v-for="m in project.milestones" :key="m.id" class="my-5 py-5 px-5 bg-slate-100/70 backdrop-blur-md rounded-radius border border-border transition-shadow hover:shadow-card">
        <div class="flex justify-between items-center mb-2">
          <h3 class="m-0 text-lg font-semibold text-text">{{ m.name }}</h3>
          <span v-if="isManager" class="flex items-center gap-2">
            <button type="button" class="px-2 py-1.5 text-sm rounded-radius-sm border border-border bg-card text-text font-medium cursor-pointer hover:bg-page" @click="openMilestoneModal('edit', m)">Edit</button>
            <button type="button" class="px-2 py-1.5 text-sm rounded-radius-sm border border-danger bg-danger text-white font-medium cursor-pointer hover:bg-danger-hover" @click="deleteMilestone(m.id)">Delete</button>
          </span>
        </div>
        <button v-if="isManager" type="button" class="px-2 py-1.5 text-sm rounded-radius-sm border border-border bg-card text-text font-medium cursor-pointer hover:bg-page mb-2" @click="openTaskModal('create', m.id)">+ Add task</button>
        <ul class="list-none p-0 mt-2">
          <li v-for="t in m.tasks" :key="t.id" class="py-2 border-b border-border last:border-b-0 flex items-center gap-2 flex-wrap">
            <span class="text-text">{{ t.title }}</span>
            <span class="inline-block py-0.5 px-2 rounded-full text-[0.75rem] font-medium" :class="{ 'bg-slate-100 text-slate-600': t.status === 'todo', 'bg-primary-light text-primary': t.status === 'in_progress', 'bg-success-bg text-green-800': t.status === 'done', 'bg-purple-100 text-purple-800': t.status === 'review' }">{{ taskStatusLabel(t.status) }}</span>
            <span v-if="t.assignee" class="text-[0.85rem] text-text-muted">→ {{ t.assignee.name }}</span>
            <button v-if="isManager" type="button" class="px-2 py-1.5 text-sm rounded-radius-sm border border-border bg-card text-text cursor-pointer hover:bg-page" @click="openTaskModal('edit', null, t)">Edit</button>
            <button v-if="isManager" type="button" class="px-2 py-1.5 text-sm rounded-radius-sm border border-danger bg-danger text-white cursor-pointer hover:bg-danger-hover" @click="deleteTask(t.id)">Delete</button>
            <button type="button" class="text-sm text-primary border-none bg-transparent cursor-pointer p-0 hover:underline" @click="openTaskCommentsModal(t)">{{ (t.comments && t.comments.length) || 0 }} comment(s)</button>
          </li>
        </ul>
      </div>

      <!-- Milestone modal -->
      <div v-if="milestoneModalMode" class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-black/40" @click.self="milestoneModalMode = null">
        <div class="bg-card border border-border rounded-radius shadow-card-md w-full max-w-md p-5" @click.stop>
          <h3 class="text-lg font-semibold text-text mt-0 mb-4">{{ milestoneModalMode === 'create' ? 'Add milestone' : 'Edit milestone' }}</h3>
          <form @submit.prevent="milestoneModalMode === 'create' ? createMilestone() : saveMilestoneEdit()">
            <label class="block mb-2 font-medium text-sm text-text">Name</label>
            <input v-model="milestoneForm.name" required class="w-full px-2.5 py-2 border border-border rounded-radius-sm mb-3 focus:outline-none focus:border-primary" />
            <label class="block mb-2 font-medium text-sm text-text">Due date</label>
            <input v-model="milestoneForm.due_date" type="date" class="w-full px-2.5 py-2 border border-border rounded-radius-sm mb-3 focus:outline-none focus:border-primary" />
            <label class="block mb-2 font-medium text-sm text-text">Status</label>
            <select v-model="milestoneForm.status" class="w-full px-2.5 py-2 border border-border rounded-radius-sm mb-4 focus:outline-none focus:border-primary">
              <option value="on_track">On Track</option>
              <option value="at_risk">At Risk</option>
              <option value="blocked">Blocked</option>
            </select>
            <p v-if="formError" class="text-danger text-sm mb-2">{{ formError }}</p>
            <div class="flex gap-2">
              <button type="submit" class="px-4 py-2 rounded-radius-sm border border-primary bg-primary text-white font-medium cursor-pointer hover:bg-primary-hover disabled:opacity-60" :disabled="submitting">{{ milestoneModalMode === 'create' ? 'Add' : 'Save' }}</button>
              <button type="button" class="px-4 py-2 rounded-radius-sm border border-border bg-card text-text font-medium cursor-pointer hover:bg-page" @click="milestoneModalMode = null">Cancel</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Task modal (create/edit) -->
      <div v-if="taskModalMode" class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-black/40 overflow-auto" @click.self="taskModalMode = null">
        <div class="bg-card border border-border rounded-radius shadow-card-md w-full max-w-lg p-5 my-8" @click.stop>
          <h3 class="text-lg font-semibold text-text mt-0 mb-4">{{ taskModalMode === 'create' ? 'Add task' : 'Edit task' }}</h3>
          <form @submit.prevent="taskModalMode === 'create' ? submitCreateTask() : saveTaskEdit()">
            <template v-if="taskModalMode === 'create'">
              <label class="block mb-2 font-medium text-sm text-text">Milestone</label>
              <select v-model="taskForm.milestone_id" required class="w-full px-2.5 py-2 border border-border rounded-radius-sm mb-3 focus:outline-none focus:border-primary">
                <option v-for="m in project.milestones" :key="m.id" :value="m.id">{{ m.name }}</option>
              </select>
            </template>
            <label class="block mb-2 font-medium text-sm text-text">Title</label>
            <input v-model="taskForm.title" required class="w-full px-2.5 py-2 border border-border rounded-radius-sm mb-3 focus:outline-none focus:border-primary" />
            <label class="block mb-2 font-medium text-sm text-text">Description</label>
            <textarea v-model="taskForm.description" rows="2" class="w-full px-2.5 py-2 border border-border rounded-radius-sm mb-3 focus:outline-none focus:border-primary"></textarea>
            <label class="block mb-2 font-medium text-sm text-text">Status</label>
            <select v-model="taskForm.status" class="w-full px-2.5 py-2 border border-border rounded-radius-sm mb-3 focus:outline-none focus:border-primary">
              <option value="todo">Backlog</option>
              <option value="in_progress">In Progress</option>
              <option value="review">Review</option>
              <option value="done">Done</option>
            </select>
            <label class="block mb-2 font-medium text-sm text-text">Due date</label>
            <input v-model="taskForm.due_date" type="date" class="w-full px-2.5 py-2 border border-border rounded-radius-sm mb-3 focus:outline-none focus:border-primary" />
            <label class="block mb-2 font-medium text-sm text-text">Est. hours</label>
            <input v-model.number="taskForm.estimate_hours" type="number" min="0" class="w-full px-2.5 py-2 border border-border rounded-radius-sm mb-3 focus:outline-none focus:border-primary" />
            <label class="block mb-2 font-medium text-sm text-text">Priority</label>
            <select v-model="taskForm.priority" class="w-full px-2.5 py-2 border border-border rounded-radius-sm mb-3 focus:outline-none focus:border-primary">
              <option value="normal">Normal</option>
              <option value="high">High</option>
            </select>
            <label class="block mb-2 font-medium text-sm text-text">Assignee</label>
            <select v-model="taskForm.assignee_id" class="w-full px-2.5 py-2 border border-border rounded-radius-sm mb-4 focus:outline-none focus:border-primary">
              <option value="">No assignee</option>
              <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
            </select>
            <p v-if="formError" class="text-danger text-sm mb-2">{{ formError }}</p>
            <div class="flex gap-2">
              <button type="submit" class="px-4 py-2 rounded-radius-sm border border-primary bg-primary text-white font-medium cursor-pointer hover:bg-primary-hover disabled:opacity-60" :disabled="submitting">{{ taskModalMode === 'create' ? 'Add' : 'Save' }}</button>
              <button type="button" class="px-4 py-2 rounded-radius-sm border border-border bg-card text-text font-medium cursor-pointer hover:bg-page" @click="taskModalMode = null">Cancel</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Task comments modal -->
      <div v-if="taskCommentsModalTask" class="fixed inset-0 z-[1001] flex items-center justify-center p-4 bg-black/40 overflow-auto" @click.self="closeTaskCommentsModal">
        <div class="bg-card border border-border rounded-radius shadow-card-md w-full max-w-lg p-5 my-8 max-h-[90vh] overflow-auto" @click.stop>
          <h3 class="text-lg font-semibold text-text mt-0 mb-1">{{ taskCommentsModalTask.title }}</h3>
          <p class="text-text-muted text-sm mb-4">{{ milestoneName(taskCommentsModalTask.milestone_id) }}</p>
          <h4 class="text-sm font-semibold text-text mb-2">Comments</h4>
          <ul class="list-none p-0 mb-4 max-h-60 overflow-auto">
            <li v-for="c in (taskCommentsModalTask.comments || [])" :key="c.id" class="py-3 border-b border-border last:border-b-0">
              <template v-if="editingTaskCommentId === c.id">
                <textarea v-model="editingTaskCommentBody" rows="2" class="block w-full px-2.5 py-2 border border-border rounded-radius-sm text-sm focus:outline-none focus:border-primary mb-2"></textarea>
                <button type="button" class="px-2 py-1.5 text-sm rounded-radius-sm border border-primary bg-primary text-white cursor-pointer hover:bg-primary-hover mr-2" @click="saveTaskCommentEdit(c.id)">Save</button>
                <button type="button" class="px-2 py-1.5 text-sm rounded-radius-sm border border-border bg-card text-text cursor-pointer hover:bg-page" @click="editingTaskCommentId = null">Cancel</button>
              </template>
              <template v-else>
                <div class="comment-body text-text break-words text-sm" v-html="commentBodyHtml(c.body)"></div>
                <div class="flex items-center justify-between gap-2 flex-wrap mt-1">
                  <span class="text-text-muted text-xs">— {{ c.user?.name || c.user?.email }} · {{ c.created_at ? new Date(c.created_at).toLocaleString() : '' }}</span>
                  <span v-if="canEditComment(c)" class="flex items-center gap-1">
                    <button type="button" class="text-primary text-xs border-none bg-transparent cursor-pointer hover:underline p-0" @click="startEditTaskComment(c)">Edit</button>
                    <button type="button" class="text-danger text-xs border-none bg-transparent cursor-pointer hover:underline p-0" @click="deleteTaskComment(c.id)">Delete</button>
                  </span>
                </div>
              </template>
            </li>
          </ul>
          <form class="flex gap-2" @submit.prevent="submitTaskCommentInModal">
            <textarea v-model="taskCommentForm" placeholder="Add a comment…" rows="2" required class="flex-1 min-w-0 px-2.5 py-2 border border-border rounded-radius-sm text-sm focus:outline-none focus:border-primary"></textarea>
            <button type="submit" class="px-3 py-2 rounded-radius-sm border border-primary bg-primary text-white font-medium cursor-pointer hover:bg-primary-hover shrink-0">Post</button>
          </form>
          <button type="button" class="mt-4 px-4 py-2 rounded-radius-sm border border-border bg-card text-text font-medium cursor-pointer hover:bg-page" @click="closeTaskCommentsModal">Close</button>
        </div>
      </div>

      <div class="mt-6 bg-white/32 backdrop-blur-md rounded-radius p-5 md:p-6 border border-white/40 shadow-card">
        <h2 class="text-xl font-semibold mb-4 text-text">Comments</h2>
        <form class="my-4" @submit.prevent="createComment">
          <textarea v-model="commentForm.body" placeholder="Add a comment… (emoji and image URLs supported)" rows="3" required class="block w-full max-w-[720px] my-2 min-h-[80px] px-2.5 py-2 border border-border rounded-radius-sm font-inherit focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></textarea>
          <button type="submit" class="px-4 py-2 rounded-radius-sm border border-primary bg-primary text-white font-medium cursor-pointer hover:bg-primary-hover disabled:opacity-60" :disabled="submitting">Post comment</button>
          <span v-if="formError" class="text-danger text-sm ml-2">{{ formError }}</span>
        </form>
        <ul class="list-none p-0 mt-2 text-sm max-w-[720px]">
          <li v-for="c in project.comments" :key="c.id" class="py-3 border-b border-border last:border-b-0 hover:bg-page/50 transition-colors rounded-radius px-2 -mx-2">
            <template v-if="editingCommentId === c.id">
              <textarea v-model="editingCommentBody" rows="2" class="block w-full px-2.5 py-2 border border-border rounded-radius-sm text-sm focus:outline-none focus:border-primary mb-2"></textarea>
              <button type="button" class="px-2 py-1.5 text-sm rounded-radius-sm border border-primary bg-primary text-white cursor-pointer hover:bg-primary-hover mr-2" @click="saveCommentEdit(c.id)">Save</button>
              <button type="button" class="px-2 py-1.5 text-sm rounded-radius-sm border border-border bg-card text-text cursor-pointer hover:bg-page" @click="editingCommentId = null">Cancel</button>
            </template>
            <template v-else>
              <div class="comment-body text-text break-words" v-html="commentBodyHtml(c.body)"></div>
              <div class="flex items-center justify-between gap-2 flex-wrap mt-1">
                <span class="text-text-muted text-[0.85rem]">— {{ c.user?.name || c.user?.email || 'user ' + c.user_id }}</span>
                <span v-if="canEditComment(c)" class="flex items-center gap-1">
                  <button type="button" class="text-primary text-sm border-none bg-transparent cursor-pointer hover:underline p-0" @click="startEditComment(c)">Edit</button>
                  <button type="button" class="text-danger text-sm border-none bg-transparent cursor-pointer hover:underline p-0" @click="deleteProjectComment(c.id)">Delete</button>
                </span>
              </div>
            </template>
          </li>
        </ul>

        <div class="mt-6">
          <button
            type="button"
            class="flex items-center gap-2 w-full text-left text-xl font-semibold text-text mb-2 border-none bg-transparent cursor-pointer py-1 px-0 hover:opacity-90"
            @click="activityOpen = !activityOpen"
          >
            <span>Activity ({{ project.activities?.length || 0 }})</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-transform" :class="{ 'rotate-180': activityOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
          </button>
          <div v-show="activityOpen">
            <p v-if="!project.activities?.length" class="my-4 py-5 px-6 rounded-radius bg-page text-text-muted border border-dashed border-border text-center text-sm">
              No activity recorded yet.
            </p>
            <ul v-else class="list-none p-0 mt-2 text-sm">
              <li v-for="a in project.activities" :key="a.id" class="py-1.5 border-b border-border last:border-b-0">
                <span class="font-medium text-text">{{ a.description }}</span>
                <span class="text-text-muted text-xs ml-1">— {{ a.user?.name || a.user?.email || 'System' }} · {{ new Date(a.created_at).toLocaleString() }}</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </template>
  </section>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import { useNotifications } from '../composables/useNotifications';
import { useHeaderProject } from '../composables/useHeaderProject';

const apiBase = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8001/api';
const route = useRoute();
const router = useRouter();
const { getAuthHeaders, user } = useAuth();
const { notify } = useNotifications();
const { headerProject, setHeaderProject, clearHeaderProject } = useHeaderProject();
const isManager = computed(() => user.value?.role === 'manager');
const project = ref(null);
const loading = ref(true);
const error = ref('');
const submitting = ref(false);
const formError = ref('');
const milestoneModalMode = ref(null);
const taskModalMode = ref(null);
const taskCommentsModalTask = ref(null);
const editingTaskCommentId = ref(null);
const editingTaskCommentBody = ref('');
const milestoneForm = ref({ name: '', due_date: '', status: 'on_track' });
const taskForm = ref({ milestone_id: null, title: '', description: '', status: 'todo', due_date: '', estimate_hours: null, priority: 'normal', assignee_id: null });
const commentForm = ref({ body: '' });
const users = ref([]);
const taskCommentForm = ref('');
const draggingTask = ref(null);
const dragOverStatus = ref(null);
const kanbanMilestoneFilter = ref(null);
const activityOpen = ref(false);
const editingCommentId = ref(null);
const editingCommentBody = ref('');
const milestoneEditId = ref(null);
const taskEditId = ref(null);

function commentBodyHtml(body) {
  if (!body || typeof body !== 'string') return '';
  const esc = (s) =>
    String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  let out = esc(body).replace(/\n/g, '<br>');
  const imgUrlRe = /(https?:\/\/[^\s<>"']+\.(?:jpg|jpeg|png|gif|webp)(?:\?[^\s<>"']*)?)/gi;
  out = out.replace(imgUrlRe, (url) => {
    const u = url.replace(/["<>]/g, '');
    if (!/^https?:\/\//i.test(u)) return esc(url);
    return `<img src="${u}" loading="lazy" class="max-w-full rounded my-1 max-h-48 object-contain" alt="">`;
  });
  return out;
}

function canEditComment(comment) {
  if (!user.value) return false;
  return comment.user_id === user.value.id || user.value.role === 'manager';
}

function startEditComment(c) {
  editingCommentId.value = c.id;
  editingCommentBody.value = c.body || '';
}

async function saveCommentEdit(commentId) {
  try {
    const r = await fetch(`${apiBase}/comments/${commentId}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({ body: editingCommentBody.value }),
    });
    if (!r.ok) throw new Error(await r.text());
    editingCommentId.value = null;
    await load();
    notify({ type: 'success', message: 'Comment updated.' });
  } catch (e) {
    notify({ type: 'error', message: e.message || 'Failed to update comment.' });
  }
}

async function deleteProjectComment(commentId) {
  if (!confirm('Delete this comment?')) return;
  try {
    const r = await fetch(`${apiBase}/comments/${commentId}`, { method: 'DELETE', headers: getAuthHeaders() });
    if (!r.ok) throw new Error(await r.text());
    await load();
    notify({ type: 'success', message: 'Comment deleted.' });
  } catch (e) {
    notify({ type: 'error', message: e.message || 'Failed to delete comment.' });
  }
}

function openMilestoneModal(mode, milestone = null) {
  milestoneModalMode.value = mode;
  milestoneEditId.value = milestone?.id ?? null;
  if (mode === 'create') {
    milestoneForm.value = { name: '', due_date: '', status: 'on_track' };
  } else if (milestone) {
    milestoneForm.value = {
      name: milestone.name,
      due_date: milestone.due_date ? (typeof milestone.due_date === 'string' ? milestone.due_date.slice(0, 10) : '') : '',
      status: milestone.status || 'on_track',
    };
  }
  formError.value = '';
}

async function saveMilestoneEdit() {
  if (milestoneEditId.value == null) return;
  formError.value = '';
  submitting.value = true;
  try {
    const r = await fetch(`${apiBase}/milestones/${milestoneEditId.value}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({
        name: milestoneForm.value.name,
        due_date: milestoneForm.value.due_date || null,
        status: milestoneForm.value.status,
      }),
    });
    if (!r.ok) throw new Error(await r.text());
    milestoneModalMode.value = null;
    await load();
    notify({ type: 'success', message: 'Milestone updated.' });
  } catch (e) {
    formError.value = e.message || 'Failed to update milestone.';
    notify({ type: 'error', message: formError.value });
  } finally {
    submitting.value = false;
  }
}

function openTaskModal(mode, milestoneId = null, task = null) {
  taskModalMode.value = mode;
  taskEditId.value = task?.id ?? null;
  if (mode === 'create') {
    const firstMilestone = project.value?.milestones?.[0]?.id;
    taskForm.value = {
      milestone_id: milestoneId ?? firstMilestone ?? null,
      title: '',
      description: '',
      status: 'todo',
      due_date: '',
      estimate_hours: null,
      priority: 'normal',
      assignee_id: null,
    };
  } else if (task) {
    taskForm.value = {
      milestone_id: task.milestone_id ?? null,
      title: task.title,
      description: task.description || '',
      status: task.status || 'todo',
      due_date: task.due_date ? (typeof task.due_date === 'string' ? task.due_date.slice(0, 10) : '') : '',
      estimate_hours: task.estimate_hours ?? null,
      priority: task.priority || 'normal',
      assignee_id: task.assignee_id ?? null,
    };
  }
  formError.value = '';
}

async function submitCreateTask() {
  const mid = taskForm.value.milestone_id;
  if (mid == null) return;
  await createTask(mid);
  taskModalMode.value = null;
}

async function saveTaskEdit() {
  if (taskEditId.value == null) return;
  formError.value = '';
  submitting.value = true;
  try {
    const r = await fetch(`${apiBase}/tasks/${taskEditId.value}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({
        title: taskForm.value.title,
        description: taskForm.value.description || null,
        status: taskForm.value.status,
        due_date: taskForm.value.due_date || null,
        estimate_hours: taskForm.value.estimate_hours != null && taskForm.value.estimate_hours !== '' ? Number(taskForm.value.estimate_hours) : null,
        priority: taskForm.value.priority || null,
        assignee_id: taskForm.value.assignee_id || null,
      }),
    });
    if (!r.ok) throw new Error(await r.text());
    taskModalMode.value = null;
    await load();
    notify({ type: 'success', message: 'Task updated.' });
  } catch (e) {
    formError.value = e.message || 'Failed to update task.';
    notify({ type: 'error', message: formError.value });
  } finally {
    submitting.value = false;
  }
}

function openTaskCommentsModal(task) {
  taskCommentsModalTask.value = task;
  taskCommentForm.value = '';
  editingTaskCommentId.value = null;
}

function closeTaskCommentsModal() {
  taskCommentsModalTask.value = null;
  editingTaskCommentId.value = null;
}

function startEditTaskComment(c) {
  editingTaskCommentId.value = c.id;
  editingTaskCommentBody.value = c.body || '';
}

async function saveTaskCommentEdit(commentId) {
  try {
    const r = await fetch(`${apiBase}/comments/${commentId}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({ body: editingTaskCommentBody.value }),
    });
    if (!r.ok) throw new Error(await r.text());
    editingTaskCommentId.value = null;
    await load();
    const tid = taskCommentsModalTask.value?.id;
    if (tid && project.value?.milestones) {
      const t = project.value.milestones.flatMap((m) => m.tasks || []).find((x) => x.id === tid);
      if (t) taskCommentsModalTask.value = t;
    }
    notify({ type: 'success', message: 'Comment updated.' });
  } catch (e) {
    notify({ type: 'error', message: e.message || 'Failed to update comment.' });
  }
}

async function deleteTaskComment(commentId) {
  if (!confirm('Delete this comment?')) return;
  try {
    const r = await fetch(`${apiBase}/comments/${commentId}`, { method: 'DELETE', headers: getAuthHeaders() });
    if (!r.ok) throw new Error(await r.text());
    await load();
    const tid = taskCommentsModalTask.value?.id;
    if (tid && project.value?.milestones) {
      const t = project.value.milestones.flatMap((m) => m.tasks || []).find((x) => x.id === tid);
      if (t) taskCommentsModalTask.value = t;
    }
    notify({ type: 'success', message: 'Comment deleted.' });
  } catch (e) {
    notify({ type: 'error', message: e.message || 'Failed to delete comment.' });
  }
}

async function submitTaskCommentInModal() {
  if (!taskCommentsModalTask.value || !taskCommentForm.value.trim()) return;
  try {
    const r = await fetch(`${apiBase}/tasks/${taskCommentsModalTask.value.id}/comments`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({ body: taskCommentForm.value.trim() }),
    });
    if (!r.ok) throw new Error(await r.text());
    taskCommentForm.value = '';
    await load();
    const updated = project.value?.milestones?.flatMap((m) => m.tasks || []).find((t) => t.id === taskCommentsModalTask.value.id);
    if (updated) taskCommentsModalTask.value = updated;
  } catch (e) {
    notify({ type: 'error', message: e.message || 'Failed to post comment.' });
  }
}

function taskStatusLabel(s) {
  const map = { todo: 'Backlog', in_progress: 'In Progress', review: 'Review', done: 'Done' };
  return map[s] || s;
}
function onDragStart(task) {
  draggingTask.value = task;
}
function onDragEnd() {
  draggingTask.value = null;
  dragOverStatus.value = null;
}
async function onDropColumn(targetStatus) {
  if (!draggingTask.value || draggingTask.value.status === targetStatus) {
    draggingTask.value = null;
    dragOverStatus.value = null;
    return;
  }
  await updateTaskStatus(draggingTask.value, targetStatus);
  draggingTask.value = null;
  dragOverStatus.value = null;
}
const columnAccent = {
  todo: {
    header: 'border-b-kanban-todo',
    count: 'bg-kanban-todo text-white',
    accent: 'bg-kanban-todo',
    icon: 'bg-kanban-todo',
  },
  in_progress: {
    header: 'border-b-kanban-in-progress',
    count: 'bg-kanban-in-progress text-slate-900',
    accent: 'bg-kanban-in-progress',
    icon: 'bg-kanban-in-progress text-slate-900',
  },
  review: {
    header: 'border-b-kanban-review',
    count: 'bg-kanban-review text-white',
    accent: 'bg-kanban-review',
    icon: 'bg-kanban-review',
  },
  done: {
    header: 'border-b-kanban-done',
    count: 'bg-kanban-done text-slate-900',
    accent: 'bg-kanban-done',
    icon: 'bg-kanban-done text-slate-900',
  },
};

const kanbanColumns = computed(() => {
  if (!project.value?.milestones) return [];
  let all = project.value.milestones.flatMap((m) =>
    (m.tasks || []).map((t) => ({ ...t, milestone_id: m.id }))
  );
  if (kanbanMilestoneFilter.value != null) {
    all = all.filter((t) => t.milestone_id === kanbanMilestoneFilter.value);
  }
  const statuses = [
    { status: 'todo', label: 'Backlog' },
    { status: 'in_progress', label: 'In Progress' },
    { status: 'review', label: 'Review' },
    { status: 'done', label: 'Done' },
  ];
  return statuses.map(({ status, label }) => ({
    status,
    label,
    tasks: all.filter((t) => t.status === status),
  }));
});
function milestoneName(id) {
  const m = project.value?.milestones?.find((x) => x.id === id);
  return m?.name || '';
}
function initials(name) {
  if (!name || !name.trim()) return '?';
  const parts = name.trim().split(/\s+/);
  if (parts.length >= 2) return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase().slice(0, 2);
  return name.slice(0, 2).toUpperCase();
}
function taskIconLabel(task) {
  if (task?.title?.trim()) return task.title.trim()[0].toUpperCase();
  return 'T';
}
function taskTimeLabel(task) {
  if (!task) return null;
  if (task.due_date) {
    const d = new Date(task.due_date);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    d.setHours(0, 0, 0, 0);
    const diffDays = Math.ceil((d - today) / (1000 * 60 * 60 * 24));
    if (diffDays === 0) return 'today';
    if (diffDays === 1) return '1d';
    if (diffDays > 0 && diffDays <= 99) return `${diffDays}d`;
    if (diffDays < 0 && diffDays >= -99) return `${-diffDays}d ago`;
  }
  if (task.estimate_hours != null && task.estimate_hours > 0) {
    if (task.estimate_hours >= 24) return `${Math.round(task.estimate_hours / 24)}d`;
    return `${task.estimate_hours}h`;
  }
  return null;
}
function taskSubtitle(task) {
  if (task?.description?.trim()) return task.description.trim();
  return milestoneName(task?.milestone_id) || '';
}
function taskCommentCountLabel(task) {
  const n = (task?.comments && task.comments.length) || 0;
  return `@${n}`;
}
async function updateTaskStatus(task, newStatus) {
  // Optimistic local update: move the task in the in-memory project,
  // then persist to the API; on failure, revert.
  const proj = project.value;
  if (!proj?.milestones) return;

  let originalStatus = task.status;
  let updated = false;

  for (const m of proj.milestones) {
    if (!m.tasks) continue;
    const idx = m.tasks.findIndex((t) => t.id === task.id);
    if (idx !== -1) {
      originalStatus = m.tasks[idx].status;
      m.tasks[idx] = { ...m.tasks[idx], status: newStatus };
      updated = true;
      break;
    }
  }

  if (!updated) return;

  try {
    const r = await fetch(`${apiBase}/tasks/${task.id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({ status: newStatus }),
    });
    if (!r.ok) throw new Error(await r.text());
  } catch (e) {
    // Revert local change on failure
    for (const m of proj.milestones) {
      if (!m.tasks) continue;
      const idx = m.tasks.findIndex((t) => t.id === task.id);
      if (idx !== -1) {
        m.tasks[idx] = { ...m.tasks[idx], status: originalStatus };
        break;
      }
    }
    formError.value = e.message || 'Failed to update task.';
    notify({ type: 'error', message: formError.value });
  }
}
async function updateTaskAssignee(task, value) {
  const assignee_id = value === '' || value == null ? null : Number(value);
  try {
    const r = await fetch(`${apiBase}/tasks/${task.id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({ assignee_id }),
    });
    if (!r.ok) throw new Error(await r.text());
    await load();
  } catch (e) {
    formError.value = e.message || 'Failed to update assignee.';
    notify({ type: 'error', message: formError.value });
  }
}
async function createTaskComment(taskId) {
  if (!taskCommentForm.value.trim()) return;
  try {
    const r = await fetch(`${apiBase}/tasks/${taskId}/comments`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({ body: taskCommentForm.value.trim() }),
    });
    if (!r.ok) throw new Error(await r.text());
    taskCommentForm.value = '';
    await load();
  } catch (e) {
    formError.value = e.message || 'Failed to post comment.';
    notify({ type: 'error', message: formError.value });
  }
}
async function deleteMilestone(id) {
  if (!confirm('Delete this milestone and its tasks?')) return;
  try {
    const r = await fetch(`${apiBase}/milestones/${id}`, { method: 'DELETE', headers: getAuthHeaders() });
    if (!r.ok) throw new Error(await r.text());
    await load();
  } catch (e) {
    formError.value = e.message || 'Failed to delete milestone.';
    notify({ type: 'error', message: formError.value });
  }
}
async function deleteTask(id) {
  if (!confirm('Delete this task?')) return;
  try {
    const r = await fetch(`${apiBase}/tasks/${id}`, { method: 'DELETE', headers: getAuthHeaders() });
    if (!r.ok) throw new Error(await r.text());
    await load();
  } catch (e) {
    formError.value = e.message || 'Failed to delete task.';
    notify({ type: 'error', message: formError.value });
  }
}
async function load() {
  loading.value = true;
  error.value = '';
  formError.value = '';
  const projectId = route.params.id;
  if (headerProject.value?.id != null && String(headerProject.value.id) !== String(projectId)) {
    clearHeaderProject();
  }
  try {
    const [projRes, usersRes] = await Promise.all([
      fetch(`${apiBase}/projects/${route.params.id}`, { headers: getAuthHeaders() }),
      fetch(`${apiBase}/users`, { headers: getAuthHeaders() }),
    ]);
    if (!projRes.ok) throw new Error(projRes.status);
    project.value = await projRes.json();
    setHeaderProject(project.value?.name, project.value?.id);
    if (usersRes.ok) users.value = await usersRes.json();
  } catch (e) {
    error.value = 'Failed to load project.';
    notify({ type: 'error', message: error.value });
    setHeaderProject(null, null);
  } finally {
    loading.value = false;
  }
}
async function createMilestone() {
  formError.value = '';
  submitting.value = true;
  try {
    const r = await fetch(`${apiBase}/projects/${route.params.id}/milestones`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({
        name: milestoneForm.value.name,
        due_date: milestoneForm.value.due_date || null,
        status: milestoneForm.value.status,
      }),
    });
    if (!r.ok) throw new Error(await r.text());
    milestoneForm.value = { name: '', due_date: '', status: 'on_track' };
    milestoneModalMode.value = null;
    await load();
  } catch (e) {
    formError.value = e.message || 'Failed to add milestone.';
    notify({ type: 'error', message: formError.value });
  } finally {
    submitting.value = false;
  }
}
async function createTask(milestoneId) {
  formError.value = '';
  submitting.value = true;
  try {
    const r = await fetch(`${apiBase}/milestones/${milestoneId}/tasks`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({
        title: taskForm.value.title,
        description: taskForm.value.description || null,
        status: taskForm.value.status,
        due_date: taskForm.value.due_date || null,
        estimate_hours: taskForm.value.estimate_hours != null && taskForm.value.estimate_hours !== '' ? Number(taskForm.value.estimate_hours) : null,
        priority: taskForm.value.priority || null,
        assignee_id: taskForm.value.assignee_id || null,
      }),
    });
    if (!r.ok) throw new Error(await r.text());
    taskForm.value = { milestone_id: null, title: '', description: '', status: 'todo', due_date: '', estimate_hours: null, priority: 'normal', assignee_id: null };
    await load();
  } catch (e) {
    formError.value = e.message || 'Failed to add task.';
    notify({ type: 'error', message: formError.value });
  } finally {
    submitting.value = false;
  }
}
async function createComment() {
  formError.value = '';
  submitting.value = true;
  try {
    const r = await fetch(`${apiBase}/projects/${route.params.id}/comments`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', ...getAuthHeaders() },
      body: JSON.stringify({ body: commentForm.value.body }),
    });
    if (!r.ok) throw new Error(await r.text());
    commentForm.value.body = '';
    await load();
  } catch (e) {
    formError.value = e.message || 'Failed to post comment.';
    notify({ type: 'error', message: formError.value });
  } finally {
    submitting.value = false;
  }
}
onMounted(load);
onUnmounted(clearHeaderProject);
watch(() => route.params.id, load);
</script>
