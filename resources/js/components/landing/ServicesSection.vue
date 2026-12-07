<script setup lang="ts">
import { ArrowRight } from '@lucide/vue';
import SectionBadge from '@/components/landing/SectionBadge.vue';
import ServiceOffer from '@/components/landing/ServiceOffer.vue';
import type { ServiceCard } from '@/types';

/*
 * Sección 2: Servicios.
 * Dos formas de aplicar la metodología THiNK (contenido en data/landing.ts → services).
 * Cada tarjeta es un <ServiceOffer>; debajo, una franja lleva a la sección Metodología.
 */
defineProps<{
    services: ServiceCard[];
}>();

defineEmits<{
    /** Abre el formulario "Avísame del lanzamiento" de THiNK OS. */
    launch: [];
}>();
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
                    Dos formas de aplicar la metodología THiNK en tu empresa:
                    con nuestro equipo de consultores o con nuestra plataforma.
                </p>
            </div>

            <div class="mt-10 grid items-stretch gap-5 lg:grid-cols-2">
                <ServiceOffer
                    v-for="service in services"
                    :key="service.title"
                    :service="service"
                    @launch="$emit('launch')"
                />
            </div>

            <a
                href="#metodologia"
                class="group bg-rv-fucsia/8 hover:bg-rv-fucsia/12 mt-5 flex flex-wrap items-center justify-between gap-x-6 gap-y-2 rounded-3xl px-6 py-5 transition sm:px-8"
            >
                <span class="text-[22px] leading-tight font-bold">
                    Las dos se basan en la
                    <strong class="font-black">metodología THiNK</strong>.
                </span>
                <span
                    class="text-rv-fucsia inline-flex items-center gap-2 text-xl font-extrabold"
                >
                    Conoce el método
                    <ArrowRight
                        class="size-5 transition motion-safe:group-hover:translate-x-1"
                    />
                </span>
            </a>
        </div>
    </section>
</template>
