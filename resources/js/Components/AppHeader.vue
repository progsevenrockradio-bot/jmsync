<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    site: Object,
    nav: Object,
});

const mobileOpen = ref(false);
const scrolled = ref(false);
const { locale, isEn, alternateUrls } = useLocale();

function handleScroll() {
    scrolled.value = window.scrollY > 20;
}

onMounted(() => {
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});

function isActive(href) {
    return window.location.pathname === new URL(href, window.location.origin).pathname;
}
</script>

<template>
    <div :class="['header_mid', 'jmsync-header', { scrolled, 'is-mobile-open': mobileOpen }]" style="position:relative;">
        <div class="header_mid_outer">
            <div class="header_mid_inner jmsync-header-inner">

                <!-- Logo -->
                <div class="logo_wrap">
                    <Link :href="isEn ? '/en' : '/'" class="site-logo" :aria-label="site?.name || 'JMSync'">
                        <template v-if="site?.logo">
                            <img :src="site.logo" :alt="site.name" style="height:40px;width:auto;" />
                        </template>
                        <template v-else>
                            <span v-if="!site?.name || site.name.toLowerCase() === 'jmsync'" class="jmsync-wordmark"><span aria-hidden="true">JM</span><span class="jmsync-wordmark-outline" aria-hidden="true">SYNC</span></span>
                            <span v-else class="jmsync-wordmark">
                                {{ site?.name || 'JMSync' }}
                            </span>
                        </template>
                    </Link>
                </div>

                <!-- Desktop Navigation -->
                <div class="mid_nav_wrap">
                    <nav>
                        <ul class="mid_nav navigation">
                            <li
                                v-for="item in nav?.primary"
                                :key="item.label"
                                :class="{ 'current-menu-item': isActive(item.href) }"
                                class="menu-item"
                            >
                                <a
                                    :href="item.href"
                                    :target="item.open_new_tab ? '_blank' : '_self'"
                                    :class="item.css_class"
                                    :aria-current="isActive(item.href) ? 'page' : undefined"
                                >
                                    <span class="nav_item_wrap">{{ item.label }}</span>
                                </a>

                                <!-- Dropdown -->
                                <ul v-if="item.children?.length" class="sub-menu">
                                    <li v-for="child in item.children" :key="child.label">
                                        <a :href="child.href">{{ child.label }}</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </nav>
                </div>

                <!-- Language Switcher (Desktop) -->
                <div class="jmsync-lang-switcher jmsync-lang-switcher--desktop" role="navigation" :aria-label="isEn ? 'Language selector' : 'Selector de idioma'">
                    <a
                        :href="alternateUrls.es"
                        :class="['jmsync-lang-link', { 'is-active': locale === 'es' }]"
                        :aria-current="locale === 'es' ? 'true' : undefined"
                        hreflang="es"
                        lang="es"
                    >ES</a>
                    <span class="jmsync-lang-sep" aria-hidden="true">|</span>
                    <a
                        :href="alternateUrls.en"
                        :class="['jmsync-lang-link', { 'is-active': locale === 'en' }]"
                        :aria-current="locale === 'en' ? 'true' : undefined"
                        hreflang="en"
                        lang="en"
                    >EN</a>
                </div>

                <!-- Mobile burger button -->
                <button
                    class="responsive_nav resp_mid_nav cmsmasters_theme_icon_resp_nav"
                    style="display:none;background:none;border:none;cursor:pointer;padding:10px;color:#fff;min-width:44px;min-height:44px;"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen"
                    aria-controls="mobile-nav"
                    :aria-label="isEn ? 'Open navigation menu' : 'Abrir menú de navegación'"
                >
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile nav overlay -->
        <transition name="slide-down">
            <div
                id="mobile-nav"
                v-if="mobileOpen"
                class="jmsync-mobile-nav"
            >
                <nav>
                    <ul style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:4px;">
                        <li v-for="item in nav?.primary" :key="item.label">
                            <a
                                :href="item.href"
                                :target="item.open_new_tab ? '_blank' : '_self'"
                                style="display:block;padding:12px 0;font-size:1rem;font-weight:500;color:#fff;border-bottom:1px solid rgba(255,255,255,0.05);"
                                @click="mobileOpen = false"
                            >{{ item.label }}</a>
                            <ul v-if="item.children?.length" style="list-style:none;margin:0;padding:0 0 8px 16px;">
                                <li v-for="child in item.children" :key="child.label">
                                    <a
                                        :href="child.href"
                                        style="display:block;padding:8px 0;font-size:0.9rem;color:rgba(255,255,255,0.75);"
                                        @click="mobileOpen = false"
                                    >{{ child.label }}</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                    <div class="jmsync-lang-switcher jmsync-lang-switcher--mobile" role="navigation" :aria-label="isEn ? 'Language selector' : 'Selector de idioma'">
                        <a
                            :href="alternateUrls.es"
                            :class="['jmsync-lang-link', { 'is-active': locale === 'es' }]"
                            :aria-current="locale === 'es' ? 'true' : undefined"
                            hreflang="es"
                            lang="es"
                            @click="mobileOpen = false"
                        >ES</a>
                        <span class="jmsync-lang-sep" aria-hidden="true">|</span>
                        <a
                            :href="alternateUrls.en"
                            :class="['jmsync-lang-link', { 'is-active': locale === 'en' }]"
                            :aria-current="locale === 'en' ? 'true' : undefined"
                            hreflang="en"
                            lang="en"
                            @click="mobileOpen = false"
                        >EN</a>
                    </div>
                </nav>
            </div>
        </transition>
    </div>
</template>

<style scoped>
.jmsync-header { display: block; position: relative; padding: 0; }
.jmsync-header .header_mid_outer { width: 100%; }
.jmsync-header {
    width: 100%;
    border-bottom: 1px solid transparent;
    transition: background-color 200ms ease, box-shadow 200ms ease, border-color 200ms ease;
}

.jmsync-header.scrolled {
    background-color: #101216;
    border-bottom-color: rgba(255, 255, 255, 0.08);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45);
}

.jmsync-header.is-mobile-open {
    background-color: #101216;
    border-bottom-color: rgba(255, 255, 255, 0.08);
}

.jmsync-mobile-nav {
    background-color: #101216;
    padding: 20px 24px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 32px rgba(0, 0, 0, 0.55);
}

.jmsync-header .jmsync-header-inner {
    display: grid;
    grid-template-columns: minmax(max-content, 1fr) auto minmax(max-content, 1fr);
    align-items: center;
    gap: clamp(24px, 3vw, 48px);
    padding: 0 clamp(20px, 4vw, 56px);
    height: 80px;
}
.jmsync-header .jmsync-header-inner::before, .jmsync-header .jmsync-header-inner::after { display: none; }
.jmsync-header .logo_wrap { position: static; float: none; width: auto; margin: 0; height: auto; justify-self: start; }
.jmsync-header .site-logo { display: inline-flex; align-items: center; position: static; white-space: nowrap; }
.jmsync-header .jmsync-wordmark {
    display: inline-flex; align-items: baseline;
    color: var(--jmsync-white, #fff);
    font-family: var(--jmsync-font-main, 'Outfit', sans-serif);
    font-size: clamp(1.55rem, 2.4vw, 2rem);
    font-weight: 800; line-height: 1; letter-spacing: -0.035em;
    text-transform: uppercase;
}
.jmsync-wordmark-outline { color: var(--jmsync-accent, #4dd8e3); }
@supports (-webkit-text-stroke: 1px #4dd8e3) {
    .jmsync-wordmark-outline { color: transparent; -webkit-text-stroke: 1px var(--jmsync-accent, #4dd8e3); }
}
.jmsync-header .mid_nav_wrap { display: flex; align-items: center; float: none; margin: 0; height: auto; justify-self: center; }
.jmsync-header .mid_nav { display: flex; gap: clamp(20px, 2.8vw, 36px); margin: 0; padding: 0; list-style: none; }
.jmsync-header .mid_nav > li > a { color: var(--jmsync-gray, #b8bec8); opacity: 1; }
.jmsync-header .mid_nav > li.current-menu-item > a,
.jmsync-header .mid_nav > li > a:hover,
.jmsync-header .mid_nav > li > a:focus-visible { color: var(--jmsync-accent, #4dd8e3); }
@media (max-width: 960px) {
    .jmsync-header {
    width: 100%;
    border-bottom: 1px solid transparent;
    transition: background-color 200ms ease, box-shadow 200ms ease, border-color 200ms ease;
}

.jmsync-header.scrolled {
    background-color: #101216;
    border-bottom-color: rgba(255, 255, 255, 0.08);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45);
}

.jmsync-header.is-mobile-open {
    background-color: #101216;
    border-bottom-color: rgba(255, 255, 255, 0.08);
}

.jmsync-mobile-nav {
    background-color: #101216;
    padding: 20px 24px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 32px rgba(0, 0, 0, 0.55);
}

.jmsync-header .jmsync-header-inner { grid-template-columns: 1fr auto; gap: 12px; height: 64px; }
    .jmsync-header { height: 64px; }
    #mobile-nav { position: absolute; top: 100%; left: 0; right: 0; z-index: 1100; }
}
/* Desktop nav hidden on mobile */
@media (max-width: 960px) {
    .mid_nav_wrap {
        display: none !important;
    }
    .responsive_nav {
        display: block !important;
    }
    .jmsync-lang-switcher--desktop {
        display: none !important;
    }
}

.jmsync-lang-switcher {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    justify-self: end;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.jmsync-lang-switcher--mobile {
    margin-top: 16px;
    padding-top: 12px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.jmsync-lang-link {
    color: rgba(255, 255, 255, 0.65);
    text-decoration: none;
    padding: 4px 2px;
    transition: color 0.2s ease;
}

.jmsync-lang-link:hover,
.jmsync-lang-link:focus-visible,
.jmsync-lang-link.is-active {
    color: var(--jmsync-accent, #4dd8e3);
}

.jmsync-lang-sep {
    color: rgba(255, 255, 255, 0.3);
    font-weight: 400;
}

.slide-down-enter-active,
.slide-down-leave-active {
    transition: all 0.3s ease;
}
.slide-down-enter-from,
.slide-down-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}

/* Dropdown */
.menu-item {
    position: relative;
}
.menu-item .sub-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 200px;
    background: rgba(13,14,18,0.97);
    border: 1px solid rgba(255,255,255,0.08);
    list-style: none;
    padding: 8px 0;
    z-index: 100;
}
.menu-item:hover .sub-menu {
    display: block;
}
.menu-item .sub-menu li a {
    display: block;
    padding: 10px 20px;
    font-size: 0.875rem;
    color: rgba(255,255,255,0.8);
    white-space: nowrap;
    transition: color 0.2s, background 0.2s;
}
.menu-item .sub-menu li a:hover {
    color: #4dd8e3;
    background: rgba(77,216,227,0.05);
}
</style>
