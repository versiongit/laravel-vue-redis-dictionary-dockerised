<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { ref, watchEffect } from 'vue';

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
  totalRequests: {
    type: Number,
    default: 0,
  },
  avgSpeed: {
    type: Number,
    default: 0,
  },
  queryLogs: {
    type: Array,
    default: () => [],
  },
});

const stats = ref([
    { label: 'Total Words', value: props.TotalWords.toLocaleString(), sub: 'Database Table `dictionary`', color: 'dark:text-white' },
    { label: 'Avg Query Speed', value: '1.42 ms', sub: '⚡ Real-time Latency', color: 'text-emerald-400' },
    { label: 'Search Requests', value: '3,842', sub: 'Total Logged Queries', color: 'text-indigo-400' },
]);

const queryLogs = ref([]);

watchEffect(() => {
    if (props.TotalWords !== undefined) {
        stats.value[0].value = props.TotalWords.toLocaleString();
    }
    if (props.avgSpeed !== undefined) {
        stats.value[1].value = `${props.avgSpeed} ms`;
    }
    if (props.totalRequests !== undefined) {
        stats.value[2].value = props.totalRequests.toLocaleString();
    }
    if (props.queryLogs && props.queryLogs.length > 0) {
        queryLogs.value = props.queryLogs as any;
    }
});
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
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border dark:bg-slate-900/40 p-6 flex flex-col justify-between"
                >
                    <span class="text-xs font-semibold uppercase tracking-wider dark:text-slate-400">{{ stat.label }}</span>
                    <div>
                        <div class="text-3xl font-black" :class="stat.color">{{ stat.value }}</div>
                        <div class="text-xs dark:text-slate-500 mt-1 font-mono">{{ stat.sub }}</div>
                    </div>
                </div>
            </div>

            <!-- Query Latency Log Table -->
            <div class="relative min-h-[40vh] flex-1 rounded-xl border border-sidebar-border/70 dark:border-sidebar-border dark:bg-slate-900/40 p-6 space-y-6">
                <div class="flex justify-between items-center border-b border-sidebar-border/70 pb-4">
                    <div>
                        <h3 class="text-lg font-bold dark:text-white">API Query Execution Logs</h3>
                        <p class="text-xs dark:text-slate-400">Live request execution metrics and latency monitoring</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md dark:bg-emerald-500/10 text-emerald-400 text-xs font-mono font-bold border border-emerald-500/20">
                        ● Stats Active
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <div v-if="!queryLogs.length" class="p-4 dark:text-slate-400 text-sm">
                        <p>Nothing to show. Start using the search bar to populate the logs.</p>
                    </div>
                    <table v-if="queryLogs.length" class="w-full text-left text-sm dark:text-slate-300">
                        <thead class="text-xs font-mono uppercase dark:text-slate-500 border-b border-sidebar-border/70">
                            <tr>
                                <th class="py-3 px-4">Timestamp</th>
                                <th class="py-3 px-4">Query</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Execution Speed</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sidebar-border/40 font-mono text-xs">
                            <tr v-for="(log, idx) in queryLogs" :key="idx" class="hover:bg-indigo-200/40 dark:hover:bg-slate-800/40">
                                <td class="py-3.5 px-4 text-slate-400">{{ log.time }}</td>
                                <td class="py-3.5 px-4 font-bold dark:text-white">{{ log.query }}</td>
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