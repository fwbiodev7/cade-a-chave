<script setup>
import { ref, computed, watch } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { 
    X, 
    Calendar, 
    Clock, 
    Key, 
    Check, 
    AlertCircle, 
    Sparkles, 
    BookOpen,
    Info,
    ChevronRight,
    Coffee,
    Utensils,
    Sun,
    Moon,
    SlidersHorizontal,
    RotateCcw,
    Star
} from 'lucide-vue-next';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const props = defineProps({
    show: Boolean,
    preSelectedRoomId: [Number, String],
    preSelectedDate: String,
    preSelectedSlotId: [Number, String],
    rooms: {
        type: Array,
        default: () => []
    },
    timeSlots: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(['close']);
const page = usePage();

const DEFAULT_TIME_SLOTS = [
    { id: 1, period_number: 1, label: '1º Horário (07:00 - 07:50)', start_time: '07:00:00', end_time: '07:50:00', shift: 'Manhã', section: 'morning_1' },
    { id: 2, period_number: 2, label: '2º Horário (07:50 - 08:40)', start_time: '07:50:00', end_time: '08:40:00', shift: 'Manhã', section: 'morning_1' },
    { id: 3, period_number: 3, label: '3º Horário (08:40 - 09:30)', start_time: '08:40:00', end_time: '09:30:00', shift: 'Manhã', section: 'morning_1' },
    { id: 4, period_number: 4, label: '4º Horário (09:50 - 10:40)', start_time: '09:50:00', end_time: '10:40:00', shift: 'Manhã', section: 'morning_2' },
    { id: 5, period_number: 5, label: '5º Horário (10:40 - 11:30)', start_time: '10:40:00', end_time: '11:30:00', shift: 'Manhã', section: 'morning_2' },
    { id: 6, period_number: 6, label: '6º Horário (12:30 - 13:20)', start_time: '12:30:00', end_time: '13:20:00', shift: 'Tarde', section: 'afternoon_1' },
    { id: 7, period_number: 7, label: '7º Horário (13:20 - 14:10)', start_time: '13:20:00', end_time: '14:10:00', shift: 'Tarde', section: 'afternoon_1' },
    { id: 8, period_number: 8, label: '8º Horário (14:10 - 15:00)', start_time: '14:10:00', end_time: '15:00:00', shift: 'Tarde', section: 'afternoon_1' },
    { id: 9, period_number: 9, label: '9º Horário (15:20 - 16:10)', start_time: '15:20:00', end_time: '16:10:00', shift: 'Tarde', section: 'afternoon_2' },
    { id: 10, period_number: 10, label: '10º Horário (18:30 - 19:20)', start_time: '18:30:00', end_time: '19:20:00', shift: 'Noite', section: 'night_1' },
    { id: 11, period_number: 11, label: '11º Horário (19:20 - 20:10)', start_time: '19:20:00', end_time: '20:10:00', shift: 'Noite', section: 'night_1' },
    { id: 12, period_number: 12, label: '12º Horário (20:25 - 21:15)', start_time: '20:25:00', end_time: '21:15:00', shift: 'Noite', section: 'night_2' },
    { id: 13, period_number: 13, label: '13º Horário (21:15 - 22:05)', start_time: '21:15:00', end_time: '22:05:00', shift: 'Noite', section: 'night_2' },
];

const effectiveRooms = computed(() => {
    if (props.rooms && props.rooms.length > 0) return props.rooms;
    if (page.props.rooms && page.props.rooms.length > 0) return page.props.rooms;
    return [];
});

const effectiveTimeSlots = computed(() => {
    if (props.timeSlots && props.timeSlots.length > 0) return props.timeSlots;
    if (page.props.timeSlots && page.props.timeSlots.length > 0) return page.props.timeSlots;
    return DEFAULT_TIME_SLOTS;
});

const todayStr = new Date().toISOString().split('T')[0];

const form = useForm({
    room_id: '',
    date: todayStr,
    time_slot_ids: [],
    purpose: '',
});

const showSlotPickerModal = ref(false);

watch(
    () => props.show,
    (val) => {
        if (val) {
            form.room_id = props.preSelectedRoomId || (effectiveRooms.value.length > 0 ? effectiveRooms.value[0].id : '');
            form.date = props.preSelectedDate || todayStr;
            if (props.preSelectedSlotId) {
                form.time_slot_ids = [Number(props.preSelectedSlotId)];
            } else {
                form.time_slot_ids = [];
            }
            form.purpose = '';
            form.clearErrors();
            showSlotPickerModal.value = false;
        }
    },
    { immediate: true }
);

const toggleSlot = (slotId) => {
    const id = Number(slotId);
    const index = form.time_slot_ids.indexOf(id);
    if (index > -1) {
        form.time_slot_ids.splice(index, 1);
    } else {
        form.time_slot_ids.push(id);
        form.time_slot_ids.sort((a, b) => {
            const slotA = effectiveTimeSlots.value.find(s => s.id === a);
            const slotB = effectiveTimeSlots.value.find(s => s.id === b);
            return (slotA?.period_number || 0) - (slotB?.period_number || 0);
        });
    }
};

const selectPreset = (type) => {
    if (type === 'morning') {
        form.time_slot_ids = effectiveTimeSlots.value
            .filter(s => s.period_number >= 1 && s.period_number <= 5)
            .map(s => s.id);
    } else if (type === 'afternoon') {
        form.time_slot_ids = effectiveTimeSlots.value
            .filter(s => s.period_number >= 6 && s.period_number <= 9)
            .map(s => s.id);
    } else if (type === 'night') {
        form.time_slot_ids = effectiveTimeSlots.value
            .filter(s => s.period_number >= 10 && s.period_number <= 13)
            .map(s => s.id);
    } else if (type === 'first_two') {
        form.time_slot_ids = effectiveTimeSlots.value
            .filter(s => s.period_number === 1 || s.period_number === 2)
            .map(s => s.id);
    } else if (type === 'clear') {
        form.time_slot_ids = [];
    }
};

const selectedRoom = computed(() => {
    return effectiveRooms.value.find(r => r.id === Number(form.room_id));
});

const selectedSlotsList = computed(() => {
    return effectiveTimeSlots.value
        .filter(s => form.time_slot_ids.includes(s.id))
        .sort((a, b) => (a.period_number || 0) - (b.period_number || 0));
});

const selectedSlotsSummary = computed(() => {
    if (form.time_slot_ids.length === 0) return 'Nenhum selecionado';
    return selectedSlotsList.value
        .map(s => `${s.period_number}º`)
        .join(', ') + ` (${form.time_slot_ids.length} horário${form.time_slot_ids.length > 1 ? 's' : ''})`;
});

// Manhã
const morningSlotsPart1 = computed(() => effectiveTimeSlots.value.filter(s => s.period_number >= 1 && s.period_number <= 3));
const morningSlotsPart2 = computed(() => effectiveTimeSlots.value.filter(s => s.period_number >= 4 && s.period_number <= 5));
// Tarde
const afternoonSlotsPart1 = computed(() => effectiveTimeSlots.value.filter(s => s.period_number >= 6 && s.period_number <= 8));
const afternoonSlotsPart2 = computed(() => effectiveTimeSlots.value.filter(s => s.period_number === 9));
// Noite
const nightSlotsPart1 = computed(() => effectiveTimeSlots.value.filter(s => s.period_number >= 10 && s.period_number <= 11));
const nightSlotsPart2 = computed(() => effectiveTimeSlots.value.filter(s => s.period_number >= 12 && s.period_number <= 13));

const submit = () => {
    form.post(route('reservations.store'), {
        preserveScroll: true,
        onSuccess: () => {
            emit('close');
        },
    });
};
</script>

<template>
    <!-- MAIN RESERVATION MODAL -->
    <div
        v-if="show"
        class="fixed inset-0 z-50 overflow-y-auto overflow-x-hidden flex items-center justify-center p-4 sm:p-6"
    >
        <!-- Backdrop -->
        <div
            @click="emit('close')"
            class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity"
        ></div>

        <!-- Modal Content -->
        <div
            class="relative w-full max-w-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-2xl overflow-hidden z-10 text-slate-900 dark:text-slate-100 transition-colors duration-200"
        >
            <!-- Header -->
            <div class="bg-gradient-to-r from-brand-600 via-teal-600 to-emerald-700 px-6 py-5 flex items-center justify-between text-white">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center backdrop-blur-md">
                        <ApplicationLogo class="w-8 h-8" />
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white font-heading">Nova Reserva de Chave</h3>
                        <p class="text-xs text-brand-100 font-medium">Selecione a sala, data e horários da aula (07:00 às 22:05)</p>
                    </div>
                </div>
                <button
                    @click="emit('close')"
                    class="p-2 rounded-xl text-white/80 hover:text-white hover:bg-white/15 transition"
                >
                    <X class="w-5 h-5" />
                </button>
            </div>

            <form @submit.prevent="submit" class="p-6 space-y-5">
                <!-- Date and Room Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Date Picker -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5 flex items-center">
                            <Calendar class="w-3.5 h-3.5 mr-1.5 text-brand-600 dark:text-brand-400" />
                            Data da Reserva
                        </label>
                        <input
                            v-model="form.date"
                            type="date"
                            :min="todayStr"
                            required
                            class="w-full bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition"
                        />
                        <p v-if="form.errors.date" class="text-xs text-rose-500 mt-1 font-medium">{{ form.errors.date }}</p>
                    </div>

                    <!-- Room Selector -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5 flex items-center">
                            <Key class="w-3.5 h-3.5 mr-1.5 text-amber-500" />
                            Sala / Chave (1 a 12)
                        </label>
                        <select
                            v-model="form.room_id"
                            required
                            class="w-full bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition"
                        >
                            <option value="" disabled>Selecione a Sala</option>
                            <option
                                v-for="room in effectiveRooms"
                                :key="room.id"
                                :value="room.id"
                            >
                                Chave {{ String(room.number).padStart(2, '0') }} - {{ room.name || ('Sala ' + room.number) }}
                            </option>
                        </select>
                        <p v-if="form.errors.room_id" class="text-xs text-rose-500 mt-1 font-medium">{{ form.errors.room_id }}</p>
                    </div>
                </div>

                <!-- Room info pill -->
                <div v-if="selectedRoom" class="p-3 bg-brand-50/70 dark:bg-slate-800/50 border border-brand-200 dark:border-slate-700/60 rounded-2xl flex items-start space-x-3 text-xs text-slate-700 dark:text-slate-300">
                    <Info class="w-4 h-4 text-brand-600 dark:text-brand-400 mt-0.5 flex-shrink-0" />
                    <div>
                        <span class="font-semibold text-slate-900 dark:text-white">Equipamento:</span> {{ selectedRoom.description }}
                        <span v-if="selectedRoom.projector_model" class="block text-slate-500 dark:text-slate-400 mt-0.5 font-mono text-[11px]">Projetor: {{ selectedRoom.projector_model }}</span>
                    </div>
                </div>

                <!-- Time Slot Picker Trigger & Preview -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider flex items-center">
                            <Clock class="w-3.5 h-3.5 mr-1.5 text-brand-600 dark:text-brand-400" />
                            Horários de Aula (07:00 às 22:05)
                        </label>
                        <span class="text-xs text-brand-600 dark:text-brand-400 font-semibold">
                            {{ selectedSlotsSummary }}
                        </span>
                    </div>

                    <!-- Trigger Button that opens Micro Modal -->
                    <button
                        type="button"
                        @click="showSlotPickerModal = true"
                        class="w-full text-left p-3.5 rounded-2xl border transition group flex items-center justify-between shadow-sm"
                        :class="form.time_slot_ids.length > 0 
                            ? 'bg-brand-50/50 dark:bg-slate-800/90 border-brand-500/50 hover:border-brand-500' 
                            : 'bg-slate-50 dark:bg-slate-800/50 border-dashed border-slate-300 dark:border-slate-700 hover:border-brand-500/60'"
                    >
                        <div class="flex-1 pr-2">
                            <div v-if="form.time_slot_ids.length === 0" class="flex items-center space-x-2.5 text-slate-500 dark:text-slate-400 group-hover:text-slate-800 dark:group-hover:text-slate-200">
                                <Clock class="w-4 h-4 text-brand-600 dark:text-brand-400" />
                                <span class="text-xs font-medium">Clique para abrir a grade e escolher os horários de aula...</span>
                            </div>
                            <div v-else class="flex flex-wrap gap-1.5">
                                <span
                                    v-for="slot in selectedSlotsList"
                                    :key="slot.id"
                                    class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-bold border"
                                    :class="slot.period_number >= 10 
                                        ? 'bg-indigo-500/15 text-indigo-800 dark:text-indigo-300 border-indigo-500/40' 
                                        : 'bg-brand-500/15 text-brand-800 dark:text-brand-300 border-brand-500/40'"
                                >
                                    {{ slot.period_number }}º Horário ({{ slot.start_time.slice(0, 5) }} - {{ slot.end_time.slice(0, 5) }})
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center space-x-1.5 text-brand-700 dark:text-brand-400 text-xs font-bold bg-brand-500/10 px-3 py-1.5 rounded-xl border border-brand-500/20 group-hover:bg-brand-500/20 transition flex-shrink-0">
                            <SlidersHorizontal class="w-3.5 h-3.5" />
                            <span>{{ form.time_slot_ids.length > 0 ? 'Alterar' : 'Escolher' }}</span>
                        </div>
                    </button>
                    <p v-if="form.errors.time_slot_ids" class="text-xs text-rose-500 mt-1.5 font-medium">{{ form.errors.time_slot_ids }}</p>
                </div>

                <!-- Purpose / Subject -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5 flex items-center">
                        <BookOpen class="w-3.5 h-3.5 mr-1.5 text-emerald-600 dark:text-emerald-400" />
                        Disciplina / Assunto da Aula (Opcional)
                    </label>
                    <input
                        v-model="form.purpose"
                        type="text"
                        placeholder="Ex: Geografia - 9º Ano B (Apresentação Slides)"
                        class="w-full bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 placeholder-slate-400 dark:placeholder-slate-500 transition"
                    />
                </div>

                <!-- Action Buttons -->
                <div class="pt-3 flex items-center justify-end space-x-3 border-t border-slate-200 dark:border-slate-800">
                    <button
                        type="button"
                        @click="emit('close')"
                        class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-medium transition"
                    >
                        Cancelar
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing || form.time_slot_ids.length === 0"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-brand-600 to-teal-700 hover:from-brand-500 hover:to-teal-600 text-white font-semibold text-sm shadow-lg shadow-brand-600/30 disabled:opacity-50 disabled:cursor-not-allowed transition flex items-center space-x-2"
                    >
                        <Sparkles class="w-4 h-4" />
                        <span>{{ form.processing ? 'Enviando...' : 'Confirmar Reserva' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MICRO MODAL: TIME SLOT PICKER (07:00 A 22:05 COM INTERVALOS) -->
    <div
        v-if="showSlotPickerModal"
        class="fixed inset-0 z-[60] overflow-y-auto flex items-center justify-center p-3 sm:p-5"
    >
        <!-- Micro Modal Backdrop -->
        <div
            @click="showSlotPickerModal = false"
            class="fixed inset-0 bg-slate-950/85 backdrop-blur-md transition-opacity"
        ></div>

        <!-- Micro Modal Dialog -->
        <div
            class="relative w-full max-w-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 rounded-3xl shadow-2xl overflow-hidden z-10 text-slate-900 dark:text-slate-100 flex flex-col max-h-[90vh] transition-colors duration-200"
        >
            <!-- Micro Modal Header -->
            <div class="bg-gradient-to-r from-slate-100 via-brand-50 to-slate-100 dark:from-slate-900 dark:via-brand-950/60 dark:to-slate-900 px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-xl bg-brand-500/15 text-brand-600 dark:text-brand-400 flex items-center justify-center border border-brand-500/30">
                        <Clock class="w-4 h-4" />
                    </div>
                    <div>
                        <h4 class="text-base font-bold text-slate-900 dark:text-white font-heading">Escolha os Horários de Aula</h4>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">7:00 às 22:05 • Manhã, Tarde e Noite</p>
                    </div>
                </div>

                <button
                    @click="showSlotPickerModal = false"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-slate-800 transition"
                >
                    <X class="w-4 h-4" />
                </button>
            </div>

            <!-- Quick Presets Toolbar -->
            <div class="bg-slate-50 dark:bg-slate-950/70 px-5 py-2.5 border-b border-slate-200 dark:border-slate-800 flex items-center gap-1.5 overflow-x-auto text-[11px]">
                <span class="text-slate-500 dark:text-slate-400 font-semibold mr-1 flex-shrink-0">Atalhos:</span>
                <button
                    type="button"
                    @click="selectPreset('morning')"
                    class="px-2.5 py-1 rounded-lg bg-white dark:bg-slate-800 hover:bg-brand-500/20 text-slate-700 dark:text-slate-300 hover:text-brand-700 dark:hover:text-brand-300 border border-slate-200 dark:border-slate-700 transition flex items-center space-x-1 whitespace-nowrap shadow-sm"
                >
                    <Sun class="w-3 h-3 text-amber-500" />
                    <span>Manhã (1º-5º)</span>
                </button>
                <button
                    type="button"
                    @click="selectPreset('afternoon')"
                    class="px-2.5 py-1 rounded-lg bg-white dark:bg-slate-800 hover:bg-teal-500/20 text-slate-700 dark:text-slate-300 hover:text-teal-700 dark:hover:text-teal-300 border border-slate-200 dark:border-slate-700 transition flex items-center space-x-1 whitespace-nowrap shadow-sm"
                >
                    <Moon class="w-3 h-3 text-teal-600 dark:text-teal-400" />
                    <span>Tarde (6º-9º)</span>
                </button>
                <button
                    type="button"
                    @click="selectPreset('night')"
                    class="px-2.5 py-1 rounded-lg bg-white dark:bg-slate-800 hover:bg-indigo-500/20 text-slate-700 dark:text-slate-300 hover:text-indigo-700 dark:hover:text-indigo-300 border border-slate-200 dark:border-slate-700 transition flex items-center space-x-1 whitespace-nowrap shadow-sm"
                >
                    <Star class="w-3 h-3 text-indigo-500" />
                    <span>Noite (10º-13º)</span>
                </button>
                <button
                    type="button"
                    @click="selectPreset('first_two')"
                    class="px-2.5 py-1 rounded-lg bg-white dark:bg-slate-800 hover:bg-emerald-500/20 text-slate-700 dark:text-slate-300 hover:text-emerald-700 dark:hover:text-emerald-300 border border-slate-200 dark:border-slate-700 transition whitespace-nowrap shadow-sm"
                >
                    1º e 2º
                </button>
                <button
                    v-if="form.time_slot_ids.length > 0"
                    type="button"
                    @click="selectPreset('clear')"
                    class="px-2.5 py-1 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-700 dark:text-rose-300 border border-rose-500/30 transition flex items-center space-x-1 whitespace-nowrap ml-auto"
                >
                    <RotateCcw class="w-3 h-3" />
                    <span>Limpar</span>
                </button>
            </div>

            <!-- Modal Body: Slots & Interval Badges -->
            <div class="p-5 overflow-y-auto space-y-3.5 flex-1 custom-scrollbar">
                
                <!-- SECTION 1: MANHÃ - 1º, 2º e 3º Horários -->
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400/90 mb-2 flex items-center">
                        <Sun class="w-3.5 h-3.5 mr-1.5 text-amber-500" />
                        <span>Manhã • 1ª Etapa (07:00 às 09:30)</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <button
                            v-for="slot in morningSlotsPart1"
                            :key="slot.id"
                            type="button"
                            @click="toggleSlot(slot.id)"
                            class="p-2.5 rounded-2xl border text-left transition relative overflow-hidden flex flex-col justify-between shadow-sm"
                            :class="form.time_slot_ids.includes(slot.id)
                                ? 'bg-brand-500/20 border-brand-500 text-brand-950 dark:text-white ring-2 ring-brand-500'
                                : 'bg-slate-50 dark:bg-slate-800/70 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                        >
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs" :class="form.time_slot_ids.includes(slot.id) ? 'text-brand-700 dark:text-brand-300' : 'text-slate-800 dark:text-slate-200'">
                                    {{ slot.period_number }}º Horário
                                </span>
                                <div v-if="form.time_slot_ids.includes(slot.id)" class="w-4 h-4 rounded-full bg-brand-600 text-white flex items-center justify-center">
                                    <Check class="w-3 h-3" />
                                </div>
                            </div>
                            <span class="text-[11px] font-mono mt-1" :class="form.time_slot_ids.includes(slot.id) ? 'text-brand-800 dark:text-brand-200 font-semibold' : 'text-slate-500 dark:text-slate-400'">
                                {{ slot.start_time.slice(0, 5) }} - {{ slot.end_time.slice(0, 5) }}
                            </span>
                        </button>
                    </div>
                </div>

                <!-- INTERVAL 1: RECREIO / INTERVALO DA MANHÃ -->
                <div class="p-2.5 rounded-2xl bg-amber-500/10 dark:bg-amber-950/30 border border-amber-500/40 flex items-center justify-between text-xs text-amber-800 dark:text-amber-300 shadow-sm">
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 rounded-lg bg-amber-500/20 flex items-center justify-center">
                            <Coffee class="w-3.5 h-3.5 text-amber-500" />
                        </div>
                        <span class="font-bold text-[11px] uppercase tracking-wider">Intervalo da Manhã (Recreio)</span>
                    </div>
                    <span class="font-mono text-[11px] font-extrabold bg-amber-500/20 px-2 py-0.5 rounded-md text-amber-900 dark:text-amber-200">
                        09:30 - 09:50 (20 min)
                    </span>
                </div>

                <!-- SECTION 2: MANHÃ - 4º e 5º Horários -->
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400/90 mb-2 flex items-center">
                        <Sun class="w-3.5 h-3.5 mr-1.5 text-amber-500" />
                        <span>Manhã • 2ª Etapa (09:50 às 11:30)</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button
                            v-for="slot in morningSlotsPart2"
                            :key="slot.id"
                            type="button"
                            @click="toggleSlot(slot.id)"
                            class="p-2.5 rounded-2xl border text-left transition relative overflow-hidden flex flex-col justify-between shadow-sm"
                            :class="form.time_slot_ids.includes(slot.id)
                                ? 'bg-brand-500/20 border-brand-500 text-brand-950 dark:text-white ring-2 ring-brand-500'
                                : 'bg-slate-50 dark:bg-slate-800/70 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                        >
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs" :class="form.time_slot_ids.includes(slot.id) ? 'text-brand-700 dark:text-brand-300' : 'text-slate-800 dark:text-slate-200'">
                                    {{ slot.period_number }}º Horário
                                </span>
                                <div v-if="form.time_slot_ids.includes(slot.id)" class="w-4 h-4 rounded-full bg-brand-600 text-white flex items-center justify-center">
                                    <Check class="w-3 h-3" />
                                </div>
                            </div>
                            <span class="text-[11px] font-mono mt-1" :class="form.time_slot_ids.includes(slot.id) ? 'text-brand-800 dark:text-brand-200 font-semibold' : 'text-slate-500 dark:text-slate-400'">
                                {{ slot.start_time.slice(0, 5) }} - {{ slot.end_time.slice(0, 5) }}
                            </span>
                        </button>
                    </div>
                </div>

                <!-- INTERVAL 2: ALMOÇO -->
                <div class="p-2.5 rounded-2xl bg-emerald-500/10 dark:bg-emerald-950/30 border border-emerald-500/40 flex items-center justify-between text-xs text-emerald-800 dark:text-emerald-300 shadow-sm">
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 rounded-lg bg-emerald-500/20 flex items-center justify-center">
                            <Utensils class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" />
                        </div>
                        <span class="font-bold text-[11px] uppercase tracking-wider">Intervalo de Almoço</span>
                    </div>
                    <span class="font-mono text-[11px] font-extrabold bg-emerald-500/20 px-2 py-0.5 rounded-md text-emerald-900 dark:text-emerald-200">
                        11:30 - 12:30 (1 hora)
                    </span>
                </div>

                <!-- SECTION 3: TARDE - 6º, 7º e 8º Horários -->
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-teal-700 dark:text-teal-400/90 mb-2 flex items-center">
                        <Moon class="w-3.5 h-3.5 mr-1.5 text-teal-600" />
                        <span>Tarde • 1ª Etapa (12:30 às 15:00)</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <button
                            v-for="slot in afternoonSlotsPart1"
                            :key="slot.id"
                            type="button"
                            @click="toggleSlot(slot.id)"
                            class="p-2.5 rounded-2xl border text-left transition relative overflow-hidden flex flex-col justify-between shadow-sm"
                            :class="form.time_slot_ids.includes(slot.id)
                                ? 'bg-teal-500/20 border-teal-500 text-teal-950 dark:text-white ring-2 ring-teal-500'
                                : 'bg-slate-50 dark:bg-slate-800/70 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                        >
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs" :class="form.time_slot_ids.includes(slot.id) ? 'text-teal-700 dark:text-teal-300' : 'text-slate-800 dark:text-slate-200'">
                                    {{ slot.period_number }}º Horário
                                </span>
                                <div v-if="form.time_slot_ids.includes(slot.id)" class="w-4 h-4 rounded-full bg-teal-600 text-white flex items-center justify-center">
                                    <Check class="w-3 h-3" />
                                </div>
                            </div>
                            <span class="text-[11px] font-mono mt-1" :class="form.time_slot_ids.includes(slot.id) ? 'text-teal-800 dark:text-teal-200 font-semibold' : 'text-slate-500 dark:text-slate-400'">
                                {{ slot.start_time.slice(0, 5) }} - {{ slot.end_time.slice(0, 5) }}
                            </span>
                        </button>
                    </div>
                </div>

                <!-- INTERVAL 3: INTERVALO DA TARDE -->
                <div class="p-2.5 rounded-2xl bg-amber-500/10 dark:bg-amber-950/30 border border-amber-500/40 flex items-center justify-between text-xs text-amber-800 dark:text-amber-300 shadow-sm">
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 rounded-lg bg-amber-500/20 flex items-center justify-center">
                            <Coffee class="w-3.5 h-3.5 text-amber-500" />
                        </div>
                        <span class="font-bold text-[11px] uppercase tracking-wider">Intervalo da Tarde</span>
                    </div>
                    <span class="font-mono text-[11px] font-extrabold bg-amber-500/20 px-2 py-0.5 rounded-md text-amber-900 dark:text-amber-200">
                        15:00 - 15:20 (20 min)
                    </span>
                </div>

                <!-- SECTION 4: TARDE - 9º Horário -->
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-teal-700 dark:text-teal-400/90 mb-2 flex items-center">
                        <Moon class="w-3.5 h-3.5 mr-1.5 text-teal-600" />
                        <span>Tarde • 2ª Etapa (15:20 às 16:10)</span>
                    </div>
                    <div class="grid grid-cols-1 gap-2">
                        <button
                            v-for="slot in afternoonSlotsPart2"
                            :key="slot.id"
                            type="button"
                            @click="toggleSlot(slot.id)"
                            class="p-2.5 rounded-2xl border text-left transition relative overflow-hidden flex items-center justify-between shadow-sm"
                            :class="form.time_slot_ids.includes(slot.id)
                                ? 'bg-teal-500/20 border-teal-500 text-teal-950 dark:text-white ring-2 ring-teal-500'
                                : 'bg-slate-50 dark:bg-slate-800/70 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                        >
                            <div class="flex items-center space-x-3">
                                <span class="font-bold text-xs" :class="form.time_slot_ids.includes(slot.id) ? 'text-teal-700 dark:text-teal-300' : 'text-slate-800 dark:text-slate-200'">
                                    {{ slot.period_number }}º Horário (Fim do Turno Diurno)
                                </span>
                                <span class="text-[11px] font-mono" :class="form.time_slot_ids.includes(slot.id) ? 'text-teal-800 dark:text-teal-200 font-semibold' : 'text-slate-500 dark:text-slate-400'">
                                    {{ slot.start_time.slice(0, 5) }} - {{ slot.end_time.slice(0, 5) }}
                                </span>
                            </div>
                            <div v-if="form.time_slot_ids.includes(slot.id)" class="w-4 h-4 rounded-full bg-teal-600 text-white flex items-center justify-center">
                                <Check class="w-3 h-3" />
                            </div>
                        </button>
                    </div>
                </div>

                <!-- ═══════════ SEPARADOR TURNO NOTURNO ═══════════ -->
                <div class="relative py-2">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-indigo-300 dark:border-indigo-700/60"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-indigo-500/15 text-indigo-700 dark:text-indigo-300 border border-indigo-500/40 flex items-center space-x-1.5">
                            <Star class="w-3 h-3" />
                            <span>Turno Noturno</span>
                            <Star class="w-3 h-3" />
                        </span>
                    </div>
                </div>

                <!-- SECTION 5: NOITE - 10º e 11º Horários (1ª Etapa) -->
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-indigo-700 dark:text-indigo-400/90 mb-2 flex items-center">
                        <Star class="w-3.5 h-3.5 mr-1.5 text-indigo-500" />
                        <span>Noite • 1ª Etapa (18:30 às 20:10)</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button
                            v-for="slot in nightSlotsPart1"
                            :key="slot.id"
                            type="button"
                            @click="toggleSlot(slot.id)"
                            class="p-2.5 rounded-2xl border text-left transition relative overflow-hidden flex flex-col justify-between shadow-sm"
                            :class="form.time_slot_ids.includes(slot.id)
                                ? 'bg-indigo-500/20 border-indigo-500 text-indigo-950 dark:text-white ring-2 ring-indigo-500'
                                : 'bg-slate-50 dark:bg-slate-800/70 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                        >
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs" :class="form.time_slot_ids.includes(slot.id) ? 'text-indigo-700 dark:text-indigo-300' : 'text-slate-800 dark:text-slate-200'">
                                    {{ slot.period_number }}º Horário
                                </span>
                                <div v-if="form.time_slot_ids.includes(slot.id)" class="w-4 h-4 rounded-full bg-indigo-600 text-white flex items-center justify-center">
                                    <Check class="w-3 h-3" />
                                </div>
                            </div>
                            <span class="text-[11px] font-mono mt-1" :class="form.time_slot_ids.includes(slot.id) ? 'text-indigo-800 dark:text-indigo-200 font-semibold' : 'text-slate-500 dark:text-slate-400'">
                                {{ slot.start_time.slice(0, 5) }} - {{ slot.end_time.slice(0, 5) }}
                            </span>
                        </button>
                    </div>
                </div>

                <!-- INTERVAL 4: INTERVALO DA NOITE -->
                <div class="p-2.5 rounded-2xl bg-indigo-500/10 dark:bg-indigo-950/30 border border-indigo-500/40 flex items-center justify-between text-xs text-indigo-800 dark:text-indigo-300 shadow-sm">
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 rounded-lg bg-indigo-500/20 flex items-center justify-center">
                            <Coffee class="w-3.5 h-3.5 text-indigo-500" />
                        </div>
                        <span class="font-bold text-[11px] uppercase tracking-wider">Intervalo da Noite</span>
                    </div>
                    <span class="font-mono text-[11px] font-extrabold bg-indigo-500/20 px-2 py-0.5 rounded-md text-indigo-900 dark:text-indigo-200">
                        20:10 - 20:25 (15 min)
                    </span>
                </div>

                <!-- SECTION 6: NOITE - 12º e 13º Horários (2ª Etapa) -->
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-indigo-700 dark:text-indigo-400/90 mb-2 flex items-center">
                        <Star class="w-3.5 h-3.5 mr-1.5 text-indigo-500" />
                        <span>Noite • 2ª Etapa (20:25 às 22:05)</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button
                            v-for="slot in nightSlotsPart2"
                            :key="slot.id"
                            type="button"
                            @click="toggleSlot(slot.id)"
                            class="p-2.5 rounded-2xl border text-left transition relative overflow-hidden flex flex-col justify-between shadow-sm"
                            :class="form.time_slot_ids.includes(slot.id)
                                ? 'bg-indigo-500/20 border-indigo-500 text-indigo-950 dark:text-white ring-2 ring-indigo-500'
                                : 'bg-slate-50 dark:bg-slate-800/70 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                        >
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs" :class="form.time_slot_ids.includes(slot.id) ? 'text-indigo-700 dark:text-indigo-300' : 'text-slate-800 dark:text-slate-200'">
                                    {{ slot.period_number }}º Horário
                                    <span v-if="slot.period_number === 13" class="text-[10px] opacity-70">(Último)</span>
                                </span>
                                <div v-if="form.time_slot_ids.includes(slot.id)" class="w-4 h-4 rounded-full bg-indigo-600 text-white flex items-center justify-center">
                                    <Check class="w-3 h-3" />
                                </div>
                            </div>
                            <span class="text-[11px] font-mono mt-1" :class="form.time_slot_ids.includes(slot.id) ? 'text-indigo-800 dark:text-indigo-200 font-semibold' : 'text-slate-500 dark:text-slate-400'">
                                {{ slot.start_time.slice(0, 5) }} - {{ slot.end_time.slice(0, 5) }}
                            </span>
                        </button>
                    </div>
                </div>

            </div>

            <!-- Micro Modal Footer -->
            <div class="p-4 bg-slate-50 dark:bg-slate-950 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between transition-colors duration-200">
                <div class="text-xs">
                    <span class="text-slate-500 dark:text-slate-400">Selecionados: </span>
                    <span class="font-bold text-brand-600 dark:text-brand-400">{{ form.time_slot_ids.length }} horário(s)</span>
                </div>

                <button
                    type="button"
                    @click="showSlotPickerModal = false"
                    class="px-5 py-2 rounded-xl bg-gradient-to-r from-brand-600 to-teal-700 hover:from-brand-500 hover:to-teal-600 text-white font-bold text-xs shadow-lg shadow-brand-600/30 transition flex items-center space-x-1.5"
                >
                    <Check class="w-4 h-4" />
                    <span>Concluir Seleção</span>
                </button>
            </div>
        </div>
    </div>
</template>
