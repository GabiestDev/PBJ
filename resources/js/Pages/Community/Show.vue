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
    contact: string | null;
}

interface Props {
    community: Community;
}

defineProps<Props>();

const typeLabel = (type: string): string => (type === 'matriz' ? 'Igreja Matriz' : 'Capela');
</script>

<template>
    <div class="min-h-screen bg-background">
        <Head :title="community.name" />
        <section class="bg-primary text-white py-16 lg:py-24">
            <div class="container mx-auto px-4">
                <div class="max-w-3xl">
                    <Link href="/comunidades" class="inline-flex items-center text-white/80 hover:text-white mb-6 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Voltar às comunidades
                    </Link>
                    <span class="inline-block px-3 py-1 text-xs font-bold uppercase tracking-wide rounded-full bg-white/20 mb-4">
                        {{ typeLabel(community.type) }}
                    </span>
                    <h1 class="text-4xl lg:text-5xl font-bold mb-4">{{ community.name }}</h1>
                </div>
            </div>
        </section>

        <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div class="max-w-3xl mx-auto">
                    <div class="rounded-xl overflow-hidden mb-8 h-64 md:h-80">
                        <CoverImage :src="community.image_url" :alt="community.name" />
                    </div>

                    <dl class="grid gap-4 sm:grid-cols-2 mb-12">
                        <div v-if="community.address" class="p-4 bg-gray-50 rounded-xl">
                            <dt class="font-bold text-primary mb-1">Endereço</dt>
                            <dd class="text-text">{{ community.address }}</dd>
                        </div>
                        <div v-if="community.contact" class="p-4 bg-gray-50 rounded-xl">
                            <dt class="font-bold text-primary mb-1">Contato</dt>
                            <dd class="text-text">{{ community.contact }}</dd>
                        </div>
                        <div v-if="community.mass_times" class="p-4 bg-gray-50 rounded-xl sm:col-span-2">
                            <dt class="font-bold text-primary mb-1">Horários de Missa</dt>
                            <dd class="text-text whitespace-pre-line">{{ community.mass_times }}</dd>
                        </div>
                    </dl>

                    <div v-if="community.description" class="prose prose-primary max-w-none text-text">
                        {{ community.description }}
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
