<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import CoverImage from '@/Components/CoverImage.vue';
import Carousel from '@/Components/Carousel.vue';

interface Page {
    id: number;
    title: string;
    slug: string;
    content: string;
}

interface Event {
    id: number;
    title: string;
    description: string | null;
    start_time: string;
    end_time: string | null;
    location: string | null;
}

interface Post {
    id: number;
    title: string;
    excerpt: string | null;
    image_url: string | null;
    published_at: string;
}

interface Props {
    parishHistory: Page;
    upcomingEvents: Event[];
    latestPosts: Post[];
    latestPhotos: Array<{ id: number; title: string | null; image_url: string }>;
    settings: Record<string, string | null>;
}

const props = defineProps<Props>();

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
        <Head title="Início" />
        <!-- Hero Section -->
        <section class="relative bg-primary text-white py-20 lg:py-32 overflow-hidden">
            <img
                :src="props.settings?.hero_image ?? '/images/matriz-senhor-bom-jesus.jpg'"
                alt="Igreja Matriz Senhor Bom Jesus do Triunfo"
                class="absolute inset-0 w-full h-full object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-b from-primary/80 via-primary/60 to-primary/80"></div>
            <div class="container relative mx-auto px-4 text-center">
                <h1 class="text-4xl lg:text-6xl font-bold mb-6">{{ props.settings?.hero_title ?? 'Paróquia Senhor Bom Jesus' }}</h1>
                <p class="text-xl lg:text-2xl opacity-90 max-w-3xl mx-auto">
                    {{ props.settings?.hero_subtitle ?? 'Uma comunidade de fé, esperança e caridade em Triunfo · Diocese de Montenegro' }}
                </p>
            </div>
        </section>

        <!-- Acesso Rápido -->
        <section class="py-12 bg-white border-b border-gray-100">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 max-w-4xl mx-auto">
                    <Link
                        href="/agenda"
                        class="flex items-center gap-3 p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-primary/30 transition-all"
                    >
                        <span class="w-11 h-11 flex-shrink-0 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <span>
                            <span class="block font-bold text-primary">Agenda</span>
                            <span class="block text-sm text-text-light">Missas e eventos</span>
                        </span>
                    </Link>
                    <Link
                        href="/pastorais"
                        class="flex items-center gap-3 p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-primary/30 transition-all"
                    >
                        <span class="w-11 h-11 flex-shrink-0 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </span>
                        <span>
                            <span class="block font-bold text-primary">Pastorais</span>
                            <span class="block text-sm text-text-light">Grupos e serviços</span>
                        </span>
                    </Link>
                    <Link
                        href="/noticias"
                        class="flex items-center gap-3 p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-primary/30 transition-all"
                    >
                        <span class="w-11 h-11 flex-shrink-0 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </span>
                        <span>
                            <span class="block font-bold text-primary">Notícias</span>
                            <span class="block text-sm text-text-light">Comunicados</span>
                        </span>
                    </Link>
                    <Link
                        href="/pagina/informacoes"
                        class="flex items-center gap-3 p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-primary/30 transition-all"
                    >
                        <span class="w-11 h-11 flex-shrink-0 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <span>
                            <span class="block font-bold text-primary">Informações</span>
                            <span class="block text-sm text-text-light">Missas e sacramentos</span>
                        </span>
                    </Link>
                </div>
            </div>
        </section>

        <!-- História da Paróquia -->
        <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto">
                    <header class="text-center mb-12">
                        <h2 class="text-3xl lg:text-4xl font-bold text-primary mb-4">Nossa História</h2>
                        <div class="w-20 h-1 bg-primary mx-auto"></div>
                    </header>
                    <div class="prose prose-primary max-w-none text-text">
                        <div v-html="parishHistory.content" />
                    </div>
                    <div class="text-center mt-8">
                        <Link
                            :href="`/pagina/${parishHistory.slug}`"
                            class="inline-flex items-center px-6 py-3 bg-primary text-white font-medium rounded-lg hover:bg-primary-light transition-colors"
                        >
                            Ler mais
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Próximos Eventos -->
        <section class="py-16 lg:py-24 bg-gray-50">
            <div class="container mx-auto px-4">
                <header class="text-center mb-12">
                    <h2 class="text-3xl lg:text-4xl font-bold text-primary mb-4">Próximos Eventos</h2>
                    <div class="w-20 h-1 bg-primary mx-auto"></div>
                </header>

                <div v-if="upcomingEvents.length === 0" class="text-center py-12">
                    <p class="text-text-light text-lg">Nenhum evento agendado no momento.</p>
                </div>

                <Carousel v-else>
                    <div
                        v-for="event in upcomingEvents"
                        :key="event.id"
                        class="snap-start shrink-0 basis-[85%] sm:basis-[47%] lg:basis-[31.5%]"
                    >
                    <article
                        class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow h-full"
                    >
                        <div class="p-6">
                            <time
                                :datetime="event.start_time"
                                class="inline-flex items-center px-3 py-1 text-sm font-medium text-primary bg-primary/10 rounded-full mb-4"
                            >
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ formatDate(event.start_time) }}
                            </time>
                            <h3 class="text-xl font-bold text-primary mb-2">{{ event.title }}</h3>
                            <p v-if="event.description" class="text-text mb-4 line-clamp-3">{{ event.description }}</p>
                            <div v-if="event.location" class="flex items-center text-text-light text-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ event.location }}
                            </div>
                        </div>
                    </article>
                    </div>
                </Carousel>

                <div class="text-center mt-10">
                    <Link
                        href="/agenda"
                        class="inline-flex items-center px-6 py-3 border-2 border-primary text-primary font-medium rounded-lg hover:bg-primary hover:text-white transition-colors"
                    >
                        Ver agenda completa
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>
            </div>
        </section>

        <!-- Últimas Notícias -->
        <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-4">
                <header class="text-center mb-12">
                    <h2 class="text-3xl lg:text-4xl font-bold text-primary mb-4">Últimas Notícias</h2>
                    <div class="w-20 h-1 bg-primary mx-auto"></div>
                </header>

                <div v-if="latestPosts.length === 0" class="text-center py-12">
                    <p class="text-text-light text-lg">Nenhuma notícia publicada recentemente.</p>
                </div>

                <Carousel v-else>
                    <div
                        v-for="post in latestPosts"
                        :key="post.id"
                        class="snap-start shrink-0 basis-[85%] sm:basis-[47%] lg:basis-[31.5%]"
                    >
                    <article
                        class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow h-full"
                    >
                        <div class="relative h-48 overflow-hidden">
                            <CoverImage
                                :src="post.image_url"
                                :alt="post.title"
                                img-class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                            />
                        </div>
                        <div class="p-6">
                            <time
                                :datetime="post.published_at"
                                class="text-sm text-text-light mb-2 block"
                            >
                                {{ formatShortDate(post.published_at) }}
                            </time>
                            <h3 class="text-lg font-bold text-primary mb-2 line-clamp-2">{{ post.title }}</h3>
                            <p v-if="post.excerpt" class="text-text mb-4 line-clamp-3">{{ post.excerpt }}</p>
                            <Link
                                :href="`/noticias/${post.id}`"
                                class="inline-flex items-center text-primary font-medium hover:text-primary-light transition-colors"
                            >
                                Ler mais
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </Link>
                        </div>
                    </article>
                    </div>
                </Carousel>

                <div class="text-center mt-10">
                    <Link
                        href="/noticias"
                        class="inline-flex items-center px-6 py-3 border-2 border-primary text-primary font-medium rounded-lg hover:bg-primary hover:text-white transition-colors"
                    >
                        Ver todas as notícias
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>
            </div>
        </section>
        <!-- Galeria -->
        <section class="py-16 lg:py-24 bg-gray-50">
            <div class="container mx-auto px-4">
                <header class="text-center mb-12">
                    <h2 class="text-3xl lg:text-4xl font-bold text-primary mb-4">Galeria</h2>
                    <div class="w-20 h-1 bg-primary mx-auto"></div>
                </header>

                <div v-if="latestPhotos.length === 0" class="text-center py-12">
                    <p class="text-text-light text-lg">Nenhuma foto publicada recentemente.</p>
                </div>

                <Carousel v-else>
                    <div
                        v-for="photo in latestPhotos"
                        :key="photo.id"
                        class="snap-start shrink-0 basis-[85%] sm:basis-[47%] lg:basis-[31.5%]"
                    >
                        <div class="rounded-xl overflow-hidden h-64 shadow-sm">
                            <CoverImage :src="photo.image_url" :alt="photo.title ?? 'Foto da paróquia'" />
                        </div>
                        <p v-if="photo.title" class="mt-2 text-center text-sm text-text-light line-clamp-2">{{ photo.title }}</p>
                    </div>
                </Carousel>

                <div class="text-center mt-10">
                    <Link
                        href="/galeria"
                        class="inline-flex items-center px-6 py-3 border-2 border-primary text-primary font-medium rounded-lg hover:bg-primary hover:text-white transition-colors"
                    >
                        Ver galeria completa
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>
            </div>
        </section>
    </div>
</template>