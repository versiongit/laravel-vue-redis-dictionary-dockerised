<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

interface HistoryItem {
    id: number;
    date: string;
    word: string;
    meaning: string;
}

const props = defineProps<{
    history: HistoryItem[];
    year: number;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Word of the Day History',
        href: '/word-of-the-day/history',
    },
];
</script>

<template>
    <Head :title="`Word of the Day History (${props.year})`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 rounded-xl p-6">
            <div class="flex justify-between items-center border-b border-sidebar-border/70 pb-4">
                <div>
                    <h2 class="text-2xl font-bold text-white">Word of the Day Archive ({{ props.year }})</h2>
                    <p class="text-xs text-slate-400 mt-1">All daily words generated during the current calendar year.</p>
                </div>
                <Link 
                    :href="route('dashboard')"
                    class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-500 transition-all"
                >
                    ← Back to Dashboard
                </Link>
            </div>

            <div v-if="props.history.length === 0" class="p-8 text-center text-sm text-slate-400">
                No words recorded for {{ props.year }} yet.
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div 
                    v-for="item in props.history" 
                    :key="item.id"
                    class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border dark:bg-slate-900/40 p-5 space-y-2"
                >
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-bold text-white capitalize">{{ item.word }}</h3>
                        <span class="text-xs font-mono text-indigo-400 bg-indigo-500/10 px-2 py-0.5 rounded border border-indigo-500/20">
                            {{ item.date }}
                        </span>
                    </div>
                    <p class="text-slate-300 text-xs leading-relaxed">{{ item.meaning }}</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>