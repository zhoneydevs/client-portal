import { ref, computed, watch } from 'vue';

const STORAGE_KEY = 'portal_theme';

const theme = ref(
  typeof localStorage !== 'undefined' ? localStorage.getItem(STORAGE_KEY) || 'light' : 'light'
);

function setTheme(next) {
  const value = next === 'dark' ? 'dark' : 'light';
  theme.value = value;
  if (typeof document !== 'undefined') {
    document.documentElement.setAttribute('data-theme', value);
  }
  try {
    localStorage.setItem(STORAGE_KEY, value);
  } catch (_) {}
}

function toggleTheme() {
  setTheme(theme.value === 'dark' ? 'light' : 'dark');
}

export function useTheme() {
  if (typeof document !== 'undefined' && !document.documentElement.getAttribute('data-theme')) {
    document.documentElement.setAttribute('data-theme', theme.value);
  }
  watch(theme, (val) => {
    if (typeof document !== 'undefined') {
      document.documentElement.setAttribute('data-theme', val);
    }
  }, { immediate: true });
  return {
    theme,
    setTheme,
    toggleTheme,
    isDark: computed(() => theme.value === 'dark'),
  };
}
