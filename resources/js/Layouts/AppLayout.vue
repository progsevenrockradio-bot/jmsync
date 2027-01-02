<script setup>
import { Head } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import AppHeader from '@/Components/AppHeader.vue';
import AppFooter from '@/Components/AppFooter.vue';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    title: {
        type: String,
        default: '',
    },
});

const page = usePage();
const { isEn } = useLocale();
</script>

<template>
    <Head :title="title" />

    <!-- Skip to main content -->
    <a href="#main-content" class="skip-link">{{ isEn ? 'Skip to main content' : 'Saltar al contenido principal' }}</a>

    <!-- Scroll to top button -->
    <a href="#main-content" id="slide_top" class="cmsmasters_slide_top_icon" :aria-label="isEn ? 'Back to top' : 'Volver arriba'">
        <span></span>
    </a>

    <!-- Start Page -->
    <div id="page" class="hfeed site">
        <!-- Start Main -->
        <div id="main">
            <!-- Header -->
            <header id="header">
                <AppHeader
                    :site="page.props.site"
                    :nav="page.props.nav"
                />
            </header>
            <!-- End Header -->

            <!-- Start Middle / Page Content -->
            <main id="main-content" tabindex="-1">
                <div id="middle">
                    <slot />
                </div>
            </main>
            <!-- End Middle -->
        </div>
        <!-- End Main -->

        <!-- Footer -->
        <footer id="footer">
            <AppFooter
                :site="page.props.site"
                :nav="page.props.nav"
            />
        </footer>
    </div>
    <!-- End Page -->
</template>
