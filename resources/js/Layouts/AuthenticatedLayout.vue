<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const mobileMenuOpen = ref(false);
const showBackToTop = ref(false);

const onScroll = (): void => {
    showBackToTop.value = window.scrollY > 600;
};

onMounted(() => window.addEventListener('scroll', onScroll, { passive: true }));
onUnmounted(() => window.removeEventListener('scroll', onScroll));

const scrollToTop = (): void => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const settings = computed<Record<string, string | null>>(
    () => (usePage().props.settings as Record<string, string | null> | undefined) ?? {}
);

const navigation = [
    { name: 'Início', href: route('home'), route: 'home' },
    { name: 'Agenda', href: route('agenda'), route: 'agenda*' },
    { name: 'Pastorais', href: route('pastorais'), route: 'pastorais*' },
    { name: 'Comunidades', href: route('comunidades'), route: 'comunidades*' },
    { name: 'Notícias', href: route('noticias'), route: 'noticias*' },
    { name: 'Galeria', href: route('galeria'), route: 'galeria' },
    { name: 'Informações', href: route('page.show', { page: 'informacoes' }), route: 'page.show' },
];

const isActive = (pattern: string): boolean => route().current(pattern);
</script>

<template>
    <div class="min-h-screen bg-background flex flex-col">
        <!-- Header -->
        <header class="bg-white shadow-sm sticky top-0 z-50">
            <nav class="container mx-auto px-4" aria-label="Navegação principal">
                <div class="flex items-center justify-between h-16 lg:h-20">
                    <!-- Logo -->
                    <Link :href="route('home')" class="flex items-center gap-3" aria-label="Paróquia Senhor Bom Jesus - Início">
                        <svg class="w-10 h-10" viewBox="0 0 64 64" aria-hidden="true">
                            <rect width="64" height="64" rx="14" fill="#01204c" />
                            <path d="M36 10h-8v16H12v8h16v20h8V34h16v-8H36z" fill="#ffffff" />
                        </svg>
                        <span class="text-base sm:text-xl font-bold text-primary leading-tight">Paróquia<br class="sm:hidden" /> Senhor Bom Jesus</span>
                    </Link>

                    <!-- Desktop Navigation -->
                    <div class="hidden md:flex items-center gap-6 xl:gap-8">
                        <Link
                            v-for="item in navigation"
                            :key="item.name"
                            :href="item.href"
                            :class="[
                                'group font-medium transition-colors relative py-2',
                                isActive(item.route) ? 'text-primary' : 'text-text hover:text-primary',
                            ]"
                            :aria-current="isActive(item.route) ? 'page' : undefined"
                        >
                            {{ item.name }}
                            <span
                                :class="[
                                    'absolute bottom-0 left-0 right-0 h-0.5 bg-primary origin-center transition-transform',
                                    isActive(item.route) ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100',
                                ]"
                            />
                        </Link>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="md:hidden p-2.5 -mr-2 rounded-lg text-text hover:bg-gray-100"
                        aria-label="Abrir menu"
                        :aria-expanded="mobileMenuOpen"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Mobile Navigation -->
                <div v-show="mobileMenuOpen" class="md:hidden py-4 border-t animate-slide-down">
                    <div class="flex flex-col gap-2">
                        <Link
                            v-for="item in navigation"
                            :key="item.name"
                            :href="item.href"
                            :class="[
                                'px-4 py-3 font-medium rounded-lg transition-colors',
                                isActive(item.route) ? 'bg-primary/10 text-primary' : 'text-text hover:bg-gray-50',
                            ]"
                            :aria-current="isActive(item.route) ? 'page' : undefined"
                        >
                            {{ item.name }}
                        </Link>
                    </div>
                </div>
            </nav>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Back to top -->
        <button
            v-show="showBackToTop"
            @click="scrollToTop"
            class="fixed bottom-6 right-6 z-50 w-12 h-12 rounded-full bg-primary text-white shadow-lg flex items-center justify-center hover:bg-primary-light transition-colors"
            aria-label="Voltar ao topo"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
        </button>

        <!-- Footer -->
        <footer class="bg-primary text-white py-12">
            <div class="container mx-auto px-4">
                <div class="grid gap-8 md:grid-cols-3">
                    <div>
                        <h3 class="text-lg font-bold mb-4">Paróquia Senhor Bom Jesus</h3>
                        <p class="opacity-80 text-sm leading-relaxed">
                            Uma comunidade de fé, esperança e caridade servindo ao Senhor e aos irmãos.
                        </p>
                        <p class="mt-3 text-sm">
                            <a href="https://www.diocesemontenegro.org.br/paroquias/paroquia-senhor-bom-jesus" target="_blank" rel="noopener" class="underline opacity-80 hover:opacity-100">Diocese de Montenegro</a>
                        </p>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold mb-4">Contato</h3>
                        <address class="not-italic text-sm opacity-80 space-y-2">
                            <p>{{ settings.address ?? 'R. Marechal Deodoro, 89 - Centro, Triunfo - RS, 95840-000' }}</p>
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                {{ settings.phones ?? '(51) 3654-1365 / (51) 99844-6019' }}
                            </p>
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                {{ settings.email ?? 'psbj@diocesemontenegro.org.br' }}
                            </p>
                        </address>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold mb-4">Horários de Missa</h3>
                        <p class="text-sm opacity-80 whitespace-pre-line">{{ settings.mass_times ?? 'Quinta e Sábado: 19h\nDomingo: 18h30\n1ª Sexta do mês: 15h' }}</p>
                    </div>
                </div>
                <div class="border-t border-white/20 mt-8 pt-8 text-center text-sm opacity-60">
                    <p>&copy; {{ new Date().getFullYear() }} Paróquia Senhor Bom Jesus. Todos os direitos reservados.</p>
                </div>
            </div>
        </footer>
    </div>
</template>