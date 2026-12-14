<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';
import { Star } from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref, watch  } from 'vue';
import { useDictionaryDriver } from '@/composables/useDictionaryDriver';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

interface WordItem {
    id: number;
    word: string;
    meaning: string;
}

interface WordOfTheDayProp {
    word: string;
    meaning: string;
    date: string;
}

const props = defineProps<{
    wordOfTheDay?: WordOfTheDayProp | null;
}>();

interface PaginationData {
    data: WordItem[];
    current_page: number;
    last_page: number;
    total: number;
}

const searchQuery = ref('');
const suggestions = ref<WordItem[]>([]);
const executionTime = ref<number>(0);
const { driver } = useDictionaryDriver();
const activeDriver = ref<string>(driver.value);
const selectedLetter = ref<string | null>(null);
const isAlphabetFocused = ref(false);
const isSearchSubmitted = ref(false);
const isLoading = ref(false);
const isExpanded = ref(false);
const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');

const favouriteIds = ref<number[]>([]);
const expandedWordIds = ref<number[]>([]);
const selectedWordForModal = ref<WordItem | null>(null);

const wordsPagination = ref<PaginationData>({
    data: [],
    current_page: 1,
    last_page: 1,
    total: 0,
});

const skeletonCount = computed(() => {
    return wordsPagination.value.data.length > 0 ? wordsPagination.value.data.length : 6;
});

let debounceTimer: ReturnType<typeof setTimeout> | null = null;

const fetchWords = async (page = 1) => {
    isLoading.value = true;
    try {
        if (isSearchSubmitted.value && searchQuery.value.trim()) {
            const response = await axios.get('/search', {
                params: {
                    q: searchQuery.value,
                    page: page,
                    paginate: 1,
                    driver: driver.value,
                },
            });
            wordsPagination.value = response.data.words;
            executionTime.value = response.data.execution_time;
            activeDriver.value = response.data.driver ?? driver.value;
            if (response.data.favourite_ids) {
                favouriteIds.value = response.data.favourite_ids;
            }
        } else {
            const response = await axios.get('/words', {
                params: {
                    letter: selectedLetter.value,
                    page: page,
                    driver: driver.value,
                },
            });
            wordsPagination.value = response.data.words;
            executionTime.value = response.data.execution_time;
            activeDriver.value = response.data.driver ?? driver.value;
            if (response.data.favourite_ids) {
                favouriteIds.value = response.data.favourite_ids;
            }
        }
    } catch (error) {
        console.error('Failed to fetch words:', error);
    } finally {
        isLoading.value = false;
    }
};

const executeSearch = () => {
    if (!searchQuery.value.trim()) return;
    isSearchSubmitted.value = true;
    isAlphabetFocused.value = false;
    suggestions.value = [];
    fetchWords(1);
};

const resetSearch = () => {
    searchQuery.value = '';
    isSearchSubmitted.value = false;
    isAlphabetFocused.value = false;
    selectedLetter.value = null;
    suggestions.value = [];
    fetchWords(1);
};

const filterByLetter = (letter: string | null) => {
    isSearchSubmitted.value = false;
    selectedLetter.value = letter;
    isAlphabetFocused.value = true;
    fetchWords(1);
};

const changePage = (page: number) => {
    if (page >= 1 && page <= wordsPagination.value.last_page) {
        fetchWords(page);
    }
};

const handleSearchInput = () => {
    if (debounceTimer) clearTimeout(debounceTimer);

    if (!searchQuery.value.trim()) {
        suggestions.value = [];
        return;
    }

    debounceTimer = setTimeout(async () => {
        try {
            const response = await axios.get('/search', {
                params: { 
                    q: searchQuery.value,
                    driver: driver.value,
                },
            });
            suggestions.value = response.data.results;
            executionTime.value = response.data.execution_time;
            activeDriver.value = response.data.driver ?? driver.value;
            if (response.data.favourite_ids) {
                favouriteIds.value = response.data.favourite_ids;
            }
        } catch (error) {
            console.error('Search request failed:', error);
        }
    }, 200);
};

const selectSuggestion = (item: WordItem) => {
    searchQuery.value = item.word;
    suggestions.value = [];
    executeSearch();
};

const toggleFavourite = async (wordId: number, event?: Event) => {
    if (event) event.stopPropagation();
    try {
        const response = await axios.post('/favourite/toggle', { dictionary_id: wordId });
        if (response.data.is_favourite) {
            if (!favouriteIds.value.includes(wordId)) {
                favouriteIds.value.push(wordId);
            }
        } else {
            favouriteIds.value = favouriteIds.value.filter((id) => id !== wordId);
        }
    } catch (error) {
        console.error('Failed to toggle favourite:', error);
    }
};

const isFavourite = (wordId: number) => {
    return favouriteIds.value.includes(wordId);
};

const toggleExpandWord = (id: number, event?: Event) => {
    if (event) event.stopPropagation();
    if (expandedWordIds.value.includes(id)) {
        expandedWordIds.value = expandedWordIds.value.filter((item) => item !== id);
    } else {
        expandedWordIds.value.push(id);
    }
};

const openWordModal = (item: WordItem) => {
    selectedWordForModal.value = item;
};

const closeWordModal = () => {
    selectedWordForModal.value = null;
};

const searchContainer = ref<HTMLElement | null>(null);

const handleClickOutside = (event: MouseEvent) => {
    if (searchContainer.value && !searchContainer.value.contains(event.target as Node)) {
        suggestions.value = [];
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    fetchWords(1);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

watch(driver, () => {
    fetchWords(1);
    if (searchQuery.value.trim() && !isSearchSubmitted.value) {
        handleSearchInput();
    }
});
</script>

<template>
    <Head title="Dashboard - Search Engine" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 rounded-xl p-6 transition-all duration-300">
            <!-- Word of the Day Banner -->
            <div
                v-if="!isAlphabetFocused && !isSearchSubmitted && props.wordOfTheDay"
                class="relative overflow-hidden rounded-xl border border-sidebar-border/70 p-6 transition-all duration-300 dark:border-sidebar-border bg-gradient-to-r from-indigo-900/90 via-indigo-900 to-indigo-900/80 dark:bg-gradient-to-r dark:from-indigo-900/50 dark:via-slate-900 dark:to-slate-900"
            >
                <div class="mb-2 flex items-start justify-between">
                    <div class="text-xs font-bold uppercase tracking-wider text-indigo-400">
                        🌟 Word of the Day ({{ props.wordOfTheDay.date }})
                    </div>
                    <Link
                        :href="route('wotd.history')"
                        class="rounded-lg border border-indigo-500/30 bg-indigo-600/30 px-3 py-1 text-xs font-semibold text-indigo-300 transition-all hover:bg-indigo-600/50"
                    >
                        View Past Words →
                    </Link>
                </div>
                <h2 class="mb-1 text-2xl font-black text-white capitalize">{{ props.wordOfTheDay.word }}</h2>

                <!-- Meaning with 200-character limit and Expand/Collapse toggle -->
                <p class="text-sm leading-relaxed text-slate-300">
                    {{
                        isExpanded || props.wordOfTheDay.meaning.length <= 200
                            ? props.wordOfTheDay.meaning
                            : props.wordOfTheDay.meaning.slice(0, 200) + '...'
                    }}
                    <button
                        v-if="props.wordOfTheDay.meaning.length > 200"
                        @click="isExpanded = !isExpanded"
                        class="ml-1 font-semibold text-indigo-400 underline transition-colors hover:text-indigo-300 focus:outline-none"
                    >
                        {{ isExpanded ? 'Read less' : 'Read more' }}
                    </button>
                </p>
            </div>

            <!-- Search Bar Box with Dropdown -->
            <div ref="searchContainer" class="relative space-y-2">
                <form
                    v-if="!isAlphabetFocused"
                    @submit.prevent="executeSearch"
                    class="relative flex items-center rounded-xl border border-sidebar-border/70 bg-gray-100 p-2 shadow-xl transition-all focus-within:border-indigo-500 dark:border-sidebar-border dark:bg-slate-900 dark:text-white"
                >
                    <input
                        type="text"
                        v-model="searchQuery"
                        @input="handleSearchInput"
                        placeholder="Search dictionary (e.g., algorithm, vue, database)..."
                        class="w-full bg-transparent px-4 py-3 text-base focus:outline-none dark:text-white dark:placeholder-slate-500"
                    />
                    <button
                        v-if="isSearchSubmitted"
                        type="button"
                        @click="resetSearch"
                        class="mr-2 rounded-lg bg-slate-800 px-3 py-2 text-xs font-semibold text-slate-400 transition-colors hover:text-white"
                    >
                        Clear
                    </button>
                    <button
                        type="submit"
                        class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition-all hover:bg-indigo-500"
                    >
                        Search
                    </button>
                </form>

                <!-- Suggestions Dropdown -->
                <div
                    v-if="suggestions.length > 0"
                    class="absolute left-0 right-0 top-full z-50 mt-2 max-h-[60vh] overflow-y-auto rounded-xl border border-sidebar-border/70 bg-white shadow-2xl dark:bg-indigo-900"
                >
                    <ul>
                        <li
                            v-for="item in suggestions"
                            :key="item.id"
                            @click="selectSuggestion(item)"
                            class="flex cursor-pointer items-center justify-between gap-2 border-b border-sidebar-border/40 px-4 py-3 transition-colors last:border-0 hover:bg-indigo-600/10 dark:hover:bg-indigo-600/50"
                        >
                            <div class="min-w-0 flex-1">
                                <span class="block truncate font-bold text-gray-500 capitalize dark:text-white">
                                    {{ item.word }}
                                </span>
                                <p class="mt-0.5 truncate text-xs text-slate-400">
                                    {{ item.meaning }}
                                </p>
                            </div>
                            <button
                                type="button"
                                @click.stop="toggleFavourite(item.id, $event)"
                                class="shrink-0 rounded p-1 text-slate-400 transition-colors hover:text-amber-400 dark:hover:text-amber-400"
                                :title="isFavourite(item.id) ? 'Remove from Favourites' : 'Add to Favourites'"
                            >
                                <Star :class="['h-4 w-4', isFavourite(item.id) ? 'fill-amber-400 text-amber-400' : 'text-slate-400']" />
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="flex items-center space-x-2 px-1 font-mono text-xs text-slate-400">
                    <span class="inline-flex items-center rounded border border-emerald-500/20 bg-emerald-500/10 px-2 py-0.5 font-bold text-emerald-400">
                        Query Execution Speed: {{ executionTime }} ms
                    </span>
                    <span
                     :class="
                         activeDriver === 'redis'
                             ? 'border-emerald-500/20 bg-emerald-500/10 text-emerald-400'
                             : 'border-amber-500/20 bg-amber-500/10 text-amber-400'
                     "
                     class="inline-flex items-center rounded border px-2 py-0.5 font-bold uppercase"
                 >
                     Engine: {{ activeDriver }}
                 </span>
                </div>
            </div>

            <!-- Expanded Alphabet Browse Section -->
            <div
                v-if="!isSearchSubmitted"
                class="space-y-3 rounded-xl border border-sidebar-border/70 dark:bg-slate-900/40 p-5 transition-all duration-300 dark:border-sidebar-border"
                :class="{ 'dark:bg-slate-900/80 p-6 shadow-2xl ring-2 ring-indigo-500/50': isAlphabetFocused }"
            >
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Browse by Alphabet
                        <span v-if="selectedLetter" class="font-bold text-indigo-400">({{ selectedLetter }})</span>
                    </h3>
                    <button
                        v-if="isAlphabetFocused"
                        @click="isAlphabetFocused = false"
                        class="text-xs text-slate-400 transition-colors dark:hover:text-white"
                    >
                        ✕ Reset View
                    </button>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button
                        @click="filterByLetter(null)"
                        :class="!selectedLetter ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'"
                        class="rounded-xl border border-sidebar-border/70 px-4 py-2.5 text-xs font-bold transition-all"
                    >
                        ALL
                    </button>
                    <button
                        v-for="letter in alphabet"
                        :key="letter"
                        @click="filterByLetter(letter)"
                        :class="selectedLetter === letter ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'"
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-sidebar-border/70 text-xs font-bold transition-all"
                    >
                        {{ letter }}
                    </button>
                </div>
            </div>

            <!-- Results Grid -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">
                        <span v-if="isSearchSubmitted">Search Results for "{{ searchQuery }}"</span>
                        <span v-else>Dictionary Results</span>
                        <span class="ml-2 text-xs font-normal text-slate-400">({{ wordsPagination.total }} words found)</span>
                    </h3>
                </div>

                <!-- Dynamic Skeleton Loader Grid matching current page count -->
                <div v-if="isLoading" class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div
                        v-for="n in skeletonCount"
                        :key="n"
                        class="animate-pulse space-y-3 rounded-xl border border-sidebar-border/70 p-5 dark:border-sidebar-border dark:bg-slate-900/40"
                    >
                        <div class="h-5 w-1/3 rounded bg-slate-800"></div>
                        <div class="space-y-2">
                            <div class="h-3 w-full rounded bg-slate-800/60"></div>
                            <div class="h-3 w-4/5 rounded bg-slate-800/60"></div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else-if="wordsPagination.data.length === 0" class="p-8 text-center text-sm text-slate-400">
                    No words found for this selection.
                </div>

                <!-- Content Grid -->
                <div v-else class="grid cursor-pointer grid-cols-1 gap-4 md:grid-cols-2">
                    <div
                        v-for="item in wordsPagination.data"
                        :key="item.id"
                        @click="openWordModal(item)"
                        class="group relative space-y-2 rounded-xl border border-sidebar-border/70 p-5 transition-all dark:border-sidebar-border dark:bg-slate-900/40 dark:hover:border-indigo-500/50"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <h4 class="text-lg font-bold text-slate-900 capitalize dark:text-white">{{ item.word }}</h4>
                            <button
                                type="button"
                                @click.stop="toggleFavourite(item.id, $event)"
                                class="rounded-lg p-1 text-slate-400 transition-colors hover:text-amber-400 dark:hover:text-amber-400"
                                :title="isFavourite(item.id) ? 'Remove from Favourites' : 'Add to Favourites'"
                            >
                                <Star :class="['h-5 w-5', isFavourite(item.id) ? 'fill-amber-400 text-amber-400' : 'text-slate-400']" />
                            </button>
                        </div>
                        <p class="text-xs leading-relaxed text-slate-700 dark:text-slate-300">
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

                <!-- Pagination Controls -->
                <div
                    v-if="wordsPagination.last_page > 1"
                    class="mt-6 flex items-center justify-between rounded-xl border border-sidebar-border/70 p-4 dark:bg-slate-900/40"
                >
                    <button
                        @click="changePage(wordsPagination.current_page - 1); isAlphabetFocused = true;"
                        :disabled="wordsPagination.current_page <= 1 || isLoading"
                        class="rounded-lg border border-sidebar-border/70 px-4 py-2 text-xs font-semibold text-slate-400 disabled:opacity-40 dark:bg-slate-900"
                    >
                        ← Previous
                    </button>
                    <span class="font-mono text-xs dark:text-slate-400">
                        Page {{ wordsPagination.current_page }} of {{ wordsPagination.last_page }}
                    </span>
                    <button
                        @click="changePage(wordsPagination.current_page + 1); isAlphabetFocused = true;"
                        :disabled="wordsPagination.current_page >= wordsPagination.last_page || isLoading"
                        class="rounded-lg border border-sidebar-border/70 px-4 py-2 text-xs font-semibold disabled:opacity-40 dark:bg-slate-900 dark:text-white dark:hover:bg-slate-800"
                    >
                        Next →
                    </button>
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
                                @click="toggleFavourite(selectedWordForModal.id, $event)"
                                class="rounded-lg bg-slate-100 p-2 text-slate-400 transition-colors hover:text-amber-400 dark:bg-slate-800 dark:hover:text-amber-400"
                                :title="isFavourite(selectedWordForModal.id) ? 'Remove from Favourites' : 'Add to Favourites'"
                            >
                                <Star :class="['h-5 w-5', isFavourite(selectedWordForModal.id) ? 'fill-amber-400 text-amber-400' : 'text-slate-400']" />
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
        </div>
    </AppLayout>
</template>