import { ref, onMounted } from 'vue';

const isDark = ref(true);

export function useTheme() {
    const initTheme = () => {
        if (typeof window === 'undefined') return;
        const stored = localStorage.getItem('theme');
        if (stored === 'light') {
            isDark.value = false;
            document.documentElement.classList.remove('dark');
        } else if (stored === 'dark') {
            isDark.value = true;
            document.documentElement.classList.add('dark');
        } else {
            // Default to dark mode for rich aesthetics
            isDark.value = true;
            document.documentElement.classList.add('dark');
        }
    };

    const toggleTheme = () => {
        isDark.value = !isDark.value;
        if (isDark.value) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    };

    const setDark = (val) => {
        isDark.value = !!val;
        if (isDark.value) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    };

    return {
        isDark,
        initTheme,
        toggleTheme,
        setDark
    };
}
