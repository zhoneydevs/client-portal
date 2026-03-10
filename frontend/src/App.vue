<template>
  <div
    class="min-h-screen flex flex-col font-sans text-[15px] leading-normal text-text
           bg-[radial-gradient(circle_at_10%_15%,rgba(59,130,246,0.22)_0,transparent_55%),_radial-gradient(circle_at_85%_85%,rgba(56,189,248,0.18)_0,transparent_60%),_radial-gradient(circle_at_0_0,rgba(148,163,184,0.22)_1px,transparent_0)_0_0/18px_18px,_radial-gradient(circle_at_9px_9px,rgba(148,163,184,0.14)_1px,transparent_0)_0_0/18px_18px,_linear-gradient(to_bottom_right,#f9fbff,#e4eeff)]
           dark:bg-page"
  >
    <div class="pt-3 px-6">
      <header
        class="px-5 py-3 flex justify-between items-center
               bg-white text-slate-800 rounded-[999px]
               border border-slate-200 shadow-[0_10px_30px_rgba(15,23,42,0.12)]
               dark:bg-[#16182e] dark:text-text-inverse dark:border dark:border-border dark:shadow-[0_14px_40px_rgba(0,0,0,0.55)]"
      >
        <div class="flex items-center gap-4 min-w-0">
          <router-link
            v-if="headerProject"
            to="/"
            class="inline-flex items-center gap-1 text-sm text-text-muted hover:text-text transition-colors"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Back to Projects</span>
          </router-link>
          <router-link
            v-if="headerProject"
            :to="`/projects/${headerProject.id}`"
            class="flex items-center gap-3 no-underline font-bold text-xl tracking-tight min-w-0"
          >
            <span class="nav-logo w-10 h-10 rounded-full bg-primary flex items-center justify-center shrink-0 text-white">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" /></svg>
            </span>
            <span class="truncate">{{ headerProject.name }} / Kanban Board</span>
          </router-link>
          <router-link
            v-else
            to="/"
            class="flex items-center gap-3 no-underline font-bold text-xl tracking-tight min-w-0"
          >
            <span class="nav-logo w-10 h-10 rounded-full bg-primary flex items-center justify-center shrink-0 text-white">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" /></svg>
            </span>
            <span>Kanban Board</span>
          </router-link>
        </div>
        <nav class="flex items-center gap-1">
          <template v-if="isLoggedIn">
            <div ref="searchRef" class="relative">
              <button
                type="button"
                class="nav-icon-btn p-2 rounded-lg transition-colors"
                aria-label="Search"
                @click.stop="showSearch = true; showNotifications = false; showUserMenu = false; $nextTick(() => searchInputRef?.focus())"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
              </button>
              <div v-if="showSearch" class="absolute right-0 top-full mt-1 w-80 rounded-radius shadow-card-md bg-card border border-border py-2 z-[1001] text-left">
                <div class="px-3 pb-2">
                  <input
                    ref="searchInputRef"
                    v-model="searchQuery"
                    type="search"
                    placeholder="Search projects and tasks…"
                    class="w-full px-3 py-2 border border-border rounded-radius-sm text-sm text-text bg-page focus:outline-none focus:border-primary placeholder:text-text-muted"
                    autocomplete="off"
                    @keydown.esc="showSearch = false"
                  />
                </div>
                <div v-if="searchLoading" class="px-3 py-4 text-sm text-text-muted">Searching…</div>
                <template v-else>
                  <template v-if="searchQuery.trim() && (searchResults.projects.length || searchResults.tasks.length)">
                    <p v-if="searchResults.projects.length" class="px-3 py-1 text-xs font-semibold text-text-muted uppercase tracking-wide">Projects</p>
                    <button
                      v-for="p in searchResults.projects"
                      :key="'p-' + p.id"
                      type="button"
                      class="w-full text-left px-3 py-2 text-sm text-text hover:bg-page transition-colors"
                      @click="goToProject(p.id)"
                    >
                      {{ p.name }}
                    </button>
                    <p v-if="searchResults.tasks.length" class="px-3 py-1 mt-1 text-xs font-semibold text-text-muted uppercase tracking-wide">Tasks</p>
                    <button
                      v-for="t in searchResults.tasks"
                      :key="'t-' + t.id"
                      type="button"
                      class="w-full text-left px-3 py-2 text-sm text-text hover:bg-page transition-colors"
                      @click="goToProject(t.project_id)"
                    >
                      <span class="font-medium">{{ t.title }}</span>
                      <span v-if="t.project_name" class="text-text-muted"> · {{ t.project_name }}</span>
                    </button>
                  </template>
                  <p v-else-if="searchQuery.trim()" class="px-3 py-4 text-sm text-text-muted">No results</p>
                  <p v-else class="px-3 py-4 text-sm text-text-muted">Type to search projects and tasks</p>
                </template>
              </div>
            </div>
            <div ref="messagesRef" class="relative">
              <button
                type="button"
                class="nav-icon-btn relative p-2 rounded-lg transition-colors"
                aria-label="Messages"
                @click.stop="showNotifications = !showNotifications; showUserMenu = false"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                <span v-if="notifications.length" class="absolute top-1 right-1 w-2 h-2 rounded-full bg-danger"></span>
              </button>
            </div>
            <div ref="notificationsRef" class="relative">
              <button
                type="button"
                class="nav-icon-btn relative p-2 rounded-lg transition-colors"
                aria-label="Notifications"
                @click.stop="showNotifications = !showNotifications; showUserMenu = false"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                <span v-if="notifications.length" class="absolute top-1 right-1 w-2 h-2 rounded-full bg-danger"></span>
              </button>
              <div v-if="showNotifications" class="absolute right-0 top-full mt-1 w-72 max-h-80 overflow-auto rounded-radius shadow-card-md bg-card border border-border py-2 z-[1001]">
                <p class="px-3 py-2 text-sm text-text-muted border-b border-border">Notifications</p>
                <template v-if="notifications.length">
                  <button v-for="n in notifications" :key="n.id" type="button" class="w-full text-left px-3 py-2 text-sm text-text hover:bg-page transition-colors" @click="remove(n.id); showNotifications = false">
                    {{ n.message }}
                  </button>
                </template>
                <p v-else class="px-3 py-4 text-sm text-text-muted">No notifications</p>
              </div>
            </div>
            <button
              type="button"
              class="nav-icon-btn p-2 rounded-lg transition-colors"
              :aria-label="theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
              @click="toggleTheme"
            >
              <svg v-if="theme === 'dark'" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
              <svg v-else xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
            </button>
            <div ref="userMenuRef" class="relative">
              <button
                type="button"
                class="nav-icon-btn flex items-center gap-2 py-1.5 pl-1.5 pr-2 rounded-lg transition-colors"
                aria-label="User menu"
                @click.stop="showUserMenu = !showUserMenu; showNotifications = false"
              >
                <span class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center text-sm font-semibold shrink-0">{{ headerInitials(user?.name) }}</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
              </button>
              <div v-if="showUserMenu" class="absolute right-0 top-full mt-1 w-56 rounded-radius shadow-card-md bg-card border border-border py-2 z-[1001]">
                <p class="px-3 py-2 text-sm text-text-muted border-b border-border">Signed in as <strong class="text-text">{{ user?.name }}</strong></p>
                <p class="px-3 py-1 text-xs text-text-muted">{{ user?.role }}</p>
                <router-link to="/" class="block w-full text-left px-3 py-2 text-sm text-text hover:bg-page transition-colors no-underline" @click="showUserMenu = false">Projects</router-link>
                <router-link to="/my-tasks" class="block w-full text-left px-3 py-2 text-sm text-text hover:bg-page transition-colors no-underline" @click="showUserMenu = false">My Tasks</router-link>
                <button type="button" class="w-full text-left px-3 py-2 text-sm text-text hover:bg-page transition-colors" @click="showUserMenu = false; logout()">Logout</button>
              </div>
            </div>
          </template>
          <template v-else>
            <button
              type="button"
              class="nav-icon-btn p-2 rounded-lg transition-colors"
              :aria-label="theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
              @click="toggleTheme"
            >
              <svg v-if="theme === 'dark'" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
              <svg v-else xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
            </button>
            <router-link
              to="/login"
              class="nav-icon-btn no-underline py-2 px-3 rounded-lg text-sm font-medium transition-colors"
            >
              Sign in
            </router-link>
          </template>
        </nav>
      </header>
    </div>

    <div v-if="notifications.length" class="fixed top-20 right-6 flex flex-col gap-2 z-[1000]">
      <div
        v-for="n in notifications"
        :key="n.id"
        class="min-w-[220px] max-w-[320px] py-3 px-4 rounded-md shadow-lg text-sm cursor-pointer bg-slate-800 text-slate-50 border-l-4 transition-transform hover:-translate-y-0.5 hover:opacity-95"
        :class="{
          'border-l-primary': n.type !== 'success' && n.type !== 'error' && n.type !== 'info',
          'border-l-green-600': n.type === 'success',
          'border-l-red-600': n.type === 'error',
          'border-l-sky-500': n.type === 'info',
        }"
        @click="remove(n.id)"
      >
        {{ n.message }}
      </div>
    </div>

    <main class="flex-1 px-6 pb-8 pt-4 flex justify-center">
      <div
        class="w-full max-w-[1120px] mx-auto mt-2 py-6 px-6 md:px-8 rounded-[24px] transition-colors"
        :class="{
          'max-w-none rounded-none shadow-none bg-transparent p-0 mt-0': isLogin,
          'max-w-[1600px]': isProjectDetail,
          'bg-white/50 backdrop-blur-xl border border-gray-200 shadow-xl': theme === 'light' && !isLogin,
          'bg-card shadow-[0_24px_60px_rgba(15,23,42,0.22),0_0_0_1px_rgba(148,163,184,0.25)]': theme === 'dark' && !isLogin,
        }"
      >
        <router-view />
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuth } from './composables/useAuth';
import { useHeaderProject } from './composables/useHeaderProject';
import { useNotifications } from './composables/useNotifications';
import { useTheme } from './composables/useTheme';

const apiBase = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8001/api';
const route = useRoute();
const router = useRouter();
const { headerProject } = useHeaderProject();
const { user, isLoggedIn, fetchUser, logout, getAuthHeaders } = useAuth();
const { theme, toggleTheme } = useTheme();
const { notifications, remove } = useNotifications();

const isLogin = computed(() => route.path === '/login');
const isProjectDetail = computed(() => /^\/projects\/[^/]+$/.test(route.path));
const showNotifications = ref(false);
const showUserMenu = ref(false);
const showSearch = ref(false);
const searchQuery = ref('');
const searchResults = ref({ projects: [], tasks: [] });
const searchLoading = ref(false);
const searchRef = ref(null);
const searchInputRef = ref(null);
const notificationsRef = ref(null);
const messagesRef = ref(null);
const userMenuRef = ref(null);
let searchDebounce = null;

function headerInitials(name) {
  if (!name || !String(name).trim()) return '?';
  const parts = String(name).trim().split(/\s+/);
  if (parts.length >= 2) return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase().slice(0, 2);
  return String(name).slice(0, 2).toUpperCase();
}

function onDocumentClick(e) {
  const inNotifications = notificationsRef.value?.contains(e.target) || messagesRef.value?.contains(e.target);
  if (!inNotifications) showNotifications.value = false;
  if (userMenuRef.value && !userMenuRef.value.contains(e.target)) showUserMenu.value = false;
  if (searchRef.value && !searchRef.value.contains(e.target)) showSearch.value = false;
}

async function runSearch() {
  const q = searchQuery.value.trim();
  if (!q) {
    searchResults.value = { projects: [], tasks: [] };
    return;
  }
  searchLoading.value = true;
  try {
    const r = await fetch(`${apiBase}/search?q=${encodeURIComponent(q)}&limit=8`, { headers: getAuthHeaders() });
    if (!r.ok) {
      searchResults.value = { projects: [], tasks: [] };
      return;
    }
    const data = await r.json();
    searchResults.value = { projects: data.projects || [], tasks: data.tasks || [] };
  } catch {
    searchResults.value = { projects: [], tasks: [] };
  } finally {
    searchLoading.value = false;
  }
}

function goToProject(projectId) {
  showSearch.value = false;
  searchQuery.value = '';
  router.push(`/projects/${projectId}`);
}

watch(searchQuery, () => {
  if (searchDebounce) clearTimeout(searchDebounce);
  searchDebounce = setTimeout(() => {
    runSearch();
    searchDebounce = null;
  }, 200);
});

onMounted(() => {
  if (isLoggedIn.value) fetchUser();
  document.addEventListener('click', onDocumentClick);
});
onUnmounted(() => {
  document.removeEventListener('click', onDocumentClick);
});
</script>
