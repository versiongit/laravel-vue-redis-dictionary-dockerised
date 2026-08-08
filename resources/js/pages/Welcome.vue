<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    canLogin?: boolean;
}>();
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
        <main class="max-w-5xl w-full mx-auto px-6 py-20 space-y-16">
            <!-- Hero Title -->
            <div class="text-center space-y-6 max-w-2xl mx-auto">
                <div class="inline-flex items-center space-x-2 px-3.5 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-semibold">
                    <span>⚡ Powered by Laravel & Vue.js</span>
                </div>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight text-white">
                    Search Any Word, <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Instantly & Precisely</span>
                </h1>
                <p class="text-slate-400 text-lg">
                    Fast dictionary search engine backed by real-time query performance metrics.
                </p>

                <!-- Action CTA Button -->
                <div class="pt-4 flex justify-center">
                    <Link v-if="$page.props.auth?.user" href="/dashboard" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-8 py-3.5 rounded-xl shadow-lg shadow-indigo-600/30 transition-all text-base">
                        Open Dashboard →
                    </Link>
                    <Link v-else href="/login" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-8 py-3.5 rounded-xl shadow-lg shadow-indigo-600/30 transition-all text-base">
                        Log in to Search →
                    </Link>
                </div>
            </div>

            <!-- Feature Highlights Cards -->
            <div class="grid md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-slate-900/40 p-6 space-y-3">
                    <div class="w-10 h-10 rounded-lg bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-xl">⚡</div>
                    <h3 class="font-bold text-white text-lg">Instant Lookup</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Search thousands of dictionary definitions with sub-millisecond query execution speeds.</p>
                </div>
                <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-slate-900/40 p-6 space-y-3">
                    <div class="w-10 h-10 rounded-lg bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-xl">📊</div>
                    <h3 class="font-bold text-white text-lg">Live Query Stats</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Track API execution times, response metrics, and request performance logs in real-time.</p>
                </div>
                <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-slate-900/40 p-6 space-y-3">
                    <div class="w-10 h-10 rounded-lg bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-xl">🔤</div>
                    <h3 class="font-bold text-white text-lg">Alphabet Browse</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Paginated alphabetical navigation through your entire dictionary word database.</p>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-sidebar-border/70 dark:border-sidebar-border py-6 text-center text-xs text-slate-500">
            DictVue • Built with Laravel, Vue.js & Tailwind CSS
        </footer>
    </div>
</template>