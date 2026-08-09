<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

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
const selectedLetter = ref<string | null>(null);
const isAlphabetFocused = ref(false);
const isSearchSubmitted = ref(false);
const isLoading = ref(false);
const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');

const wordsPagination = ref<PaginationData>({
    data: [],
    current_page: 1,
    last_page: 1,
    total: 0,
});

const skeletonCount = computed(() => {
    return wordsPagination.value.data.length > 0 ? wordsPagination.value.data.length : 6;
});

const wordOfTheDay = {
    word: 'Algorithm',
    meaning: 'A self-contained step-by-step set of operations to be performed by a computer system.'
};

let debounceTimer: ReturnType<typeof setTimeout> | null = null;

const fetchWords = async (page = 1) => {
    isLoading.value = true;
    try {
        if (isSearchSubmitted.value && searchQuery.value.trim()) {
            const response = await axios.get('/search', {
                params: {
                    q: searchQuery.value,
                    page: page,
                    paginate: 1
                }
            });
            wordsPagination.value = response.data.words;
            executionTime.value = response.data.execution_time;
        } else {
            const response = await axios.get('/words', {
                params: {
                    letter: selectedLetter.value,
                    page: page,
                }
            });
            wordsPagination.value = response.data.words;
            executionTime.value = response.data.execution_time;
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
                params: { q: searchQuery.value }
            });
            suggestions.value = response.data.results;
            executionTime.value = response.data.execution_time;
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

const isExpanded = ref(false)

</script>

<template>
    <Head title="Dashboard - Search Engine" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 rounded-xl p-6 transition-all duration-300">
            
            <!-- Word of the Day Banner -->
            <div 
                v-if="!isAlphabetFocused && !isSearchSubmitted && props.wordOfTheDay"
                class="relative overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-gradient-to-r from-indigo-900/90 via-indigo-900 to-indigo-900/80 dark:bg-gradient-to-r dark:from-indigo-900/50 dark:via-slate-900 dark:to-slate-900 p-6 transition-all duration-300"
            >
                <div class="flex justify-between items-start mb-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-indigo-400">🌟 Word of the Day ({{ props.wordOfTheDay.date }})</div>
                    <Link 
                        :href="route('wotd.history')"
                        class="px-3 py-1 rounded-lg bg-indigo-600/30 hover:bg-indigo-600/50 text-indigo-300 text-xs font-semibold border border-indigo-500/30 transition-all"
                    >
                        View Past Words →
                    </Link>
                </div>
                <h2 class="text-2xl font-black text-white capitalize mb-1">{{ props.wordOfTheDay.word }}</h2>
                
                <!-- Meaning with 200-character limit and Expand/Collapse toggle -->
                <p class="text-slate-300 text-sm leading-relaxed">
                    {{ 
                        isExpanded || props.wordOfTheDay.meaning.length <= 200 
                            ? props.wordOfTheDay.meaning 
                            : props.wordOfTheDay.meaning.slice(0, 200) + '...' 
                    }}
                    <button 
                        v-if="props.wordOfTheDay.meaning.length > 200" 
                        @click="isExpanded = !isExpanded"
                        class="ml-1 text-indigo-400 hover:text-indigo-300 font-semibold underline focus:outline-none transition-colors"
                    >
                        {{ isExpanded ? 'Read less' : 'Read more' }}
                    </button>
                </p>

            </div>

            <!-- Search Bar Box with Dropdown -->
            <div ref="searchContainer" class="space-y-2 relative">
                <form v-if="!isAlphabetFocused" @submit.prevent="executeSearch" class="relative flex items-center dark:text-white bg-gray-100 dark:bg-slate-900 border border-sidebar-border/70 dark:border-sidebar-border rounded-xl p-2 shadow-xl focus-within:border-indigo-500 transition-all">
                    <input 
                        type="text" 
                        v-model="searchQuery"
                        @input="handleSearchInput"
                        placeholder="Search dictionary (e.g., algorithm, vue, database)..."
                        class="w-full bg-transparent px-4 py-3 text-base dark:text-white dark:placeholder-slate-500 focus:outline-none"
                    >
                    <button 
                        v-if="isSearchSubmitted"
                        type="button" 
                        @click="resetSearch" 
                        class="mr-2 text-xs font-semibold text-slate-400 hover:text-white transition-colors px-3 py-2 rounded-lg bg-slate-800"
                    >
                        Clear
                    </button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-6 py-3 rounded-lg transition-all text-sm">
                        Search
                    </button>
                </form>

                <!-- Suggestions Dropdown -->
                <div 
                    v-if="suggestions.length > 0" 
                    class="absolute left-0 right-0 top-full mt-2 z-50 bg-white dark:bg-indigo-900 border border-sidebar-border/70 rounded-xl shadow-2xl overflow-hidden"
                >
                    <ul>
                        <li 
                            v-for="item in suggestions" 
                            :key="item.id"
                            @click="selectSuggestion(item)"
                            class="px-4 py-3 hover:bg-indigo-600/10 dark:hover:bg-indigo-600/50 border-b border-sidebar-border/40 last:border-0 cursor-pointer transition-colors"
                        >
                            <span class="font-bold text-gray-500 dark:text-white capitalize">{{ item.word }}</span>
                            <p class="text-xs text-slate-400 truncate mt-0.5">{{ item.meaning }}</p>
                        </li>
                    </ul>
                </div>

                <div class="flex items-center space-x-2 text-xs font-mono text-slate-400 px-1">
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-bold">
                        Query Execution Speed: {{ executionTime }} ms
                    </span>
                </div>
            </div>

            <!-- Expanded Alphabet Browse Section -->
            <div 
                v-if="!isSearchSubmitted"
                class="space-y-3 rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-slate-900/40 p-5 transition-all duration-300"
                :class="{ 'ring-2 ring-indigo-500/50 bg-slate-900/80 p-6 shadow-2xl': isAlphabetFocused }"
            >
                <div class="flex justify-between items-center">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Browse by Alphabet <span v-if="selectedLetter" class="text-indigo-400 font-bold">({{ selectedLetter }})</span>
                    </h3>
                    <button 
                        v-if="isAlphabetFocused"
                        @click="isAlphabetFocused = false"
                        class="text-xs text-slate-400 hover:text-white transition-colors"
                    >
                        ✕ Reset View
                    </button>
                </div>
                
                <div class="flex flex-wrap gap-2">
                    <button 
                        @click="filterByLetter(null)"
                        :class="!selectedLetter ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'"
                        class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all border border-sidebar-border/70"
                    >
                        ALL
                    </button>
                    <button 
                        v-for="letter in alphabet" 
                        :key="letter"
                        @click="filterByLetter(letter)"
                        :class="selectedLetter === letter ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'"
                        class="w-10 h-10 rounded-xl text-xs font-bold transition-all border border-sidebar-border/70 flex items-center justify-center"
                    >
                        {{ letter }}
                    </button>
                </div>
            </div>

            <!-- Results Grid -->
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-base font-bold text-dark dark:text-white">
                        <span v-if="isSearchSubmitted">Search Results for "{{ searchQuery }}"</span>
                        <span v-else>Dictionary Results</span>
                        <span class="text-xs text-slate-400 font-normal ml-2">({{ wordsPagination.total }} words found)</span>
                    </h3>
                </div>

                <!-- Dynamic Skeleton Loader Grid matching current page count -->
                <div v-if="isLoading" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div 
                        v-for="n in skeletonCount" 
                        :key="n" 
                        class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border dark:bg-slate-900/40 p-5 space-y-3 animate-pulse"
                    >
                        <div class="h-5 bg-slate-800 rounded w-1/3"></div>
                        <div class="space-y-2">
                            <div class="h-3 bg-slate-800/60 rounded w-full"></div>
                            <div class="h-3 bg-slate-800/60 rounded w-4/5"></div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else-if="wordsPagination.data.length === 0" class="p-8 text-center text-sm text-slate-400">
                    No words found for this selection.
                </div>

                <!-- Content Grid -->
                <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4 cursor-pointer">
                    <div 
                        v-for="item in wordsPagination.data" 
                        :key="item.id"
                        class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border dark:bg-slate-900/40 p-5 space-y-2 dark:hover:border-indigo-500/50 transition-all"
                    >
                        <h4 class="text-lg font-bold text-slate dark:text-white capitalize">{{ item.word }}</h4>
                        <p class="dark:text-slate-300 text-xs leading-relaxed">{{ item.meaning.length > 150 ? item.meaning.slice(0, 150) + '...' : item.meaning }}</p>
                    </div>
                </div>

                <!-- Pagination Controls -->
                <div v-if="wordsPagination.last_page > 1" class="flex justify-between items-center rounded-xl border border-sidebar-border/70 dark:bg-slate-900/40 p-4 mt-6">
                    <button 
                        @click="changePage(wordsPagination.current_page - 1); isAlphabetFocused = true;"
                        :disabled="wordsPagination.current_page <= 1 || isLoading"
                        class="px-4 py-2 dark:bg-slate-900 border border-sidebar-border/70 rounded-lg text-xs font-semibold text-slate-400 disabled:opacity-40"
                    >
                        ← Previous
                    </button>
                    <span class="text-xs font-mono dark:text-slate-400">Page {{ wordsPagination.current_page }} of {{ wordsPagination.last_page }}</span>
                    <button 
                        @click="changePage(wordsPagination.current_page + 1); isAlphabetFocused = true;"
                        :disabled="wordsPagination.current_page >= wordsPagination.last_page || isLoading"
                        class="px-4 py-2 dark:bg-slate-900 border border-sidebar-border/70 rounded-lg text-xs font-semibold dark:text-white dark:hover:bg-slate-800 disabled:opacity-40"
                    >
                        Next →
                    </button>
                </div>
            </div>

        </div>
    </AppLayout>
</template>