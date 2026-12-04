<script setup lang="ts">
import { ArrowRight, Plus } from '@lucide/vue';
import LandingButton from '@/components/landing/LandingButton.vue';
import SectionBadge from '@/components/landing/SectionBadge.vue';
import type { FaqItem } from '@/types';

/*
 * Sección 4: Preguntas frecuentes.
 * Contenido en data/landing.ts → faqs. Acordeón nativo (<details>): el mismo
 * `name` en todas hace que solo una quede abierta a la vez, sin JavaScript.
 *
 * Escritorio: título y ayuda a la izquierda, preguntas a la derecha.
 * Móvil: título → preguntas → ayuda.
 */
defineProps<{
    faqs: FaqItem[];
    /** Enlace del botón "¿Tienes otra pregunta?". */
    whatsappUrl: string;
}>();

defineEmits<{
    /** Abre el formulario "Avísame del lanzamiento" de THiNK OS. */
    launch: [];
}>();

const accentBorder = {
    fucsia: 'border-rv-fucsia',
    amarillo: 'border-rv-amarillo',
};
</script>

<template>
    <section
        id="preguntas"
        class="scroll-mt-6 py-16 sm:py-24"
        aria-labelledby="preguntas-titulo"
    >
        <div
            class="mx-auto grid max-w-7xl gap-7 px-4 sm:px-8 lg:grid-cols-[0.8fr_1.2fr] lg:grid-rows-[auto_1fr] lg:gap-x-14 lg:gap-y-8"
        >
            <div class="lg:col-start-1 lg:row-start-1">
                <SectionBadge>Preguntas frecuentes</SectionBadge>
                <h2
                    id="preguntas-titulo"
                    class="mt-5 text-[46px] leading-[0.9] font-black sm:text-6xl lg:text-[64px]"
                >
                    Lo que nos preguntan
                    <span class="text-rv-fucsia">antes de empezar</span>
                </h2>
            </div>

            <div class="grid gap-3 lg:col-start-2 lg:row-span-2 lg:row-start-1">
                <details
                    v-for="(faq, index) in faqs"
                    :key="faq.question"
                    name="preguntas-frecuentes"
                    :open="index === 0"
                    class="group rounded-[18px] bg-white shadow-[0_10px_28px_-18px_rgb(3_11_54/0.35)]"
                >
                    <summary
                        class="focus-visible:ring-rv-fucsia/30 flex cursor-pointer list-none items-start justify-between gap-4 rounded-[18px] p-[18px] text-[21px] leading-[1.05] font-extrabold focus-visible:ring-4 focus-visible:outline-none sm:px-[22px] sm:py-5 sm:text-2xl [&::-webkit-details-marker]:hidden"
                    >
                        {{ faq.question }}
                        <span
                            class="bg-rv-fucsia/10 text-rv-fucsia group-open:bg-rv-fucsia group-open:text-rv-beige grid size-[34px] shrink-0 place-items-center rounded-full transition duration-300 group-open:rotate-45"
                            aria-hidden="true"
                        >
                            <Plus class="size-5" stroke-width="3" />
                        </span>
                    </summary>

                    <div
                        class="text-rv-azul/85 grid max-w-[62ch] gap-2.5 px-[18px] pb-[18px] text-[19px] leading-tight sm:px-[22px] sm:pb-[22px] sm:text-xl"
                    >
                        <p>{{ faq.answer }}</p>

                        <a
                            v-if="faq.source"
                            :href="faq.source.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="decoration-rv-fucsia w-fit text-[17px] font-bold underline decoration-[3px] underline-offset-4"
                        >
                            Fuente: {{ faq.source.label }}
                        </a>

                        <ul v-if="faq.byService" class="mt-1 grid gap-2.5">
                            <li
                                v-for="note in faq.byService"
                                :key="note.service"
                                class="border-l-4 py-0.5 pl-3"
                                :class="accentBorder[note.accent]"
                            >
                                <strong class="text-rv-azul font-extrabold"
                                    >{{ note.service }}:</strong
                                >
                                {{ note.text }}
                            </li>
                        </ul>

                        <p v-if="faq.closing">{{ faq.closing }}</p>

                        <button
                            v-if="faq.launchCta"
                            type="button"
                            class="text-rv-fucsia inline-flex w-fit items-center gap-1.5 text-left font-extrabold hover:underline"
                            @click="$emit('launch')"
                        >
                            {{ faq.launchCta }}
                            <ArrowRight class="size-5 shrink-0" />
                        </button>
                    </div>
                </details>
            </div>

            <div
                class="bg-rv-azul text-rv-beige self-start rounded-[22px] p-6 lg:col-start-1 lg:row-start-2"
            >
                <p class="text-[28px] leading-none font-black">
                    ¿Tienes otra pregunta?
                </p>
                <p class="text-rv-beige/85 mt-2 text-xl leading-tight">
                    Escríbenos y te respondemos con lo que necesita tu empresa.
                </p>
                <LandingButton
                    :href="whatsappUrl"
                    external
                    variant="whatsapp"
                    class="mt-4"
                >
                    Escríbenos por WhatsApp
                    <ArrowRight class="size-5 shrink-0" />
                </LandingButton>
            </div>
        </div>
    </section>
</template>
