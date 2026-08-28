<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import NewReservationModal from '@/Components/NewReservationModal.vue';
import { 
    Calendar, 
    Clock, 
    Key, 
    Plus, 
    XCircle, 
    CheckCircle2, 
    AlertCircle, 
    Tv, 
    Sparkles, 
    ChevronRight,
    ListTodo
} from 'lucide-vue-next';

const props = defineProps({
    reservations: {
        type: Object,
        default: () => ({ data: [] })
    },
    statusFilter: {
        type: String,
        default: 'all'
    },
    rooms: {
        type: Array,
        default: () => []
    },
    timeSlots: {
        type: Array,
        default: () => []
    }
});

const showModal = ref(false);

const filterByStatus = (status) => {
    router.get(route('reservations.my'), { status }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const cancelReservation = (id) => {
    if (confirm('Tem certeza que deseja cancelar esta reserva?')) {
        router.post(route('reservations.cancel', id), {}, {
            preserveScroll: true,
        });
    }
};

const getStatusBadge = (status) => {
    switch (status) {
        case 'pending':
            return { label: 'Aguardando Aprovação', bg: 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border-amber-500/40', dot: 'bg-amber-400' };
        case 'approved':
            return { label: 'Aprovada (Aguardando Retirada)', bg: 'bg-brand-500/15 text-brand-700 dark:text-brand-300 border-brand-500/40', dot: 'bg-brand-500' };
        case 'in_use':
            return { label: 'Chave em Posse (Em Uso)', bg: 'bg-rose-500/15 text-rose-700 dark:text-rose-300 border-rose-500/40', dot: 'bg-rose-500 animate-pulse' };
        case 'returned':
            return { label: 'Concluída / Devolvida', bg: 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border-emerald-500/40', dot: 'bg-emerald-400' };
        case 'cancelled':
            return { label: 'Cancelada', bg: 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-700', dot: 'bg-slate-400' };
        case 'rejected':
            return { label: 'Recusada', bg: 'bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-400 border-rose-300 dark:border-rose-800', dot: 'bg-rose-600' };
        default:
            return { label: status, bg: 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300', dot: 'bg-slate-400' };
    }
};

const formatDate = (dateString) => {
    const [year, month, day] = dateString.split('-');
    return `${day}/${month}/${year}`;
};
</script>

<template>
    <AppLayout>
        <Head title="Minhas Reservas de Chaves" />

        <div class="space-y-6">
            <!-- Header Banner -->
            <div class="bg-gradient-to-r from-white via-slate-50 to-brand-50/50 dark:from-slate-900 dark:via-slate-900/90 dark:to-brand-950/50 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-colors duration-200">
                <div class="flex items-center space-x-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-brand-500/15 text-brand-600 dark:text-brand-400 flex items-center justify-center border border-brand-500/25 shadow-sm">
                        <ListTodo class="w-6 h-6" />
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white font-heading">Minhas Reservas</h1>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Acompanhe suas solicitações, aprovações e devoluções de chaves</p>
                    </div>
                </div>

                <button
                    @click="showModal = true"
                    class="px-4 py-2.5 rounded-2xl bg-gradient-to-r from-brand-600 to-teal-700 hover:from-brand-500 hover:to-teal-600 text-white font-bold text-xs shadow-lg shadow-brand-600/30 transition flex items-center space-x-2 self-start sm:self-auto active:scale-95"
                >
                    <Plus class="w-4 h-4" />
                    <span>Nova Reserva</span>
                </button>
            </div>

            <!-- Status Filter Pills -->
            <div class="flex items-center space-x-2 overflow-x-auto pb-1">
                <button
                    @click="filterByStatus('all')"
                    class="px-3.5 py-2 rounded-2xl text-xs font-semibold transition whitespace-nowrap"
                    :class="statusFilter === 'all' ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                >
                    Todas
                </button>
                <button
                    @click="filterByStatus('pending')"
                    class="px-3.5 py-2 rounded-2xl text-xs font-semibold transition whitespace-nowrap"
                    :class="statusFilter === 'pending' ? 'bg-amber-500 text-slate-950 font-bold shadow-md' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-amber-700 dark:text-amber-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                >
                    Pendentes
                </button>
                <button
                    @click="filterByStatus('approved')"
                    class="px-3.5 py-2 rounded-2xl text-xs font-semibold transition whitespace-nowrap"
                    :class="statusFilter === 'approved' ? 'bg-brand-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-brand-700 dark:text-brand-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                >
                    Aprovadas
                </button>
                <button
                    @click="filterByStatus('in_use')"
                    class="px-3.5 py-2 rounded-2xl text-xs font-semibold transition whitespace-nowrap"
                    :class="statusFilter === 'in_use' ? 'bg-rose-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-rose-700 dark:text-rose-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                >
                    Em Uso
                </button>
                <button
                    @click="filterByStatus('returned')"
                    class="px-3.5 py-2 rounded-2xl text-xs font-semibold transition whitespace-nowrap"
                    :class="statusFilter === 'returned' ? 'bg-emerald-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-emerald-700 dark:text-emerald-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                >
                    Concluídas
                </button>
            </div>

            <!-- Reservations List -->
            <div v-if="reservations.data.length > 0" class="space-y-3.5">
                <div
                    v-for="res in reservations.data"
                    :key="res.id"
                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 rounded-3xl shadow-lg dark:shadow-xl hover:border-brand-500/50 dark:hover:border-slate-700 transition flex flex-col md:flex-row md:items-center justify-between gap-4"
                >
                    <!-- Left: Room & Date -->
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-2xl bg-brand-50 dark:bg-slate-800 border border-brand-200 dark:border-slate-700 flex items-center justify-center font-extrabold text-base text-brand-600 dark:text-brand-400 font-heading flex-shrink-0 shadow-md">
                            {{ String(res.room.number).padStart(2, '0') }}
                        </div>
                        <div>
                            <div class="flex items-center space-x-2.5">
                                <h3 class="font-bold text-slate-900 dark:text-white text-base font-heading">{{ res.room.name || ('Sala ' + res.room.number) }}</h3>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border"
                                    :class="getStatusBadge(res.status).bg"
                                >
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="getStatusBadge(res.status).dot"></span>
                                    {{ getStatusBadge(res.status).label }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-slate-400 mt-1.5">
                                <span class="flex items-center font-medium text-slate-700 dark:text-slate-200">
                                    <Calendar class="w-3.5 h-3.5 mr-1 text-brand-600 dark:text-brand-400" />
                                    {{ formatDate(res.date) }}
                                </span>

                                <span class="flex items-center text-brand-700 dark:text-brand-300 font-medium">
                                    <Clock class="w-3.5 h-3.5 mr-1 text-brand-600 dark:text-brand-400" />
                                    {{ res.time_slots.map(s => s.period_number + 'º').join(', ') }} Horário(s)
                                </span>

                                <span v-if="res.room.projector_model" class="flex items-center text-slate-500 dark:text-slate-400">
                                    <Tv class="w-3.5 h-3.5 mr-1 text-slate-400" />
                                    {{ res.room.projector_model }}
                                </span>
                            </div>

                            <p v-if="res.purpose" class="text-xs text-slate-600 dark:text-slate-300 italic mt-1.5 bg-slate-50 dark:bg-slate-950/70 p-2 rounded-xl border border-slate-200 dark:border-slate-800 inline-block">
                                "{{ res.purpose }}"
                            </p>

                            <!-- Pickup / Return Timestamps -->
                            <div v-if="res.picked_up_at || res.returned_at" class="flex items-center gap-x-3 text-[11px] text-slate-500 dark:text-slate-400 mt-2 font-mono">
                                <span v-if="res.picked_up_at" class="text-brand-600 dark:text-brand-300 font-medium">
                                    Retirada: {{ res.picked_up_at.slice(11, 16) }}
                                </span>
                                <span v-if="res.returned_at" class="text-emerald-600 dark:text-emerald-300 font-medium">
                                    Devolução: {{ res.returned_at.slice(11, 16) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Cancel Button -->
                    <div class="flex items-center space-x-2 self-end md:self-auto">
                        <button
                            v-if="res.status === 'pending' || res.status === 'approved'"
                            @click="cancelReservation(res.id)"
                            class="px-3 py-1.5 rounded-xl border border-rose-200 dark:border-rose-900/50 hover:bg-rose-500/10 text-rose-600 dark:text-rose-400 text-xs font-semibold transition"
                        >
                            Cancelar Reserva
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-16 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm transition-colors duration-200">
                <div class="w-14 h-14 rounded-2xl bg-brand-500/10 text-brand-600 dark:text-brand-400 flex items-center justify-center mx-auto mb-3">
                    <Calendar class="w-7 h-7" />
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Nenhuma reserva encontrada</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto">
                    Você ainda não possui solicitações de chaves nesta categoria. Clique no botão abaixo para reservar agora.
                </p>
                <button
                    @click="showModal = true"
                    class="mt-4 px-5 py-2.5 rounded-2xl bg-gradient-to-r from-brand-600 to-teal-700 hover:from-brand-500 hover:to-teal-600 text-white font-bold text-xs shadow-lg shadow-brand-600/30 transition inline-flex items-center space-x-2"
                >
                    <Plus class="w-4 h-4" />
                    <span>Fazer Nova Reserva</span>
                </button>
            </div>
        </div>

        <!-- New Reservation Modal -->
        <NewReservationModal
            :show="showModal"
            @close="showModal = false"
            :rooms="rooms"
            :timeSlots="timeSlots"
        />
    </AppLayout>
</template>
