<script setup>
import { ref } from 'vue';

const props = defineProps({
    site: Object,
    nav: Object,
});

const email = ref('');

function subscribe() {
    // Newsletter subscription - placeholder
    if (email.value) {
        email.value = '';
        alert('¡Gracias por suscribirte!');
    }
}
</script>

<template>
    <div class="footer cmsmasters_color_scheme_footer cmsmasters_footer_default">
        <div class="footer_inner">

            <!-- Footer Grid -->
            <div :class="['footer_grid', { 'footer_grid--no-newsletter': site?.footer?.show_newsletter !== true }]">

                <!-- Col 1: Logo + Tagline -->
                <div class="footer_col">
                    <a href="/" class="footer_logo" :aria-label="site?.name || 'JMSync'">
                        <template v-if="site?.logo_footer">
                            <img :src="site.logo_footer" :alt="site?.name" style="height:36px;width:auto;" />
                        </template>
                        <template v-else>
                            <span v-if="!site?.name || site.name.toLowerCase() === 'jmsync'" class="jmsync-wordmark"><span aria-hidden="true">JM</span><span class="jmsync-wordmark-outline" aria-hidden="true">SYNC</span></span>
                            <span v-else class="jmsync-wordmark">
                                {{ site?.name || 'JMSync' }}
                            </span>
                        </template>
                    </a>
                    <p class="footer_tagline">
                        {{ site?.footer?.tagline }}
                    </p>
                </div>

                <!-- Col 2: Information (nav) -->
                <div class="footer_col">
                    <h3 class="footer_col_title">Información</h3>
                    <ul class="footer_nav_list footer_nav">
                        <li v-for="item in nav?.footer" :key="item.label">
                            <a :href="item.href">{{ item.label }}</a>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Contact Info -->
                <div class="footer_col">
                    <h3 class="footer_col_title">Información de Contacto</h3>
                    <div class="footer_contact_item" v-if="site?.footer?.address">
                        <span class="footer_contact_icon">📍</span>
                        <span>{{ site.footer.address }}</span>
                    </div>
                    <div class="footer_contact_item" v-if="site?.footer?.email">
                        <span class="footer_contact_icon">✉</span>
                        <a :href="'mailto:' + site.footer.email">{{ site.footer.email }}</a>
                    </div>
                    <div class="footer_contact_item" v-if="site?.footer?.phone">
                        <span class="footer_contact_icon">📞</span>
                        <a :href="'tel:' + site.footer.phone">{{ site.footer.phone }}</a>
                    </div>
                    <div class="footer_contact_item" v-if="site?.social?.linkedin">
                        <span class="footer_contact_icon">in</span>
                        <a :href="site.social.linkedin" target="_blank" rel="noopener noreferrer">LinkedIn Servicios</a>
                    </div>
                </div>

                <!-- Col 4: Newsletter -->
                <div class="footer_col" v-if="site?.footer?.show_newsletter === true">
                    <h3 class="footer_newsletter_title">Suscríbete a Nuestro</h3>
                    <p class="footer_newsletter_subtitle">NEWSLETTER</p>
                    <form class="footer_newsletter_form" @submit.prevent="subscribe">
                        <input
                            v-model="email"
                            type="email"
                            class="footer_newsletter_input"
                            placeholder="Email"
                            required
                        />
                        <button type="submit" class="footer_newsletter_btn">
                            Suscribirse
                        </button>
                    </form>
                </div>

            </div>

            <!-- Copyright bar -->
            <div class="footer_copyright copyright">
                <span v-html="site?.footer?.copyright || '&copy; ' + new Date().getFullYear() + ' JMSync. Todos los derechos reservados.'" />
                <nav aria-label="Enlaces legales" style="margin-top: 10px; display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
                    <a href="/aviso-legal">Aviso Legal</a>
                    <a href="/politica-privacidad">Política de Privacidad</a>
                    <a href="/politica-cookies">Política de Cookies</a>
                </nav>
            </div>

        </div>
    </div>
</template>

<style scoped>
.jmsync-wordmark {
    display: inline-flex;
    align-items: baseline;
    color: var(--jmsync-white, #ffffff);
    font-family: var(--jmsync-font-main, 'Outfit', sans-serif);
    font-size: clamp(1.35rem, 2vw, 1.7rem);
    font-weight: 800;
    line-height: 1;
    letter-spacing: -0.035em;
    text-transform: uppercase;
}

.jmsync-wordmark-outline {
    color: var(--jmsync-accent, #4dd8e3);
}

@supports (-webkit-text-stroke: 1px #4dd8e3) {
    .jmsync-wordmark-outline {
        color: transparent;
        -webkit-text-stroke: 1px var(--jmsync-accent, #4dd8e3);
    }
}
</style>
