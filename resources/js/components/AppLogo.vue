<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
</script>

<template>
    <div
        class="flex aspect-square size-8 items-center justify-center rounded-md bg-slate-900 text-white shrink-0"
    >
        <AppLogoIcon class="size-5" />
    </div>
    
    <div class="ml-2 grid flex-1 text-left text-sm group-data-[state=collapsed]:hidden">
        <span class="mb-0.5 truncate leading-tight font-black tracking-tight text-slate-800">
            Sistem Farmasi
        </span>
        <span class="text-[10px] text-slate-400 font-bold tracking-wider uppercase leading-none">
            Apotek v1.0
        </span>
    </div>
</template>