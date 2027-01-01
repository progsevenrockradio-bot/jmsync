<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    projects: Array,
    categories: Array,
    pageContent: Object,
});

const activeCategory = ref('all');

const filteredProjects = computed(() => {
    if (activeCategory.value === 'all') {
        return props.projects;
    }
    return props.projects.filter(p => p.category_slug === activeCategory.value);
});
</script>

<template>
    <Head title="Proyectos" />

    <div class="cmsmasters_headline">
        <div class="cmsmasters_headline_inner">
            <h1 class="cmsmasters_headline_title">{{ pageContent?.hero_title || 'Proyectos y soluciones tecnológicas' }}</h1>
            <p style="color:#cbd5e1;margin-top:16px;max-width:760px;line-height:1.7;">
                {{ pageContent?.hero_subtitle || 'Una selección de proyectos que muestran cómo se aplican las tecnologías a necesidades concretas. Cada caso explica el objetivo, el trabajo realizado y el resultado comprobado.' }}
            </p>
        </div>
    </div>

    <section class="portfolio-list-section">

        <!-- Filter bar -->
        <div class="portfolio-filters">
            <button
                @click="activeCategory = 'all'"
                :style="activeCategory === 'all' ? 'background: #4dd8e3; color: #0d0e12; border-color: #4dd8e3;' : 'background: transparent; color: #fff; border-color: rgba(255,255,255,0.15);'"
                style="padding: 10px 24px; font-size: 0.8rem; font-weight: 700; border: 2px solid; text-transform: uppercase; cursor: pointer; transition: var(--jmsync-transition);"
            >
                Todos
            </button>
            <button
                v-for="cat in categories"
                :key="cat.slug"
                @click="activeCategory = cat.slug"
                :style="activeCategory === cat.slug ? 'background: #4dd8e3; color: #0d0e12; border-color: #4dd8e3;' : 'background: transparent; color: #fff; border-color: rgba(255,255,255,0.15);'"
                style="padding: 10px 24px; font-size: 0.8rem; font-weight: 700; border: 2px solid; text-transform: uppercase; cursor: pointer; transition: var(--jmsync-transition);"
            >
                {{ cat.name }}
            </button>
        </div>

        <!-- Project Grid -->
        <div class="portfolio-grid">
            <div
                v-for="project in filteredProjects"
                :key="project.id"
                class="portfolio-card"
                style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.06); transition: var(--jmsync-transition); overflow: hidden;"
            >
                <Link :href="`/portfolio/${project.slug}`" style="display: block;">
                    <div style="aspect-ratio: 4/3; overflow: hidden; background: rgba(77,216,227,0.05);">
                        <img
                            v-if="project.featured_image"
                            :src="project.featured_image"
                            :alt="project.title"
                            style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;"
                            onmouseover="this.style.transform='scale(1.05)'"
                            onmouseout="this.style.transform='scale(1)'"
                        />
                    </div>
                    <div style="padding: 24px;">
                        <span style="font-size: 0.7rem; font-weight: 700; color: #4dd8e3; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 8px;">
                            {{ project.category }}
                        </span>
                        <h2 style="font-size: 1.2rem; font-weight: 700; color: #fff; line-height: 1.4; margin: 0 0 12px;">
                            {{ project.title }}
                        </h2>
                        <p style="font-size: 0.85rem; color: rgba(255,255,255,0.55); line-height: 1.6; margin: 0;">
                            {{ project.excerpt }}
                        </p>
                    </div>
                </Link>
            </div>
        </div>

    </section>
</template>

<style scoped>
.portfolio-list-section {
    padding: 80px 40px;
    max-width: 1200px;
    width: 100%;
    box-sizing: border-box;
    margin: 0 auto;
}

.portfolio-filters {
    display: flex;
    gap: 16px;
    justify-content: center;
    margin-bottom: 48px;
    flex-wrap: wrap;
}

.portfolio-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 32px;
}

@media (max-width: 768px) {
    .portfolio-list-section {
        padding: 48px 20px;
    }
    .portfolio-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
}
</style>
