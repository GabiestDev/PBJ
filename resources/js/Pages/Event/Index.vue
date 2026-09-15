<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

interface Event {
    id: number;
    title: string;
    description: string | null;
    start_time: string;
    end_time: string | null;
    location: string | null;
}

interface PaginatedEvents {
    data: Event[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
    links: { url: string | null; label: string; active: boolean }[];
}

interface Props {
    upcomingEvents: PaginatedEvents;
    pastEvents: PaginatedEvents;
}

defineProps<Props>();

const activeTab = ref<'upcoming' | 'past'>('upcoming');

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('pt-BR', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const formatShortDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
    });
};
</script>

<template>
    <div class="min-h-screen bg-background">
        <Head title="Agenda" />
        <section class="bg-primary text-white py-16 lg:py-24">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl lg:text-5xl font-bold mb-4">Agenda Paroquial</h1>
                <p class="text-xl opacity-90 max-w-2xl mx-auto">
                    Acompanhe os eventos, celebrações e atividades da nossa comunidade
                </p>
            </div>
        </section>

        <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto">
                    <div class="border-b border-gray-200 mb-8">
                        <nav class="flex gap-6 sm:gap-8 overflow-x-auto" aria-label="Filtro de eventos">
                            <button
                                @click="activeTab = 'upcoming'"
                                :class="[
                                    'py-4 px-1 border-b-2 font-medium text-sm transition-colors flex-shrink-0 whitespace-nowrap',
                                    activeTab === 'upcoming'
                                        ? 'border-primary text-primary'
                                        : 'border-transparent text-text-light hover:text-text'
                                ]"
                            >
                                Próximos Eventos
                            </button>
                            <button
                                @click="activeTab = 'past'"
                                :class="[
                                    'py-4 px-1 border-b-2 font-medium text-sm transition-colors flex-shrink-0 whitespace-nowrap',
                                    activeTab === 'past'
                                        ? 'border-primary text-primary'
                                        : 'border-transparent text-text-light hover:text-text'
                                ]"
                            >
                                Eventos Passados
                            </button>
                        </nav>
                    </div>

                    <div v-if="activeTab === 'upcoming'">
                        <div v-if="upcomingEvents.data.length === 0" class="text-center py-12">
                            <p class="text-text-light text-lg">Nenhum evento futuro agendado.</p>
                        </div>
                        <div v-else class="space-y-4">
                            <article
                                v-for="event in upcomingEvents.data"
                                :key="event.id"
                                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow"
                            >
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div class="flex-1">
                                        <time
                                            :datetime="event.start_time"
                                            class="inline-flex items-center px-3 py-1 text-sm font-medium text-primary bg-primary/10 rounded-full mb-2"
                                        >
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ formatDate(event.start_time) }}
                                        </time>
                                        <h3 class="text-xl font-bold text-primary mb-2">{{ event.title }}</h3>
                                        <p v-if="event.description" class="text-text mb-2">{{ event.description }}</p>
                                        <div v-if="event.location" class="flex items-center text-text-light text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            {{ event.location }}
                                        </div>
                                    </div>
                                    <Link
                                        :href="`/agenda/${event.id}`"
                                        class="inline-flex items-center px-4 py-2 bg-primary text-white font-medium rounded-lg hover:bg-primary-light transition-colors whitespace-nowrap"
                                    >
                                        Ver detalhes
                                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </Link>
                                </div>
                            </article>
                        </div>

                        <div v-if="upcomingEvents.links.length > 3" class="mt-8 flex justify-center">
                            <nav class="flex flex-wrap justify-center gap-2" aria-label="Paginação">
                                <a
                                    v-for="link in upcomingEvents.links"
                                    :key="link.url"
                                    :href="link.url"
                                    :class="[
                                        'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                                        link.active
                                            ? 'bg-primary text-white'
                                            : 'text-text hover:bg-gray-100'
                                    ]"
                                    :aria-current="link.active ? 'page' : undefined"
                                >
                                    {{ link.label }}
                                </a>
                            </nav>
                        </div>
                    </div>

                    <div v-else>
                        <div v-if="pastEvents.data.length === 0" class="text-center py-12">
                            <p class="text-text-light text-lg">Nenhum evento realizado anteriormente.</p>
                        </div>
                        <div v-else class="space-y-4">
                            <article
                                v-for="event in pastEvents.data"
                                :key="event.id"
                                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 opacity-75"
                            >
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div class="flex-1">
                                        <time
                                            :datetime="event.start_time"
                                            class="inline-flex items-center px-3 py-1 text-sm font-medium text-gray-600 bg-gray-100 rounded-full mb-2"
                                        >
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ formatDate(event.start_time) }}
                                        </time>
                                        <h3 class="text-xl font-bold text-gray-700 mb-2">{{ event.title }}</h3>
                                        <p v-if="event.description" class="text-gray-600 mb-2">{{ event.description }}</p>
                                        <div v-if="event.location" class="flex items-center text-gray-500 text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            {{ event.location }}
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <div v-if="pastEvents.links.length > 3" class="mt-8 flex justify-center">
                            <nav class="flex flex-wrap justify-center gap-2" aria-label="Paginação">
                                <a
                                    v-for="link in pastEvents.links"
                                    :key="link.url"
                                    :href="link.url"
                                    :class="[
                                        'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                                        link.active
                                            ? 'bg-primary text-white'
                                            : 'text-text hover:bg-gray-100'
                                    ]"
                                    :aria-current="link.active ? 'page' : undefined"
                                >
                                    {{ link.label }}
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>