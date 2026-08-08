<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';

interface Props {
    class?: string;
}

defineProps<Props>();
</script>

<template>
    <!-- <div class="flex aspect-square size-8 items-center justify-center rounded-md bg-sidebar-primary text-sidebar-primary-foreground">
        <AppLogoIcon class="size-5 fill-current text-white dark:text-black" />
    </div>
    <div class="ml-1 grid flex-1 text-left text-sm">
        <span class="mb-0.5 truncate font-semibold leading-none">Laravel Starter Kit</span>
    </div> -->

    <!-- <div class="text-center space-y-2">
        <Link href="/" class="inline-flex items-center space-x-3">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white shadow-md shadow-indigo-600/30">
                📖
            </div>
            <span class="font-extrabold text-2xl tracking-tight text-white">DictVue</span>
        </Link>
    </div> -->

<div class="flex items-center space-x-3">
    <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white shadow-md shadow-indigo-600/30">
        📖
    </div>
    <span class="font-extrabold text-lg tracking-tight text-dark dark:text-white">DictVue</span>
</div>
</template>
