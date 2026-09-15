<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

interface Event {
    id: number;
    title: string;
    description: string | null;
    start_time: string;
    end_time: string | null;
    location: string | null;
}

interface Props {
    event: Event;
}

const props = defineProps<Props>();

const toCalendarFormat = (dateString: string): string => {
    const d = new Date(dateString);
    const pad = (n: number): string => String(n).padStart(2, '0');
    return `${d.getFullYear()}${pad(d.getMonth() + 1)}${pad(d.getDate())}T${pad(d.getHours())}${pad(d.getMinutes())}00`;
};

const googleCalendarUrl = computed((): string => {
    const params = new URLSearchParams({
        action: 'TEMPLATE',
        text: props.event.title,
        dates: `${toCalendarFormat(props.event.start_time)}/${toCalendarFormat(props.event.end_time ?? props.event.start_time)}`,
        details: props.event.description ?? '',
        location: props.event.location ?? '',
    });
    return `https://calendar.google.com/calendar/render?${params.toString()}`;
});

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
        <Head :title="event.title" />
        <section class="bg-primary text-white py-16 lg:py-24">
            <div class="container mx-auto px-4">
                <div class="max-w-3xl">
                    <Link href="/agenda" class="inline-flex items-center text-white/80 hover:text-white mb-6 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Voltar à agenda
                    </Link>
                    <h1 class="text-4xl lg:text-5xl font-bold mb-4">{{ event.title }}</h1>
                    <div class="flex flex-wrap gap-6 text-lg opacity-90">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>{{ formatDate(event.start_time) }}</span>
                        </div>
                        <div v-if="event.end_time" class="flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Término: {{ formatShortDate(event.end_time) }}</span>
                        </div>
                        <div v-if="event.location" class="flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ event.location }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div class="max-w-3xl mx-auto">
                    <div class="mb-8">
                        <a
                            :href="googleCalendarUrl"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex items-center px-5 py-2.5 bg-primary text-white font-medium rounded-lg hover:bg-primary-light transition-colors"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Adicionar ao calendário
                        </a>
                    </div>
                    <div v-if="event.description" class="prose prose-primary max-w-none text-text">
                        {{ event.description }}
                    </div>
                    <div v-else class="text-center py-12">
                        <p class="text-text-light">Nenhuma descrição adicional para este evento.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>