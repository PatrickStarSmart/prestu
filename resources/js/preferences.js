document.addEventListener('DOMContentLoaded', () => {
  const picker = document.getElementById('theme-picker');
  if (!picker) return;

  const storageKey = 'presetstudio.theme';
  const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');

  function applyTheme(preference) {
    const isDark = preference === 'dark' || (preference === 'system' && systemTheme.matches);
    document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
  }

  let preference = 'system';
  try {
    const saved = localStorage.getItem(storageKey);
    if (['system', 'light', 'dark'].includes(saved)) preference = saved;
  } catch (error) {
    preference = 'system';
  }

  picker.value = preference;
  applyTheme(preference);

  picker.addEventListener('change', () => {
    preference = picker.value;
    applyTheme(preference);
    try {
      localStorage.setItem(storageKey, preference);
    } catch (error) {
      preference = 'system';
    }
  });

  systemTheme.addEventListener('change', () => {
    if (preference === 'system') applyTheme('system');
  });
});
