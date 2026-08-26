<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import NewReservationModal from '@/Components/NewReservationModal.vue';
import { 
    Calendar, 
    ChevronLeft, 
    ChevronRight, 
    Clock, 
    Key, 
    Plus, 
    User, 
    Check, 
    AlertCircle, 
    Tv, 
    Info, 
    LayoutGrid, 
    List,
    Sparkles,
    CheckCircle2
} from 'lucide-vue-next';

const props = defineProps({
    selectedDate: String,
    formattedDate: String,
    isToday: Boolean,
    isPast: Boolean,
    rooms: {
        type: Array,
        default: () => []
    },
    timeSlots: {
        type: Array,
        default: () => []
    },
    matrix: {
        type: Object,
        default: () => ({})
    },
    reservationsList: {
        type: Array,
        default: () => []
    }
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user);
const isAdmin = computed(() => authUser.value?.role === 'admin');

const currentDate = ref(props.selectedDate);
const viewMode = ref('matrix'); // 'matrix' | 'list'

// Modal state
const showModal = ref(false);
const modalRoomId = ref('');
const modalSlotId = ref('');

// Cell detail modal
const selectedCellDetail = ref(null);

const changeDate = (newDateStr) => {
    currentDate.value = newDateStr;
    router.get(route('reservations.index'), { date: newDateStr }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const goToRelativeDate = (offsetDays) => {
    const d = new Date(props.selectedDate + 'T00:00:00');
    d.setDate(d.getDate() + offsetDays);
    const dateStr = d.toISOString().split('T')[0];
    changeDate(dateStr);
};

const goToToday = () => {
    const today = new Date().toISOString().split('T')[0];
    changeDate(today);
};

// Handle clicking on a slot cell
const handleCellClick = (room, slot, cellData) => {
    if (!cellData) {
        // Empty slot: Open booking modal
        modalRoomId.value = room.id;
        modalSlotId.value = slot.id;
        showModal.value = true;
    } else {
        // Show detail
        selectedCellDetail.value = {
            room,
            slot,
            ...cellData,
        };
    }
};

const getStatusBadge = (status) => {
    switch (status) {
        case 'pending':
            return { label: 'Aguardando Aprovação', bg: 'bg-amber-500/20 text-amber-300 border-amber-500/40', dot: 'bg-amber-400' };
        case 'approved':
            return { label: 'Reserva Aprovada', bg: 'bg-sky-500/20 text-sky-300 border-sky-500/40', dot: 'bg-sky-400' };
        case 'in_use':
            return { label: 'Chave Retirada (Em Uso)', bg: 'bg-rose-500/20 text-rose-300 border-rose-500/40', dot: 'bg-rose-500 animate-pulse' };
        case 'returned':
            return { label: 'Concluída / Devolvida', bg: 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40', dot: 'bg-emerald-400' };
        default:
            return { label: status, bg: 'bg-slate-800 text-slate-300 border-slate-700', dot: 'bg-slate-400' };
    }
};
</script>

<template>
    <AppLayout>
        <Head :title="`Grade de Reservas - ${formattedDate}`" />

        <div class="space-y-6">
            <!-- Top Controls Bar -->
            <div class="bg-slate-900 border border-slate-800 p-5 rounded-3xl shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-4">
                <!-- Date Navigation -->
                <div class="flex items-center space-x-2">
                    <button
                        @click="goToRelativeDate(-1)"
                        class="p-2.5 rounded-2xl bg-slate-800 border border-slate-700 hover:bg-slate-700 text-slate-300 transition"
                        title="Dia Anterior"
                    >
                        <ChevronLeft class="w-4 h-4" />
                    </button>

                    <button
                        @click="goToToday"
                        class="px-3.5 py-2 rounded-2xl text-xs font-bold transition border"
                        :class="isToday ? 'bg-sky-500 text-white border-sky-400 shadow-md shadow-sky-600/30' : 'bg-slate-800 border-slate-700 text-slate-300 hover:bg-slate-700'"
                    >
                        Hoje
                    </button>

                    <button
                        @click="goToRelativeDate(1)"
                        class="p-2.5 rounded-2xl bg-slate-800 border border-slate-700 hover:bg-slate-700 text-slate-300 transition"
                        title="Próximo Dia"
                    >
                        <ChevronRight class="w-4 h-4" />
                    </button>

                    <div class="relative">
                        <input
                            type="date"
                            :value="selectedDate"
                            @change="changeDate($event.target.value)"
                            class="bg-slate-800/90 border border-slate-700 text-white rounded-2xl px-3.5 py-2 text-xs font-semibold focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition"
                        />
                    </div>
                </div>

                <!-- Center Date Display -->
                <div class="text-left md:text-center">
                    <h2 class="text-lg sm:text-xl font-extrabold text-white font-heading capitalize flex items-center md:justify-center">
                        <Calendar class="w-5 h-5 mr-2 text-sky-400" />
                        <span>{{ formattedDate }}</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Matriz de 12 Salas de Aula e 9 Horários de 50 minutos
                    </p>
                </div>

                <!-- Right Actions (View mode & New booking) -->
                <div class="flex items-center space-x-2">
                    <div class="bg-slate-800 p-1 rounded-2xl border border-slate-700 flex items-center">
                        <button
                            @click="viewMode = 'matrix'"
                            class="p-2 rounded-xl text-xs font-semibold transition"
                            :class="viewMode === 'matrix' ? 'bg-sky-500 text-white shadow-sm' : 'text-slate-400 hover:text-slate-200'"
                            title="Visualização em Matriz"
                        >
                            <LayoutGrid class="w-4 h-4" />
                        </button>
                        <button
                            @click="viewMode = 'list'"
                            class="p-2 rounded-xl text-xs font-semibold transition"
                            :class="viewMode === 'list' ? 'bg-sky-500 text-white shadow-sm' : 'text-slate-400 hover:text-slate-200'"
                            title="Visualização em Lista"
                        >
                            <List class="w-4 h-4" />
                        </button>
                    </div>

                    <button
                        v-if="authUser"
                        @click="handleCellClick({ id: '' }, { id: '' }, null)"
                        class="px-4 py-2.5 rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-sky-600/30 transition flex items-center space-x-1.5"
                    >
                        <Plus class="w-4 h-4" />
                        <span class="hidden sm:inline">Reservar Horário</span>
                    </button>
                </div>
            </div>

            <!-- Color Code Legend -->
            <div class="flex items-center flex-wrap gap-2.5 bg-slate-900/60 border border-slate-800 p-3.5 rounded-2xl text-xs">
                <span class="font-bold text-slate-400 uppercase tracking-wider text-[11px] mr-1">Legenda:</span>
                
                <div class="flex items-center space-x-1.5 bg-amber-500/10 border border-amber-500/30 px-2.5 py-1 rounded-xl text-amber-300">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                    <span>Aguardando Aprovação</span>
                </div>

                <div class="flex items-center space-x-1.5 bg-sky-500/10 border border-sky-500/30 px-2.5 py-1 rounded-xl text-sky-300">
                    <span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span>
                    <span>Reserva Aprovada</span>
                </div>

                <div class="flex items-center space-x-1.5 bg-rose-500/10 border border-rose-500/30 px-2.5 py-1 rounded-xl text-rose-300">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                    <span>Chave Retirada (Em Uso)</span>
                </div>

                <div class="flex items-center space-x-1.5 bg-emerald-500/10 border border-emerald-500/30 px-2.5 py-1 rounded-xl text-emerald-300">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                    <span>Concluída / Devolvida</span>
                </div>

                <div class="flex items-center space-x-1.5 bg-slate-800/80 border border-slate-700/80 px-2.5 py-1 rounded-xl text-slate-400">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span>
                    <span>Livre / Disponível</span>
                </div>
            </div>

            <!-- VIEW 1: INTERACTIVE MATRIX TABLE -->
            <div v-if="viewMode === 'matrix'" class="bg-slate-900 border border-slate-800 rounded-3xl shadow-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[950px]">
                        <thead>
                            <tr class="bg-slate-950/80 border-b border-slate-800 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                <th class="p-3.5 sticky left-0 z-20 bg-slate-950/95 w-44 border-r border-slate-800 shadow-md">
                                    <div class="flex items-center space-x-1.5">
                                        <Key class="w-4 h-4 text-amber-400" />
                                        <span>Sala / Chave</span>
                                    </div>
                                </th>
                                <th
                                    v-for="slot in timeSlots"
                                    :key="slot.id"
                                    class="p-3 text-center border-r border-slate-800/60 last:border-r-0 min-w-[100px]"
                                >
                                    <div class="font-bold text-slate-200">{{ slot.period_number }}º Horário</div>
                                    <div class="text-[10px] font-mono text-slate-400 font-normal mt-0.5">
                                        {{ slot.start_time.slice(0, 5) }} - {{ slot.end_time.slice(0, 5) }}
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60 text-xs">
                            <tr
                                v-for="room in rooms"
                                :key="room.id"
                                class="hover:bg-slate-800/30 transition group"
                            >
                                <!-- Room Header Cell (Sticky left) -->
                                <td class="p-3.5 sticky left-0 z-10 bg-slate-900/95 group-hover:bg-slate-850 border-r border-slate-800 shadow-md">
                                    <div class="flex items-center space-x-2.5">
                                        <span class="w-7 h-7 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center font-extrabold text-xs text-sky-400 font-heading">
                                            {{ String(room.number).padStart(2, '0') }}
                                        </span>
                                        <div class="truncate">
                                            <div class="font-bold text-white truncate text-xs">{{ room.name || ('Sala ' + room.number) }}</div>
                                            <div class="text-[10px] text-slate-400 truncate">{{ room.projector_model || 'Projetor' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <!-- 9 Time Slots Cells -->
                                <td
                                    v-for="slot in timeSlots"
                                    :key="slot.id"
                                    class="p-1.5 border-r border-slate-800/40 last:border-r-0 text-center relative"
                                >
                                    <!-- OCCUPIED CELL -->
                                    <button
                                        v-if="matrix[room.id] && matrix[room.id][slot.id]"
                                        @click="handleCellClick(room, slot, matrix[room.id][slot.id])"
                                        class="w-full h-14 rounded-xl p-1.5 flex flex-col justify-between text-left transition border shadow-sm group/cell relative overflow-hidden"
                                        :class="{
                                            'bg-rose-950/70 border-rose-500/50 hover:border-rose-400 text-rose-100': matrix[room.id][slot.id].status === 'in_use',
                                            'bg-sky-950/70 border-sky-500/50 hover:border-sky-400 text-sky-100': matrix[room.id][slot.id].status === 'approved',
                                            'bg-amber-950/70 border-amber-500/50 hover:border-amber-400 text-amber-100': matrix[room.id][slot.id].status === 'pending',
                                            'bg-emerald-950/70 border-emerald-500/50 hover:border-emerald-400 text-emerald-100': matrix[room.id][slot.id].status === 'returned',
                                        }"
                                    >
                                        <div class="flex items-center justify-between">
                                            <span 
                                                class="w-1.5 h-1.5 rounded-full"
                                                :class="{
                                                    'bg-rose-400 animate-pulse': matrix[room.id][slot.id].status === 'in_use',
                                                    'bg-sky-400': matrix[room.id][slot.id].status === 'approved',
                                                    'bg-amber-400': matrix[room.id][slot.id].status === 'pending',
                                                    'bg-emerald-400': matrix[room.id][slot.id].status === 'returned',
                                                }"
                                            ></span>
                                            <span class="text-[9px] uppercase font-bold tracking-wider opacity-80">
                                                {{ matrix[room.id][slot.id].status === 'in_use' ? 'Em Uso' : matrix[room.id][slot.id].status }}
                                            </span>
                                        </div>
                                        <div class="font-extrabold text-[11px] leading-tight truncate">
                                            {{ matrix[room.id][slot.id].teacher_name }}
                                        </div>
                                        <div class="text-[9px] text-slate-300 truncate">
                                            {{ matrix[room.id][slot.id].purpose || 'Aula Regular' }}
                                        </div>
                                    </button>

                                    <!-- EMPTY CELL (CLICK TO BOOK) -->
                                    <button
                                        v-else
                                        @click="handleCellClick(room, slot, null)"
                                        class="w-full h-14 rounded-xl border border-dashed border-slate-800/80 hover:border-sky-500/60 bg-slate-950/40 hover:bg-sky-500/10 transition flex items-center justify-center text-slate-600 hover:text-sky-400 group/btn"
                                        title="Clique para reservar este horário"
                                    >
                                        <Plus class="w-4 h-4 group-hover/btn:scale-125 transition" />
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- VIEW 2: MOBILE LIST VIEW -->
            <div v-else class="space-y-4">
                <div
                    v-for="room in rooms"
                    :key="room.id"
                    class="bg-slate-900 border border-slate-800 p-5 rounded-3xl shadow-xl space-y-3"
                >
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-xl bg-sky-500/20 text-sky-400 font-extrabold flex items-center justify-center font-heading">
                                {{ String(room.number).padStart(2, '0') }}
                            </div>
                            <div>
                                <h3 class="font-bold text-white text-sm">{{ room.name || ('Sala ' + room.number) }}</h3>
                                <p class="text-xs text-slate-400">{{ room.projector_model }}</p>
                            </div>
                        </div>

                        <button
                            @click="handleCellClick(room, timeSlots[0], null)"
                            class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-sky-600 text-xs font-semibold text-white border border-slate-700 flex items-center space-x-1"
                        >
                            <Plus class="w-3.5 h-3.5" />
                            <span>Reservar</span>
                        </button>
                    </div>

                    <!-- Room's 9 slots on this date -->
                    <div class="grid grid-cols-3 gap-2">
                        <div
                            v-for="slot in timeSlots"
                            :key="slot.id"
                            class="p-2.5 rounded-xl border text-xs"
                            :class="matrix[room.id] && matrix[room.id][slot.id]
                                ? (matrix[room.id][slot.id].status === 'in_use' ? 'bg-rose-950/60 border-rose-500/50 text-rose-200' : 'bg-sky-950/60 border-sky-500/50 text-sky-200')
                                : 'bg-slate-950/50 border-slate-800 text-slate-400'"
                        >
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-[11px]">{{ slot.period_number }}º Horário</span>
                                <span class="text-[10px] font-mono text-slate-400">{{ slot.start_time.slice(0, 5) }}</span>
                            </div>

                            <div v-if="matrix[room.id] && matrix[room.id][slot.id]" class="font-bold truncate text-[11px] text-white">
                                {{ matrix[room.id][slot.id].teacher_name }}
                            </div>
                            <div v-else class="text-[11px] text-slate-500 italic">
                                Livre
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slot Detail Popover Modal -->
        <div
            v-if="selectedCellDetail"
            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
        >
            <div @click="selectedCellDetail = null" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm"></div>
            
            <div class="relative w-full max-w-md bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-2xl text-slate-100 z-10 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-xl bg-sky-500/20 text-sky-400 font-bold flex items-center justify-center">
                            {{ selectedCellDetail.room.number }}
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-sm">{{ selectedCellDetail.room.name }}</h4>
                            <p class="text-xs text-slate-400">{{ selectedCellDetail.slot.label }}</p>
                        </div>
                    </div>
                    <span 
                        class="px-2.5 py-1 rounded-full text-xs font-bold border"
                        :class="getStatusBadge(selectedCellDetail.status).bg"
                    >
                        {{ getStatusBadge(selectedCellDetail.status).label }}
                    </span>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-950 border border-slate-800">
                        <span class="text-slate-400">Professor(a):</span>
                        <span class="font-bold text-white">{{ selectedCellDetail.teacher_name }}</span>
                    </div>

                    <div v-if="selectedCellDetail.purpose" class="p-2.5 rounded-xl bg-slate-950 border border-slate-800">
                        <span class="text-slate-400 block mb-1">Assunto / Conteúdo:</span>
                        <span class="text-slate-200">{{ selectedCellDetail.purpose }}</span>
                    </div>

                    <div v-if="selectedCellDetail.picked_up_at" class="flex items-center justify-between p-2.5 rounded-xl bg-slate-950 border border-slate-800">
                        <span class="text-slate-400">Hora de Retirada:</span>
                        <span class="font-mono text-sky-300 font-bold">{{ selectedCellDetail.picked_up_at }}</span>
                    </div>

                    <div v-if="selectedCellDetail.returned_at" class="flex items-center justify-between p-2.5 rounded-xl bg-slate-950 border border-slate-800">
                        <span class="text-slate-400">Hora de Devolução:</span>
                        <span class="font-mono text-emerald-300 font-bold">{{ selectedCellDetail.returned_at }}</span>
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button
                        @click="selectedCellDetail = null"
                        class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-bold text-white transition"
                    >
                        Fechar
                    </button>
                </div>
            </div>
        </div>

        <!-- New Reservation Modal -->
        <NewReservationModal
            :show="showModal"
            :preSelectedRoomId="modalRoomId"
            :preSelectedDate="selectedDate"
            :preSelectedSlotId="modalSlotId"
            @close="showModal = false"
            :rooms="rooms"
            :timeSlots="timeSlots"
        />
    </AppLayout>
</template>
