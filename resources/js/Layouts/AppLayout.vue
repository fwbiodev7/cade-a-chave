<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import { 
    Key, 
    Calendar, 
    Clock, 
    Shield, 
    User, 
    LogOut, 
    LogIn, 
    Plus, 
    Menu, 
    X,
    School,
    CheckCircle2,
    Sparkles,
    SlidersHorizontal,
    ListTodo,
    Sun,
    Moon
} from 'lucide-vue-next';
import FlashMessage from '@/Components/FlashMessage.vue';
import NewReservationModal from '@/Components/NewReservationModal.vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { useTheme } from '@/Composables/useTheme';

const page = usePage();
const authUser = computed(() => page.props.auth?.user);
const isAdmin = computed(() => authUser.value?.role === 'admin');

const mobileMenuOpen = ref(false);
const showNewReservationModal = ref(false);

const { isDark, initTheme, toggleTheme } = useTheme();

onMounted(() => {
    initTheme();
});

const logout = () => {
    router.post(route('logout'));
};

const activeTab = computed(() => {
    const url = page.url;
    if (url.startsWith('/onde-esta-a-chave') || url === '/') return 'tracker';
    if (url.startsWith('/grade-reservas')) return 'grid';
    if (url.startsWith('/minhas-reservas')) return 'my';
    if (url.startsWith('/admin')) return 'admin';
    return '';
});
</script>

<template>
    <div class="min-h-screen flex flex-col bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 selection:bg-brand-500 selection:text-white pb-20 md:pb-0 transition-colors duration-200">
        <!-- Toast Notifications -->
        <FlashMessage />

        <!-- Top Navigation Bar -->
        <header class="sticky top-0 z-40 bg-white/90 dark:bg-slate-900/80 backdrop-blur-xl border-b border-slate-200 dark:border-slate-800/80 shadow-sm transition-colors duration-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Brand / Logo -->
                    <Link :href="route('key-tracker.index')" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 rounded-2xl shadow-md shadow-brand-500/20 group-hover:scale-105 transition duration-300 flex-shrink-0">
                            <ApplicationLogo class="w-10 h-10" />
                        </div>
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="font-extrabold text-lg tracking-tight bg-gradient-to-r from-brand-600 via-teal-600 to-emerald-600 dark:from-brand-400 dark:via-teal-300 dark:to-emerald-300 bg-clip-text text-transparent font-heading">
                                    Cadê a chave?
                                </span>
                                <span class="hidden sm:inline-flex px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-full bg-brand-500/10 text-brand-600 dark:text-brand-400 border border-brand-500/20">
                                    PWA
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium leading-none">Controle de Chaves & Projetores</p>
                        </div>
                    </Link>

                    <!-- Desktop Navigation Links -->
                    <nav class="hidden md:flex items-center space-x-1">
                        <Link
                            :href="route('key-tracker.index')"
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold transition flex items-center space-x-2"
                            :class="activeTab === 'tracker'
                                ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 border border-brand-500/30'
                                : 'text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60'"
                        >
                            <Key class="w-4 h-4" />
                            <span>Onde está a Chave?</span>
                        </Link>

                        <Link
                            :href="route('reservations.index')"
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold transition flex items-center space-x-2"
                            :class="activeTab === 'grid'
                                ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 border border-brand-500/30'
                                : 'text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60'"
                        >
                            <Calendar class="w-4 h-4" />
                            <span>Grade Diária (12 Salas)</span>
                        </Link>

                        <Link
                            v-if="authUser"
                            :href="route('reservations.my')"
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold transition flex items-center space-x-2"
                            :class="activeTab === 'my'
                                ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 border border-brand-500/30'
                                : 'text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60'"
                        >
                            <ListTodo class="w-4 h-4" />
                            <span>Minhas Reservas</span>
                        </Link>

                        <Link
                            v-if="isAdmin"
                            :href="route('admin.control')"
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold transition flex items-center space-x-2"
                            :class="activeTab === 'admin'
                                ? 'bg-amber-500/15 text-amber-600 dark:text-amber-300 border border-amber-500/30 shadow-sm'
                                : 'text-amber-700 dark:text-amber-400/90 hover:text-amber-600 dark:hover:text-amber-300 hover:bg-amber-500/10'"
                        >
                            <Shield class="w-4 h-4 text-amber-500 dark:text-amber-400" />
                            <span>Painel Portaria</span>
                        </Link>
                    </nav>

                    <!-- Header Right Actions (Theme Toggle + New Reservation + User Profile) -->
                    <div class="flex items-center space-x-2.5 sm:space-x-3">
                        <!-- THEME TOGGLE BUTTON -->
                        <button
                            @click="toggleTheme"
                            type="button"
                            class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 hover:bg-slate-200 dark:hover:bg-slate-700/80 transition flex items-center justify-center"
                            :title="isDark ? 'Mudar para Tema Claro (Branco)' : 'Mudar para Tema Escuro (Noturno)'"
                        >
                            <Sun v-if="isDark" class="w-4 h-4 text-amber-400 animate-spin-slow" />
                            <Moon v-else class="w-4 h-4 text-slate-700" />
                        </button>

                        <button
                            v-if="authUser"
                            @click="showNewReservationModal = true"
                            class="hidden sm:inline-flex items-center space-x-2 px-4 py-2 rounded-xl bg-gradient-to-r from-brand-600 to-teal-700 hover:from-brand-500 hover:to-teal-600 text-white font-semibold text-xs shadow-lg shadow-brand-600/20 transition active:scale-95"
                        >
                            <Plus class="w-4 h-4" />
                            <span>Nova Reserva</span>
                        </button>

                        <!-- User Profile or Login -->
                        <div v-if="authUser" class="flex items-center space-x-2">
                            <div class="text-right hidden xl:block">
                                <p class="text-xs font-bold text-slate-800 dark:text-slate-200 leading-tight">{{ authUser.name }}</p>
                                <span 
                                    class="inline-block text-[10px] font-bold uppercase tracking-wider px-1.5 py-0.2 rounded"
                                    :class="isAdmin ? 'bg-amber-500/20 text-amber-700 dark:text-amber-400' : 'bg-brand-500/20 text-brand-700 dark:text-brand-400'"
                                >
                                    {{ isAdmin ? 'Vice-Diretoria' : 'Professor(a)' }}
                                </span>
                            </div>

                            <button
                                @click="logout"
                                title="Sair da Conta"
                                class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800/80 hover:bg-rose-500/20 border border-slate-200 dark:border-slate-700 hover:border-rose-500/40 text-slate-500 dark:text-slate-400 hover:text-rose-600 dark:hover:text-rose-300 transition"
                            >
                                <LogOut class="w-4 h-4" />
                            </button>
                        </div>
                        <div v-else class="flex items-center space-x-2">
                            <Link
                                :href="route('login')"
                                class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-xs transition flex items-center space-x-1.5 shadow-md shadow-brand-600/20"
                            >
                                <LogIn class="w-4 h-4" />
                                <span>Entrar</span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Body Content -->
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <slot />
        </main>

        <!-- Mobile Bottom Navigation Bar (App Experience) -->
        <div class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl border-t border-slate-200 dark:border-slate-800/90 px-2 py-2 shadow-lg transition-colors duration-200">
            <div class="grid grid-cols-4 gap-1 items-center max-w-md mx-auto">
                <Link
                    :href="route('key-tracker.index')"
                    class="flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl transition"
                    :class="activeTab === 'tracker' ? 'bg-brand-500/20 text-brand-600 dark:text-brand-400 font-bold' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200'"
                >
                    <Key class="w-5 h-5 mb-0.5" />
                    <span class="text-[10px] leading-tight">Chaves</span>
                </Link>

                <Link
                    :href="route('reservations.index')"
                    class="flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl transition"
                    :class="activeTab === 'grid' ? 'bg-brand-500/20 text-brand-600 dark:text-brand-400 font-bold' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200'"
                >
                    <Calendar class="w-5 h-5 mb-0.5" />
                    <span class="text-[10px] leading-tight">Grade</span>
                </Link>

                <Link
                    v-if="authUser"
                    :href="isAdmin ? route('admin.control') : route('reservations.my')"
                    class="flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl transition"
                    :class="(activeTab === 'my' || activeTab === 'admin') ? 'bg-brand-500/20 text-brand-600 dark:text-brand-400 font-bold' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200'"
                >
                    <component :is="isAdmin ? Shield : ListTodo" class="w-5 h-5 mb-0.5" :class="isAdmin ? 'text-amber-500 dark:text-amber-400' : ''" />
                    <span class="text-[10px] leading-tight">{{ isAdmin ? 'Portaria' : 'Reservas' }}</span>
                </Link>
                <Link
                    v-else
                    :href="route('login')"
                    class="flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200"
                >
                    <LogIn class="w-5 h-5 mb-0.5 text-brand-500" />
                    <span class="text-[10px] leading-tight">Entrar</span>
                </Link>

                <button
                    v-if="authUser"
                    @click="showNewReservationModal = true"
                    class="flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl bg-gradient-to-tr from-brand-600 to-teal-700 text-white font-bold shadow-lg shadow-brand-600/30 active:scale-95 transition"
                >
                    <Plus class="w-5 h-5 mb-0.5" />
                    <span class="text-[10px] leading-tight">Reservar</span>
                </button>
                <Link
                    v-else
                    :href="route('register')"
                    class="flex flex-col items-center justify-center py-1.5 px-2 rounded-2xl text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200"
                >
                    <User class="w-5 h-5 mb-0.5" />
                    <span class="text-[10px] leading-tight">Cadastro</span>
                </Link>
            </div>
        </div>

        <!-- Global New Reservation Modal -->
        <NewReservationModal
            :show="showNewReservationModal"
            @close="showNewReservationModal = false"
            :rooms="$page.props.rooms || []"
            :timeSlots="$page.props.timeSlots || []"
        />
    </div>
</template>
