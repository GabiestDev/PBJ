<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

interface Page {
    id: number;
    title: string;
    content: string;
}

interface Props {
    page: Page;
}

defineProps<Props>();
</script>

<template>
    <div class="min-h-screen bg-background">
        <Head :title="page.title" />
        <section class="bg-primary text-white py-16 lg:py-24">
            <div class="mx-auto w-full max-w-3xl px-4">
                <h1 class="text-4xl lg:text-5xl font-bold mb-4">{{ page.title }}</h1>
            </div>
        </section>

        <section class="py-16 lg:py-24 bg-white">
            <div class="mx-auto w-full max-w-3xl px-4">
                <div class="prose prose-primary max-w-none text-text">
                    <div v-html="page.content" />
                </div>
            </div>
        </section>
    </div>
</template>