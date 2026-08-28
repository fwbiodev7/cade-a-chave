<script setup>
import { onMounted } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
import { useTheme } from '@/Composables/useTheme';
import { Sun, Moon, ArrowLeft } from 'lucide-vue-next';

const { isDark, initTheme, toggleTheme } = useTheme();

onMounted(() => {
    initTheme();
});
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center justify-center p-4 sm:p-6 bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 transition-colors duration-200 relative overflow-hidden"
    >
        <!-- Ambient Glow -->
        <div class="absolute -top-32 -right-32 w-96 h-96 bg-brand-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Top bar with Back to Home & Theme Toggle -->
        <div class="w-full max-w-md flex items-center justify-between mb-4 z-10">
            <Link
                :href="route('key-tracker.index')"
                class="inline-flex items-center space-x-1.5 text-xs font-semibold text-slate-500 hover:text-brand-600 dark:text-slate-400 dark:hover:text-brand-300 transition"
            >
                <ArrowLeft class="w-4 h-4" />
                <span>Voltar ao Início</span>
            </Link>

            <button
                @click="toggleTheme"
                type="button"
                class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 shadow-sm transition"
                :title="isDark ? 'Tema Claro' : 'Tema Escuro'"
            >
                <Sun v-if="isDark" class="w-4 h-4 text-amber-400" />
                <Moon v-else class="w-4 h-4 text-slate-700" />
            </button>
        </div>

        <!-- Logo & Title -->
        <div class="flex flex-col items-center z-10 mb-6">
            <Link :href="route('key-tracker.index')" class="flex flex-col items-center group">
                <div class="w-20 h-20 rounded-3xl shadow-xl shadow-brand-500/25 group-hover:scale-105 transition duration-300 mb-3">
                    <ApplicationLogo class="w-20 h-20" />
                </div>
                <span class="font-extrabold text-2xl tracking-tight bg-gradient-to-r from-brand-600 via-teal-600 to-emerald-600 dark:from-brand-400 dark:via-teal-300 dark:to-emerald-300 bg-clip-text text-transparent font-heading">
                    Cadê a chave?
                </span>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Sistema de Reservas e Rastreamento</p>
            </Link>
        </div>

        <!-- Form Card Container -->
        <div
            class="w-full max-w-md overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 sm:p-8 rounded-3xl shadow-2xl z-10 transition-colors duration-200"
        >
            <slot />
        </div>
    </div>
</template>
