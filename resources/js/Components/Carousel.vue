<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';

const track = ref<HTMLElement | null>(null);
const canPrev = ref(false);
const canNext = ref(false);

const update = (): void => {
    const el = track.value;
    if (!el) {
        return;
    }
    canPrev.value = el.scrollLeft > 8;
    canNext.value = el.scrollLeft < el.scrollWidth - el.clientWidth - 8;
};

const scroll = (dir: 1 | -1): void => {
    track.value?.scrollBy({ left: dir * track.value.clientWidth * 0.8, behavior: 'smooth' });
};

onMounted(() => {
    update();
    track.value?.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
});

onUnmounted(() => {
    track.value?.removeEventListener('scroll', update);
    window.removeEventListener('resize', update);
});
</script>

<template>
    <div>
        <div
            ref="track"
            class="flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-2 -mx-4 px-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
        >
            <slot />
        </div>
        <div class="flex items-center justify-center gap-3 mt-6">
            <button
                type="button"
                @click="scroll(-1)"
                :disabled="!canPrev"
                aria-label="Itens anteriores"
                class="w-11 h-11 rounded-full border-2 border-primary text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-colors disabled:opacity-30 disabled:pointer-events-none"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button
                type="button"
                @click="scroll(1)"
                :disabled="!canNext"
                aria-label="Próximos itens"
                class="w-11 h-11 rounded-full border-2 border-primary text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-colors disabled:opacity-30 disabled:pointer-events-none"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </div>
</template>
