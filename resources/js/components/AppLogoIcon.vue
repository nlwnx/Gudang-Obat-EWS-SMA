<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <div
        :class="['flex items-center justify-center font-black text-white bg-slate-900 rounded-md select-none', className]"
        v-bind="$attrs"
        style="font-family: sans-serif; line-height: 1;"
    >
        +
    </div>
</template>