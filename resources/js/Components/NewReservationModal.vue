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
    Info
} from 'lucide-vue-next';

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

const todayStr = new Date().toISOString().split('T')[0];

const form = useForm({
    room_id: '',
    date: todayStr,
    time_slot_ids: [],
    purpose: '',
});

watch(
    () => props.show,
    (val) => {
        if (val) {
            form.room_id = props.preSelectedRoomId || (props.rooms.length > 0 ? props.rooms[0].id : '');
            form.date = props.preSelectedDate || todayStr;
            if (props.preSelectedSlotId) {
                form.time_slot_ids = [Number(props.preSelectedSlotId)];
            } else {
                form.time_slot_ids = [];
            }
            form.purpose = '';
            form.clearErrors();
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
            const slotA = props.timeSlots.find(s => s.id === a);
            const slotB = props.timeSlots.find(s => s.id === b);
            return (slotA?.period_number || 0) - (slotB?.period_number || 0);
        });
    }
};

const selectedRoom = computed(() => {
    return props.rooms.find(r => r.id === Number(form.room_id));
});

const selectedSlotsSummary = computed(() => {
    if (form.time_slot_ids.length === 0) return 'Nenhum selecionado';
    return props.timeSlots
        .filter(s => form.time_slot_ids.includes(s.id))
        .map(s => `${s.period_number}º`)
        .join(', ') + ' horário(s)';
});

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
            class="relative w-full max-w-xl bg-slate-900 border border-slate-800 rounded-3xl shadow-2xl overflow-hidden z-10 text-slate-100"
        >
            <!-- Header -->
            <div class="bg-gradient-to-r from-sky-600 via-indigo-600 to-sky-700 px-6 py-5 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center backdrop-blur-md">
                        <Key class="w-5 h-5 text-white" />
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white font-heading">Nova Reserva de Chave</h3>
                        <p class="text-xs text-sky-100 font-medium">Selecione a sala, data e horários da aula</p>
                    </div>
                </div>
                <button
                    @click="emit('close')"
                    class="p-2 rounded-xl text-white/80 hover:text-white hover:bg-white/10 transition"
                >
                    <X class="w-5 h-5" />
                </button>
            </div>

            <form @submit.prevent="submit" class="p-6 space-y-5">
                <!-- Date and Room Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Date Picker -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5 flex items-center">
                            <Calendar class="w-3.5 h-3.5 mr-1.5 text-sky-400" />
                            Data da Reserva
                        </label>
                        <input
                            v-model="form.date"
                            type="date"
                            :min="todayStr"
                            required
                            class="w-full bg-slate-800/90 border border-slate-700 text-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition"
                        />
                        <p v-if="form.errors.date" class="text-xs text-rose-400 mt-1 font-medium">{{ form.errors.date }}</p>
                    </div>

                    <!-- Room Selector -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5 flex items-center">
                            <Key class="w-3.5 h-3.5 mr-1.5 text-amber-400" />
                            Sala / Chave (1 a 12)
                        </label>
                        <select
                            v-model="form.room_id"
                            required
                            class="w-full bg-slate-800/90 border border-slate-700 text-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition"
                        >
                            <option value="" disabled>Selecione a Sala</option>
                            <option
                                v-for="room in rooms"
                                :key="room.id"
                                :value="room.id"
                            >
                                Chave {{ String(room.number).padStart(2, '0') }} - {{ room.name || ('Sala ' + room.number) }}
                            </option>
                        </select>
                        <p v-if="form.errors.room_id" class="text-xs text-rose-400 mt-1 font-medium">{{ form.errors.room_id }}</p>
                    </div>
                </div>

                <!-- Room info pill -->
                <div v-if="selectedRoom" class="p-3 bg-slate-800/50 border border-slate-700/60 rounded-2xl flex items-start space-x-3 text-xs text-slate-300">
                    <Info class="w-4 h-4 text-sky-400 mt-0.5 flex-shrink-0" />
                    <div>
                        <span class="font-semibold text-white">Equipamento:</span> {{ selectedRoom.description }}
                        <span v-if="selectedRoom.projector_model" class="block text-slate-400 mt-0.5 font-mono text-[11px]">Projetor: {{ selectedRoom.projector_model }}</span>
                    </div>
                </div>

                <!-- Time Slot Multi-Selector -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider flex items-center">
                            <Clock class="w-3.5 h-3.5 mr-1.5 text-indigo-400" />
                            Horários de Aula (50 min cada)
                        </label>
                        <span class="text-xs text-sky-400 font-medium">
                            {{ selectedSlotsSummary }}
                        </span>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <button
                            v-for="slot in timeSlots"
                            :key="slot.id"
                            type="button"
                            @click="toggleSlot(slot.id)"
                            class="p-2.5 rounded-xl border text-left transition relative overflow-hidden flex flex-col justify-between"
                            :class="form.time_slot_ids.includes(slot.id)
                                ? 'bg-sky-600/30 border-sky-500 text-white shadow-lg shadow-sky-950/50 ring-1 ring-sky-400'
                                : 'bg-slate-800/60 border-slate-700 text-slate-400 hover:bg-slate-800 hover:text-slate-200'"
                        >
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs font-heading" :class="form.time_slot_ids.includes(slot.id) ? 'text-sky-300' : 'text-slate-300'">
                                    {{ slot.period_number }}º Horário
                                </span>
                                <Check v-if="form.time_slot_ids.includes(slot.id)" class="w-3.5 h-3.5 text-sky-400" />
                            </div>
                            <span class="text-[11px] font-mono mt-1" :class="form.time_slot_ids.includes(slot.id) ? 'text-sky-200' : 'text-slate-400'">
                                {{ slot.start_time.slice(0, 5) }} - {{ slot.end_time.slice(0, 5) }}
                            </span>
                        </button>
                    </div>
                    <p v-if="form.errors.time_slot_ids" class="text-xs text-rose-400 mt-1.5 font-medium">{{ form.errors.time_slot_ids }}</p>
                </div>

                <!-- Purpose / Subject -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5 flex items-center">
                        <BookOpen class="w-3.5 h-3.5 mr-1.5 text-emerald-400" />
                        Disciplina / Assunto da Aula (Opcional)
                    </label>
                    <input
                        v-model="form.purpose"
                        type="text"
                        placeholder="Ex: Geografia - 9º Ano B (Apresentação Slides)"
                        class="w-full bg-slate-800/90 border border-slate-700 text-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 placeholder-slate-500 transition"
                    />
                </div>

                <!-- Action Buttons -->
                <div class="pt-3 flex items-center justify-end space-x-3 border-t border-slate-800">
                    <button
                        type="button"
                        @click="emit('close')"
                        class="px-4 py-2.5 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800 text-sm font-medium transition"
                    >
                        Cancelar
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing || form.time_slot_ids.length === 0"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-semibold text-sm shadow-lg shadow-sky-600/30 disabled:opacity-50 disabled:cursor-not-allowed transition flex items-center space-x-2"
                    >
                        <Sparkles class="w-4 h-4" />
                        <span>{{ form.processing ? 'Enviando...' : 'Confirmar Reserva' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
