<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps<{
    canResetPassword?: boolean;
    status?: string;
}>();

const form = useForm({
    email: 'test@test.com',
    password: 'DAy4k2%z1{=|',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Log in" />

    <div class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center p-6">
        <div class="w-full max-w-md space-y-6">
            <!-- Brand Logo Header -->
            <div class="text-center space-y-2">
                <Link href="/" class="inline-flex items-center space-x-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white shadow-md shadow-indigo-600/30">
                        📖
                    </div>
                    <span class="font-extrabold text-2xl tracking-tight text-white">DictVue</span>
                </Link>
                <h2 class="text-xl font-bold text-slate-200">Welcome back</h2>
                <p class="text-xs text-slate-400">Enter your credentials to access your dashboard</p>
            </div>

            <!-- Login Form Card -->
            <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-slate-900/60 p-8 shadow-2xl space-y-6">
                <div v-if="status" class="text-xs font-semibold text-emerald-400 bg-emerald-500/10 p-3 rounded-lg border border-emerald-500/20">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <!-- Email -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold uppercase tracking-wider text-slate-400">Email address</label>
                        <input 
                            type="email" 
                            v-model="form.email" 
                            required 
                            autofocus 
                            placeholder="name@example.com"
                            class="w-full bg-slate-900 border border-sidebar-border/70 dark:border-sidebar-border rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                        >
                        <span v-if="form.errors.email" class="text-xs text-rose-400">{{ form.errors.email }}</span>
                    </div>

                    <!-- Password -->
                    <div class="space-y-1.5">
                        <div class="flex justify-between items-center">
                            <label class="text-xs font-semibold uppercase tracking-wider text-slate-400">Password</label>
                            <Link v-if="canResetPassword" href="/forgot-password" class="text-xs text-indigo-400 hover:underline">
                                Forgot password?
                            </Link>
                        </div>
                        <input 
                            type="password" 
                            v-model="form.password" 
                            required 
                            placeholder="••••••••"
                            class="w-full bg-slate-900 border border-sidebar-border/70 dark:border-sidebar-border rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                        >
                        <span v-if="form.errors.password" class="text-xs text-rose-400">{{ form.errors.password }}</span>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl text-sm transition-all shadow-lg shadow-indigo-600/30 disabled:opacity-50"
                    >
                        Sign In →
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>