<script setup lang="ts">
import { ArrowRight, Check, Clock } from '@lucide/vue';
import { computed } from 'vue';
import LandingButton from '@/components/landing/LandingButton.vue';
import type { ServiceCard } from '@/types';

/*
 * Tarjeta de un servicio (sección Servicios).
 * Orden: ícono → título → para quién → "Si te pasa esto" → qué hacemos →
 * foto (opcional) → funciones (opcional) → cierre (opcional) → botón.
 */
const props = defineProps<{
    service: ServiceCard;
}>();

defineEmits<{
    /** El botón pide abrir el formulario de lanzamiento de THiNK OS. */
    launch: [];
}>();

// Colores de cada tono de tarjeta, en un solo lugar.
const tones = {
    light: {
        card: 'bg-white shadow-[0_18px_40px_-20px_rgb(3_11_54/0.3)]',
        icon: 'bg-rv-fucsia/10 text-rv-fucsia',
        soft: 'bg-rv-azul/5',
        accent: 'text-rv-fucsia',
        text: 'text-rv-azul/85',
        muted: 'text-rv-azul/60',
        chip: 'border-rv-azul/15',
        button: 'primary',
    },
    dark: {
        card: 'bg-rv-azul text-rv-beige shadow-[0_18px_40px_-16px_rgb(3_11_54/0.55)]',
        icon: 'bg-rv-amarillo text-rv-azul',
        soft: 'bg-rv-beige/8',
        accent: 'text-rv-amarillo',
        text: 'text-rv-beige/85',
        muted: 'text-rv-beige/60',
        chip: 'border-rv-beige/20',
        button: 'accent',
    },
} as const;

const tone = computed(() => tones[props.service.tone]);
</script>

<template>
    <article
        :id="service.id"
        class="flex scroll-mt-6 flex-col rounded-3xl p-6 transition duration-300 motion-safe:hover:-translate-y-1 sm:p-8"
        :class="tone.card"
    >
        <div class="flex items-center justify-between gap-3">
            <span
                class="grid size-14 place-items-center rounded-2xl"
                :class="tone.icon"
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

        <h3 class="mt-5 text-[38px] leading-none font-black">
            {{ service.title }}
        </h3>
        <p class="mt-2 text-xl leading-tight font-bold" :class="tone.muted">
            {{ service.audience }}
        </p>

        <div class="mt-5 rounded-2xl p-4" :class="tone.soft">
            <p class="text-base font-extrabold" :class="tone.accent">
                Si te pasa esto
            </p>
            <p class="mt-1 text-xl leading-tight font-bold">
                {{ service.pain }}
            </p>
        </div>

        <p class="mt-5 text-xl leading-snug font-medium" :class="tone.text">
            {{ service.description }}
        </p>

        <img
            v-if="service.image"
            :src="service.image.src"
            :alt="service.image.alt"
            loading="lazy"
            class="mt-6 min-h-56 w-full flex-1 rounded-2xl object-cover"
        />

        <div v-if="service.features" class="mt-5">
            <p class="text-base font-extrabold" :class="tone.accent">
                Todo en un solo lugar
            </p>
            <ul class="mt-2 flex flex-wrap gap-2">
                <li
                    v-for="feature in service.features.launch"
                    :key="feature"
                    class="inline-flex items-center gap-1.5 rounded-full border py-1 pr-3 pl-2 text-[17px] leading-tight font-bold"
                    :class="tone.chip"
                >
                    <Check
                        class="size-4 shrink-0"
                        :class="tone.accent"
                        stroke-width="3"
                    />
                    {{ feature }}
                </li>
            </ul>

            <p
                v-if="service.features.upcoming.length"
                class="mt-4 text-base font-extrabold"
                :class="tone.muted"
            >
                Próximamente
            </p>
            <ul
                v-if="service.features.upcoming.length"
                class="mt-2 flex flex-wrap gap-2"
            >
                <li
                    v-for="feature in service.features.upcoming"
                    :key="feature"
                    class="inline-flex items-center gap-1.5 rounded-full border border-dashed py-1 pr-3 pl-2 text-[17px] leading-tight font-bold"
                    :class="[tone.chip, tone.muted]"
                >
                    <Clock class="size-4 shrink-0" stroke-width="2.5" />
                    {{ feature }}
                </li>
            </ul>
        </div>

        <p
            v-if="service.closing"
            class="mt-5 text-xl leading-tight font-extrabold"
        >
            {{ service.closing }}
        </p>

        <div class="mt-auto pt-7">
            <LandingButton
                v-if="service.action.kind === 'link'"
                :href="service.action.href"
                :external="service.action.external"
                :variant="tone.button"
                class="w-full"
            >
                {{ service.cta }}
                <ArrowRight class="size-5 shrink-0" />
            </LandingButton>
            <LandingButton
                v-else
                :variant="tone.button"
                class="w-full"
                @click="$emit('launch')"
            >
                {{ service.cta }}
                <ArrowRight class="size-5 shrink-0" />
            </LandingButton>
        </div>
    </article>
</template>
