<script setup>
import { ref, watch, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { CheckCircle2, AlertTriangle, X } from 'lucide-vue-next';

const page = usePage();
const visible = ref(false);
const message = ref('');
const type = ref('success'); // 'success' | 'error'

const flash = computed(() => page.props.flash || {});

watch(
    flash,
    (newVal) => {
        if (newVal?.success) {
            message.value = newVal.success;
            type.value = 'success';
            visible.value = true;
            autoDismiss();
        } else if (newVal?.error) {
            message.value = newVal.error;
            type.value = 'error';
            visible.value = true;
            autoDismiss();
        }
    },
    { deep: true, immediate: true }
);

let timer = null;
const autoDismiss = () => {
    if (timer) clearTimeout(timer);
    timer = setTimeout(() => {
        visible.value = false;
    }, 5000);
};

const close = () => {
    visible.value = false;
};
</script>

<template>
    <transition
        enter-active-class="transform ease-out duration-300 transition"
        enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
        enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
        leave-active-class="transition ease-in duration-200"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="visible && message"
            class="fixed top-4 right-4 z-50 max-w-md w-full shadow-2xl rounded-2xl p-4 border backdrop-blur-lg flex items-start space-x-3 transition-all"
            :class="type === 'success' 
                ? 'bg-emerald-950/90 border-emerald-500/40 text-emerald-100' 
                : 'bg-rose-950/90 border-rose-500/40 text-rose-100'"
        >
            <div class="flex-shrink-0 mt-0.5">
                <CheckCircle2 v-if="type === 'success'" class="w-5 h-5 text-emerald-400" />
                <AlertTriangle v-else class="w-5 h-5 text-rose-400" />
            </div>
            <div class="flex-1 text-sm font-medium leading-5">
                {{ message }}
            </div>
            <button
                @click="close"
                class="flex-shrink-0 p-1 rounded-lg hover:bg-white/10 transition text-slate-400 hover:text-white"
            >
                <X class="w-4 h-4" />
            </button>
        </div>
    </transition>
</template>
