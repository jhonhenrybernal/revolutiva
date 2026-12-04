<script setup lang="ts">
import { useIntervalFn, usePreferredReducedMotion } from '@vueuse/core';
import { computed, onMounted, ref } from 'vue';
import StatVisual from '@/components/landing/StatVisual.vue';
import type { HeroStat } from '@/types';

/*
 * Tarjeta del hero que rota entre varios datos con fuente.
 * Se detiene al pasar el mouse o al enfocarla con teclado, y no rota sola
 * si la persona tiene activado "reducir movimiento".
 */
const props = withDefaults(
    defineProps<{
        stats: HeroStat[];
        /** Tiempo en ms que se muestra cada dato. */
        interval?: number;
    }>(),
    { interval: 6000 },
);

const current = ref(0);
const reducedMotion = usePreferredReducedMotion();
const autoplay = computed(() => reducedMotion.value !== 'reduce');

const underline = {
    amarillo: 'decoration-rv-amarillo',
    fucsia: 'decoration-rv-fucsia',
};

// Arranca al montar (no antes): así el HTML del servidor y el del navegador coinciden.
const { pause, resume, isActive } = useIntervalFn(
    () => (current.value = (current.value + 1) % props.stats.length),
    () => props.interval,
    { immediate: false },
);

onMounted(play);

function play() {
    if (autoplay.value) {
        resume();
    }
}

function goTo(index: number) {
    current.value = index;
    pause();
    play();
}
</script>

<template>
    <aside
        class="bg-rv-beige rounded-[18px] px-5 pt-4.5 pb-3.5 shadow-[0_20px_40px_-12px_rgb(3_11_54/0.35)]"
        aria-roledescription="carrusel"
        aria-label="Datos sobre contratación"
        @mouseenter="pause"
        @mouseleave="play"
        @focusin="pause"
        @focusout="play"
    >
        <!-- Todos los datos ocupan la misma celda: la tarjeta toma el alto del más largo. -->
        <div class="grid" aria-live="polite">
            <div
                v-for="(stat, index) in stats"
                :key="stat.value"
                class="col-start-1 row-start-1 transition duration-500"
                :class="
                    index === current
                        ? 'visible translate-y-0 opacity-100'
                        : 'invisible translate-y-2.5 opacity-0'
                "
            >
                <StatVisual :visual="stat.visual" :accent="stat.accent" />
                <p class="mt-2 text-[44px] leading-[0.9] font-black">
                    <span
                        v-if="stat.prefix"
                        class="mr-1.5 text-[0.62em] font-extrabold"
                        >{{ stat.prefix }}</span
                    >{{ stat.value }}
                </p>
                <p class="mt-1.5 text-xl leading-tight font-semibold">
                    {{ stat.label }}
                </p>
                <a
                    :href="stat.url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-rv-azul/80 hover:text-rv-azul mt-2 inline-block text-[17px] font-bold underline decoration-[3px] underline-offset-[5px]"
                    :class="underline[stat.accent]"
                >
                    Fuente: {{ stat.source }}
                </a>
            </div>
        </div>

        <div class="mt-3 flex gap-1.5">
            <button
                v-for="(stat, index) in stats"
                :key="stat.value"
                type="button"
                class="bg-rv-azul/15 relative h-1.5 w-[26px] overflow-hidden rounded-full"
                :aria-label="`Dato ${index + 1} de ${stats.length}`"
                :aria-current="index === current"
                @click="goTo(index)"
            >
                <!-- La barra se llena mientras el dato está en pantalla. -->
                <span
                    v-if="index === current"
                    :key="current"
                    class="bg-rv-fucsia absolute inset-0 origin-left"
                    :class="isActive ? 'motion-safe:animate-rv-fill' : ''"
                    :style="{ '--rv-duration': `${interval}ms` }"
                />
            </button>
        </div>
    </aside>
</template>
