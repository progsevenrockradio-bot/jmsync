<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ServiceIllustration from '@/Components/ServiceIllustration.vue';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    featuredProjects: Array,
    latestPosts: Array,
    homeContent: Object,
});

const { isEn, prefix, routePath } = useLocale();
</script>

<template>
    <Head :title="isEn ? 'Home' : 'Inicio'" />

    <!-- ====================== HERO SECTION ====================== -->
    <section class="hero-section">
        <div class="hero-inner">
            <!-- Left: Heading + CTA -->
            <div class="hero-left">
                <h1 class="hero-heading">
                    {{ homeContent?.hero_title || 'Soluciones informáticas para tu negocio' }}
                </h1>
                <p class="hero-desc hero-desc--left">
                    {{ homeContent?.hero_subtitle || 'Soporte informático, desarrollo web e integración de sistemas para pymes y profesionales en Elche y Alicante. Te ayudo a mantener tus equipos y aplicaciones en funcionamiento y simplificar procesos.' }}
                </p>
                <div class="hero-actions">
                    <Link :href="routePath('/contacto', '/en/contact')" class="btn-jmsync btn-jmsync-accent hero-cta">
                        {{ homeContent?.cta_primary_label || (isEn ? 'Request a quote' : 'Solicitar presupuesto') }}
                    </Link>
                    <Link :href="routePath('/servicios', '/en/services')" class="btn-jmsync hero-cta">
                        {{ homeContent?.cta_secondary_label || (isEn ? 'View services' : 'Ver servicios') }}
                    </Link>
                </div>
            </div>

            <!-- Center: Visual + Trust block -->
            <div class="hero-center">
                <div class="hero-blob-wrap">
                    <div class="hero-blob"></div>
                </div>
                <p class="hero-trust">
                    {{ homeContent?.trust_block || 'Más de 25 años de trayectoria en tecnología, con experiencia en soporte, sistemas, redes, atención técnica a empresas y desarrollo de soluciones informáticas. Atención presencial en Elche y Alicante y remota según el proyecto.' }}
                </p>
            </div>
        </div>
    </section>

    <!-- ====================== ABOUT / SOBRE MÍ SECTION ====================== -->
    <section class="power-section">
        <div class="power-inner">
            <div class="power-heading-wrap">
                <h2 class="power-heading">
                    {{ homeContent?.about_heading || 'Sobre mí' }}
                </h2>
            </div>
            <div class="power-content">
                <p class="power-desc">
                    {{ homeContent?.about_body || 'Soy José Manuel Font Acuña. Trabajo con pymes y profesionales para resolver necesidades informáticas y transformar tareas repetitivas en procesos más eficientes. Mi experiencia combina soporte al usuario, mantenimiento de equipos, redes, sistemas, gestión técnica y desarrollo web. Analizo cada necesidad, propongo una solución proporcionada y verifico su funcionamiento.' }}
                </p>
                <p v-if="homeContent?.show_accreditation && homeContent?.accreditation_text" class="power-accreditation">
                    {{ homeContent.accreditation_text }}
                </p>
                <Link :href="routePath('/servicios', '/en/services')" class="btn-jmsync">
                    {{ homeContent?.cta_secondary_label || (isEn ? 'View services' : 'Ver servicios') }}
                </Link>
            </div>
        </div>
        <!-- Animated wave -->
        <div class="power-wave">
            <svg viewBox="0 0 1440 200" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,100 C360,0 720,200 1080,100 C1260,50 1380,120 1440,100 L1440,200 L0,200 Z"
                      fill="none" stroke="rgba(77,216,227,0.3)" stroke-width="1.5"/>
                <path d="M0,120 C400,20 800,220 1200,100 C1320,60 1400,130 1440,110"
                      fill="none" stroke="rgba(201,162,39,0.2)" stroke-width="1"/>
            </svg>
        </div>
    </section>

    <!-- ====================== SERVICES SECTION ====================== -->
    <section class="services-section">
        <div class="services-inner">
            <div class="services-header">
                <div>
                    <h2 class="section-heading">
                        <template v-if="isEn">Core <span class="text-outline">services</span></template>
                        <template v-else>Servicios <span class="text-outline">principales</span></template>
                    </h2>
                </div>
                <Link :href="routePath('/servicios', '/en/services')" class="btn-jmsync">
                    {{ isEn ? 'View all services' : 'Ver todos los servicios' }}
                </Link>
            </div>

            <!-- 3 Service Cards -->
            <div class="service-list">
                <div
                    v-for="(svc, idx) in (homeContent?.services_cards || [
                        { num: '01', title: 'Soporte informático y sistemas', desc: 'Mantenimiento de equipos, resolución de incidencias y configuración de redes.' },
                        { num: '02', title: 'Desarrollo web y comercio electrónico', desc: 'Creación y mantenimiento de sitios web y tiendas WooCommerce.' },
                        { num: '03', title: 'Integración y automatización', desc: 'Conexión de aplicaciones, automatización de tareas y mejora de procesos digitales.' },
                    ])"
                    :key="svc.num"
                    :class="['service-item', { 'service-item--reverse': idx === 1 }]"
                >
                    <div class="service-left">
                        <span class="section-number">{{ svc.num }} —</span>
                        <h3 class="service-title">{{ svc.title }}</h3>
                        <p class="service-desc">{{ svc.desc }}</p>
                    </div>
                    <div class="service-right">
                        <div :class="['service-visual', idx === 0 ? 'service-visual--gold' : (idx === 2 ? 'service-visual--blue' : '')]">
                            <ServiceIllustration :kind="idx === 0 ? 'support' : idx === 1 ? 'web' : 'automation'" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cómo trabajo (4 pasos) -->
            <div class="process-wrap">
                <h2 class="section-heading" style="margin-top: 80px;">
                    <template v-if="isEn">How <span class="text-outline">I work</span></template>
                    <template v-else>Cómo <span class="text-outline">trabajo</span></template>
                </h2>
                <div class="process-grid">
                    <div
                        v-for="step in (homeContent?.process_steps || [
                            { num: '1', title: 'Diagnóstico', desc: 'Comprender la necesidad, el entorno y los objetivos.' },
                            { num: '2', title: 'Propuesta', desc: 'Definir alcance, prioridades y presupuesto.' },
                            { num: '3', title: 'Implementación', desc: 'Realizar la intervención acordada y comprobar el funcionamiento.' },
                            { num: '4', title: 'Seguimiento', desc: 'Documentar los cambios y acordar mantenimiento si corresponde.' },
                        ])"
                        :key="step.num"
                        class="process-card"
                    >
                        <span class="section-number">0{{ step.num }}</span>
                        <h3 class="process-title">{{ step.title }}</h3>
                        <p class="process-desc">{{ step.desc }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====================== PORTFOLIO SECTION ====================== -->
    <section class="portfolio-section" v-if="featuredProjects?.length">
        <div class="portfolio-inner">
            <div class="portfolio-header">
                <h2 class="section-heading">
                    <template v-if="isEn">Featured <span class="text-outline">projects</span></template>
                    <template v-else>Proyectos <span class="text-outline">destacados</span></template>
                </h2>
                <Link :href="`${prefix}/portfolio`" class="btn-jmsync">{{ isEn ? 'View projects' : 'Ver proyectos' }}</Link>
            </div>

            <div class="portfolio-grid">
                <div
                    v-for="project in featuredProjects"
                    :key="project.id"
                    class="portfolio-card"
                >
                    <Link :href="`${prefix}/portfolio/${project.slug}`" class="portfolio-card-link">
                        <div class="portfolio-card-img-wrap">
                            <img
                                v-if="project.featured_image"
                                :src="project.featured_image"
                                :alt="project.title"
                                loading="lazy"
                                decoding="async"
                                class="portfolio-card-img"
                            />
                            <div v-else class="portfolio-card-placeholder"></div>
                        </div>
                        <div class="portfolio-card-body">
                            <span class="portfolio-card-category">{{ project.category }}</span>
                            <h3 class="portfolio-card-title">{{ project.title }}</h3>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </section>

    <!-- ====================== BLOG SECTION ====================== -->
    <section class="blog-section" v-if="latestPosts?.length">
        <div class="blog-inner">
            <div class="blog-header">
                <h2 class="section-heading">
                    <template v-if="isEn">Latest <span class="text-outline">NEWS</span></template>
                    <template v-else>Últimas <span class="text-outline">NOTICIAS</span></template>
                </h2>
                <Link :href="`${prefix}/blog`" class="btn-jmsync">{{ isEn ? 'VIEW BLOG' : 'VER BLOG' }}</Link>
            </div>

            <div class="blog-grid">
                <div
                    v-for="post in latestPosts"
                    :key="post.id"
                    class="blog-card"
                >
                    <Link :href="`${prefix}/blog/${post.slug}`" class="blog-card-link">
                        <div class="blog-card-img-wrap">
                            <img
                                v-if="post.featured_image"
                                :src="post.featured_image"
                                :alt="post.title"
                                loading="lazy"
                                decoding="async"
                                class="blog-card-img"
                            />
                            <div v-else class="blog-card-placeholder"></div>
                        </div>
                        <div class="blog-card-body">
                            <span class="blog-card-category">{{ post.category }}</span>
                            <h3 class="blog-card-title">{{ post.title }}</h3>
                            <p class="blog-card-excerpt">{{ post.excerpt }}</p>
                            <div class="blog-card-meta">
                                <span>{{ post.published_at }}</span>
                                <span>{{ post.reading_time }} {{ isEn ? 'min read' : 'min lectura' }}</span>
                            </div>
                            <span class="btn-jmsync btn-jmsync-accent" style="font-size:0.7rem;padding:8px 20px;margin-top:16px;display:inline-block;">
                                {{ isEn ? 'READ MORE' : 'LEER MÁS' }}
                            </span>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </section>

    <!-- ====================== CONTACT CTA ====================== -->
    <section class="cta-section">
        <div class="cta-inner">
            <h2 class="section-heading">
                {{ homeContent?.cta_bottom_title || '¿Listo para mejorar tus procesos y sistemas?' }}
            </h2>
            <p class="cta-desc">{{ homeContent?.cta_bottom_desc || 'Cuéntame qué necesitas y definiremos una solución proporcionada y verificable.' }}</p>
            <Link :href="routePath('/contacto', '/en/contact')" class="btn-jmsync btn-jmsync-accent" style="font-size:0.85rem;padding:16px 48px;">
                {{ homeContent?.cta_bottom_label || (isEn ? 'Request a quote' : 'Solicitar presupuesto') }}
            </Link>
        </div>
    </section>

</template>

<style scoped>
/* ===== HERO ===== */
.hero-section {
    min-height: 100vh;
    background: var(--jmsync-bg);
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.hero-inner {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 60px;
    max-width: 1400px;
    margin: 0 auto;
    padding: 120px 40px 80px;
    align-items: center;
    width: 100%;
}

.hero-heading {
    font-size: clamp(2.4rem, 4.5vw, 3.8rem);
    font-weight: 900;
    line-height: 1.08;
    color: #fff;
    margin-bottom: 20px;
}

.hero-desc--left {
    text-align: left;
    margin: 0;
    max-width: 540px;
    font-size: 1rem;
    color: #cbd5e1;
}

.hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    margin-top: 32px;
}

.hero-cta {
    display: inline-block;
    font-size: 0.75rem;
    letter-spacing: 0.1em;
}

.hero-trust {
    font-size: 0.92rem;
    color: #cbd5e1;
    line-height: 1.7;
    text-align: center;
    max-width: 440px;
    margin: 0 auto;
    border: 1px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.02);
    padding: 20px;
}

.power-accreditation {
    font-size: 0.85rem;
    color: #94a3b8;
    line-height: 1.6;
    margin-bottom: 24px;
    border-left: 2px solid var(--jmsync-accent);
    padding-left: 12px;
}

.process-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}

.process-card {
    background: rgba(255,255,255,0.02);
    border: 1px solid rgba(255,255,255,0.08);
    padding: 28px;
}

.process-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #fff;
    margin: 12px 0 10px;
}

.process-desc {
    font-size: 0.9rem;
    color: #cbd5e1;
    line-height: 1.6;
    margin: 0;
}

.hero-blob-wrap {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 24px;
}

.hero-blob {
    width: 360px;
    height: 360px;
    border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
    background: radial-gradient(circle at 30% 30%, #4dd8e3, #0d5ba3, #c9a227, #ff4500);
    animation: morphBlob 8s ease-in-out infinite;
    box-shadow: 0 0 80px rgba(77,216,227,0.3);
}

@keyframes morphBlob {
    0%, 100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
    25%  { border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; }
    50%  { border-radius: 50% 50% 40% 60% / 30% 70% 60% 40%; }
    75%  { border-radius: 40% 60% 60% 40% / 70% 40% 60% 30%; }
}

.hero-desc {
    font-size: 0.95rem;
    color: rgba(255,255,255,0.7);
    line-height: 1.7;
    text-align: center;
    max-width: 320px;
    margin: 0 auto;
}

/* ===== POWER/ABOUT ===== */
.power-section {
    background: var(--jmsync-bg);
    padding: 120px 40px;
    max-width: 1400px;
    margin: 0 auto;
    position: relative;
    overflow: hidden;
}

.power-inner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: start;
}

.power-heading {
    font-size: clamp(2rem, 4vw, 3.5rem);
    font-weight: 800;
    line-height: 1.15;
    color: #fff;
    margin-bottom: 0;
}

.power-desc {
    font-size: 0.95rem;
    color: rgba(255,255,255,0.65);
    line-height: 1.8;
    margin-bottom: 32px;
}

.power-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 200px;
    opacity: 0.6;
}

.power-wave svg { width: 100%; height: 100%; }

/* ===== SERVICES ===== */
.services-section {
    background: var(--jmsync-bg-2);
    padding: 120px 40px;
}

.services-inner { max-width: 1400px; margin: 0 auto; }

.services-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 80px;
}

.service-list {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.service-item {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    padding: 80px 0;
    border-top: 1px solid rgba(255,255,255,0.06);
    align-items: center;
}

.service-item--reverse { direction: rtl; }
.service-item--reverse .service-left { direction: ltr; }
.service-item--reverse .service-right { direction: ltr; }

.service-title {
    font-size: clamp(1.8rem, 3vw, 2.5rem);
    font-weight: 800;
    line-height: 1.1;
    color: #fff;
    margin: 12px 0 20px;
}

.service-desc {
    font-size: 0.9rem;
    color: rgba(255,255,255,0.6);
    line-height: 1.8;
}

.service-visual {
    width: 100%;
    aspect-ratio: 4/3;
    border-radius: 8px;
    background: rgba(77,216,227,0.05);
    border: 1px solid rgba(77,216,227,0.1);
}

.service-visual--gold { border-color: rgba(201,162,39,0.2); background: rgba(201,162,39,0.03); }
.service-visual--blue { border-color: rgba(0,100,255,0.2); background: rgba(0,100,255,0.03); }

/* ===== PORTFOLIO ===== */
.portfolio-section {
    background: var(--jmsync-bg);
    padding: 120px 40px;
}

.portfolio-inner { max-width: 1400px; margin: 0 auto; }

.portfolio-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 60px;
}

.portfolio-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

.portfolio-card {
    background: rgba(255,255,255,0.02);
    border: 1px solid rgba(255,255,255,0.06);
    transition: all 0.3s ease;
    overflow: hidden;
}

.portfolio-card:hover {
    border-color: rgba(77,216,227,0.3);
    transform: translateY(-4px);
}

.portfolio-card-link { display: block; }

.portfolio-card-img-wrap {
    aspect-ratio: 4/3;
    overflow: hidden;
}

.portfolio-card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.portfolio-card:hover .portfolio-card-img { transform: scale(1.05); }

.portfolio-card-placeholder {
    width: 100%;
    height: 100%;
    background: rgba(77,216,227,0.05);
}

.portfolio-card-body {
    padding: 20px;
}

.portfolio-card-category {
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--jmsync-accent);
    display: block;
    margin-bottom: 8px;
}

.portfolio-card-title {
    font-size: 1rem;
    font-weight: 700;
    color: #fff;
    line-height: 1.4;
}

/* ===== BLOG ===== */
.blog-section {
    background: var(--jmsync-bg-2);
    padding: 120px 40px;
}

.blog-inner { max-width: 1400px; margin: 0 auto; }

.blog-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 60px;
}

.blog-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

.blog-card {
    background: rgba(255,255,255,0.02);
    border: 1px solid rgba(255,255,255,0.06);
    transition: all 0.3s ease;
    overflow: hidden;
}

.blog-card:hover {
    border-color: rgba(77,216,227,0.3);
    transform: translateY(-4px);
}

.blog-card-link { display: block; }

.blog-card-img-wrap {
    aspect-ratio: 16/9;
    overflow: hidden;
}

.blog-card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.blog-card:hover .blog-card-img { transform: scale(1.05); }

.blog-card-placeholder {
    width: 100%;
    height: 100%;
    background: rgba(77,216,227,0.05);
    min-height: 180px;
}

.blog-card-body { padding: 24px; }

.blog-card-category {
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--jmsync-accent);
    display: block;
    margin-bottom: 10px;
}

.blog-card-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #fff;
    line-height: 1.4;
    margin-bottom: 12px;
}

.blog-card-excerpt {
    font-size: 0.85rem;
    color: rgba(255,255,255,0.55);
    line-height: 1.7;
    margin-bottom: 16px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.blog-card-meta {
    display: flex;
    gap: 16px;
    font-size: 0.75rem;
    color: rgba(255,255,255,0.4);
}

/* ===== CTA ===== */
.cta-section {
    background: var(--jmsync-bg);
    padding: 120px 40px;
    text-align: center;
}

.cta-inner { max-width: 800px; margin: 0 auto; }

.cta-desc {
    font-size: 1.1rem;
    color: rgba(255,255,255,0.6);
    margin: 24px 0 40px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
    .hero-inner {
        grid-template-columns: 1fr 1fr;
    }
    .portfolio-grid,
    .blog-grid,
    .process-grid { grid-template-columns: repeat(2, 1fr); }
    .service-item { grid-template-columns: 1fr; gap: 40px; }
    .service-item--reverse { direction: ltr; }
    .power-inner { grid-template-columns: 1fr; gap: 40px; }
}

@media (max-width: 768px) {
    .hero-inner {
        grid-template-columns: 1fr;
        padding: 100px 24px 60px;
    }
    .hero-center { order: -1; }
    .hero-heading { font-size: 3rem; }
    .hero-blob { width: 240px; height: 240px; }
    .portfolio-grid,
    .blog-grid,
    .process-grid { grid-template-columns: 1fr; }
    .services-header,
    .portfolio-header,
    .blog-header { flex-direction: column; gap: 20px; }
    .power-section,
    .services-section,
    .portfolio-section,
    .blog-section,
    .cta-section { padding: 80px 24px; }
}
</style>
