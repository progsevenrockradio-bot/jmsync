<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    project: Object,
    relatedProjects: Array,
});

const { isEn, prefix } = useLocale();
</script>

<template>
    <Head :title="project.title" />

    <div class="cmsmasters_headline">
        <div class="cmsmasters_headline_inner">
            <h1 class="cmsmasters_headline_title">{{ project.title }}</h1>
        </div>
    </div>

    <section class="project-detail-section">

        <div class="project-detail-grid">
            
            <!-- Left: Image & Description -->
            <div>
                <div style="aspect-ratio: 16/9; background: rgba(77,216,227,0.05); margin-bottom: 40px; overflow: hidden; border: 1px solid rgba(255,255,255,0.08);">
                    <img
                        v-if="project.featured_image"
                        :src="project.featured_image"
                        :alt="project.title"
                        style="width: 100%; height: 100%; object-fit: cover;"
                    />
                </div>
                <div class="project-description">
                    <h2 style="font-size: 1.5rem; font-weight: 700; color: #fff; margin-bottom: 20px;">{{ isEn ? 'Project Details' : 'Detalle del Proyecto' }}</h2>
                    <div class="rich-html-content" v-html="project.description"></div>
                </div>
            </div>

            <!-- Right: Project Meta Card -->
            <div>
                <div style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.06); padding: 32px;">
                    <h3 style="font-size: 1.2rem; font-weight: 700; color: #fff; margin-bottom: 24px; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 16px;">
                        {{ isEn ? 'Information' : 'Información' }}
                    </h3>
                    
                    <div style="margin-bottom: 20px;">
                        <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #4dd8e3; display: block; margin-bottom: 4px;">{{ isEn ? 'Category' : 'Categoría' }}</span>
                        <span style="font-size: 0.95rem; color: #fff;">{{ project.category }}</span>
                    </div>

                    <div style="margin-bottom: 20px;" v-if="project.client">
                        <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #4dd8e3; display: block; margin-bottom: 4px;">{{ isEn ? 'Client' : 'Cliente' }}</span>
                        <span style="font-size: 0.95rem; color: #fff;">{{ project.client }}</span>
                    </div>

                    <div style="margin-bottom: 20px;" v-if="project.completed_at">
                        <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #4dd8e3; display: block; margin-bottom: 4px;">{{ isEn ? 'Year' : 'Año' }}</span>
                        <span style="font-size: 0.95rem; color: #fff;">{{ project.completed_at }}</span>
                    </div>

                    <div style="margin-top: 32px;" v-if="project.project_url">
                        <a
                            :href="project.project_url"
                            target="_blank"
                            class="btn-jmsync btn-jmsync-accent"
                            style="width: 100%; text-align: center;"
                        >
                            {{ isEn ? 'Visit Website' : 'Visitar Sitio' }}
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Related Projects -->
        <div v-if="relatedProjects?.length" style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 60px;">
            <h3 style="font-size: 1.5rem; font-weight: 800; color: #fff; margin-bottom: 40px; text-transform: uppercase; letter-spacing: 0.05em;">
                <template v-if="isEn">Related <span class="text-outline">Projects</span></template>
                <template v-else>Proyectos <span class="text-outline">Relacionados</span></template>
            </h3>
            <div class="related-projects-grid">
                <div v-for="rel in relatedProjects" :key="rel.id" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.06); transition: var(--jmsync-transition);">
                    <Link :href="`${prefix}/portfolio/${rel.slug}`" style="display: block;">
                        <div style="aspect-ratio: 4/3; overflow: hidden; background: rgba(77,216,227,0.05);">
                            <img
                                v-if="rel.featured_image"
                                :src="rel.featured_image"
                                :alt="rel.title"
                                style="width: 100%; height: 100%; object-fit: cover;"
                            />
                        </div>
                        <div style="padding: 16px;">
                            <h4 style="font-size: 0.95rem; font-weight: 700; color: #fff; margin: 0;">{{ rel.title }}</h4>
                        </div>
                    </Link>
                </div>
            </div>
        </div>

    </section>
</template>

<style scoped>
.project-detail-section {
    padding: 80px 40px;
    max-width: 1200px;
    width: 100%;
    box-sizing: border-box;
    margin: 0 auto;
}

.project-detail-grid {
    display: grid;
    grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
    gap: 60px;
    margin-bottom: 80px;
}

.project-description {
    font-size: 1rem;
    color: #cbd5e1;
    line-height: 1.8;
}

.rich-html-content :deep(p) {
    margin: 0 0 1rem;
}

.rich-html-content :deep(h2),
.rich-html-content :deep(h3),
.rich-html-content :deep(h4) {
    color: #fff;
    font-weight: 700;
    margin: 1.5rem 0 0.75rem;
}

.rich-html-content :deep(ul),
.rich-html-content :deep(ol) {
    margin: 0 0 1rem;
    padding-left: 1.5rem;
}

.rich-html-content :deep(li) {
    margin-bottom: 0.4rem;
}

.rich-html-content :deep(a) {
    color: #4dd8e3;
    text-decoration: underline;
}

.related-projects-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

@media (max-width: 768px) {
    .project-detail-section {
        padding: 48px 20px;
    }
    .project-detail-grid,
    .related-projects-grid {
        grid-template-columns: 1fr;
        gap: 32px;
    }
}
</style>
