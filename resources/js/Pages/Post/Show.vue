<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import CoverImage from '@/Components/CoverImage.vue';

interface Post {
    id: number;
    title: string;
    content: string;
    image_url: string | null;
    published_at: string;
    user: {
        name: string;
    };
}

interface Props {
    post: Post;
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
        <Head :title="post.title" />
        <article class="bg-white">
            <header class="bg-primary text-white py-16 lg:py-24">
                <div class="container mx-auto px-4 max-w-3xl">
                    <Link href="/noticias" class="inline-flex items-center text-white/80 hover:text-white mb-6 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Voltar às notícias
                    </Link>
                    <time
                        :datetime="post.published_at"
                        class="text-sm opacity-80 mb-4 block"
                    >
                        Publicado em {{ formatDate(post.published_at) }} por {{ post.user.name }}
                    </time>
                    <h1 class="text-4xl lg:text-5xl font-bold mb-4">{{ post.title }}</h1>
                </div>
            </header>

            <div class="max-w-4xl mx-auto -mt-12 mb-8 px-4">
                <div class="rounded-xl overflow-hidden shadow-lg h-64 md:h-96">
                    <CoverImage :src="post.image_url" :alt="post.title" />
                </div>
            </div>

            <section class="py-16 lg:py-24 bg-white">
                <div class="container mx-auto px-4 max-w-3xl">
                    <div class="prose prose-primary max-w-none text-text">
                        <div v-html="post.content" />
                    </div>
                </div>
            </section>
        </article>
    </div>
</template>