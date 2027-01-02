<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    pageContent: Object,
    serviceGroups: Array,
});

const { isEn, routePath } = useLocale();

const heroTitleParts = computed(() => {
    const full = props.pageContent?.hero_title || (isEn.value
        ? 'Services for businesses, professionals and homes'
        : 'Servicios para empresas, profesionales y hogares');
    const accent = props.pageContent?.hero_title_accent || (isEn.value
        ? 'professionals and homes'
        : 'profesionales y hogares');

    if (accent && full.includes(accent)) {
        const idx = full.indexOf(accent);
        return {
            before: full.slice(0, idx),
            accent,
            after: full.slice(idx + accent.length),
        };
    }

    return { before: full, accent: '', after: '' };
});

const contactHref = computed(() => routePath('/contacto', '/en/contact'));
</script>

<template>
    <Head :title="isEn ? 'Services' : 'Servicios'" />

    <div class="svc-page">
        <!-- Hero + Anchor Chips -->
        <section class="svc-hero">
            <div class="svc-wrap">
                <div class="svc-label">{{ pageContent?.hero_label || (isEn ? 'Technology solutions' : 'Soluciones tecnológicas') }}</div>
                <h1 class="svc-h1">
                    {{ heroTitleParts.before }}<em v-if="heroTitleParts.accent">{{ heroTitleParts.accent }}</em>{{ heroTitleParts.after }}
                </h1>
                <p v-if="pageContent?.hero_subtitle" class="svc-intro">
                    {{ pageContent.hero_subtitle }}
                </p>

                <nav class="svc-chips" :aria-label="isEn ? 'Service categories' : 'Categorías de servicios'">
                    <a
                        v-for="group in serviceGroups"
                        :key="group.id"
                        :href="`#${group.id}`"
                        class="svc-chip"
                    >
                        <strong>{{ group.num }}</strong> {{ group.chip_label }}
                    </a>
                </nav>
            </div>
        </section>

        <!-- 3 Families (4 / 3 / 2 on desktop, 2 cols tablet, 1 col mobile) -->
        <div class="svc-wrap">
            <section
                v-for="group in serviceGroups"
                :key="group.id"
                :id="group.id"
                :class="['svc-group', `svc-group--${group.tone}`]"
            >
                <div class="svc-grouphead">
                    <div class="svc-num" aria-hidden="true">{{ group.num }}</div>
                    <div>
                        <h2>{{ group.heading }}</h2>
                        <p>{{ group.sub }}</p>
                    </div>
                </div>

                <div :class="['svc-cards', { 'svc-cards--row-2': group.cards?.length === 2 }]">
                    <article
                        v-for="card in group.cards"
                        :key="card.id"
                        :id="card.id"
                        class="svc-card"
                    >
                        <div class="svc-icon" aria-hidden="true">
                            <svg v-if="card.icon === 'support'" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4m-6-13h4m4 0h4"/>
                            </svg>
                            <svg v-else-if="card.icon === 'network'" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="5" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="8" y="16" width="8" height="5" rx="1"/><path d="M6.5 8v4h11V8M12 12v4"/>
                            </svg>
                            <svg v-else-if="card.icon === 'backup'" viewBox="0 0 24 24">
                                <ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v11c0 4 16 4 16 0V5M4 10c0 4 16 4 16 0m-8 11v-6m-3 3 3-3 3 3"/>
                            </svg>
                            <svg v-else-if="card.icon === 'consulting'" viewBox="0 0 24 24">
                                <path d="M4 19V5h16v14H4zm4-8 3 3 5-6m-5 11v2m-4 0h10"/>
                            </svg>
                            <svg v-else-if="card.icon === 'web'" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 8h18m-12 4-3 2 3 2m6-4 3 2-3 2"/>
                            </svg>
                            <svg v-else-if="card.icon === 'ecommerce'" viewBox="0 0 24 24">
                                <path d="M3 4h2l2 12h11l3-9H6m1 9 1 3h10"/><circle cx="9" cy="21" r="1"/><circle cx="18" cy="21" r="1"/>
                            </svg>
                            <svg v-else-if="card.icon === 'software'" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="13" width="8" height="8" rx="1"/><path d="M13 7h4v6M7 11v6h6"/>
                            </svg>
                            <svg v-else-if="card.icon === 'automation'" viewBox="0 0 24 24">
                                <circle cx="5" cy="12" r="3"/><rect x="10" y="3" width="5" height="5" rx="1"/><rect x="17" y="16" width="5" height="5" rx="1"/><path d="M8 12h4V8m0 4v6h5"/>
                            </svg>
                            <svg v-else viewBox="0 0 24 24">
                                <path d="m3 11 9-8 9 8v9H3zM9 20v-6h6v6m1-12v-3"/><path d="M9 10c2-2 4-2 6 0"/>
                            </svg>
                        </div>

                        <h3>{{ card.title }}</h3>
                        <p>{{ card.desc }}</p>

                        <div class="svc-actions">
                            <Link
                                :href="card.cta_href || contactHref"
                                class="svc-cta"
                                :aria-label="`${isEn ? 'Request a quote' : 'Solicitar presupuesto'}: ${card.title}`"
                            >
                                {{ card.cta_label }}
                            </Link>
                            <a
                                :href="card.linkedin_href"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="svc-li"
                            >
                                <strong>in</strong> {{ card.linkedin_label }}
                            </a>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Bottom Contact CTA -->
            <section class="svc-contact">
                <div>
                    <h2>{{ pageContent?.cta_title || (isEn ? 'Have a project or a technical issue?' : '¿Tienes un proyecto o una incidencia?') }}</h2>
                    <p>{{ pageContent?.cta_subtitle || (isEn ? 'Tell me what you need and we will review the best solution for your case.' : 'Cuéntame qué necesitas y revisaremos la mejor solución para tu caso.') }}</p>
                </div>
                <Link :href="contactHref" class="svc-btn">
                    {{ pageContent?.cta_label || (isEn ? 'Request a quote →' : 'Solicitar presupuesto →') }}
                </Link>
            </section>

            <p class="svc-smallnote">
                {{ pageContent?.smallnote || (isEn ? 'You can browse all services here without signing in. LinkedIn links are optional.' : 'Puedes consultar todos los servicios aquí sin iniciar sesión. Los enlaces a LinkedIn son opcionales.') }}
            </p>
        </div>
    </div>
</template>

<style scoped>
.svc-page {
    --svc-cyan: #4dd8e3;
    --svc-gold: #d6b454;
    --svc-blue: #72a3ff;
    --svc-text: #f4f6fb;
    --svc-muted: #b9c2cf;
    --svc-line: rgba(255, 255, 255, 0.10);
    color: var(--svc-text);
}

.svc-wrap {
    width: min(1180px, calc(100% - 48px));
    margin: 0 auto;
}

.svc-hero {
    padding: 59px 0 35px;
    position: relative;
    background: radial-gradient(ellipse at 20% 15%, rgba(77, 216, 227, 0.08), transparent 55%);
}

.svc-label {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.19em;
    color: var(--svc-cyan);
    text-transform: uppercase;
}

.svc-h1 {
    font-size: clamp(34px, 5vw, 58px);
    line-height: 1.12;
    letter-spacing: -0.045em;
    margin: 12px 0 16px;
    max-width: 920px;
    color: var(--svc-text);
    font-weight: 800;
}

.svc-h1 em {
    font-style: normal;
    color: var(--svc-cyan);
}

.svc-intro {
    color: var(--svc-muted);
    max-width: 800px;
    font-size: 17px;
    line-height: 1.6;
    margin: 0;
}

.svc-chips {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 25px;
}

.svc-chip {
    background: #181d25;
    border: 1px solid var(--svc-line);
    border-radius: 30px;
    padding: 8px 15px;
    font-size: 13px;
    font-weight: 700;
    color: var(--svc-text);
    text-decoration: none;
    transition: border-color 0.2s ease, background-color 0.2s ease;
}

.svc-chip:hover,
.svc-chip:focus-visible {
    border-color: var(--svc-cyan);
    text-decoration: underline;
}

.svc-chip strong {
    margin-right: 7px;
    color: var(--svc-cyan);
}

.svc-group {
    --tone: var(--svc-gold);
    margin: 36px auto 50px;
    scroll-margin-top: 100px;
}

.svc-group--cyan {
    --tone: var(--svc-cyan);
}

.svc-group--blue {
    --tone: var(--svc-blue);
}

.svc-grouphead {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 18px;
}

.svc-num {
    border-radius: 10px;
    color: var(--tone);
    background: color-mix(in srgb, var(--tone), transparent 89%);
    font-size: 16px;
    font-weight: 800;
    line-height: 46px;
    text-align: center;
    width: 46px;
    flex: none;
}

.svc-grouphead h2 {
    margin: 0;
    font-size: 25px;
    line-height: 1.25;
    letter-spacing: -0.025em;
    color: var(--svc-text);
    font-weight: 700;
}

.svc-grouphead p {
    margin: 4px 0 0;
    color: var(--svc-muted);
    font-size: 14px;
}

.svc-cards {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 16px;
}

.svc-card {
    display: flex;
    flex-direction: column;
    flex: 1 1 0%;
    min-width: 0;
    min-height: 248px;
    border: 1px solid var(--svc-line);
    border-radius: 17px;
    background: linear-gradient(145deg, #191e28, #12171d);
    padding: 22px;
    position: relative;
    scroll-margin-top: 105px;
    overflow: hidden;
}

.svc-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 19px;
    right: 19px;
    background: var(--tone);
    height: 2px;
    opacity: 0.6;
    border-radius: 2px;
}

.svc-icon {
    width: 41px;
    height: 41px;
    display: grid;
    place-items: center;
    color: var(--tone);
    border: 1px solid color-mix(in srgb, var(--tone), transparent 70%);
    background: color-mix(in srgb, var(--tone), transparent 93%);
    border-radius: 11px;
    margin: 1px 0 16px;
}

.svc-icon svg {
    width: 23px;
    height: 23px;
    stroke: currentColor;
    stroke-width: 1.6;
    fill: none;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.svc-card h3 {
    font-size: 19px;
    line-height: 1.3;
    margin: 0 0 12px;
    letter-spacing: -0.02em;
    color: var(--svc-text);
    font-weight: 700;
}

.svc-card p {
    font-size: 14px;
    color: var(--svc-muted);
    line-height: 1.58;
    margin: 0 0 21px;
}

.svc-actions {
    margin-top: auto;
    display: flex;
    flex-direction: column;
    gap: 7px;
    font-size: 13px;
}

.svc-cta {
    font-weight: 700;
    color: var(--tone);
    text-decoration: none;
}

.svc-cta:hover,
.svc-cta:focus-visible {
    text-decoration: underline;
}

.svc-li {
    color: #adbacb;
    font-size: 12px;
    text-decoration: none;
}

.svc-li:hover,
.svc-li:focus-visible {
    text-decoration: underline;
}

.svc-li strong {
    display: inline-block;
    padding: 0 4px;
    border-radius: 3px;
    background: #273546;
    color: #bed7ff;
    margin-right: 5px;
}

.svc-cards--row-2 .svc-card {
    flex: 1 1 calc(50% - 8px);
}

.svc-cards--row-2 .svc-card h3 {
    font-size: 21px;
}

.svc-cards--row-2 .svc-card p {
    max-width: 480px;
}

.svc-cards--row-2 .svc-actions {
    flex-direction: row;
    align-items: center;
    gap: 21px;
    flex-wrap: wrap;
}

.svc-contact {
    background: radial-gradient(ellipse at 5% 30%, rgba(77, 216, 227, 0.1), transparent 70%), #161c24;
    border: 1px solid var(--svc-line);
    border-radius: 20px;
    padding: 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 45px;
}

.svc-contact h2 {
    font-size: 24px;
    margin: 0 0 6px;
    color: var(--svc-text);
    font-weight: 700;
}

.svc-contact p {
    color: var(--svc-muted);
    margin: 0;
    font-size: 14px;
}

.svc-btn {
    display: inline-block;
    border-radius: 8px;
    padding: 13px 22px;
    font-size: 14px;
    background: var(--svc-cyan);
    color: #071316;
    font-weight: 800;
    white-space: nowrap;
    text-decoration: none;
}

.svc-btn:hover,
.svc-btn:focus-visible {
    text-decoration: underline;
}

.svc-smallnote {
    font-size: 12px;
    color: var(--svc-muted);
    text-align: center;
    margin: -22px 0 38px;
    padding-bottom: 24px;
}

@media (max-width: 1060px) {
    .svc-cards .svc-card {
        flex: 1 1 calc(50% - 8px);
        max-width: calc(50% - 8px);
    }

    .svc-grouphead h2 {
        font-size: 23px;
    }
}

@media (max-width: 650px) {
    .svc-wrap {
        width: calc(100% - 32px);
    }

    .svc-hero {
        padding: 35px 0 18px;
    }

    .svc-h1 {
        font-size: 37px;
    }

    .svc-intro {
        font-size: 15px;
    }

    .svc-chip {
        font-size: 12px;
    }

    .svc-group {
        margin: 24px auto 37px;
    }

    .svc-grouphead {
        gap: 10px;
    }

    .svc-grouphead h2 {
        font-size: 22px;
    }

    .svc-grouphead p {
        font-size: 13px;
    }

    .svc-num {
        width: 38px;
        line-height: 38px;
    }

    .svc-cards .svc-card,
    .svc-cards--row-2 .svc-card {
        flex: 1 1 100%;
        max-width: 100%;
        min-height: auto;
        padding: 21px;
    }

    .svc-cards--row-2 .svc-actions {
        flex-direction: column;
        align-items: flex-start;
        gap: 7px;
    }

    .svc-contact {
        padding: 23px;
        flex-direction: column;
        align-items: flex-start;
    }

    .svc-contact h2 {
        font-size: 22px;
    }
}
</style>
