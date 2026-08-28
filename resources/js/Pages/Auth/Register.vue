<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { User, Mail, Lock, Phone } from 'lucide-vue-next';

const form = useForm({
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Criar Conta" />

        <div class="mb-5">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white font-heading">Criar Nova Conta</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Cadastre-se como professor para solicitar reservas de chaves</p>
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5 flex items-center">
                    <User class="w-3.5 h-3.5 mr-1 text-brand-600 dark:text-brand-400" />
                    Nome Completo
                </label>
                <TextInput
                    id="name"
                    type="text"
                    class="w-full"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Ex: Prof. Carlos Eduardo"
                />
                <InputError class="mt-1.5" :message="form.errors.name" />
            </div>

            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5 flex items-center">
                    <Mail class="w-3.5 h-3.5 mr-1 text-brand-600 dark:text-brand-400" />
                    Email Institucional
                </label>
                <TextInput
                    id="email"
                    type="email"
                    class="w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                    placeholder="seu.email@escola.edu.br"
                />
                <InputError class="mt-1.5" :message="form.errors.email" />
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5 flex items-center">
                    <Phone class="w-3.5 h-3.5 mr-1 text-brand-600 dark:text-brand-400" />
                    Telefone / WhatsApp (Opcional)
                </label>
                <TextInput
                    id="phone"
                    type="tel"
                    class="w-full"
                    v-model="form.phone"
                    placeholder="(11) 98765-4321"
                />
                <InputError class="mt-1.5" :message="form.errors.phone" />
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5 flex items-center">
                    <Lock class="w-3.5 h-3.5 mr-1 text-brand-600 dark:text-brand-400" />
                    Senha
                </label>
                <TextInput
                    id="password"
                    type="password"
                    class="w-full"
                    v-model="form.password"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                />
                <InputError class="mt-1.5" :message="form.errors.password" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5 flex items-center">
                    <Lock class="w-3.5 h-3.5 mr-1 text-brand-600 dark:text-brand-400" />
                    Confirmar Senha
                </label>
                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="w-full"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                />
                <InputError
                    class="mt-1.5"
                    :message="form.errors.password_confirmation"
                />
            </div>

            <div class="pt-2 flex items-center justify-between">
                <Link
                    :href="route('login')"
                    class="text-xs text-brand-600 dark:text-brand-400 hover:underline font-semibold"
                >
                    Já possui conta? Entrar
                </Link>

                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Cadastrar
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
