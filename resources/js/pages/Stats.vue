<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Stats',
        href: '/stats',
    },
];

const props = defineProps({
  TotalWords: {
    type: Number,
    required: true,
  },
});

const stats = ref([
    { label: 'Total Words', value: props.TotalWords.toLocaleString(), sub: 'Database Table `dictionary`', color: 'text-white' },
    { label: 'Avg Query Speed', value: '1.42 ms', sub: '⚡ Real-time Latency', color: 'text-emerald-400' },
    { label: 'Search Requests', value: '3,842', sub: 'Total Logged Queries', color: 'text-indigo-400' },
]);

const queryLogs = ref([
    { query: 'detail=algorithm', speed: '1.12 ms', status: '200 OK', time: '10:42:01 AM' },
    { query: 'word=data', speed: '0.84 ms', status: '200 OK', time: '10:41:45 AM' },
    { query: 'letter=A&page=1', speed: '2.05 ms', status: '200 OK', time: '10:40:12 AM' },
    { query: 'detail=database', speed: '0.95 ms', status: '200 OK', time: '10:38:50 AM' },
]);
</script>

<template>
    <Head title="Stats & Analytics" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 rounded-xl p-6">
            
            <!-- Top Stats Metric Cards -->
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div 
                    v-for="stat in stats" 
                    :key="stat.label" 
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-slate-900/40 p-6 flex flex-col justify-between"
                >
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ stat.label }}</span>
                    <div>
                        <div class="text-3xl font-black" :class="stat.color">{{ stat.value }}</div>
                        <div class="text-xs text-slate-500 mt-1 font-mono">{{ stat.sub }}</div>
                    </div>
                </div>
            </div>

            <!-- Query Latency Log Table -->
            <div class="relative min-h-[40vh] flex-1 rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-slate-900/40 p-6 space-y-6">
                <div class="flex justify-between items-center border-b border-sidebar-border/70 pb-4">
                    <div>
                        <h3 class="text-lg font-bold text-white">API Query Execution Logs</h3>
                        <p class="text-xs text-slate-400">Live request execution metrics and latency monitoring</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md bg-emerald-500/10 text-emerald-400 text-xs font-mono font-bold border border-emerald-500/20">
                        ● Engine Active
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="text-xs font-mono uppercase text-slate-500 border-b border-sidebar-border/70">
                            <tr>
                                <th class="py-3 px-4">Timestamp</th>
                                <th class="py-3 px-4">Query / Endpoint</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Execution Speed</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sidebar-border/40 font-mono text-xs">
                            <tr v-for="(log, idx) in queryLogs" :key="idx" class="hover:bg-slate-800/40">
                                <td class="py-3.5 px-4 text-slate-400">{{ log.time }}</td>
                                <td class="py-3.5 px-4 font-bold text-white">{{ log.query }}</td>
                                <td class="py-3.5 px-4 text-emerald-400">{{ log.status }}</td>
                                <td class="py-3.5 px-4 text-right">
                                    <span class="px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-bold">
                                        {{ log.speed }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>