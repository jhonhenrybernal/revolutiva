<script setup lang="ts">
import { computed } from 'vue';
import type { ClientLogo } from '@/types';

/*
 * Línea de logos de clientes que se desplaza sola.
 *
 * Cómo funciona:
 * - La lista se dibuja tres veces seguidas; la animación recorre una copia
 *   completa y vuelve a empezar, así el bucle no se nota.
 * - --rv-offset corre la línea para que, al cargar, las empresas con sitio
 *   web (tier "web") queden centradas en pantalla. Luego aparecen las demás.
 * - Se detiene al pasar el mouse o al navegar con teclado.
 */
const props = defineProps<{
    logos: ClientLogo[];
}>();

const ordered = computed(() => [
    ...props.logos.filter((logo) => logo.tier === 'web'),
    ...props.logos.filter((logo) => logo.tier !== 'web'),
]);

const webCount = computed(
    () => props.logos.filter((logo) => logo.tier === 'web').length,
);

const copies = [0, 1, 2];
</script>

<template>
    <section class="py-10 sm:pb-14" aria-labelledby="clientes-titulo">
        <p
            id="clientes-titulo"
            class="bg-rv-fucsia/8 mx-auto w-fit rounded-full px-4 pb-1 text-center text-lg font-bold sm:text-[19px]"
        >
            Empresas que han confiado en Revolutiva
        </p>

        <div
            class="group [container-type:inline-size] mt-6 overflow-hidden [mask-image:linear-gradient(90deg,transparent,#000_10%,#000_90%,transparent)]"
        >
            <ul
                class="motion-safe:animate-rv-marquee flex w-max gap-(--gap) [--card:150px] [--gap:16px] group-focus-within:[animation-play-state:paused] group-hover:[animation-play-state:paused] motion-reduce:translate-x-[calc(-100%/3+var(--rv-offset))] sm:[--card:190px]"
                :style="{
                    '--rv-offset': `calc(50cqw - (${webCount} * (var(--card) + var(--gap)) - var(--gap)) / 2)`,
                }"
            >
                <template v-for="copy in copies" :key="copy">
                    <li
                        v-for="logo in ordered"
                        :key="`${copy}-${logo.name}`"
                        :aria-hidden="copy !== 1 || undefined"
                    >
                        <component
                            :is="logo.url ? 'a' : 'div'"
                            :href="logo.url"
                            :target="logo.url ? '_blank' : undefined"
                            :rel="logo.url ? 'noopener noreferrer' : undefined"
                            :tabindex="copy !== 1 ? -1 : undefined"
                            :aria-label="
                                logo.url
                                    ? `${logo.name} (se abre en una pestaña nueva)`
                                    : undefined
                            "
                            class="focus-visible:ring-rv-fucsia/30 grid h-20 w-(--card) place-items-center rounded-[14px] bg-white shadow-[0_6px_18px_-8px_rgb(3_11_54/0.18)] transition duration-200 hover:-translate-y-1 focus-visible:ring-4 focus-visible:outline-none sm:h-24"
                        >
                            <img
                                :src="logo.src"
                                :alt="logo.name"
                                loading="lazy"
                                :style="{ height: `${logo.height}px` }"
                                class="w-auto max-w-[110px] object-contain sm:max-w-[140px]"
                            />
                        </component>
                    </li>
                </template>
            </ul>
        </div>
    </section>
</template>
