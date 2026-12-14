<script setup lang="ts">
import { Breadcrumb, BreadcrumbItem, BreadcrumbLink, BreadcrumbList, BreadcrumbPage, BreadcrumbSeparator } from '@/components/ui/breadcrumb';
import { SidebarTrigger } from '@/components/ui/sidebar';
import type { BreadcrumbItemType } from '@/types';

import { useDictionaryDriver } from '@/composables/useDictionaryDriver';

const { driver, setDriver } = useDictionaryDriver();

defineProps<{
    breadcrumbs?: BreadcrumbItemType[];
}>();
</script>

<template>
    <header
        class="flex h-16 shrink-0 items-center gap-2 border-b border-sidebar-border/70 px-6 transition-[width,height] ease-linear group-has-[[data-collapsible=icon]]/sidebar-wrapper:h-12 md:px-4"
    >
        <div class="flex items-center gap-2">
            <SidebarTrigger class="-ml-1" />
            <template v-if="breadcrumbs.length > 0">
                <Breadcrumb>
                    <BreadcrumbList>
                        <template v-for="(item, index) in breadcrumbs" :key="index">
                            <BreadcrumbItem>
                                <template v-if="index === breadcrumbs.length - 1">
                                    <BreadcrumbPage>{{ item.title }}</BreadcrumbPage>
                                </template>
                                <template v-else>
                                    <BreadcrumbLink :href="item.href">
                                        {{ item.title }}
                                    </BreadcrumbLink>
                                </template>
                            </BreadcrumbItem>
                            <BreadcrumbSeparator v-if="index !== breadcrumbs.length - 1" />
                            <div class="ml-auto flex items-center gap-2">
                                <span class="hidden text-xs font-medium text-muted-foreground sm:inline">Engine:</span>
                                <div class="inline-flex rounded-lg border border-sidebar-border/70 bg-muted/50 p-0.5 text-xs font-semibold">
                                    <button
                                        type="button"
                                        @click="setDriver('redis')"
                                        :class="
                                            driver === 'redis'
                                                ? 'bg-emerald-600 text-white shadow-sm'
                                                : 'text-muted-foreground hover:text-foreground'
                                        "
                                        class="rounded-md px-2.5 py-1 transition-all"
                                    >
                                        ⚡ Redis
                                    </button>
                                    <button
                                        type="button"
                                        @click="setDriver('sqlite')"
                                        :class="
                                            driver === 'sqlite'
                                                ? 'bg-amber-600 text-white shadow-sm'
                                                : 'text-muted-foreground hover:text-foreground'
                                        "
                                        class="rounded-md px-2.5 py-1 transition-all"
                                    >
                                        🗄️ SQLite
                                    </button>
                                </div>
                            </div>
                        </template>
                    </BreadcrumbList>
                </Breadcrumb>
            </template>
        </div>
    </header>
</template>
