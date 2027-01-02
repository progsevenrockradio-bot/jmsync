<script setup>
import { computed, ref } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    pageContent: Object,
});

const page = usePage();
const { isEn, routePath } = useLocale();

const contactAddress = computed(() => {
    const val = page.props.site?.footer?.address;
    return typeof val === 'string' && val.trim() !== '' ? val.trim() : null;
});

const contactEmail = computed(() => {
    const val = page.props.site?.footer?.email;
    return typeof val === 'string' && val.trim() !== '' ? val.trim() : null;
});

const contactPhone = computed(() => {
    const val = page.props.site?.footer?.phone;
    return typeof val === 'string' && val.trim() !== '' ? val.trim() : null;
});

const hasContactInfo = computed(() => Boolean(contactAddress.value || contactEmail.value || contactPhone.value));

const form = useForm({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: '',
    website: '', // honeypot
});

const formSuccess = ref(false);
const rateLimitError = ref('');

function submit() {
    formSuccess.value = false;
    rateLimitError.value = '';

    form.post(routePath('/contacto', '/en/contact'), {
        preserveScroll: true,
        onSuccess: () => {
            if (page.props.flash?.success && !page.props.flash?.error) {
                form.reset();
                formSuccess.value = true;
                setTimeout(() => {
                    formSuccess.value = false;
                }, 6000);
            }
        },
        onError: (errors) => {
            if (!Object.keys(errors).length) {
                rateLimitError.value = isEn.value
                    ? 'Too many attempts in a row. Please wait a minute and try again.'
                    : 'Has realizado demasiados intentos seguidos. Por favor, espera un minuto e inténtalo de nuevo.';
            }
        },
    });
}
</script>

<template>
    <Head :title="isEn ? 'Contact' : 'Contacto'" />

    <div class="cmsmasters_headline">
        <div class="cmsmasters_headline_inner">
            <h1 class="cmsmasters_headline_title">{{ pageContent?.hero_title || (isEn ? "Let's talk about your project" : 'Hablemos de tu proyecto') }}</h1>
        </div>
    </div>

    <section class="contact-section-detail">

        <div class="contact-grid">

            <!-- Left: Contact Info -->
            <div>
                <h2 class="contact-heading">
                    {{ isEn ? 'How can I help you?' : '¿En qué puedo ayudarte?' }}
                </h2>

                <p class="contact-intro">
                    {{ pageContent?.hero_subtitle || (isEn
                        ? 'Tell me what you need to solve and how you currently work. I will review your enquiry to define the scope and propose a suitable solution.'
                        : 'Cuéntame qué necesitas resolver y cómo trabajas actualmente. Revisaré tu consulta para definir el alcance y proponerte una solución adecuada.') }}
                </p>

                <div v-if="hasContactInfo" class="contact-info-list">
                    <div v-if="contactAddress" class="contact-info-item">
                        <span class="contact-info-icon">📍</span>
                        <div>
                            <strong class="contact-info-label">{{ isEn ? 'Location' : 'Ubicación' }}</strong>
                            <span class="contact-info-value">{{ contactAddress }}</span>
                        </div>
                    </div>

                    <div v-if="contactEmail" class="contact-info-item">
                        <span class="contact-info-icon">✉</span>
                        <div>
                            <strong class="contact-info-label">Email</strong>
                            <a :href="'mailto:' + contactEmail" class="contact-info-value">
                                {{ contactEmail }}
                            </a>
                        </div>
                    </div>

                    <div v-if="contactPhone" class="contact-info-item">
                        <span class="contact-info-icon">📞</span>
                        <div>
                            <strong class="contact-info-label">{{ isEn ? 'Phone' : 'Teléfono' }}</strong>
                            <a :href="'tel:' + contactPhone" class="contact-info-value">
                                {{ contactPhone }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <div>
                <div class="contact-form-card">
                    <h3 class="contact-form-title">
                        {{ isEn ? 'Send Us a Message' : 'Envíanos un Mensaje' }}
                    </h3>

                    <!-- Success Alert -->
                    <div
                        v-if="(formSuccess || page.props.flash?.success) && !page.props.flash?.error"
                        class="contact-alert contact-alert--success"
                    >
                        {{ page.props.flash?.success || (isEn ? 'Message sent successfully! We will reply very soon.' : '¡Mensaje enviado con éxito! Te responderemos muy pronto.') }}
                    </div>

                    <!-- Error Alert -->
                    <div
                        v-if="page.props.flash?.error || rateLimitError"
                        class="contact-alert contact-alert--error"
                    >
                        {{ page.props.flash?.error || rateLimitError }}
                    </div>

                    <form @submit.prevent="submit" class="contact-form">

                        <!-- Honeypot -->
                        <div class="contact-honeypot" aria-hidden="true">
                            <input
                                v-model="form.website"
                                type="text"
                                name="website"
                                tabindex="-1"
                                autocomplete="off"
                            />
                        </div>

                        <div>
                            <label for="contact-name" class="contact-label">{{ isEn ? 'Full name *' : 'Nombre completo *' }}</label>
                            <input
                                id="contact-name"
                                v-model="form.name"
                                type="text"
                                name="name"
                                autocomplete="name"
                                :placeholder="isEn ? 'Your full name' : 'Tu nombre y apellidos'"
                                required
                                :aria-invalid="Boolean(form.errors.name)"
                                :aria-describedby="form.errors.name ? 'contact-name-error' : undefined"
                                class="contact-input"
                            />
                            <span v-if="form.errors.name" id="contact-name-error" role="alert" class="contact-error">{{ form.errors.name }}</span>
                        </div>

                        <div>
                            <label for="contact-email" class="contact-label">{{ isEn ? 'Email address *' : 'Correo electrónico *' }}</label>
                            <input
                                id="contact-email"
                                v-model="form.email"
                                type="email"
                                name="email"
                                autocomplete="email"
                                :placeholder="isEn ? 'you@company.com' : 'tu@correo.es'"
                                required
                                :aria-invalid="Boolean(form.errors.email)"
                                :aria-describedby="form.errors.email ? 'contact-email-error' : undefined"
                                class="contact-input"
                            />
                            <span v-if="form.errors.email" id="contact-email-error" role="alert" class="contact-error">{{ form.errors.email }}</span>
                        </div>

                        <div>
                            <label for="contact-phone" class="contact-label">{{ isEn ? 'Phone (optional)' : 'Teléfono (opcional)' }}</label>
                            <input
                                id="contact-phone"
                                v-model="form.phone"
                                type="tel"
                                name="phone"
                                autocomplete="tel"
                                placeholder="+34 ..."
                                :aria-invalid="Boolean(form.errors.phone)"
                                :aria-describedby="form.errors.phone ? 'contact-phone-error' : undefined"
                                class="contact-input"
                            />
                            <span v-if="form.errors.phone" id="contact-phone-error" role="alert" class="contact-error">{{ form.errors.phone }}</span>
                        </div>

                        <div>
                            <label for="contact-subject" class="contact-label">{{ isEn ? 'Subject (optional)' : 'Asunto (opcional)' }}</label>
                            <input
                                id="contact-subject"
                                v-model="form.subject"
                                type="text"
                                name="subject"
                                autocomplete="off"
                                :placeholder="isEn ? 'Reason for your enquiry' : 'Motivo de la consulta'"
                                :aria-invalid="Boolean(form.errors.subject)"
                                :aria-describedby="form.errors.subject ? 'contact-subject-error' : undefined"
                                class="contact-input"
                            />
                            <span v-if="form.errors.subject" id="contact-subject-error" role="alert" class="contact-error">{{ form.errors.subject }}</span>
                        </div>

                        <div>
                            <label for="contact-message" class="contact-label">{{ isEn ? 'Message *' : 'Mensaje *' }}</label>
                            <textarea
                                id="contact-message"
                                v-model="form.message"
                                name="message"
                                :placeholder="isEn ? 'Briefly tell us about your project or enquiry' : 'Cuéntanos brevemente tu proyecto o consulta'"
                                required
                                rows="5"
                                :aria-invalid="Boolean(form.errors.message)"
                                :aria-describedby="form.errors.message ? 'contact-message-error' : undefined"
                                class="contact-input contact-textarea"
                            ></textarea>
                            <span v-if="form.errors.message" id="contact-message-error" role="alert" class="contact-error">{{ form.errors.message }}</span>
                        </div>

                        <p class="contact-privacy-note">
                            <template v-if="isEn">
                                By submitting this form you agree to the processing of your data solely to reply to your enquiry in accordance with our
                                <Link href="/en/privacy-policy" class="contact-privacy-link">Privacy Policy</Link>.
                            </template>
                            <template v-else>
                                Al enviar este formulario aceptas el tratamiento de tus datos exclusivamente para responder a tu consulta conforme a nuestra
                                <Link href="/politica-privacidad" class="contact-privacy-link">Política de Privacidad</Link>.
                            </template>
                        </p>

                        <button
                            type="submit"
                            class="btn-jmsync btn-jmsync-accent"
                            style="width: 100%; cursor: pointer;"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? (isEn ? 'Sending...' : 'Enviando...') : (isEn ? 'Send enquiry' : 'Enviar consulta') }}
                        </button>

                    </form>
                </div>
            </div>

        </div>

    </section>
</template>

<style scoped>
.contact-section-detail {
    padding: 80px 40px;
    max-width: 1200px;
    margin: 0 auto;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: start;
}

.contact-heading {
    font-size: 2.2rem;
    font-weight: 800;
    color: #fff;
    line-height: 1.2;
    margin-bottom: 24px;
    text-transform: uppercase;
}

.contact-intro {
    font-size: 0.95rem;
    color: #cbd5e1;
    line-height: 1.8;
    margin-bottom: 48px;
}

.contact-info-list {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.contact-info-item {
    display: flex;
    gap: 16px;
    align-items: flex-start;
}

.contact-info-icon {
    font-size: 1.5rem;
    color: #4dd8e3;
}

.contact-info-label {
    color: #fff;
    display: block;
    font-size: 0.95rem;
    margin-bottom: 4px;
}

.contact-info-value {
    color: #cbd5e1;
    font-size: 0.9rem;
    word-break: break-word;
}

.contact-label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    color: #e2e8f0;
    margin-bottom: 8px;
}

.contact-privacy-note {
    font-size: 0.8rem;
    color: #cbd5e1;
    line-height: 1.6;
    margin: 0;
}

.contact-privacy-link {
    color: #4dd8e3;
    text-decoration: underline;
}

.contact-form-card {
    background: rgba(255,255,255,0.02);
    border: 1px solid rgba(255,255,255,0.06);
    padding: 48px;
}

.contact-form-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 32px;
}

.contact-alert {
    padding: 16px;
    margin-bottom: 24px;
    font-size: 0.9rem;
}

.contact-alert--success {
    background: rgba(77,216,227,0.1);
    border: 1px solid #4dd8e3;
    color: #4dd8e3;
}

.contact-alert--error {
    background: rgba(255,69,0,0.1);
    border: 1px solid #ff4500;
    color: #ff7a4d;
}

.contact-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.contact-honeypot {
    position: absolute;
    left: -9999px;
    opacity: 0;
    pointer-events: none;
}

.contact-input {
    width: 100%;
    box-sizing: border-box;
    background: transparent;
    border: 1px solid rgba(255,255,255,0.15);
    padding: 14px;
    color: #fff;
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.2s;
}

.contact-input:focus {
    border-color: #4dd8e3;
}

.contact-textarea {
    resize: vertical;
}

.contact-error {
    color: #ff8a65;
    font-size: 0.8rem;
    margin-top: 6px;
    display: block;
}

@media (max-width: 768px) {
    .contact-section-detail {
        padding: 48px 20px;
    }

    .contact-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .contact-heading {
        font-size: 1.75rem;
    }

    .contact-form-card {
        padding: 24px;
    }
}
</style>
