<script setup lang="ts">
import { ArrowRight, Check } from '@lucide/vue';
import BrandPattern from '@/components/landing/BrandPattern.vue';
import LandingButton from '@/components/landing/LandingButton.vue';
import SectionBadge from '@/components/landing/SectionBadge.vue';
import type { MethodDimension, MethodReason, ResearchFinding } from '@/types';

/*
 * Sección 3: Metodología THiNK (fondo azul).
 * Contenido en data/landing.ts → methodDimensions, methodReasons, methodFinding.
 */
defineProps<{
    dimensions: MethodDimension[];
    reasons: MethodReason[];
    finding: ResearchFinding;
}>();

defineEmits<{
    /** Abre el formulario "Hablemos". */
    contact: [];
}>();
</script>

<template>
    <section
        id="metodologia"
        class="bg-rv-azul text-rv-beige relative scroll-mt-6 overflow-hidden py-16 sm:py-24"
        aria-labelledby="metodologia-titulo"
    >
        <!-- Patrón de la R, tenue, en la esquina superior derecha -->
        <BrandPattern
            pattern="ir"
            :tile-width="340"
            class="absolute top-0 right-0 h-64 w-[70%] [mask-image:linear-gradient(225deg,#000_30%,transparent_75%)] opacity-15 sm:h-[420px] sm:w-[34%]"
        />

        <div class="relative mx-auto max-w-7xl px-4 sm:px-8">
            <SectionBadge tone="dark">
                <span>Metodología THiNK<sup class="text-[0.6em]">®</sup></span>
            </SectionBadge>
            <h2
                id="metodologia-titulo"
                class="mt-5 max-w-[15ch] text-[46px] leading-[0.9] font-black sm:text-6xl lg:text-[68px]"
            >
                Que sepa hacer el trabajo no basta.
                <span class="text-rv-amarillo"
                    >Tiene que encajar en tu equipo.</span
                >
            </h2>
            <p
                class="text-rv-beige/88 mt-5 max-w-[56ch] text-[22px] leading-tight font-medium sm:text-[25px]"
            >
                THiNK<sup class="text-[0.6em]">®</sup> es nuestro método para
                atraer y seleccionar talento. Une
                <strong class="text-rv-beige font-extrabold"
                    >cinco dimensiones</strong
                >
                para que cada contratación se decida con evidencia y no por
                intuición: que la persona tenga las habilidades del cargo y
                comparta la visión y las metas de tu empresa.
            </p>

            <!-- Las cinco dimensiones: T, H, I, N, K -->
            <ol class="mt-10 grid gap-4 sm:mt-14 sm:grid-cols-2 lg:grid-cols-5">
                <li
                    v-for="(dimension, index) in dimensions"
                    :key="dimension.letter"
                    class="border-rv-beige/14 bg-rv-beige/5 hover:border-rv-amarillo relative grid grid-cols-[64px_1fr] gap-x-3.5 rounded-[22px] border p-[18px] transition duration-300 motion-safe:hover:-translate-y-1 lg:block lg:px-5 lg:pt-5.5 lg:pb-6"
                >
                    <span
                        class="absolute top-4.5 right-4.5 text-base font-extrabold opacity-50"
                        aria-hidden="true"
                        >{{ String(index + 1).padStart(2, '0') }}</span
                    >
                    <span
                        class="text-rv-amarillo row-span-3 text-[70px] leading-[0.8] font-black lg:text-[92px]"
                        aria-hidden="true"
                        >{{ dimension.letter }}</span
                    >
                    <p
                        class="text-rv-beige/60 text-base font-extrabold lg:mt-3.5"
                    >
                        {{ dimension.name }}
                    </p>
                    <h3 class="text-[27px] leading-[0.95] font-black">
                        {{ dimension.title }}
                    </h3>
                    <p
                        class="text-rv-beige/85 mt-2.5 text-[19px] leading-tight"
                    >
                        {{ dimension.description }}
                    </p>
                </li>
            </ol>

            <div
                class="mt-14 grid items-start gap-10 lg:mt-[72px] lg:grid-cols-[1.1fr_0.9fr]"
            >
                <div>
                    <h3
                        class="text-4xl leading-[0.95] font-black sm:text-[44px]"
                    >
                        Por qué funciona
                    </h3>
                    <ul class="mt-5 grid gap-3.5">
                        <li
                            v-for="reason in reasons"
                            :key="reason.title"
                            class="flex gap-3 text-[22px] leading-tight"
                        >
                            <span
                                class="bg-rv-fucsia mt-0.5 grid size-[30px] shrink-0 place-items-center rounded-full"
                            >
                                <Check class="size-4" stroke-width="3.5" />
                            </span>
                            <span>
                                <strong class="font-extrabold">{{
                                    reason.title
                                }}</strong>
                                {{ reason.text }}
                            </span>
                        </li>
                    </ul>
                </div>

                <figure
                    class="bg-rv-beige text-rv-azul rounded-[22px] px-6 pt-6 pb-5.5"
                >
                    <p class="text-rv-fucsia text-[17px] font-extrabold">
                        Lo dice la investigación
                    </p>
                    <blockquote
                        class="mt-1.5 text-[30px] leading-none font-black"
                    >
                        {{ finding.text }}
                    </blockquote>
                    <figcaption class="mt-3.5">
                        <a
                            :href="finding.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-rv-azul/80 hover:text-rv-azul decoration-rv-fucsia text-lg font-bold underline decoration-[3px] underline-offset-[5px]"
                        >
                            Fuente: {{ finding.source }}
                        </a>
                    </figcaption>
                </figure>
            </div>

            <div class="mt-12 sm:mt-14">
                <LandingButton
                    size="lg"
                    class="w-full sm:w-auto"
                    @click="$emit('contact')"
                >
                    Quiero aplicar THiNK en mi empresa
                    <ArrowRight class="size-5 shrink-0" />
                </LandingButton>
            </div>
        </div>
    </section>
</template>
