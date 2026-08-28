<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import NewReservationModal from '@/Components/NewReservationModal.vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { 
    Key, 
    Search, 
    Clock, 
    User, 
    Phone, 
    Mail, 
    CheckCircle2, 
    AlertTriangle, 
    Tv, 
    Plus, 
    ArrowRight, 
    RefreshCw, 
    Sparkles, 
    ShieldCheck, 
    School,
    Check,
    Calendar,
    Radio
} from 'lucide-vue-next';
import axios from 'axios';

const props = defineProps({
    roomsData: {
        type: Array,
        default: () => []
    },
    stats: {
        type: Object,
        default: () => ({})
    },
    currentTime: String,
    currentDateFormatted: String,
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user);
const isAdmin = computed(() => authUser.value?.role === 'admin');

const rooms = ref([...props.roomsData]);
const stats = ref({ ...props.stats });
const liveServerTime = ref(props.currentTime);
const isRefreshing = ref(false);
const filterStatus = ref('all'); // 'all' | 'in_use' | 'available' | 'overdue'
const searchQuery = ref('');

// Quick Booking Modal State
const showBookingModal = ref(false);
const selectedRoomId = ref('');

const openBookingModal = (roomId = '') => {
    selectedRoomId.value = roomId;
    showBookingModal.value = true;
};

// Filtered Rooms
const filteredRooms = computed(() => {
    return rooms.value.filter(room => {
        // Status filter
        if (filterStatus.value === 'in_use' && room.status !== 'in_use') return false;
        if (filterStatus.value === 'available' && room.status !== 'available' && room.status !== 'approved_upcoming') return false;
        if (filterStatus.value === 'overdue' && !room.is_overdue) return false;

        // Search query
        if (searchQuery.value.trim() !== '') {
            const q = searchQuery.value.toLowerCase();
            const roomNum = String(room.number);
            const roomName = (room.name || '').toLowerCase();
            const holderName = (room.holder?.name || '').toLowerCase();
            const projModel = (room.projector_model || '').toLowerCase();
            return roomNum.includes(q) || roomName.includes(q) || holderName.includes(q) || projModel.includes(q);
        }

        return true;
    });
});

// Live Polling
let pollingInterval = null;

const fetchLiveStatus = async () => {
    isRefreshing.value = true;
    try {
        const response = await axios.get(route('key-tracker.api'));
        if (response.data) {
            rooms.value = response.data.rooms;
            stats.value = response.data.stats;
            liveServerTime.value = response.data.server_time;
        }
    } catch (err) {
        console.error('Erro ao atualizar status das chaves:', err);
    } finally {
        isRefreshing.value = false;
    }
};

onMounted(() => {
    pollingInterval = setInterval(fetchLiveStatus, 8000);
});

onUnmounted(() => {
    if (pollingInterval) clearInterval(pollingInterval);
});

// Admin 1-Click Handover / Return from card
const handlePickup = (reservationId) => {
    router.post(route('admin.reservations.pickup', reservationId), {}, {
        preserveScroll: true,
        onSuccess: () => fetchLiveStatus(),
    });
};

const handleReturn = (reservationId) => {
    router.post(route('admin.reservations.return', reservationId), {}, {
        preserveScroll: true,
        onSuccess: () => fetchLiveStatus(),
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Cadê a chave? - Rastreamento em Tempo Real" />

        <!-- Hero Section: Real-time status header -->
        <div class="space-y-6">
            <!-- Header Title & Live Badge -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-br from-white via-slate-50 to-brand-50/50 dark:from-slate-900 dark:via-slate-900/90 dark:to-slate-800/80 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-xl dark:shadow-2xl relative overflow-hidden transition-colors duration-200">
                <!-- Background ambient glow -->
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-brand-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex items-start space-x-4">
                    <div class="w-14 h-14 rounded-2xl shadow-lg shadow-brand-500/20 flex-shrink-0 hidden sm:block">
                        <ApplicationLogo class="w-14 h-14" />
                    </div>
                    <div>
                        <div class="flex items-center space-x-2.5 mb-2">
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-brand-500"></span>
                            </span>
                            <span class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400">
                                Rastreamento Físico em Tempo Real
                            </span>
                            <span class="text-slate-400 dark:text-slate-600">•</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400 font-mono">{{ currentDateFormatted }}</span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white font-heading tracking-tight flex items-center">
                            <span>Cadê a chave?</span>
                            <span class="text-xs ml-3 px-2.5 py-0.5 rounded-full font-bold uppercase tracking-wider bg-brand-500/15 text-brand-700 dark:text-brand-300 border border-brand-500/30">
                                12 Chaves
                            </span>
                        </h1>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-1 max-w-2xl">
                            Consulte instantaneamente a localização das 12 chaves de projetores. Se estiver com outro professor, você pode pegá-la diretamente ao final da aula!
                        </p>
                    </div>
                </div>

                <!-- Top Quick Actions -->
                <div class="relative z-10 flex items-center space-x-3">
                    <button
                        @click="fetchLiveStatus"
                        :disabled="isRefreshing"
                        class="p-2.5 rounded-2xl bg-white dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-700/80 shadow-sm transition flex items-center space-x-2 text-xs font-semibold"
                        title="Atualizar Status"
                    >
                        <RefreshCw class="w-4 h-4 text-brand-500" :class="{ 'animate-spin': isRefreshing }" />
                        <span class="hidden sm:inline">Atualizar</span>
                    </button>

                    <button
                        v-if="authUser"
                        @click="openBookingModal()"
                        class="px-4 py-2.5 rounded-2xl bg-gradient-to-r from-brand-600 to-teal-700 hover:from-brand-500 hover:to-teal-600 text-white font-bold text-xs shadow-lg shadow-brand-600/25 transition flex items-center space-x-2 active:scale-95"
                    >
                        <Plus class="w-4 h-4" />
                        <span>Nova Reserva</span>
                    </button>
                    <Link
                        v-else
                        :href="route('login')"
                        class="px-4 py-2.5 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-md shadow-brand-600/20 transition flex items-center space-x-2"
                    >
                        <span>Entrar para Reservar</span>
                        <ArrowRight class="w-4 h-4 text-white" />
                    </Link>
                </div>
            </div>

            <!-- Stats Metric Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                <!-- In Use Card -->
                <button
                    @click="filterStatus = filterStatus === 'in_use' ? 'all' : 'in_use'"
                    class="text-left p-4 rounded-3xl border transition backdrop-blur-md relative overflow-hidden group shadow-sm"
                    :class="filterStatus === 'in_use'
                        ? 'bg-rose-500/10 dark:bg-rose-950/60 border-rose-500 ring-2 ring-rose-500/50'
                        : 'bg-white dark:bg-slate-900/60 border-slate-200 dark:border-slate-800 hover:border-rose-500/50 hover:bg-rose-50/50 dark:hover:bg-slate-900/90'"
                >
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-rose-600 dark:text-rose-400 uppercase tracking-wider">Em Uso / Com Prof.</span>
                        <div class="w-8 h-8 rounded-xl bg-rose-500/10 flex items-center justify-center">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-500"></span>
                            </span>
                        </div>
                    </div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white font-heading">
                        {{ stats.in_use || 0 }}
                        <span class="text-xs text-slate-400 font-normal">/ 12</span>
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Chaves em salas de aula</p>
                </button>

                <!-- Available Card -->
                <button
                    @click="filterStatus = filterStatus === 'available' ? 'all' : 'available'"
                    class="text-left p-4 rounded-3xl border transition backdrop-blur-md relative overflow-hidden group shadow-sm"
                    :class="filterStatus === 'available'
                        ? 'bg-brand-500/10 dark:bg-emerald-950/60 border-brand-500 ring-2 ring-brand-500/50'
                        : 'bg-white dark:bg-slate-900/60 border-slate-200 dark:border-slate-800 hover:border-brand-500/50 hover:bg-brand-50/50 dark:hover:bg-slate-900/90'"
                >
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-brand-600 dark:text-emerald-400 uppercase tracking-wider">Na Diretoria</span>
                        <div class="w-8 h-8 rounded-xl bg-brand-500/10 flex items-center justify-center">
                            <CheckCircle2 class="w-4 h-4 text-brand-600 dark:text-emerald-400" />
                        </div>
                    </div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white font-heading">
                        {{ stats.available || 0 }}
                        <span class="text-xs text-slate-400 font-normal">/ 12</span>
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Disponíveis no armário</p>
                </button>

                <!-- Overdue Alert Card -->
                <button
                    @click="filterStatus = filterStatus === 'overdue' ? 'all' : 'overdue'"
                    class="text-left p-4 rounded-3xl border transition backdrop-blur-md relative overflow-hidden group shadow-sm"
                    :class="filterStatus === 'overdue'
                        ? 'bg-amber-500/10 dark:bg-amber-950/60 border-amber-500 ring-2 ring-amber-500/50'
                        : 'bg-white dark:bg-slate-900/60 border-slate-200 dark:border-slate-800 hover:border-amber-500/50 hover:bg-amber-50/50 dark:hover:bg-slate-900/90'"
                >
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider">Atraso na Devolução</span>
                        <div class="w-8 h-8 rounded-xl bg-amber-500/10 flex items-center justify-center">
                            <AlertTriangle class="w-4 h-4 text-amber-500 dark:text-amber-400" />
                        </div>
                    </div>
                    <div class="text-2xl sm:text-3xl font-extrabold font-heading" :class="stats.overdue > 0 ? 'text-amber-600 dark:text-amber-300 animate-pulse' : 'text-slate-900 dark:text-white'">
                        {{ stats.overdue || 0 }}
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Passou do horário previsto</p>
                </button>

                <!-- Pending Approvals Card -->
                <Link
                    :href="isAdmin ? route('admin.control') : route('reservations.index')"
                    class="text-left p-4 rounded-3xl border bg-white dark:bg-slate-900/60 border-slate-200 dark:border-slate-800 hover:border-brand-500/50 hover:bg-slate-50 dark:hover:bg-slate-900/90 transition backdrop-blur-md relative overflow-hidden group block shadow-sm"
                >
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-brand-600 dark:text-brand-400 uppercase tracking-wider">Aprovações</span>
                        <div class="w-8 h-8 rounded-xl bg-brand-500/10 flex items-center justify-center">
                            <Calendar class="w-4 h-4 text-brand-600 dark:text-brand-400" />
                        </div>
                    </div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white font-heading">
                        {{ stats.pending || 0 }}
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Solicitações pendentes</p>
                </Link>
            </div>

            <!-- Filters & Search Bar -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 bg-white dark:bg-slate-900/50 p-3.5 rounded-2xl border border-slate-200 dark:border-slate-800/80 shadow-sm transition-colors duration-200">
                <!-- Search Input -->
                <div class="relative w-full sm:w-80">
                    <Search class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Buscar por Sala (1-12), Professor ou Projetor..."
                        class="w-full bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl pl-9 pr-3.5 py-2 text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition"
                    />
                </div>

                <!-- Status Filter Pills -->
                <div class="flex items-center space-x-1.5 overflow-x-auto w-full sm:w-auto pb-1 sm:pb-0">
                    <button
                        @click="filterStatus = 'all'"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold transition whitespace-nowrap"
                        :class="filterStatus === 'all' ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
                    >
                        Todas (12)
                    </button>
                    <button
                        @click="filterStatus = 'in_use'"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold transition flex items-center space-x-1.5 whitespace-nowrap"
                        :class="filterStatus === 'in_use' ? 'bg-rose-600 text-white shadow-md shadow-rose-600/30' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
                    >
                        <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                        <span>Em Uso ({{ stats.in_use || 0 }})</span>
                    </button>
                    <button
                        @click="filterStatus = 'available'"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold transition flex items-center space-x-1.5 whitespace-nowrap"
                        :class="filterStatus === 'available' ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
                    >
                        <span class="w-2 h-2 rounded-full bg-brand-300"></span>
                        <span>Na Diretoria ({{ stats.available || 0 }})</span>
                    </button>
                    <button
                        v-if="stats.overdue > 0"
                        @click="filterStatus = 'overdue'"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold transition flex items-center space-x-1.5 whitespace-nowrap bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/40"
                    >
                        <AlertTriangle class="w-3.5 h-3.5 text-amber-500 dark:text-amber-400" />
                        <span>Atrasadas ({{ stats.overdue }})</span>
                    </button>
                </div>
            </div>

            <!-- 12 Keys Grid (3 columns on lg, 2 on md, 1 on mobile) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <div
                    v-for="room in filteredRooms"
                    :key="room.id"
                    class="rounded-3xl border transition duration-300 overflow-hidden flex flex-col justify-between relative shadow-lg dark:shadow-xl backdrop-blur-md group"
                    :class="{
                        'bg-white dark:bg-gradient-to-b dark:from-rose-950/40 dark:via-slate-900 dark:to-slate-900 border-rose-300 dark:border-rose-500/40': room.status === 'in_use',
                        'bg-white dark:bg-gradient-to-b dark:from-emerald-950/30 dark:via-slate-900 dark:to-slate-900 border-slate-200 dark:border-emerald-500/30 hover:border-brand-500/60 dark:hover:border-emerald-500/60': room.status === 'available',
                        'bg-white dark:bg-gradient-to-b dark:from-teal-950/40 dark:via-slate-900 dark:to-slate-900 border-teal-300 dark:border-teal-500/40': room.status === 'approved_upcoming',
                    }"
                >
                    <!-- Card Top Header -->
                    <div class="p-5 pb-3">
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div class="flex items-center space-x-3">
                                <div 
                                    class="w-12 h-12 rounded-2xl flex items-center justify-center font-extrabold text-lg font-heading shadow-md"
                                    :class="{
                                        'bg-rose-500/15 text-rose-600 dark:text-rose-300 border border-rose-500/30 dark:border-rose-500/40': room.status === 'in_use',
                                        'bg-brand-500/15 text-brand-700 dark:text-brand-300 border border-brand-500/30 dark:border-brand-500/40': room.status === 'available',
                                        'bg-teal-500/15 text-teal-700 dark:text-teal-300 border border-teal-500/30 dark:border-teal-500/40': room.status === 'approved_upcoming',
                                    }"
                                >
                                    {{ String(room.number).padStart(2, '0') }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 dark:text-white text-base font-heading leading-tight group-hover:text-brand-600 dark:group-hover:text-brand-300 transition">
                                        {{ room.name || ('Sala ' + room.number) }}
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">
                                        {{ room.description }}
                                    </p>
                                </div>
                            </div>

                            <!-- Live Status Badge -->
                            <div>
                                <span
                                    v-if="room.status === 'in_use'"
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30 dark:border-rose-500/40"
                                >
                                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse mr-1.5"></span>
                                    Em Uso
                                </span>
                                <span
                                    v-else-if="room.status === 'approved_upcoming'"
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-brand-500/15 text-brand-700 dark:text-brand-300 border border-brand-500/30 dark:border-brand-500/40"
                                >
                                    <Clock class="w-3 h-3 mr-1 text-brand-600 dark:text-brand-400" />
                                    Reservada
                                </span>
                                <span
                                    v-else
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-brand-500/15 text-brand-700 dark:text-emerald-300 border border-brand-500/30 dark:border-emerald-500/40"
                                >
                                    <CheckCircle2 class="w-3 h-3 mr-1 text-brand-600 dark:text-emerald-400" />
                                    Na Diretoria
                                </span>
                            </div>
                        </div>

                        <!-- Overdue Warning Badge -->
                        <div
                            v-if="room.is_overdue"
                            class="mb-3 p-2.5 rounded-2xl bg-amber-500/15 dark:bg-amber-500/20 border border-amber-500/40 dark:border-amber-500/50 flex items-center space-x-2 text-xs text-amber-800 dark:text-amber-200 animate-pulse"
                        >
                            <AlertTriangle class="w-4 h-4 text-amber-600 dark:text-amber-400 flex-shrink-0" />
                            <span class="font-bold">Atenção: Devolução atrasada (+{{ room.overdue_minutes }} min)!</span>
                        </div>

                        <!-- Card Body: WHERE IS THE KEY? -->
                        <div class="my-2 p-3.5 rounded-2xl border bg-slate-50/80 dark:bg-slate-950/60 border-slate-200/80 dark:border-slate-800/80 space-y-2">
                            <!-- IF IN USE (HERO FEATURE: EXACT HOLDER DETAILS) -->
                            <template v-if="room.status === 'in_use' && room.holder">
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400 flex items-center">
                                        <User class="w-3.5 h-3.5 mr-1" />
                                        Em posse de:
                                    </span>
                                    <span class="text-xs text-slate-500 dark:text-slate-400 font-mono">
                                        Retirada às {{ room.holder.picked_up_at_formatted }}
                                    </span>
                                </div>
                                <div class="text-sm font-extrabold text-slate-900 dark:text-white">
                                    {{ room.holder.name }}
                                </div>
                                <div class="text-xs text-slate-600 dark:text-slate-300 flex items-center justify-between">
                                    <span class="text-brand-600 dark:text-brand-300 font-semibold">{{ room.holder.slots_summary }}</span>
                                    <span class="font-mono text-[11px] text-slate-500 dark:text-slate-400">({{ room.holder.time_range }})</span>
                                </div>
                                <div v-if="room.holder.purpose" class="text-xs text-slate-600 dark:text-slate-400 italic bg-white dark:bg-slate-900/80 p-2 rounded-xl border border-slate-200 dark:border-slate-800">
                                    "{{ room.holder.purpose }}"
                                </div>

                                <!-- Contact Shortcut -->
                                <div v-if="room.holder.phone" class="pt-1 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                                    <span class="flex items-center text-[11px] text-emerald-600 dark:text-emerald-400 font-medium">
                                        <Phone class="w-3 h-3 mr-1 text-emerald-500" />
                                        {{ room.holder.phone }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 dark:text-slate-500">Pronto para repasse</span>
                                </div>
                            </template>

                            <!-- IF APPROVED UPCOMING -->
                            <template v-else-if="room.status === 'approved_upcoming' && room.holder">
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400">Próxima Aula Hoje:</span>
                                    <span class="text-xs text-slate-500 dark:text-slate-400 font-mono">{{ room.holder.time_range }}</span>
                                </div>
                                <div class="text-sm font-bold text-slate-900 dark:text-white">
                                    {{ room.holder.name }}
                                </div>
                                <div class="text-xs text-brand-600 dark:text-brand-300 font-semibold">
                                    {{ room.holder.slots_summary }}
                                </div>
                            </template>

                            <!-- IF AVAILABLE -->
                            <template v-else>
                                <div class="flex items-center space-x-2 text-xs text-emerald-600 dark:text-emerald-400 font-bold">
                                    <CheckCircle2 class="w-4 h-4" />
                                    <span>Chave no armário da diretoria</span>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    Pronta para retirada ou nova reserva pelo sistema.
                                </p>
                            </template>

                            <!-- Projector Spec Info -->
                            <div class="pt-1 flex items-center text-[11px] text-slate-500 dark:text-slate-400 border-t border-slate-200 dark:border-slate-800/60">
                                <Tv class="w-3.5 h-3.5 mr-1.5 text-brand-500 flex-shrink-0" />
                                <span class="truncate">{{ room.projector_model || 'Projetor Integrado HD' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Actions Footer -->
                    <div class="p-4 pt-0 border-t border-slate-100 dark:border-slate-800/40 bg-slate-50/50 dark:bg-slate-900/30 flex items-center justify-between gap-2 mt-2">
                        <!-- Left Action: Schedule Link -->
                        <Link
                            :href="route('reservations.index')"
                            class="text-xs text-slate-500 hover:text-brand-600 dark:text-slate-400 dark:hover:text-brand-300 font-medium flex items-center space-x-1 transition"
                        >
                            <span>Ver Grade</span>
                            <ArrowRight class="w-3 h-3" />
                        </Link>

                        <!-- Right Actions (Admin Handover/Return or Teacher Book) -->
                        <div class="flex items-center space-x-2">
                            <!-- Admin 1-Click Return -->
                            <button
                                v-if="isAdmin && room.status === 'in_use' && room.holder?.reservation_id"
                                @click="handleReturn(room.holder.reservation_id)"
                                class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md shadow-emerald-700/20 transition flex items-center space-x-1"
                            >
                                <Check class="w-3.5 h-3.5" />
                                <span>Dar Baixa (Receber)</span>
                            </button>

                            <!-- Admin 1-Click Handover for approved -->
                            <button
                                v-else-if="isAdmin && room.status === 'approved_upcoming' && room.holder?.reservation_id"
                                @click="handlePickup(room.holder.reservation_id)"
                                class="px-3 py-1.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-md shadow-brand-700/20 transition flex items-center space-x-1"
                            >
                                <Key class="w-3.5 h-3.5" />
                                <span>Entregar Chave</span>
                            </button>

                            <!-- Teacher / User Book This Key -->
                            <button
                                v-else-if="authUser"
                                @click="openBookingModal(room.id)"
                                class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-700 hover:text-white dark:bg-slate-800 dark:text-white dark:hover:bg-brand-600 font-semibold text-xs border border-slate-200 dark:border-slate-700 hover:border-brand-500 transition flex items-center space-x-1"
                            >
                                <Plus class="w-3.5 h-3.5 text-brand-500 group-hover:text-white" />
                                <span>Reservar</span>
                            </button>

                            <Link
                                v-else
                                :href="route('login')"
                                class="px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white font-semibold text-xs border border-slate-200 dark:border-slate-700 transition"
                            >
                                Reservar
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Modal pre-selected with room -->
        <NewReservationModal
            :show="showBookingModal"
            :preSelectedRoomId="selectedRoomId"
            @close="showBookingModal = false"
            :rooms="rooms"
            :timeSlots="$page.props.timeSlots || []"
        />
    </AppLayout>
</template>
