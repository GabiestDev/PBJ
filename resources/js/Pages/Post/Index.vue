<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import CoverImage from '@/Components/CoverImage.vue';

interface Post {
    id: number;
    title: string;
    excerpt: string | null;
    image_url: string | null;
    published_at: string;
    user: {
        name: string;
    };
}

interface PaginatedPosts {
    data: Post[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
    links: { url: string | null; label: string; active: boolean }[];
}

interface Props {
    posts: PaginatedPosts;
}

defineProps<Props>();

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('pt-BR', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
    });
};
</script>

<template>
    <div class="min-h-screen bg-background">
        <Head title="Notícias" />
        <section class="bg-primary text-white py-16 lg:py-24">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl lg:text-5xl font-bold mb-4">Notícias e Comunicados</h1>
                <p class="text-xl opacity-90 max-w-2xl mx-auto">
                    Fique por dentro de tudo que acontece na nossa paróquia
                </p>
            </div>
        </section>

        <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-4">
                <div v-if="posts.data.length === 0" class="text-center py-12">
                    <p class="text-text-light text-lg">Nenhuma notícia publicada no momento.</p>
                </div>

                <div v-else class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="post in posts.data"
                        :key="post.id"
                        class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow"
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
                                {{ formatDate(post.published_at) }}
                            </time>
                            <h3 class="text-lg font-bold text-primary mb-2 line-clamp-2">{{ post.title }}</h3>
                            <p v-if="post.excerpt" class="text-text mb-4 line-clamp-3">{{ post.excerpt }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-text-light">{{ post.user.name }}</span>
                                <Link
                                    :href="`/noticias/${post.id}`"
                                    class="text-primary font-medium hover:text-primary-light transition-colors"
                                >
                                    Ler mais
                                    <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </Link>
                            </div>
                        </div>
                    </article>
                </div>

                <div v-if="posts.links.length > 3" class="mt-12 flex justify-center">
                    <nav class="flex flex-wrap justify-center gap-2" aria-label="Paginação">
                        <a
                            v-for="link in posts.links"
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
        </section>
    </div>
</template>