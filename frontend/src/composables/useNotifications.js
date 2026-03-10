import { ref } from 'vue';

const notifications = ref([]);
let nextId = 1;

export function useNotifications() {
  function notify({ type = 'info', message, timeout = 4000 } = {}) {
    if (!message) return;
    const id = nextId++;
    const item = { id, type, message };
    notifications.value.push(item);
    if (timeout > 0) {
      setTimeout(() => remove(id), timeout);
    }
    return id;
  }

  function remove(id) {
    notifications.value = notifications.value.filter((n) => n.id !== id);
  }

  return {
    notifications,
    notify,
    remove,
  };
}

