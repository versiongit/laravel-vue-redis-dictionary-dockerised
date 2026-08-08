<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

defineProps<{
    name?: string;
}>();

interface WordItem {
    id: number;
    word: string;
    meaning: string;
}

const searchQuery = ref('');
const suggestions = ref<WordItem[]>([]);
const executionTime = ref<number>(1.12);
const selectedLetter = ref<string | null>(null);
const currentPage = ref(1);
const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');

const wordOfTheDay = {
    word: 'Algorithm',
    meaning: 'A self-contained step-by-step set of operations to be performed by a computer system.'
};

const sampleWords = ref<WordItem[]>([
    { id: 101, word: 'algorithm', meaning: 'A process or set of rules to be followed in calculations or other problem-solving operations.' },
    { id: 102, word: 'API', meaning: 'Application Programming Interface: A set of functions allowing applications to access system features.' },
    { id: 103, word: 'backend', meaning: 'The server-side part of a web application responsible for managing data and logic.' },
    { id: 104, word: 'binary', meaning: 'A system of numerical notation using digits 0 and 1.' }
]);

let debounceTimer: ReturnType<typeof setTimeout> | null = null;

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
};

const searchContainer = ref<HTMLElement | null>(null);

const handleClickOutside = (event: MouseEvent) => {
    if (searchContainer.value && !searchContainer.value.contains(event.target as Node)) {
        suggestions.value = [];
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
    <Head title="Dashboard - Search Engine" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 rounded-xl p-6">
            
            <!-- Word of the Day Banner -->
            <div class="relative overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-gradient-to-r from-indigo-900/90 via-indigo-900 to-indigo-900/80 dark:bg-gradient-to-r dark:from-indigo-900/50 dark:via-slate-900 dark:to-slate-900 p-6">
                <div class="text-xs font-bold uppercase tracking-wider text-indigo-400 mb-2">🌟 Word of the Day</div>
                <h2 class="text-2xl font-black text-white capitalize mb-1">{{ wordOfTheDay.word }}</h2>
                <p class="text-slate-300 text-sm max-w-3xl leading-relaxed">{{ wordOfTheDay.meaning }}</p>
            </div>

            <!-- Search Bar Box with Dropdown -->
            <div ref="searchContainer" class="space-y-2 relative">
                <div class="relative flex items-center dark:text-white bg-gray-100 dark:bg-slate-900 border border-sidebar-border/70 dark:border-sidebar-border rounded-xl p-2 shadow-xl focus-within:border-indigo-500 transition-all">
                    <input 
                        type="text" 
                        v-model="searchQuery"
                        @input="handleSearchInput"
                        placeholder="Search dictionary (e.g., algorithm, vue, database)..."
                        class="w-full bg-transparent px-4 py-3 text-base dark:text-white dark:placeholder-slate-500 focus:outline-none"
                    >
                    <button class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-6 py-3 rounded-lg transition-all text-sm">
                        Search
                    </button>
                </div>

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

            <!-- Alphabet Browse Section -->
            <div class="space-y-3">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Browse by Alphabet</h3>
                <div class="flex flex-wrap gap-2">
                    <button 
                        @click="selectedLetter = null"
                        :class="!selectedLetter ? 'bg-indigo-600 text-white' : 'dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'"
                        class="px-3 py-2 rounded-xl text-xs font-bold transition-all border border-sidebar-border/70"
                    >
                        ALL
                    </button>
                    <button 
                        v-for="letter in alphabet" 
                        :key="letter"
                        @click="selectedLetter = letter"
                        :class="selectedLetter === letter ? 'bg-indigo-600 text-white' : 'dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'"
                        class="w-9 h-9 rounded-xl text-xs font-bold transition-all border border-sidebar-border/70 flex items-center justify-center"
                    >
                        {{ letter }}
                    </button>
                </div>
            </div>

            <!-- Results Grid -->
            <div class="space-y-4">
                <h3 class="text-base font-bold text-dark dark:text-white">Dictionary Results</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div 
                        v-for="item in sampleWords" 
                        :key="item.id"
                        class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border dark:bg-slate-900/40 p-5 space-y-2 dark:hover:border-indigo-500/50 transition-all"
                    >
                        <h4 class="text-lg font-bold text-slate dark:text-white capitalize">{{ item.word }}</h4>
                        <p class="dark:text-slate-300 text-xs leading-relaxed">{{ item.meaning }}</p>
                    </div>
                </div>

                <!-- Pagination Controls -->
                <div class="flex justify-between items-center rounded-xl border border-sidebar-border/70 dark:bg-slate-900/40 p-4 mt-6">
                    <button class="px-4 py-2 dark:bg-slate-900 border border-sidebar-border/70 rounded-lg text-xs font-semibold text-slate-400">
                        ← Previous
                    </button>
                    <span class="text-xs font-mono dark:text-slate-400">Page {{ currentPage }} of 5</span>
                    <button class="px-4 py-2 dark:bg-slate-900 border border-sidebar-border/70 rounded-lg text-xs font-semibold dark:text-white dark:hover:bg-slate-800">
                        Next →
                    </button>
                </div>
            </div>

        </div>
    </AppLayout>
</template>