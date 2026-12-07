<script setup lang="ts">
import { ArrowRight, ChevronRight } from '@lucide/vue';
import BrandPattern from '@/components/landing/BrandPattern.vue';
import HeroVisual from '@/components/landing/HeroVisual.vue';
import LandingButton from '@/components/landing/LandingButton.vue';
import SectionBadge from '@/components/landing/SectionBadge.vue';

defineEmits<{
    /** Abre el formulario "Hablemos". */
    contact: [];
}>();
</script>

<template>
    <section class="overflow-hidden">
        <div
            class="mx-auto grid max-w-7xl items-center gap-12 px-4 pt-8 pb-16 sm:px-8 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14"
        >
            <div>
                <SectionBadge class="motion-safe:animate-rv-rise">
                    Selección de talento con método y datos
                </SectionBadge>

                <h1
                    class="motion-safe:animate-rv-rise mt-6 text-[54px] leading-[0.86] font-black tracking-[-0.01em] motion-safe:[animation-delay:150ms] sm:text-7xl lg:text-[86px]"
                >
                    <span class="block">Contrata con método.</span>
                    <span class="block">
                        Decide con
                        <span
                            class="text-rv-beige relative isolate mt-[0.08em] inline-block px-[0.14em] pb-[0.06em]"
                        >
                            <!-- Resaltado fucsia que se "pinta" al cargar, como en las piezas de marca -->
                            <span
                                class="bg-rv-fucsia motion-safe:animate-rv-paint absolute inset-x-0 top-[0.1em] bottom-0 -z-10 origin-left rounded-lg"
                                aria-hidden="true"
                            />
                            evidencia.
                        </span>
                    </span>
                </h1>

                <p
                    class="text-rv-azul/90 motion-safe:animate-rv-rise mt-6 max-w-[36ch] text-[22px] leading-tight font-medium motion-safe:[animation-delay:300ms] sm:text-[25px]"
                >
                    Revolutiva combina la
                    <strong class="font-extrabold">metodología THiNK</strong>
                    (nuestro método para atraer y seleccionar talento según su
                    ajuste técnico y cultural), consultores expertos y THiNK OS,
                    nuestra plataforma con IA, para que tu empresa encuentre a
                    la persona correcta y sepa por qué la eligió.
                </p>

                <div
                    class="motion-safe:animate-rv-rise mt-8 flex flex-col gap-3 motion-safe:[animation-delay:450ms] sm:flex-row sm:flex-wrap"
                >
                    <LandingButton size="lg" @click="$emit('contact')">
                        Hablemos de tu próxima contratación
                        <ArrowRight class="size-5 shrink-0" />
                    </LandingButton>
                    <LandingButton href="#think-os" variant="outline" size="lg">
                        Conoce THiNK OS
                        <ChevronRight class="size-5 shrink-0" />
                    </LandingButton>
                </div>
            </div>

            <HeroVisual
                class="motion-safe:animate-rv-rise mx-auto w-full max-w-lg motion-safe:[animation-delay:250ms] lg:max-w-none"
            />
        </div>

        <!-- Patrón 01 del manual: personas (cabeza + hombros) -->
        <BrandPattern pattern="humans" :tile-width="360" />
    </section>
</template>
