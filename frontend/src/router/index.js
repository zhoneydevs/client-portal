import { createRouter, createWebHistory } from 'vue-router';
import { useAuth } from '../composables/useAuth';

const routes = [
  { path: '/login', name: 'Login', component: () => import('../views/Login.vue'), meta: { guest: true } },
  { path: '/', name: 'Projects', component: () => import('../views/ProjectList.vue'), meta: { requiresAuth: true } },
  { path: '/my-tasks', name: 'MyTasks', component: () => import('../views/MyTasks.vue'), meta: { requiresAuth: true } },
  { path: '/projects/:id', name: 'ProjectDetail', component: () => import('../views/ProjectDetail.vue'), props: true, meta: { requiresAuth: true } },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to) => {
  const { token, loadStoredUser, fetchUser } = useAuth();
  loadStoredUser();
  if (to.meta.requiresAuth && !token.value) {
    return { path: '/login', query: { redirect: to.fullPath } };
  }
  if (to.meta.guest && token.value) {
    return { path: '/' };
  }
  return true;
});

export default router;
