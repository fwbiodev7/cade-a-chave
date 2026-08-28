<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { 
    Shield, 
    Key, 
    Check, 
    X, 
    Clock, 
    User, 
    AlertTriangle, 
    CheckCircle2, 
    Send, 
    Plus, 
    Tv, 
    Calendar, 
    Phone, 
    ArrowRight,
    Sparkles,
    Search
} from 'lucide-vue-next';

const props = defineProps({
    todayReservations: {
        type: Array,
        default: () => []
    },
    pendingRequests: {
        type: Array,
        default: () => []
    },
    teachers: {
        type: Array,
        default: () => []
    },
    rooms: {
        type: Array,
        default: () => []
    },
    timeSlots: {
        type: Array,
        default: () => []
    },
    stats: {
        type: Object,
        default: () => ({})
    },
    serverTime: String,
    todayFormatted: String,
});

const activeTab = ref('today'); // 'today' | 'pending' | 'express'
const rejectModalId = ref(null);
const rejectNotes = ref('');

// 1-Click Operations
const approve = (id) => {
    router.post(route('admin.reservations.approve', id), {}, {
        preserveScroll: true,
    });
};

const openRejectModal = (id) => {
    rejectModalId.value = id;
    rejectNotes.value = '';
};

const confirmReject = () => {
    if (!rejectModalId.value) return;
    router.post(route('admin.reservations.reject', rejectModalId.value), {
        admin_notes: rejectNotes.value
    }, {
        preserveScroll: true,
        onSuccess: () => {
            rejectModalId.value = null;
        }
    });
};

const pickup = (id) => {
    router.post(route('admin.reservations.pickup', id), {}, {
        preserveScroll: true,
    });
};

const returnKey = (id) => {
    router.post(route('admin.reservations.return', id), {}, {
        preserveScroll: true,
    });
};

// Express Balcão Form
const expressForm = useForm({
    user_id: '',
    room_id: '',
    time_slot_ids: [],
    purpose: '',
});

const toggleExpressSlot = (slotId) => {
    const id = Number(slotId);
    const idx = expressForm.time_slot_ids.indexOf(id);
    if (idx > -1) {
        expressForm.time_slot_ids.splice(idx, 1);
    } else {
        expressForm.time_slot_ids.push(id);
        expressForm.time_slot_ids.sort((a, b) => a - b);
    }
};

const submitExpress = () => {
    expressForm.post(route('admin.reservations.quick-pickup'), {
        preserveScroll: true,
        onSuccess: () => {
            expressForm.reset();
            activeTab.value = 'today';
        }
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Painel da Vice-Diretoria & Portaria" />

        <div class="space-y-6">
            <!-- Top Cockpit Header -->
            <div class="bg-gradient-to-r from-white via-slate-50 to-amber-50/40 dark:from-slate-900 dark:via-amber-950/40 dark:to-slate-900 p-6 rounded-3xl border border-amber-300 dark:border-amber-500/30 shadow-xl dark:shadow-2xl flex flex-col md:flex-row md:items-center justify-between gap-4 transition-colors duration-200">
                <div class="flex items-center space-x-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-600 dark:text-amber-400 border border-amber-500/40 flex items-center justify-center shadow-lg shadow-amber-500/10">
                        <Shield class="w-6 h-6" />
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white font-heading">Painel de Portaria & Vice-Diretoria</h1>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-500/20 text-amber-800 dark:text-amber-300 border border-amber-500/40">
                                1-Clique
                            </span>
                        </div>
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">Controle rápido de entrega (saída) e recebimento (devolução) das 12 chaves</p>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <div class="bg-slate-100 dark:bg-slate-950/80 px-4 py-2 rounded-2xl border border-slate-200 dark:border-slate-800 text-right">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">Horário Atual</span>
                        <span class="text-base font-mono font-extrabold text-amber-600 dark:text-amber-400">{{ serverTime }}</span>
                    </div>
                </div>
            </div>

            <!-- Stats Matrix Bar -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 p-4 rounded-3xl shadow-sm">
                    <span class="text-[11px] font-bold uppercase text-amber-600 dark:text-amber-400 block">Pendentes</span>
                    <div class="text-2xl font-extrabold text-slate-900 dark:text-white font-heading mt-1">{{ stats.pending_count || 0 }}</div>
                </div>
                <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 p-4 rounded-3xl shadow-sm">
                    <span class="text-[11px] font-bold uppercase text-brand-600 dark:text-brand-400 block">Aprovadas</span>
                    <div class="text-2xl font-extrabold text-slate-900 dark:text-white font-heading mt-1">{{ stats.approved_count || 0 }}</div>
                </div>
                <div class="bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-500/40 p-4 rounded-3xl shadow-sm">
                    <span class="text-[11px] font-bold uppercase text-rose-600 dark:text-rose-400 block">Em Uso (Em trânsito)</span>
                    <div class="text-2xl font-extrabold text-rose-700 dark:text-rose-200 font-heading mt-1">{{ stats.in_use_count || 0 }}</div>
                </div>
                <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 p-4 rounded-3xl shadow-sm">
                    <span class="text-[11px] font-bold uppercase text-emerald-600 dark:text-emerald-400 block">Devolvidas Hoje</span>
                    <div class="text-2xl font-extrabold text-emerald-700 dark:text-emerald-200 font-heading mt-1">{{ stats.returned_count || 0 }}</div>
                </div>
                <div 
                    class="p-4 rounded-3xl border col-span-2 sm:col-span-1 shadow-sm"
                    :class="stats.overdue_count > 0 ? 'bg-amber-100 dark:bg-amber-950/60 border-amber-500 animate-pulse' : 'bg-white dark:bg-slate-900/80 border-slate-200 dark:border-slate-800'"
                >
                    <span class="text-[11px] font-bold uppercase text-amber-600 dark:text-amber-400 block">Devoluções Atrasadas</span>
                    <div class="text-2xl font-extrabold text-amber-700 dark:text-amber-300 font-heading mt-1">{{ stats.overdue_count || 0 }}</div>
                </div>
            </div>

            <!-- Action Tabs -->
            <div class="flex items-center space-x-2 border-b border-slate-200 dark:border-slate-800 pb-3">
                <button
                    @click="activeTab = 'today'"
                    class="px-4 py-2.5 rounded-2xl text-xs font-bold transition flex items-center space-x-2"
                    :class="activeTab === 'today' ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/30' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white border border-slate-200 dark:border-slate-800'"
                >
                    <Key class="w-4 h-4" />
                    <span>Movimentações de Hoje ({{ todayReservations.length }})</span>
                </button>

                <button
                    @click="activeTab = 'pending'"
                    class="px-4 py-2.5 rounded-2xl text-xs font-bold transition flex items-center space-x-2 relative"
                    :class="activeTab === 'pending' ? 'bg-amber-500 text-slate-950 shadow-lg shadow-amber-600/30 font-bold' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white border border-slate-200 dark:border-slate-800'"
                >
                    <Clock class="w-4 h-4" />
                    <span>Aprovações Pendentes</span>
                    <span 
                        v-if="pendingRequests.length > 0"
                        class="ml-1.5 px-2 py-0.2 rounded-full text-[10px] font-extrabold"
                        :class="activeTab === 'pending' ? 'bg-slate-950 text-amber-400' : 'bg-amber-500 text-slate-950'"
                    >
                        {{ pendingRequests.length }}
                    </span>
                </button>

                <button
                    @click="activeTab = 'express'"
                    class="px-4 py-2.5 rounded-2xl text-xs font-bold transition flex items-center space-x-2"
                    :class="activeTab === 'express' ? 'bg-teal-700 text-white shadow-lg shadow-teal-700/30' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white border border-slate-200 dark:border-slate-800'"
                >
                    <Plus class="w-4 h-4" />
                    <span>Balcão Express (Entrega Imediata)</span>
                </button>
            </div>

            <!-- TAB 1: TODAY'S MOVEMENTS (ENTREGAS E DEVOLUÇÕES HOJE) -->
            <div v-if="activeTab === 'today'" class="space-y-4">
                <div v-if="todayReservations.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div
                        v-for="res in todayReservations"
                        :key="res.id"
                        class="p-5 rounded-3xl border transition shadow-lg dark:shadow-xl flex flex-col justify-between"
                        :class="{
                            'bg-rose-50/70 dark:bg-rose-950/30 border-rose-300 dark:border-rose-500/50': res.status === 'in_use',
                            'bg-brand-50/70 dark:bg-brand-950/30 border-brand-300 dark:border-brand-500/50': res.status === 'approved',
                            'bg-amber-50/70 dark:bg-amber-950/30 border-amber-300 dark:border-amber-500/50': res.status === 'pending',
                            'bg-emerald-50/70 dark:bg-emerald-950/20 border-emerald-300 dark:border-emerald-500/30': res.status === 'returned',
                        }"
                    >
                        <div>
                            <div class="flex items-start justify-between gap-2 mb-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-11 h-11 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center font-extrabold text-base text-slate-900 dark:text-white font-heading shadow-sm">
                                        {{ String(res.room.number).padStart(2, '0') }}
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-slate-900 dark:text-white text-base">{{ res.room.name || ('Sala ' + res.room.number) }}</h3>
                                        <p class="text-xs text-brand-600 dark:text-brand-400 font-medium">Prof. {{ res.user.name }}</p>
                                    </div>
                                </div>

                                <div>
                                    <span
                                        v-if="res.status === 'in_use'"
                                        class="px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/50 flex items-center"
                                    >
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse mr-1.5"></span>
                                        Chave com Prof.
                                    </span>
                                    <span
                                        v-else-if="res.status === 'approved'"
                                        class="px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase bg-brand-500/15 text-brand-700 dark:text-brand-300 border border-brand-500/50"
                                    >
                                        Aguardando Retirada
                                    </span>
                                    <span
                                        v-else-if="res.status === 'returned'"
                                        class="px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/50"
                                    >
                                        Devolvida
                                    </span>
                                    <span
                                        v-else-if="res.status === 'pending'"
                                        class="px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/50"
                                    >
                                        Pendente
                                    </span>
                                </div>
                            </div>

                            <!-- Overdue Alert -->
                            <div v-if="res.is_overdue" class="p-2.5 rounded-2xl bg-amber-500/15 dark:bg-amber-500/20 border border-amber-500/50 text-xs text-amber-800 dark:text-amber-300 font-bold mb-3 flex items-center space-x-2 animate-pulse">
                                <AlertTriangle class="w-4 h-4" />
                                <span>Atraso na devolução: +{{ res.overdue_minutes }} minutos além do horário da aula!</span>
                            </div>

                            <!-- Details -->
                            <div class="p-3 bg-white dark:bg-slate-950/70 rounded-2xl border border-slate-200 dark:border-slate-800 text-xs space-y-1 text-slate-700 dark:text-slate-300 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Horários:</span>
                                    <span class="font-bold text-slate-900 dark:text-white">{{ res.time_slots.map(s => s.period_number + 'º').join(', ') }} Horário(s)</span>
                                </div>
                                <div v-if="res.purpose" class="text-slate-600 dark:text-slate-400 italic">
                                    "{{ res.purpose }}"
                                </div>
                                <div v-if="res.user.phone" class="flex items-center text-slate-500 dark:text-slate-400 pt-1 border-t border-slate-100 dark:border-slate-800">
                                    <Phone class="w-3 h-3 mr-1 text-emerald-500" />
                                    <span>{{ res.user.phone }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- 1-CLICK ACTION BUTTONS -->
                        <div class="pt-4 flex items-center justify-end space-x-2 border-t border-slate-200 dark:border-slate-800/80 mt-3">
                            <!-- Dar Baixa de Saída (Entregar Chave) -->
                            <button
                                v-if="res.status === 'approved' || res.status === 'pending'"
                                @click="pickup(res.id)"
                                class="px-4 py-2 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-md shadow-brand-600/30 transition flex items-center space-x-1.5"
                            >
                                <Key class="w-3.5 h-3.5" />
                                <span>Dar Baixa de Saída (Entregar)</span>
                            </button>

                            <!-- Dar Baixa de Retorno (Receber Chave) -->
                            <button
                                v-if="res.status === 'in_use'"
                                @click="returnKey(res.id)"
                                class="px-4 py-2 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md shadow-emerald-600/30 transition flex items-center space-x-1.5"
                            >
                                <CheckCircle2 class="w-4 h-4" />
                                <span>Dar Baixa de Retorno (Receber)</span>
                            </button>

                            <button
                                v-if="res.status === 'pending'"
                                @click="openRejectModal(res.id)"
                                class="px-3 py-2 rounded-2xl bg-slate-100 dark:bg-slate-800 hover:bg-rose-100 dark:hover:bg-rose-950/60 border border-slate-200 dark:border-slate-700 hover:border-rose-300 dark:hover:border-rose-500/50 text-slate-600 dark:text-slate-400 hover:text-rose-700 dark:hover:text-rose-300 text-xs font-bold transition"
                            >
                                Recusar
                            </button>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-12 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 text-slate-500 dark:text-slate-400 text-xs shadow-sm">
                    Nenhuma movimentação de chave registrada para hoje.
                </div>
            </div>

            <!-- TAB 2: PENDING APPROVALS -->
            <div v-if="activeTab === 'pending'" class="space-y-4">
                <div v-if="pendingRequests.length > 0" class="space-y-3">
                    <div
                        v-for="res in pendingRequests"
                        :key="res.id"
                        class="bg-white dark:bg-slate-900 border border-amber-300 dark:border-amber-500/30 p-5 rounded-3xl shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-4 transition-colors duration-200"
                    >
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-600 dark:text-amber-400 border border-amber-500/40 flex items-center justify-center font-extrabold text-base font-heading shadow-sm">
                                {{ String(res.room.number).padStart(2, '0') }}
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white text-base">
                                    {{ res.room.name || ('Sala ' + res.room.number) }} • <span class="text-amber-600 dark:text-amber-400">Prof. {{ res.user.name }}</span>
                                </h3>
                                <div class="flex flex-wrap items-center gap-x-4 text-xs text-slate-500 dark:text-slate-400 mt-1">
                                    <span class="flex items-center text-slate-700 dark:text-slate-200">
                                        <Calendar class="w-3.5 h-3.5 mr-1 text-brand-600 dark:text-brand-400" />
                                        Data: {{ res.date }}
                                    </span>
                                    <span class="flex items-center text-brand-700 dark:text-brand-300">
                                        <Clock class="w-3.5 h-3.5 mr-1 text-brand-600 dark:text-brand-400" />
                                        {{ res.time_slots.map(s => s.period_number + 'º').join(', ') }} Horário(s)
                                    </span>
                                </div>
                                <p v-if="res.purpose" class="text-xs text-slate-600 dark:text-slate-300 italic mt-1.5 bg-slate-50 dark:bg-slate-950/70 p-2 rounded-xl border border-slate-200 dark:border-slate-800 inline-block">
                                    "{{ res.purpose }}"
                                </p>
                            </div>
                        </div>

                        <!-- 1-Click Approve / Reject -->
                        <div class="flex items-center space-x-2 self-end md:self-auto">
                            <button
                                @click="openRejectModal(res.id)"
                                class="px-3.5 py-2 rounded-2xl bg-slate-100 dark:bg-slate-800 hover:bg-rose-100 dark:hover:bg-rose-950 border border-slate-200 dark:border-slate-700 hover:border-rose-300 dark:hover:border-rose-600 text-slate-700 dark:text-slate-300 hover:text-rose-700 dark:hover:text-rose-300 text-xs font-bold transition flex items-center space-x-1"
                            >
                                <X class="w-4 h-4" />
                                <span>Recusar</span>
                            </button>

                            <button
                                @click="approve(res.id)"
                                class="px-4 py-2 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md shadow-emerald-700/30 transition flex items-center space-x-1"
                            >
                                <Check class="w-4 h-4" />
                                <span>Aprovar Reserva</span>
                            </button>

                            <button
                                @click="pickup(res.id)"
                                class="px-4 py-2 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-md shadow-brand-700/30 transition flex items-center space-x-1"
                            >
                                <Key class="w-3.5 h-3.5" />
                                <span>Aprovar & Entregar Já</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-12 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 text-slate-500 dark:text-slate-400 text-xs shadow-sm">
                    🎉 Nenhuma solicitação pendente no momento! Todas foram revisadas.
                </div>
            </div>

            <!-- TAB 3: BALCÃO EXPRESS (RETIRADA DIRETA NA PORTARIA) -->
            <div v-if="activeTab === 'express'" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 rounded-3xl shadow-xl max-w-2xl mx-auto space-y-5 transition-colors duration-200">
                <div class="flex items-center space-x-3 border-b border-slate-200 dark:border-slate-800 pb-4">
                    <div class="w-10 h-10 rounded-xl bg-brand-500/15 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                        <Key class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white font-heading">Saída Direta de Chave (Balcão Express)</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Entregar a chave na hora para o professor presente na portaria</p>
                    </div>
                </div>

                <form @submit.prevent="submitExpress" class="space-y-4 text-xs">
                    <!-- Teacher Select -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase mb-1 flex items-center">
                            <User class="w-3.5 h-3.5 mr-1 text-brand-600 dark:text-brand-400" />
                            Professor Solicitante
                        </label>
                        <select
                            v-model="expressForm.user_id"
                            required
                            class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 dark:text-white focus:ring-2 focus:ring-brand-500 transition"
                        >
                            <option value="" disabled>Selecione o Professor</option>
                            <option v-for="teacher in teachers" :key="teacher.id" :value="teacher.id">
                                {{ teacher.name }} ({{ teacher.email }})
                            </option>
                        </select>
                    </div>

                    <!-- Room Select -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase mb-1 flex items-center">
                            <Key class="w-3.5 h-3.5 mr-1 text-amber-500" />
                            Chave / Sala de Aula
                        </label>
                        <select
                            v-model="expressForm.room_id"
                            required
                            class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 dark:text-white focus:ring-2 focus:ring-brand-500 transition"
                        >
                            <option value="" disabled>Selecione a Sala (1 a 12)</option>
                            <option v-for="room in rooms" :key="room.id" :value="room.id">
                                Chave {{ String(room.number).padStart(2, '0') }} - {{ room.name }} ({{ room.projector_model }})
                            </option>
                        </select>
                    </div>

                    <!-- Time Slots Selection -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase mb-1.5 flex items-center">
                            <Clock class="w-3.5 h-3.5 mr-1 text-brand-600 dark:text-brand-400" />
                            Horários de Aula Hoje (07:00 às 16:10)
                        </label>
                        <div class="grid grid-cols-3 gap-2">
                            <button
                                v-for="slot in timeSlots"
                                :key="slot.id"
                                type="button"
                                @click="toggleExpressSlot(slot.id)"
                                class="p-2 rounded-xl border text-left transition text-[11px] shadow-sm"
                                :class="expressForm.time_slot_ids.includes(slot.id)
                                    ? 'bg-brand-500/20 border-brand-500 text-brand-900 dark:text-white ring-2 ring-brand-500 font-bold'
                                    : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'"
                            >
                                <div>{{ slot.period_number }}º Horário</div>
                                <div class="text-[10px] font-mono opacity-70">{{ slot.start_time.slice(0, 5) }} - {{ slot.end_time.slice(0, 5) }}</div>
                            </button>
                        </div>
                    </div>

                    <!-- Purpose -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase mb-1">
                            Motivo / Observação
                        </label>
                        <input
                            v-model="expressForm.purpose"
                            type="text"
                            placeholder="Ex: Aula de Física - Laboratório"
                            class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-900 dark:text-white focus:ring-2 focus:ring-brand-500"
                        />
                    </div>

                    <div class="pt-3 flex justify-end">
                        <button
                            type="submit"
                            :disabled="expressForm.processing || expressForm.time_slot_ids.length === 0"
                            class="px-6 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-brand-600 hover:from-emerald-500 hover:to-brand-500 text-white font-bold text-xs shadow-lg shadow-emerald-600/30 transition flex items-center space-x-2"
                        >
                            <Key class="w-4 h-4" />
                            <span>Confirmar Entrega de Chave</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Reject Modal -->
        <div v-if="rejectModalId" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
            <div @click="rejectModalId = null" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm"></div>
            <div class="relative w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-2xl text-slate-900 dark:text-slate-100 z-10 space-y-4 transition-colors duration-200">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Justificativa da Recusa (Opcional)</h3>
                <textarea
                    v-model="rejectNotes"
                    placeholder="Informe o motivo para o professor..."
                    class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl p-3 text-xs text-slate-900 dark:text-white h-24 focus:ring-2 focus:ring-rose-500"
                ></textarea>
                <div class="flex justify-end space-x-2">
                    <button @click="rejectModalId = null" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-300">
                        Cancelar
                    </button>
                    <button @click="confirmReject" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-xs font-bold text-white">
                        Confirmar Recusa
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
