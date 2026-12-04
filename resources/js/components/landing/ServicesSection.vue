<script setup lang="ts">
import { ArrowRight } from '@lucide/vue';
import LandingButton from '@/components/landing/LandingButton.vue';
import SectionBadge from '@/components/landing/SectionBadge.vue';
import type { ServiceCard } from '@/types';

/*
 * Sección 2: Servicios.
 * Tres tarjetas (contenido en data/landing.ts → services). Cada una parte del
 * problema de la empresa ("Si te pasa esto") y termina en una acción:
 * un enlace (WhatsApp o una sección) o el formulario de lanzamiento de THiNK OS.
 */
defineProps<{
    services: ServiceCard[];
}>();

defineEmits<{
    /** Abre el formulario "Avísame del lanzamiento" de THiNK OS. */
    launch: [];
}>();

// Colores de cada tono de tarjeta, en un solo lugar.
const tones = {
    light: {
        card: 'bg-white shadow-[0_18px_40px_-20px_rgb(3_11_54/0.3)]',
        icon: 'bg-rv-fucsia/10 text-rv-fucsia',
        pain: 'bg-rv-azul/5',
        label: 'text-rv-fucsia',
        text: 'text-rv-azul/85',
        button: 'primary',
    },
    dark: {
        card: 'bg-rv-azul text-rv-beige shadow-[0_18px_40px_-16px_rgb(3_11_54/0.55)]',
        icon: 'bg-rv-amarillo text-rv-azul',
        pain: 'bg-rv-beige/8',
        label: 'text-rv-amarillo',
        text: 'text-rv-beige/85',
        button: 'accent',
    },
} as const;
</script>

<template>
    <section
        id="servicios"
        class="scroll-mt-6 py-16 sm:py-24"
        aria-labelledby="servicios-titulo"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-8">
            <div class="max-w-5xl">
                <SectionBadge>Lo que resolvemos</SectionBadge>
                <h2
                    id="servicios-titulo"
                    class="mt-5 text-[44px] leading-[0.9] font-black sm:text-6xl lg:text-[68px]"
                >
                    Contratar mal sale caro.
                    <span class="text-rv-fucsia"
                        >Contratar bien es cuestión de método.</span
                    >
                </h2>
                <p
                    class="text-rv-azul/85 mt-5 max-w-[58ch] text-[22px] leading-tight font-medium sm:text-2xl"
                >
                    Rotación alta, procesos que se alargan, personas con las
                    habilidades del cargo pero sin ajuste con tu cultura, o un
                    plan de crecimiento sin un equipo de talento humano que lo
                    sostenga. Tenemos una respuesta para cada caso.
                </p>
            </div>

            <ul class="mt-10 grid gap-5 lg:grid-cols-3">
                <li
                    v-for="service in services"
                    :key="service.title"
                    class="flex flex-col rounded-3xl p-6 transition duration-300 motion-safe:hover:-translate-y-1 sm:p-7"
                    :class="tones[service.tone].card"
                >
                    <div class="flex items-center justify-between gap-3">
                        <span
                            class="grid size-14 place-items-center rounded-2xl"
                            :class="tones[service.tone].icon"
                        >
                            <component
                                :is="service.icon"
                                class="size-7"
                                stroke-width="2.2"
                            />
                        </span>
                        <span
                            v-if="service.badge"
                            class="bg-rv-amarillo text-rv-azul rounded-full px-3 pb-0.5 text-base font-extrabold"
                        >
                            {{ service.badge }}
                        </span>
                    </div>

                    <h3 class="mt-5 text-[34px] leading-none font-black">
                        {{ service.title }}
                    </h3>

                    <div
                        class="mt-4 rounded-2xl p-4"
                        :class="tones[service.tone].pain"
                    >
                        <p
                            class="text-base font-extrabold"
                            :class="tones[service.tone].label"
                        >
                            Si te pasa esto
                        </p>
                        <p class="mt-1 text-xl leading-tight font-bold">
                            {{ service.pain }}
                        </p>
                    </div>

                    <p
                        class="mt-4 text-xl leading-snug font-medium"
                        :class="tones[service.tone].text"
                    >
                        {{ service.description }}
                    </p>

                    <div class="mt-auto pt-6">
                        <LandingButton
                            v-if="service.action.kind === 'link'"
                            :href="service.action.href"
                            :external="service.action.external"
                            :variant="tones[service.tone].button"
                            class="w-full"
                        >
                            {{ service.cta }}
                            <ArrowRight class="size-5 shrink-0" />
                        </LandingButton>
                        <LandingButton
                            v-else
                            :variant="tones[service.tone].button"
                            class="w-full"
                            @click="$emit('launch')"
                        >
                            {{ service.cta }}
                            <ArrowRight class="size-5 shrink-0" />
                        </LandingButton>
                    </div>
                </li>
            </ul>
        </div>
    </section>
</template>
