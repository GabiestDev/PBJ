<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import CoverImage from '@/Components/CoverImage.vue';
import { Head } from '@inertiajs/vue3';

interface Community {
    id: number;
    name: string;
    type: string;
    address: string | null;
    mass_times: string | null;
    description: string | null;
    image_url: string | null;
}

interface Props {
    communities: Community[];
}

defineProps<Props>();

const typeLabel = (type: string): string => (type === 'matriz' ? 'Matriz' : 'Capela');
</script>

<template>
    <div class="min-h-screen bg-background">
        <Head title="Comunidades" />
        <section class="bg-primary text-white py-16 lg:py-24">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl lg:text-5xl font-bold mb-4">Nossas Comunidades</h1>
                <p class="text-xl opacity-90 max-w-2xl mx-auto">
                    As igrejas e capelas da Paróquia Senhor Bom Jesus
                </p>
            </div>
        </section>

        <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div v-if="communities.length === 0" class="text-center py-12">
                    <p class="text-text-light text-lg">Nenhuma comunidade cadastrada no momento.</p>
                </div>

                <div v-else class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="community in communities"
                        :key="community.id"
                        class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow"
                    >
                        <div class="relative h-48 overflow-hidden">
                            <CoverImage :src="community.image_url" :alt="community.name" />
                            <span
                                :class="[
                                    'absolute top-4 left-4 px-3 py-1 text-xs font-bold uppercase tracking-wide rounded-full',
                                    community.type === 'matriz' ? 'bg-primary text-white' : 'bg-white/90 text-primary',
                                ]"
                            >
                                {{ typeLabel(community.type) }}
                            </span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-primary mb-3">{{ community.name }}</h3>
                            <p v-if="community.address" class="flex items-start gap-2 text-text-light text-sm mb-2">
                                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ community.address }}
                            </p>
                            <p v-if="community.mass_times" class="text-text text-sm mb-4 whitespace-pre-line">{{ community.mass_times }}</p>
                            <Link
                                :href="`/comunidades/${community.id}`"
                                class="inline-flex items-center text-primary font-medium hover:text-primary-light transition-colors"
                            >
                                Ver detalhes
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </Link>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </div>
</template>
