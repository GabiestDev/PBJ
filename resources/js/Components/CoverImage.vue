<script setup lang="ts">
withDefaults(
    defineProps<{
        src?: string | null;
        alt: string;
        imgClass?: string;
    }>(),
    {
        src: null,
        imgClass: 'w-full h-full object-cover',
    }
);
</script>

<template>
    <img
        v-if="src"
        :src="src"
        :alt="alt"
        :class="imgClass"
        loading="lazy"
    />
    <div
        v-else
        class="w-full h-full min-h-[12rem] flex items-center justify-center bg-gradient-to-br from-primary via-primary-light to-primary-dark"
        role="img"
        :aria-label="alt"
    >
        <svg class="w-14 h-14 text-white/80" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M11 2h2v7h7v2h-7v11h-2V11H4V9h7V2z" />
        </svg>
    </div>
</template>
