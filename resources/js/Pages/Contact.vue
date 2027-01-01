<script setup>
import { computed, ref } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';

const page = usePage();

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

    form.post('/contacto', {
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
                rateLimitError.value = 'Has realizado demasiados intentos seguidos. Por favor, espera un minuto e inténtalo de nuevo.';
            }
        },
    });
}
</script>

<template>
    <Head title="Contacto" />

    <div class="cmsmasters_headline">
        <div class="cmsmasters_headline_inner">
            <h1 class="cmsmasters_headline_title">Contacto</h1>
        </div>
    </div>

    <section class="contact-section-detail">

        <div class="contact-grid">

            <!-- Left: Contact Info -->
            <div>
                <h2 class="contact-heading">
                    ¿Tienes un proyecto en mente?<br />
                    <span class="text-outline">Hablemos</span>
                </h2>

                <p class="contact-intro">
                    Estamos aquí para ayudarte a transformar tus ideas en productos digitales de gran impacto. Ponte en contacto con nosotros hoy mismo y nuestro equipo te responderá lo antes posible.
                </p>

                <div v-if="hasContactInfo" class="contact-info-list">
                    <div v-if="contactAddress" class="contact-info-item">
                        <span class="contact-info-icon">📍</span>
                        <div>
                            <strong class="contact-info-label">Ubicación</strong>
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
                            <strong class="contact-info-label">Teléfono</strong>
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
                        Envíanos un Mensaje
                    </h3>

                    <!-- Success Alert -->
                    <div
                        v-if="(formSuccess || page.props.flash?.success) && !page.props.flash?.error"
                        class="contact-alert contact-alert--success"
                    >
                        {{ page.props.flash?.success || '¡Mensaje enviado con éxito! Te responderemos muy pronto.' }}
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
                            <input
                                v-model="form.name"
                                type="text"
                                placeholder="Nombre completo *"
                                required
                                class="contact-input"
                            />
                            <span v-if="form.errors.name" class="contact-error">{{ form.errors.name }}</span>
                        </div>

                        <div>
                            <input
                                v-model="form.email"
                                type="email"
                                placeholder="Email *"
                                required
                                class="contact-input"
                            />
                            <span v-if="form.errors.email" class="contact-error">{{ form.errors.email }}</span>
                        </div>

                        <div>
                            <input
                                v-model="form.phone"
                                type="text"
                                placeholder="Teléfono"
                                class="contact-input"
                            />
                            <span v-if="form.errors.phone" class="contact-error">{{ form.errors.phone }}</span>
                        </div>

                        <div>
                            <input
                                v-model="form.subject"
                                type="text"
                                placeholder="Asunto"
                                class="contact-input"
                            />
                            <span v-if="form.errors.subject" class="contact-error">{{ form.errors.subject }}</span>
                        </div>

                        <div>
                            <textarea
                                v-model="form.message"
                                placeholder="Mensaje *"
                                required
                                rows="5"
                                class="contact-input contact-textarea"
                            ></textarea>
                            <span v-if="form.errors.message" class="contact-error">{{ form.errors.message }}</span>
                        </div>

                        <button
                            type="submit"
                            class="btn-jmsync btn-jmsync-accent"
                            style="width: 100%; cursor: pointer;"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Enviando...' : 'Enviar Mensaje' }}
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
    color: rgba(255,255,255,0.6);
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
    color: rgba(255,255,255,0.6);
    font-size: 0.9rem;
    word-break: break-word;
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
    color: #ff4500;
    font-size: 0.75rem;
    margin-top: 4px;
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
