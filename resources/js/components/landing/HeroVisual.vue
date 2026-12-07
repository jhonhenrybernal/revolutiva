<script setup lang="ts">
import { ShieldCheck } from '@lucide/vue';
import BrandPattern from '@/components/landing/BrandPattern.vue';
import HeroStatsCarousel from '@/components/landing/HeroStatsCarousel.vue';
import { heroStats } from '@/data/landing';

/*
 * Columna derecha del hero: patrón de R detrás, foto, tarjeta de garantía
 * y tarjeta rotativa de datos.
 * El espacio a la derecha y arriba de la foto (pt / pr) es lo que deja ver el patrón.
 */
</script>

<template>
    <div class="relative pt-7 pr-10 sm:pt-12 sm:pr-24 lg:pr-32">
        <BrandPattern
            pattern="ir"
            :tile-width="340"
            class="bg-rv-azul absolute top-0 right-0 bottom-44 left-12 rounded-[22px] sm:bottom-24 sm:left-[22%] sm:rounded-[28px]"
        />

        <img
            src="/images/landing/hero-seleccion.jpg"
            alt="Dos profesionales revisan en pantalla los resultados de un proceso de selección"
            width="929"
            height="1161"
            class="relative aspect-[4/5] w-full rounded-[22px] object-cover object-[50%_35%] shadow-[0_30px_60px_-20px_rgb(3_11_54/0.45)] sm:rounded-[28px]"
        />

        <div
            class="bg-rv-amarillo text-rv-azul motion-safe:animate-rv-float absolute top-3.5 right-4 flex items-center gap-3 rounded-[18px] px-3 py-2 shadow-[0_20px_40px_-12px_rgb(3_11_54/0.35)] motion-safe:[animation-delay:1s] sm:top-6 sm:right-16 sm:px-4.5 sm:py-3 lg:right-24"
        >
            <ShieldCheck class="size-7 shrink-0" stroke-width="2.2" />
            <p class="leading-none">
                <span class="block text-lg font-black sm:text-[21px]"
                    >Garantía de 3 meses</span
                >
                <span class="text-[15px] font-semibold sm:text-[17px]"
                    >en procesos de selección específicos</span
                >
            </p>
        </div>

        <HeroStatsCarousel
            :stats="heroStats"
            class="motion-safe:sm:animate-rv-float relative mx-3 -mt-16 sm:absolute sm:bottom-12 sm:-left-10 sm:mx-0 sm:mt-0 sm:w-[310px]"
        />
    </div>
</template>
