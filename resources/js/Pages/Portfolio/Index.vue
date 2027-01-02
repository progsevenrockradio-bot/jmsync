<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    projects: Array,
    categories: Array,
    pageContent: Object,
});

const { isEn, prefix } = useLocale();
const activeCategory = ref('all');

const filteredProjects = computed(() => {
    const list = activeCategory.value === 'all'
        ? [...(props.projects || [])]
        : (props.projects || []).filter(p => p.category_slug === activeCategory.value);

    // Keep 7/5 then 5/7 alternation while placing Seven Rock Radio in the wide 7-col slot of row 2
    if (list.length >= 4 && list[2]?.slug?.includes('seven-rock-radio') && !list[3]?.slug?.includes('seven-rock-radio')) {
        [list[2], list[3]] = [list[3], list[2]];
    }

    return list;
});

function bentoSpanClass(idx, total) {
    if (total === 1) {
        return 'bento-span-12';
    }
    if (total % 2 === 1 && idx === total - 1) {
        return 'bento-span-12';
    }

    const row = Math.floor(idx / 2);
    const isFirstInRow = idx % 2 === 0;
    const isEvenRow = row % 2 === 0;

    if (isEvenRow) {
        return isFirstInRow ? 'bento-span-7' : 'bento-span-5';
    }

    return isFirstInRow ? 'bento-span-5' : 'bento-span-7';
}

function bentoGlowClass(idx) {
    const palette = ['bento-glow--cyan', 'bento-glow--gold', 'bento-glow--blue'];
    return palette[idx % palette.length];
}
</script>

<template>
    <Head :title="isEn ? 'Projects' : 'Proyectos'" />

    <div class="cmsmasters_headline">
        <div class="cmsmasters_headline_inner">
            <h1 class="cmsmasters_headline_title">{{ pageContent?.hero_title || (isEn ? 'Projects and technology solutions' : 'Proyectos y soluciones tecnológicas') }}</h1>
            <p class="portfolio-hero-subtitle">
                {{ pageContent?.hero_subtitle || (isEn
                    ? 'A selection of projects showing how technology is applied to real needs. Each case explains the objective, the work carried out and the verified result.'
                    : 'Una selección de proyectos que muestran cómo se aplican las tecnologías a necesidades concretas. Cada caso explica el objetivo, el trabajo realizado y el resultado comprobado.') }}
            </p>
        </div>
    </div>

    <section class="portfolio-list-section">

        <!-- Filter bar -->
        <div class="portfolio-filters" role="group" :aria-label="isEn ? 'Filter projects by category' : 'Filtrar proyectos por categoría'">
            <button
                type="button"
                @click="activeCategory = 'all'"
                :class="['portfolio-filter-btn', { 'is-active': activeCategory === 'all' }]"
                :aria-pressed="activeCategory === 'all'"
            >
                {{ isEn ? 'All' : 'Todos' }}
            </button>
            <button
                type="button"
                v-for="cat in categories"
                :key="cat.slug"
                @click="activeCategory = cat.slug"
                :class="['portfolio-filter-btn', { 'is-active': activeCategory === cat.slug }]"
                :aria-pressed="activeCategory === cat.slug"
            >
                {{ cat.name }}
            </button>
        </div>

        <!-- Bento Grid (12 cols desktop: 7/5 & 5/7, 2 cols tablet, 1 col mobile) -->
        <div v-if="filteredProjects.length" class="bento-grid">
            <article
                v-for="(project, idx) in filteredProjects"
                :key="project.id"
                :class="['bento-card', bentoSpanClass(idx, filteredProjects.length), bentoGlowClass(idx)]"
            >
                <Link :href="`${prefix}/portfolio/${project.slug}`" class="bento-card-link">
                    <div class="bento-media">
                        <img
                            v-if="project.featured_image"
                            :src="project.featured_image"
                            :alt="project.title"
                            loading="lazy"
                            decoding="async"
                            class="bento-img"
                        />
                        <div v-else class="bento-placeholder" aria-hidden="true"></div>
                    </div>

                    <div class="bento-body">
                        <div class="bento-meta">
                            <span v-if="project.category" class="bento-category">
                                {{ project.category }}
                            </span>
                        </div>
                        <h2 class="bento-title">
                            {{ project.title }}
                        </h2>
                        <p v-if="project.excerpt" class="bento-excerpt">
                            {{ project.excerpt }}
                        </p>
                        <span class="bento-cta">{{ isEn ? 'View project →' : 'Ver proyecto →' }}</span>
                    </div>
                </Link>
            </article>
        </div>

        <p v-else class="portfolio-empty">
            No hay proyectos publicados en esta categoría por el momento.
        </p>

    </section>
</template>

<style scoped>
.portfolio-hero-subtitle {
    color: #cbd5e1;
    margin-top: 16px;
    max-width: 760px;
    line-height: 1.7;
}

.portfolio-list-section {
    padding: 64px 40px 96px;
    max-width: 1240px;
    width: 100%;
    box-sizing: border-box;
    margin: 0 auto;
}

.portfolio-filters {
    display: flex;
    gap: 12px;
    justify-content: center;
    margin-bottom: 48px;
    flex-wrap: wrap;
}

.portfolio-filter-btn {
    padding: 10px 22px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.02);
    color: #e2e8f0;
    cursor: pointer;
    transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
}

.portfolio-filter-btn:hover {
    border-color: rgba(77, 216, 227, 0.5);
    color: #ffffff;
}

.portfolio-filter-btn.is-active {
    background: #4dd8e3;
    color: #0d0e12;
    border-color: #4dd8e3;
}

/* 12-column Bento Grid */
.bento-grid {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 24px;
    align-items: stretch;
}

.bento-span-12 {
    grid-column: span 12;
}

.bento-span-7 {
    grid-column: span 7;
}

.bento-span-5 {
    grid-column: span 5;
}

.bento-card {
    position: relative;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.09);
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.03) 0%, rgba(17, 19, 24, 0.96) 100%);
    overflow: hidden;
    transition: border-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
}

.bento-card::before {
    content: '';
    position: absolute;
    inset: 0;
    pointer-events: none;
    opacity: 0.7;
}

.bento-glow--cyan::before {
    background: radial-gradient(circle at 85% 12%, rgba(77, 216, 227, 0.14), transparent 55%);
}

.bento-glow--gold::before {
    background: radial-gradient(circle at 85% 12%, rgba(214, 180, 84, 0.14), transparent 55%);
}

.bento-glow--blue::before {
    background: radial-gradient(circle at 85% 12%, rgba(114, 163, 255, 0.15), transparent 55%);
}

.bento-card:hover {
    transform: translateY(-3px);
    border-color: rgba(77, 216, 227, 0.38);
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45), 0 0 28px rgba(77, 216, 227, 0.08);
}

.bento-card-link {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    height: 100%;
    color: inherit;
    text-decoration: none;
}

.bento-media {
    width: 100%;
    height: 320px;
    padding: 16px;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: radial-gradient(circle at center, rgba(255, 255, 255, 0.025) 0%, #0d1017 100%);
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}

.bento-img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    transition: transform 0.35s ease;
}

.bento-card:hover .bento-img {
    transform: scale(1.03);
}

.bento-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(77, 216, 227, 0.08), rgba(114, 163, 255, 0.06));
}

.bento-body {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 24px 28px 28px;
}

.bento-meta {
    margin-bottom: 10px;
}

.bento-category {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #4dd8e3;
    background: rgba(77, 216, 227, 0.1);
    border: 1px solid rgba(77, 216, 227, 0.22);
    border-radius: 999px;
    padding: 4px 12px;
}

.bento-title {
    font-size: 1.3rem;
    font-weight: 800;
    color: #ffffff;
    line-height: 1.35;
    margin: 0 0 10px;
}

.bento-excerpt {
    font-size: 0.92rem;
    color: #cbd5e1;
    line-height: 1.65;
    margin: 0 0 18px;
    flex: 1;
}

.bento-cta {
    font-size: 0.82rem;
    font-weight: 700;
    color: #4dd8e3;
    letter-spacing: 0.04em;
}

.portfolio-empty {
    text-align: center;
    color: #cbd5e1;
    padding: 64px 0;
}

/* Tablet: 2 equal columns */
@media (max-width: 1023px) {
    .portfolio-list-section {
        padding: 48px 24px 72px;
    }

    .bento-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .bento-span-7,
    .bento-span-5 {
        grid-column: span 1;
    }

    .bento-span-12 {
        grid-column: span 2;
    }

    .bento-media {
        height: 250px;
        padding: 14px;
    }
}

/* Mobile: 1 column */
@media (max-width: 767px) {
    .portfolio-list-section {
        padding: 40px 16px 64px;
    }

    .portfolio-filters {
        margin-bottom: 32px;
        gap: 8px;
    }

    .portfolio-filter-btn {
        padding: 8px 16px;
        font-size: 0.74rem;
    }

    .bento-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .bento-span-12,
    .bento-span-7,
    .bento-span-5 {
        grid-column: span 1;
    }

    .bento-media {
        height: 220px;
        padding: 12px;
    }

    .bento-body {
        padding: 20px;
    }

    .bento-title {
        font-size: 1.15rem;
    }
}
</style>
