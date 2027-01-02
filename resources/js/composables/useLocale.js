import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

export function useLocale() {
    const page = usePage();

    const locale = computed(() => (page.props.locale === 'en' ? 'en' : 'es'));
    const isEn = computed(() => locale.value === 'en');
    const prefix = computed(() => (isEn.value ? '/en' : ''));

    const alternateUrls = computed(() => ({
        es: page.props.alternateUrls?.es || '/',
        en: page.props.alternateUrls?.en || '/en',
    }));

    function routePath(esPath, enPath) {
        return isEn.value ? enPath : esPath;
    }

    return {
        locale,
        isEn,
        prefix,
        alternateUrls,
        routePath,
    };
}

