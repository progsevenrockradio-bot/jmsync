<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    pageContent: Object,
});

const { isEn, routePath } = useLocale();

const services = computed(() => isEn.value
    ? [
        {
            icon: '🖥️',
            title: 'IT support and maintenance',
            desc: 'Troubleshooting for Windows systems, applications, peripherals and networks; on-site or remote technical assistance as required.',
        },
        {
            icon: '🌐',
            title: 'Networks and systems',
            desc: 'Configuration and review of connectivity, local networks, communications equipment and work environments.',
        },
        {
            icon: '💾',
            title: 'Backups and continuity',
            desc: 'Review of backup needs, backup organisation and recovery verification when agreed.',
        },
        {
            icon: '⚙️',
            title: 'Web development and maintenance',
            desc: 'Creation and improvement of WordPress or Laravel sites, technical review, maintenance and manageable content.',
        },
        {
            icon: '🛒',
            title: 'E-commerce',
            desc: 'Setup and maintenance of WooCommerce stores, catalogues, content and store workflow reviews.',
        },
        {
            icon: '🔗',
            title: 'Integrations and automation',
            desc: 'Connecting applications and systems via APIs and n8n, reducing repetitive tasks and verifying workflows.',
        },
    ]
    : [
        {
            icon: '🖥️',
            title: 'Soporte informático y mantenimiento',
            desc: 'Diagnóstico de incidencias de equipos Windows, aplicaciones, periféricos y redes; asistencia técnica presencial o remota según el caso.',
        },
        {
            icon: '🌐',
            title: 'Redes y sistemas',
            desc: 'Configuración y revisión de conectividad, redes locales, dispositivos de comunicaciones y entornos de trabajo.',
        },
        {
            icon: '💾',
            title: 'Copias de seguridad y continuidad',
            desc: 'Revisión de necesidades de respaldo, organización de copias y comprobación de recuperación cuando se acuerde.',
        },
        {
            icon: '⚙️',
            title: 'Desarrollo y mantenimiento web',
            desc: 'Creación y mejora de sitios con WordPress o Laravel, revisión técnica, mantenimiento y contenidos gestionables.',
        },
        {
            icon: '🛒',
            title: 'Comercio electrónico',
            desc: 'Configuración y mantenimiento de tiendas WooCommerce, catálogo, contenidos y revisión de procesos de la tienda.',
        },
        {
            icon: '🔗',
            title: 'Integraciones y automatización',
            desc: 'Conectar aplicaciones y sistemas mediante APIs y n8n, reducir tareas repetitivas y comprobar los flujos.',
        },
    ]
);
</script>

<template>
    <Head :title="isEn ? 'Services' : 'Servicios'" />

    <!-- Header Headline -->
    <div class="cmsmasters_headline">
        <div class="cmsmasters_headline_inner">
            <h1 class="cmsmasters_headline_title">{{ pageContent?.hero_title || 'Servicios tecnológicos para empresas y profesionales' }}</h1>
            <p v-if="pageContent?.hero_subtitle" style="color:#cbd5e1;margin-top:16px;max-width:760px;line-height:1.7;">
                {{ pageContent.hero_subtitle }}
            </p>
        </div>
    </div>

    <section class="services-detail-section" style="padding: 80px 24px; max-width: 1200px; margin: 0 auto;">
        <div class="services-detail-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(320px, 100%), 1fr)); gap: 32px;">
            <div
                v-for="service in services"
                :key="service.title"
                class="service-detail-card"
                style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.08); padding: 36px; transition: var(--jmsync-transition);"
            >
                <div style="font-size: 2rem; margin-bottom: 18px;">{{ service.icon }}</div>
                <h2 style="font-size: 1.35rem; font-weight: 700; color: #fff; margin-bottom: 14px;">{{ service.title }}</h2>
                <p style="font-size: 0.92rem; color: #cbd5e1; line-height: 1.75; margin: 0;">
                    {{ service.desc }}
                </p>
            </div>
        </div>

        <div style="margin-top: 64px; text-align: center; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 48px;">
            <p style="color: #cbd5e1; margin-bottom: 24px; font-size: 0.95rem;">
                {{ pageContent?.cta_note || 'Presupuesto personalizado según alcance.' }}
            </p>
            <Link :href="routePath('/contacto', '/en/contact')" class="btn-jmsync btn-jmsync-accent">
                {{ pageContent?.cta_label || (isEn ? 'Tell me what you need' : 'Cuéntame qué necesitas') }}
            </Link>
        </div>
    </section>
</template>
