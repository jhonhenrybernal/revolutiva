<script setup lang="ts">
import { Mail, MapPin, Phone } from '@lucide/vue';
import BrandPattern from '@/components/landing/BrandPattern.vue';
import LinkedInIcon from '@/components/landing/LinkedInIcon.vue';
import { contactChannels, navItems } from '@/data/landing';

/*
 * Pie de página de la landing (fondo azul).
 * Navegación: data/landing.ts → navItems. Contacto: data/landing.ts → contactChannels.
 */
const year = new Date().getFullYear();

const linkClass =
    'text-rv-beige/80 hover:text-rv-beige inline-flex items-center gap-2 transition';
</script>

<template>
    <footer class="bg-rv-azul font-rv text-rv-beige font-medium">
        <!-- Patrón 01 completo en azul: el mismo del hero -->
        <BrandPattern pattern="humans-dark" :tile-width="360" />

        <div
            class="mx-auto grid max-w-7xl gap-10 px-4 pt-10 pb-8 sm:px-8 md:grid-cols-2 lg:grid-cols-[1.3fr_0.8fr_1.2fr_0.9fr]"
        >
            <div>
                <a href="#" aria-label="Revolutiva THiNK LAB, ir al inicio">
                    <img
                        src="/images/brand/logo-revolutiva-fondo-oscuro.png"
                        alt="Revolutiva THiNK LAB"
                        width="242"
                        height="78"
                        loading="lazy"
                        class="h-auto w-[200px] sm:w-[242px]"
                    />
                </a>
                <p class="mt-4 max-w-[24ch] text-xl leading-tight font-bold">
                    Contrata con método.
                    <span class="text-rv-amarillo">Decide con evidencia.</span>
                </p>
            </div>

            <nav aria-label="Pie de página">
                <h2 class="text-rv-amarillo text-base font-extrabold">
                    Navegación
                </h2>
                <ul class="mt-2.5 grid gap-1.5 text-[17px] font-semibold">
                    <li v-for="item in navItems" :key="item.href">
                        <a :href="item.href" :class="linkClass">
                            {{ item.label }}
                        </a>
                    </li>
                </ul>
            </nav>

            <div>
                <h2 class="text-rv-amarillo text-base font-extrabold">
                    Contacto
                </h2>
                <ul class="mt-2.5 grid gap-2 text-[17px] font-semibold">
                    <li>
                        <a
                            :href="`mailto:${contactChannels.email}`"
                            :class="linkClass"
                        >
                            <Mail class="size-4 shrink-0" />
                            {{ contactChannels.email }}
                        </a>
                    </li>
                    <li>
                        <a
                            :href="`tel:${contactChannels.phone.international}`"
                            :class="linkClass"
                        >
                            <Phone class="size-4 shrink-0" />
                            {{ contactChannels.phone.display }}
                        </a>
                    </li>
                    <li>
                        <a
                            :href="contactChannels.linkedin"
                            target="_blank"
                            rel="noopener noreferrer"
                            :class="linkClass"
                        >
                            <LinkedInIcon class="size-4 shrink-0" />
                            LinkedIn
                            <span class="sr-only"
                                >(se abre en una pestaña nueva)</span
                            >
                        </a>
                    </li>
                    <li class="text-rv-beige/80 inline-flex items-center gap-2">
                        <MapPin class="size-4 shrink-0" />
                        {{ contactChannels.location }}
                    </li>
                </ul>
            </div>

            <div>
                <h2 class="text-rv-amarillo text-base font-extrabold">Legal</h2>
                <ul class="mt-2.5 grid gap-1.5 text-[17px] font-semibold">
                    <li>
                        <!-- TODO: enlazar la política de tratamiento de datos cuando esté publicada -->
                        <a href="#" :class="linkClass">
                            Política de tratamiento de datos personales
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-rv-beige/12 border-t">
            <p
                class="text-rv-beige/60 mx-auto max-w-7xl px-4 py-4 text-[15px] font-semibold sm:px-8"
            >
                © {{ year }} Revolutiva THiNK LAB. Todos los derechos
                reservados.
            </p>
        </div>
    </footer>
</template>
