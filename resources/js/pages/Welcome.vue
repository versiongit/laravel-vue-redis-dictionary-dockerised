<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps<{
    canLogin?: boolean;
}>();

const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
const searchQuery = ref('');
</script>

<template>
    <Head title="Welcome to DictVue" />

    <div class="min-h-screen bg-slate-950 text-slate-100 flex flex-col justify-between">
        <!-- Top Navbar -->
        <header class="border-b border-sidebar-border/70 dark:border-sidebar-border bg-slate-900/50 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white shadow-md shadow-indigo-600/30">
                        📖
                    </div>
                    <span class="font-extrabold text-lg tracking-tight text-white">DictVue</span>
                </div>

                <div class="flex items-center space-x-4">
                    <Link v-if="$page.props.auth?.user" href="/dashboard" class="text-sm font-semibold text-slate-300 hover:text-white transition-colors">
                        Dashboard →
                    </Link>
                    <template v-else>
                        <Link href="/login" class="text-sm font-semibold text-slate-300 hover:text-white transition-colors">
                            Log in
                        </Link>
                    </template>
                </div>
            </div>
        </header>

        <!-- Main Hero Section -->
        <main class="max-w-5xl w-full mx-auto px-6 py-16 space-y-12">
            <!-- Hero Title -->
            <div class="text-center space-y-4 max-w-2xl mx-auto">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-semibold">
                    <span>⚡ Powered by Laravel & Vue js</span>
                </div>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight text-white">
                    Search Any Word, <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Instantly & Precisely</span>
                </h1>
                <p class="text-slate-400 text-lg">
                    Fast dictionary search engine backed by real-time query performance metrics.
                </p>
            </div>

            <!-- Search Bar Box -->
            <div class="relative max-w-2xl mx-auto">
                <div class="relative flex items-center bg-slate-900 border border-sidebar-border/70 dark:border-sidebar-border rounded-xl p-2 shadow-2xl focus-within:border-indigo-500 transition-all">
                    <input 
                        type="text" 
                        v-model="searchQuery"
                        placeholder="Type a word (e.g., algorithm, vue, database)..."
                        class="w-full bg-transparent px-4 py-3 text-base text-white placeholder-slate-500 focus:outline-none"
                    >
                    <button class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-6 py-3 rounded-lg transition-all text-sm">
                        Search
                    </button>
                </div>
            </div>

            <!-- Alphabet Grid Section -->
            <div class="space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400 text-center">Browse by Alphabet</h3>
                <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-9 gap-3 max-w-3xl mx-auto">
                    <div 
                        v-for="letter in alphabet" 
                        :key="letter"
                        class="aspect-square rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-slate-900/60 hover:bg-indigo-600/20 hover:border-indigo-500/50 flex items-center justify-center font-bold text-slate-200 hover:text-indigo-400 cursor-pointer transition-all shadow-sm"
                    >
                        {{ letter }}
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-sidebar-border/70 dark:border-sidebar-border py-6 text-center text-xs text-slate-500">
            DictVue • Built with Laravel, Vue js & Tailwind CSS
        </footer>
    </div>
</template>