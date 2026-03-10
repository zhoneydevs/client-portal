/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './index.html',
    './src/**/*.{vue,js,ts,jsx,tsx}',
  ],
  darkMode: ['class', '[data-theme="dark"]'],
  safelist: [
    'bg-white/10',
    'bg-white/55',
    'bg-white/50',
    'bg-white/30',
    'bg-white/32',
    'backdrop-blur-xl',
    'bg-white/90',
    'backdrop-blur-sm',
    'bg-slate-100/60',
    'bg-slate-100/70',
    'backdrop-blur-md',
    'bg-slate-100/80',
  ],
  theme: {
    extend: {
      colors: {
        page: '#f1f5f9',
        card: '#ffffff',
        header: '#334155',
        text: {
          DEFAULT: '#1e293b',
          muted: '#64748b',
          inverse: '#f8fafc',
        },
        primary: {
          DEFAULT: '#4f46e5',
          hover: '#4338ca',
          light: '#e0e7ff',
        },
        danger: {
          DEFAULT: '#dc2626',
          hover: '#b91c1c',
        },
        success: {
          DEFAULT: '#16a34a',
          bg: '#dcfce7',
        },
        warning: {
          DEFAULT: '#d97706',
          bg: '#fef3c7',
        },
        border: '#e2e8f0',
        kanban: {
          todo: '#4a90e2',
          'in-progress': '#f5a623',
          review: '#a855f7',
          done: '#50e3c2',
        },
      },
      borderRadius: {
        radius: '8px',
        'radius-sm': '6px',
      },
      boxShadow: {
        card: '0 1px 3px rgba(0, 0, 0, 0.08)',
        'card-md': '0 4px 12px rgba(0, 0, 0, 0.08)',
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
      },
    },
  },
  plugins: [],
};
