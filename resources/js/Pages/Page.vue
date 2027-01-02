<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    cmsPage: Object,
});

const { isEn, routePath } = useLocale();
</script>

<template>
    <Head :title="cmsPage?.title || (isEn ? 'Page' : 'Página')" />

    <div class="cmsmasters_headline">
        <div class="cmsmasters_headline_inner">
            <h1 class="cmsmasters_headline_title">{{ cmsPage?.hero_title || cmsPage?.title }}</h1>
        </div>
    </div>

    <section class="cms-page-section">
        <p v-if="cmsPage?.hero_subtitle" class="cms-page-subtitle">
            {{ cmsPage.hero_subtitle }}
        </p>

        <div v-if="cmsPage?.body" class="cms-page-body">
            {{ cmsPage.body }}
        </div>

        <div class="cms-page-actions">
            <Link :href="routePath('/contacto', '/en/contact')" class="btn-jmsync btn-jmsync-accent">
                {{ isEn ? 'Contact JMSync' : 'Contactar con JMSync' }}
            </Link>
        </div>
    </section>
</template>

<style scoped>
.cms-page-section {
    padding: 80px 40px;
    max-width: 900px;
    margin: 0 auto;
}

.cms-page-subtitle {
    font-size: 1.15rem;
    color: #d1d5db;
    line-height: 1.7;
    margin-bottom: 32px;
}

.cms-page-body {
    font-size: 1rem;
    color: #cbd5e1;
    line-height: 1.85;
    white-space: pre-line;
    margin-bottom: 48px;
}

.cms-page-actions {
    border-top: 1px solid rgba(255,255,255,0.08);
    padding-top: 32px;
}

@media (max-width: 768px) {
    .cms-page-section {
        padding: 48px 20px;
    }
}
</style>

