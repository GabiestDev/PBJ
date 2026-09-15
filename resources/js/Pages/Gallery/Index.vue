<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import CoverImage from '@/Components/CoverImage.vue';

interface Photo {
    id: number;
    title: string | null;
    caption: string | null;
    image_url: string;
}

interface Props {
    photos: Photo[];
}

const props = defineProps<Props>();

const openIndex = ref<number | null>(null);

const open = (index: number): void => {
    openIndex.value = index;
    document.body.style.overflow = 'hidden';
};

const close = (): void => {
    openIndex.value = null;
    document.body.style.overflow = '';
};

const step = (dir: 1 | -1): void => {
    if (openIndex.value === null || props.photos.length === 0) {
        return;
    }
    openIndex.value = (openIndex.value + dir + props.photos.length) % props.photos.length;
};

const onKey = (event: KeyboardEvent): void => {
    if (openIndex.value === null) {
        return;
    }
    if (event.key === 'Escape') {
        close();
    } else if (event.key === 'ArrowRight') {
        step(1);
    } else if (event.key === 'ArrowLeft') {
        step(-1);
    }
};

onMounted(() => window.addEventListener('keydown', onKey));
onUnmounted(() => {
    window.removeEventListener('keydown', onKey);
    document.body.style.overflow = '';
});
</script>

<template>
    <div class="min-h-screen bg-background">
        <Head title="Galeria de Fotos" />

        <section class="bg-primary text-white py-16 lg:py-24">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl lg:text-5xl font-bold mb-4">Galeria de Fotos</h1>
                <p class="text-xl opacity-90 max-w-2xl mx-auto">
                    Momentos da vida da nossa comunidade
                </p>
            </div>
        </section>

        <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div v-if="photos.length === 0" class="text-center py-12">
                    <p class="text-text-light text-lg">Nenhuma foto publicada no momento.</p>
                </div>

                <div v-else class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <button
                        v-for="(photo, index) in photos"
                        :key="photo.id"
                        type="button"
                        @click="open(index)"
                        class="group relative rounded-xl overflow-hidden h-48 sm:h-56 text-left focus:outline-none"
                        :aria-label="`Ampliar foto: ${photo.title ?? 'Foto da paróquia'}`"
                    >
                        <CoverImage
                            :src="photo.image_url"
                            :alt="photo.title ?? 'Foto da paróquia'"
                            img-class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        />
                        <span
                            v-if="photo.title"
                            class="absolute inset-x-0 bottom-0 px-3 py-2 text-sm font-medium text-white bg-gradient-to-t from-black/70 to-transparent"
                        >
                            {{ photo.title }}
                        </span>
                    </button>
                </div>
            </div>
        </section>

        <div
            v-if="openIndex !== null && photos[openIndex]"
            class="fixed inset-0 z-[60] bg-black/90 flex flex-col"
            role="dialog"
            aria-modal="true"
            aria-label="Visualização da foto"
            @click.self="close"
        >
            <div class="flex items-center justify-between p-4 text-white">
                <span class="text-sm opacity-80">{{ (openIndex ?? 0) + 1 }} / {{ photos.length }}</span>
                <button
                    type="button"
                    @click="close"
                    class="w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors"
                    aria-label="Fechar"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex-1 flex items-center justify-center gap-2 px-2 sm:px-8 pb-4 min-h-0">
                <button
                    type="button"
                    @click="step(-1)"
                    class="w-11 h-11 flex-shrink-0 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors"
                    aria-label="Foto anterior"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <figure class="max-h-full flex flex-col items-center min-w-0">
                    <img
                        :src="photos[openIndex].image_url"
                        :alt="photos[openIndex].title ?? 'Foto da paróquia'"
                        class="max-h-[70vh] w-auto max-w-full rounded-lg object-contain"
                    />
                    <figcaption v-if="photos[openIndex].title || photos[openIndex].caption" class="mt-3 text-center text-white">
                        <p v-if="photos[openIndex].title" class="font-bold">{{ photos[openIndex].title }}</p>
                        <p v-if="photos[openIndex].caption" class="text-sm opacity-80">{{ photos[openIndex].caption }}</p>
                    </figcaption>
                </figure>

                <button
                    type="button"
                    @click="step(1)"
                    class="w-11 h-11 flex-shrink-0 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors"
                    aria-label="Próxima foto"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>
