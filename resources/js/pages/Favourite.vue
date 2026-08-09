<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Favourite',
        href: '/favourite',
    },
];

interface FavouriteItem {
    id: number;
    word: string;
    meaning: string;
}

interface PaginationData {
    data: FavouriteItem[];
    current_page: number;
    last_page: number;
    total: number;
}

const props = defineProps<{
    favourites: PaginationData;
}>();
</script>

<template>
    <Head title="Favourite Words" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 rounded-xl p-6">
            
            <div class="flex justify-between items-center border-b border-sidebar-border/70 pb-4">
                <div>
                    <h3 class="text-lg font-bold text-white">Your Favourite Words</h3>
                    <p class="text-xs text-slate-400">Bookmarked dictionary words and definitions for quick reference</p>
                </div>
                <span class="text-xs text-slate-400 font-mono">Total: {{ props.favourites.total }} saved</span>
            </div>

            <div v-if="!props.favourites.data.length" class="p-8 text-center text-sm text-slate-400">
                You have not added any favourite words yet.
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div 
                    v-for="item in props.favourites.data" 
                    :key="item.id"
                    class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border dark:bg-slate-900/40 p-5 space-y-2"
                >
                    <h4 class="text-lg font-bold text-white capitalize">{{ item.word }}</h4>
                    <p class="text-slate-300 text-xs leading-relaxed">{{ item.meaning }}</p>
                </div>
            </div>

            <!-- Pagination Controls -->
            <div v-if="props.favourites.last_page > 1" class="flex justify-between items-center rounded-xl border border-sidebar-border/70 bg-slate-900/40 p-4 mt-6">
                <Link 
                    v-if="props.favourites.current_page > 1"
                    :href="`/favourite?page=${props.favourites.current_page - 1}`" 
                    class="px-4 py-2 bg-slate-900 border border-sidebar-border/70 rounded-lg text-xs font-semibold text-slate-400"
                >
                    ← Previous
                </Link>
                <span v-else class="px-4 py-2 opacity-0">← Previous</span>

                <span class="text-xs font-mono text-slate-400">Page {{ props.favourites.current_page }} of {{ props.favourites.last_page }}</span>

                <Link 
                    v-if="props.favourites.current_page < props.favourites.last_page"
                    :href="`/favourite?page=${props.favourites.current_page + 1}`" 
                    class="px-4 py-2 bg-slate-900 border border-sidebar-border/70 rounded-lg text-xs font-semibold text-white hover:bg-slate-800"
                >
                    Next →
                </Link>
                <span v-else class="px-4 py-2 opacity-0">Next →</span>
            </div>
        </div>
    </AppLayout>
</template>