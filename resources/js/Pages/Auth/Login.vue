<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Key, Shield, User, Lock, Mail, ArrowRight, Sparkles, School } from 'lucide-vue-next';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};

const fillAndSubmit = (email, pass) => {
    form.email = email;
    form.password = pass;
    submit();
};
</script>

<template>
    <div class="min-h-screen bg-slate-950 text-slate-100 flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative overflow-hidden selection:bg-sky-500 selection:text-white">
        <Head title="Acesso ao Sistema de Chaves" />

        <!-- Background Ambient Glow -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-amber-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="sm:mx-auto sm:w-full sm:max-w-md relative z-10 px-4">
            <!-- Brand Logo -->
            <Link :href="route('key-tracker.index')" class="flex flex-col items-center group mb-6">
                <div class="w-14 h-14 rounded-3xl bg-gradient-to-tr from-sky-500 via-indigo-600 to-amber-500 p-0.5 shadow-xl shadow-sky-500/30 group-hover:scale-105 transition duration-300">
                    <div class="w-full h-full bg-slate-950 rounded-[22px] flex items-center justify-center">
                        <Key class="w-7 h-7 text-sky-400 group-hover:text-amber-300 transition" />
                    </div>
                </div>
                <h1 class="mt-4 text-2xl font-extrabold text-white font-heading tracking-tight">Cadê a chave?</h1>
                <p class="text-xs text-slate-400 font-medium mt-0.5">Reserva & Rastreamento Físico de Chaves Escolares</p>
            </Link>

            <!-- Card Box -->
            <div class="bg-slate-900/90 border border-slate-800 backdrop-blur-xl py-8 px-6 shadow-2xl rounded-3xl sm:px-10">
                <div v-if="status" class="mb-4 text-xs font-medium text-emerald-400 bg-emerald-950/60 p-3 rounded-2xl border border-emerald-500/40">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5 flex items-center">
                            <Mail class="w-3.5 h-3.5 mr-1 text-sky-400" />
                            Email Institucional
                        </label>
                        <input
                            id="email"
                            type="email"
                            v-model="form.email"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="seu.email@escola.edu.br"
                            class="w-full bg-slate-800/90 border border-slate-700 text-white rounded-2xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 placeholder-slate-500 transition"
                        />
                        <p v-if="form.errors.email" class="text-xs text-rose-400 mt-1 font-medium">{{ form.errors.email }}</p>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5 flex items-center">
                            <Lock class="w-3.5 h-3.5 mr-1 text-sky-400" />
                            Senha
                        </label>
                        <input
                            id="password"
                            type="password"
                            v-model="form.password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full bg-slate-800/90 border border-slate-700 text-white rounded-2xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 placeholder-slate-500 transition"
                        />
                        <p v-if="form.errors.password" class="text-xs text-rose-400 mt-1 font-medium">{{ form.errors.password }}</p>
                    </div>

                    <!-- Remember me -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center space-x-2 text-xs text-slate-400 cursor-pointer">
                            <input
                                type="checkbox"
                                v-model="form.remember"
                                class="rounded-lg bg-slate-800 border-slate-700 text-sky-500 focus:ring-sky-500"
                            />
                            <span>Lembrar de mim</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-sky-500 via-indigo-600 to-sky-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-sm shadow-xl shadow-sky-600/30 transition flex items-center justify-center space-x-2 disabled:opacity-50"
                        >
                            <span>{{ form.processing ? 'Entrando...' : 'Entrar no Sistema' }}</span>
                            <ArrowRight class="w-4 h-4" />
                        </button>
                    </div>
                </form>

                <!-- Quick Test Login Badges -->
                <div class="mt-6 pt-5 border-t border-slate-800">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 text-center mb-3">
                        ⚡ Acesso Rápido para Demonstração:
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <button
                            type="button"
                            @click="fillAndSubmit('prof.renan@escola.edu.br', 'senha123')"
                            class="p-2.5 rounded-2xl bg-slate-800/80 hover:bg-slate-700/80 border border-slate-700 hover:border-sky-500 text-left transition flex items-center space-x-2.5 group"
                        >
                            <div class="w-7 h-7 rounded-xl bg-sky-500/20 text-sky-400 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition">
                                <User class="w-3.5 h-3.5" />
                            </div>
                            <div class="truncate">
                                <div class="font-bold text-xs text-white truncate">Prof. Renan</div>
                                <div class="text-[10px] text-slate-400">Professor Solicitante</div>
                            </div>
                        </button>

                        <button
                            type="button"
                            @click="fillAndSubmit('admin@escola.edu.br', 'senha123')"
                            class="p-2.5 rounded-2xl bg-amber-950/40 hover:bg-amber-900/40 border border-amber-500/40 hover:border-amber-400 text-left transition flex items-center space-x-2.5 group"
                        >
                            <div class="w-7 h-7 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition">
                                <Shield class="w-3.5 h-3.5" />
                            </div>
                            <div class="truncate">
                                <div class="font-bold text-xs text-amber-200 truncate">Vice-Diretoria</div>
                                <div class="text-[10px] text-amber-400/80">Controle de Chaves</div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Footer back to live tracker -->
                <div class="mt-6 text-center">
                    <Link
                        :href="route('key-tracker.index')"
                        class="text-xs text-slate-400 hover:text-sky-300 font-medium transition"
                    >
                        ← Voltar para a tela "Onde está a Chave Agora?"
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
