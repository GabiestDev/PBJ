<script setup lang="ts">
import { ref } from 'vue';
import CoverImage from '@/Components/CoverImage.vue';
import { Head } from '@inertiajs/vue3';

interface Agent {
    id: number;
    name: string;
    role: string;
    contact: string | null;
    photo_url: string | null;
    order: number;
}

interface Pastoral {
    id: number;
    name: string;
    description: string | null;
    meeting_time: string | null;
    image_url: string | null;
    agents: Agent[];
}

interface Props {
    pastoral: Pastoral;
}

defineProps<Props>();
</script>

<template>
    <div class="min-h-screen bg-background">
        <Head :title="pastoral.name" />
        <section class="bg-primary text-white py-16 lg:py-24">
            <div class="container mx-auto px-4">
                <div class="max-w-3xl">
                    <h1 class="text-4xl lg:text-5xl font-bold mb-4">{{ pastoral.name }}</h1>
                    <div v-if="pastoral.meeting_time" class="flex items-center text-lg opacity-90">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Encontros: {{ pastoral.meeting_time }}
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div class="max-w-3xl mx-auto">
                    <div class="rounded-xl overflow-hidden mb-8 h-64 md:h-80">
                        <CoverImage :src="pastoral.image_url" :alt="pastoral.name" />
                    </div>

                    <div v-if="pastoral.description" class="prose prose-primary max-w-none text-text mb-12">
                        {{ pastoral.description }}
                    </div>

                    <div v-if="pastoral.agents && pastoral.agents.length > 0">
                        <h2 class="text-2xl font-bold text-primary mb-6">Membros e Coordenadores</h2>
                        <div class="grid gap-6 md:grid-cols-2">
                            <article
                                v-for="agent in pastoral.agents"
                                :key="agent.id"
                                class="flex gap-4 p-4 bg-gray-50 rounded-xl"
                            >
                                <div v-if="agent.photo_url" class="w-20 h-20 flex-shrink-0 rounded-full overflow-hidden">
                                    <img :src="agent.photo_url" :alt="agent.name" class="w-full h-full object-cover" />
                                </div>
                                <div v-else class="w-20 h-20 flex-shrink-0 rounded-full bg-primary/10 flex items-center justify-center">
                                    <span class="text-2xl font-bold text-primary">{{ agent.name.charAt(0) }}</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-primary">{{ agent.name }}</h3>
                                    <p class="text-text-light">{{ agent.role }}</p>
                                    <p v-if="agent.contact" class="text-sm text-text-light mt-1">{{ agent.contact }}</p>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>