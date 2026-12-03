<script setup lang="ts">
import { computed } from 'vue';
import type { BrandPatternName } from '@/types';

/*
 * Patrón del manual de marca que se repite y se desplaza en bucle.
 *
 * - `ir` (R de Revolutiva): llena el contenedor; posiciónalo con clases (p. ej. `absolute inset-0`).
 * - `humans` / `humans-heads` (patrón 01): franja horizontal; su alto se calcula solo.
 *
 * Cada archivo es una baldosa que encaja consigo misma, por eso el desplazamiento
 * de una baldosa completa (--rv-tile) no deja cortes visibles.
 */
const props = withDefaults(
    defineProps<{
        pattern: BrandPatternName;
        /** Ancho en px con el que se muestra cada baldosa. */
        tileWidth?: number;
    }>(),
    { tileWidth: 360 },
);

const patterns = {
    ir: {
        src: '/images/patrones/patron-ir.png',
        width: 841,
        height: 500,
        axis: 'y',
        duration: '40s',
    },
    humans: {
        src: '/images/patrones/humanos-beige.png',
        width: 1310,
        height: 398,
        axis: 'x',
        duration: '26s',
    },
    'humans-heads': {
        src: '/images/patrones/humanos-cabezas-azul.png',
        width: 1310,
        height: 210,
        axis: 'x',
        duration: '26s',
    },
} as const;

const config = computed(() => patterns[props.pattern]);
const tileHeight = computed(
    () => (props.tileWidth * config.value.height) / config.value.width,
);
const isStrip = computed(() => config.value.axis === 'x');

const style = computed(() => ({
    backgroundImage: `url(${config.value.src})`,
    backgroundSize: `${props.tileWidth}px auto`,
    height: isStrip.value ? `${tileHeight.value}px` : undefined,
    '--rv-tile': `${isStrip.value ? props.tileWidth : tileHeight.value}px`,
    '--rv-duration': config.value.duration,
}));
</script>

<template>
    <div
        aria-hidden="true"
        class="bg-repeat"
        :class="
            isStrip
                ? 'motion-safe:animate-rv-pan-x'
                : 'motion-safe:animate-rv-pan-y'
        "
        :style="style"
    />
</template>
