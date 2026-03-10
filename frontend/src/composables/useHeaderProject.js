import { ref } from 'vue';

const headerProject = ref(null);

export function useHeaderProject() {
  function setHeaderProject(name, id) {
    headerProject.value = name != null && id != null ? { name, id } : null;
  }

  function clearHeaderProject() {
    headerProject.value = null;
  }

  return {
    headerProject,
    setHeaderProject,
    clearHeaderProject,
  };
}
