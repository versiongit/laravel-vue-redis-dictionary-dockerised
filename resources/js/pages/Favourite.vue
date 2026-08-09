<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import { Star } from 'lucide-vue-next';
import { ref } from 'vue';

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

const expandedWordIds = ref<number[]>([]);
const selectedWordForModal = ref<FavouriteItem | null>(null);

const toggleExpandWord = (id: number, event?: Event) => {
    if (event) event.stopPropagation();
    if (expandedWordIds.value.includes(id)) {
        expandedWordIds.value = expandedWordIds.value.filter((item) => item !== id);
    } else {
        expandedWordIds.value.push(id);
    }
};

const openWordModal = (item: FavouriteItem) => {
    selectedWordForModal.value = item;
};

const closeWordModal = () => {
    selectedWordForModal.value = null;
};

const removeFavourite = async (wordId: number, event?: Event) => {
    if (event) event.stopPropagation();
    try {
        await axios.post('/favourite/toggle', { dictionary_id: wordId });
        router.reload({ only: ['favourites'] });
        if (selectedWordForModal.value && selectedWordForModal.value.id === wordId) {
            closeWordModal();
        }
    } catch (error) {
        console.error('Failed to remove favourite:', error);
    }
};
</script>

<template>
    <Head title="Favourite Words" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 rounded-xl p-6">
            <div class="flex items-center justify-between border-b border-sidebar-border/70 pb-4">
                <div>
                    <h3 class="text-lg font-bold dark:text-white">Your Favourite Words</h3>
                    <p class="text-xs dark:text-slate-400">Bookmarked dictionary words and definitions for quick reference</p>
                </div>
                <span class="font-mono text-xs dark:text-slate-400">Total: {{ props.favourites.total }} saved</span>
            </div>

            <div v-if="!props.favourites.data.length" class="p-8 text-center text-sm text-slate-400">
                You have not added any favourite words yet.
            </div>

            <div v-else class="grid cursor-pointer grid-cols-1 gap-4 md:grid-cols-2">
                <div
                    v-for="item in props.favourites.data"
                    :key="item.id"
                    @click="openWordModal(item)"
                    class="group relative space-y-2 rounded-xl border border-sidebar-border/70 p-5 transition-all dark:border-sidebar-border dark:bg-slate-900/40 dark:hover:border-indigo-500/50"
                >
                    <div class="flex items-start justify-between gap-2">
                        <h4 class="text-lg font-bold dark:text-white capitalize">{{ item.word }}</h4>
                        <button
                            type="button"
                            @click.stop="removeFavourite(item.id, $event)"
                            class="rounded-lg p-1 text-amber-400 transition-colors dark:hover:text-slate-400"
                            title="Remove from Favourites"
                        >
                            <Star class="h-5 w-5 fill-amber-400 text-amber-400" />
                        </button>
                    </div>
                    <p class="text-xs leading-relaxed dark:text-slate-300">
                        {{ expandedWordIds.includes(item.id) || item.meaning.length <= 150 ? item.meaning : item.meaning.slice(0, 150) + '...' }}
                        <button
                            v-if="item.meaning.length > 150"
                            @click.stop="toggleExpandWord(item.id, $event)"
                            class="ml-1 font-semibold text-indigo-400 underline transition-colors hover:text-indigo-300 focus:outline-none"
                        >
                            {{ expandedWordIds.includes(item.id) ? 'Read less' : 'Read more' }}
                        </button>
                    </p>
                </div>
            </div>

            <!-- Full Word View Modal -->
            <div
                v-if="selectedWordForModal"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
                @click.self="closeWordModal"
            >
                <div class="relative max-h-[85vh] w-full max-w-2xl space-y-4 overflow-y-auto rounded-xl border border-sidebar-border/70 bg-white p-6 shadow-2xl dark:border-sidebar-border dark:bg-slate-900">
                    <div class="flex items-start justify-between border-b border-sidebar-border/70 pb-3">
                        <h3 class="text-2xl font-black text-slate-900 capitalize dark:text-white">{{ selectedWordForModal.word }}</h3>
                        <div class="flex items-center space-x-2">
                            <button
                                type="button"
                                @click="removeFavourite(selectedWordForModal.id, $event)"
                                class="rounded-lg bg-slate-100 p-2 text-amber-400 transition-colors hover:text-slate-400 dark:bg-slate-800"
                                title="Remove from Favourites"
                            >
                                <Star class="h-5 w-5 fill-amber-400 text-amber-400" />
                            </button>
                            <button
                                @click="closeWordModal"
                                class="rounded-lg bg-slate-100 p-2 text-slate-400 transition-colors hover:text-white dark:bg-slate-800"
                            >
                                ✕
                            </button>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-xs font-semibold uppercase tracking-wider text-indigo-400">Full Definition</h5>
                        <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">
                            {{ selectedWordForModal.meaning }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pagination Controls -->
            <div
                v-if="props.favourites.last_page > 1"
                class="mt-6 flex items-center justify-between rounded-xl border border-sidebar-border/70 bg-slate-900/40 p-4"
            >
                <Link
                    v-if="props.favourites.current_page > 1"
                    :href="`/favourite?page=${props.favourites.current_page - 1}`"
                    class="rounded-lg border border-sidebar-border/70 bg-slate-900 px-4 py-2 text-xs font-semibold text-slate-400"
                >
                    ← Previous
                </Link>
                <span v-else class="px-4 py-2 opacity-0">← Previous</span>

                <span class="font-mono text-xs text-slate-400">
                    Page {{ props.favourites.current_page }} of {{ props.favourites.last_page }}
                </span>

                <Link
                    v-if="props.favourites.current_page < props.favourites.last_page"
                    :href="`/favourite?page=${props.favourites.current_page + 1}`"
                    class="rounded-lg border border-sidebar-border/70 bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800"
                >
                    Next →
                </Link>
                <span v-else class="px-4 py-2 opacity-0">Next →</span>
            </div>
        </div>
    </AppLayout>
</template>