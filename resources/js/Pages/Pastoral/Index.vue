<script setup lang="ts">
import { ref } from 'vue';
import CoverImage from '@/Components/CoverImage.vue';
import { Head } from '@inertiajs/vue3';

interface Pastoral {
    id: number;
    name: string;
    description: string | null;
    meeting_time: string | null;
    image_url: string | null;
    agents: Agent[];
}

interface Agent {
    id: number;
    name: string;
    role: string;
    photo_url: string | null;
}

interface Props {
    pastorals: Pastoral[];
}

defineProps<Props>();
</script>

<template>
    <div class="min-h-screen bg-background">
        <Head title="Pastorais" />
        <section class="bg-primary text-white py-16 lg:py-24">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl lg:text-5xl font-bold mb-4">Nossas Pastorais</h1>
                <p class="text-xl opacity-90 max-w-2xl mx-auto">
                    Conheça os grupos de serviço e evangelização da nossa paróquia
                </p>
            </div>
        </section>

        <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div v-if="pastorals.length === 0" class="text-center py-12">
                    <p class="text-text-light text-lg">Nenhuma pastoral cadastrada no momento.</p>
                </div>

                <div v-else class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="pastoral in pastorals"
                        :key="pastoral.id"
                        class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow"
                    >
                        <div class="h-48 overflow-hidden">
                            <CoverImage
                                :src="pastoral.image_url"
                                :alt="pastoral.name"
                                img-class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                            />
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-primary mb-3">{{ pastoral.name }}</h3>
                            <p v-if="pastoral.description" class="text-text mb-4">{{ pastoral.description }}</p>
                            <div v-if="pastoral.meeting_time" class="flex items-center text-text-light text-sm mb-4">
                                <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Encontros: {{ pastoral.meeting_time }}</span>
                            </div>
                            <div v-if="pastoral.agents && pastoral.agents.length > 0" class="border-t pt-4">
                                <h4 class="font-medium text-primary mb-2">Coordenadores:</h4>
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="agent in pastoral.agents.slice(0, 3)"
                                        :key="agent.id"
                                        class="px-3 py-1 text-sm bg-primary/10 text-primary rounded-full"
                                    >
                                        {{ agent.name }} ({{ agent.role }})
                                    </span>
                                    <span v-if="pastoral.agents.length > 3" class="px-3 py-1 text-sm bg-gray-100 text-gray-600 rounded-full">
                                        +{{ pastoral.agents.length - 3 }} mais
                                    </span>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </div>
</template>