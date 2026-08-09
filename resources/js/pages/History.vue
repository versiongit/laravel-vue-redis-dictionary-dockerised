<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'History',
        href: '/history',
    },
];

interface HistoryItem {
    id: number;
    query: string;
    execution_time: number;
    created_at: string;
}

interface PaginationData {
    data: HistoryItem[];
    current_page: number;
    last_page: number;
    total: number;
}

const props = defineProps<{
    history: PaginationData;
}>();
</script>

<template>
    <Head title="Search History" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 rounded-xl p-6">
            
            <div class="relative min-h-[40vh] flex-1 rounded-xl border border-sidebar-border/70 dark:border-sidebar-border dark:bg-slate-900/40 p-6 space-y-6">
                <div class="flex justify-between items-center border-b border-sidebar-border/70 pb-4">
                    <div>
                        <h3 class="text-lg font-bold dark:text-white">Your Search History</h3>
                        <p class="text-xs dark:text-slate-400">List of terms you have previously searched in the dictionary</p>
                    </div>
                    <span class="text-xs dark:text-slate-400 font-mono">Total: {{ props.history.total }} records</span>
                </div>

                <div v-if="!props.history.data.length" class="p-8 text-center text-sm dark:text-slate-400">
                    No search history found.
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left text-sm dark:text-slate-300">
                        <thead class="text-xs font-mono uppercase dark:text-slate-500 border-b border-sidebar-border/70">
                            <tr>
                                <th class="py-3 px-4">Search Query</th>
                                <th class="py-3 px-4">Execution Speed</th>
                                <th class="py-3 px-4 text-right">Time</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sidebar-border/40 font-mono text-xs">
                            <tr v-for="item in props.history.data" :key="item.id" class="hover:bg-indigo-200/40 dark:hover:bg-slate-800/40">
                                <td class="py-3.5 px-4 font-bold dark:text-white">{{ item.query }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-bold">
                                        {{ item.execution_time }} ms
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right dark:text-slate-400">{{ item.created_at }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Controls -->
                <div v-if="props.history.last_page > 1" class="flex justify-between items-center border-t border-sidebar-border/70 pt-4">
                    <Link 
                        v-if="props.history.current_page > 1"
                        :href="`/history?page=${props.history.current_page - 1}`" 
                        class="px-4 py-2 bg-slate-900 border border-sidebar-border/70 rounded-lg text-xs font-semibold text-slate-400"
                    >
                        ← Previous
                    </Link>
                    <span v-else class="px-4 py-2 opacity-0">← Previous</span>

                    <span class="text-xs font-mono text-slate-400">Page {{ props.history.current_page }} of {{ props.history.last_page }}</span>

                    <Link 
                        v-if="props.history.current_page < props.history.last_page"
                        :href="`/history?page=${props.history.current_page + 1}`" 
                        class="px-4 py-2 bg-slate-900 border border-sidebar-border/70 rounded-lg text-xs font-semibold text-white dark:hover:bg-slate-800"
                    >
                        Next →
                    </Link>
                    <span v-else class="px-4 py-2 opacity-0">Next →</span>
                </div>
            </div>
        </div>
    </AppLayout>
</template>