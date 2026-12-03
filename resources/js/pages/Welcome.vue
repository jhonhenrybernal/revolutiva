<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import {
    Bot,
    CheckCircle2,
    DatabaseZap,
    Layers3,
    LockKeyhole,
} from '@lucide/vue';
import { ref } from 'vue';
import ClientLogos from '@/components/landing/ClientLogos.vue';
import ContactDialog from '@/components/landing/ContactDialog.vue';
import HeroSection from '@/components/landing/HeroSection.vue';
import LandingHeader from '@/components/landing/LandingHeader.vue';
import WhatsAppPrompt from '@/components/landing/WhatsAppPrompt.vue';
import { clientLogos } from '@/data/landing';

/*
 * Landing de Revolutiva THiNK LAB.
 * Cada sección es un componente en resources/js/components/landing/.
 * Textos de listas, datos con fuente, logos y enlaces: resources/js/data/landing.ts.
 * Colores, tipografía y animaciones de marca: resources/css/app.css (prefijo `rv-`).
 */
const contactOpen = ref(false);

// --- Secciones anteriores: se reemplazarán una por una en las siguientes entregas ---
const capabilities = [
    {
        icon: Bot,
        title: 'Automatizacion inteligente',
        description:
            'Flujos que reducen tareas manuales y conectan areas comerciales, operativas y administrativas.',
    },
    {
        icon: DatabaseZap,
        title: 'Datos accionables',
        description:
            'Dashboards, integraciones y modelos que convierten informacion dispersa en decisiones claras.',
    },
    {
        icon: Layers3,
        title: 'Software a la medida',
        description:
            'Aplicaciones web modernas, escalables y alineadas con la forma real de trabajar de tu equipo.',
    },
];

const process = [
    'Mapeamos la operacion y priorizamos los puntos de mayor impacto.',
    'Disenamos prototipos rapidos para validar experiencia, datos y flujo.',
    'Construimos, medimos y mejoramos con entregas cortas y trazables.',
];
</script>

<template>
    <Head title="Selección de talento con método">
        <meta
            name="description"
            content="Revolutiva THiNK LAB combina la metodología THiNK, consultores expertos y THiNK OS para que tu empresa contrate con método y decida con evidencia."
        />
    </Head>

    <main class="bg-rv-beige font-rv text-rv-azul min-h-screen font-medium">
        <!-- ===================== SECCIÓN 1: ENCABEZADO, HERO Y CLIENTES ===================== -->
        <LandingHeader @contact="contactOpen = true" />
        <HeroSection @contact="contactOpen = true" />
        <ClientLogos :logos="clientLogos" />
        <!-- =================== FIN SECCIÓN 1 =================== -->

        <!-- Secciones anteriores: se reemplazarán una por una en las siguientes entregas -->
        <section id="solutions" class="mx-auto max-w-7xl px-5 py-20 sm:px-8">
            <div class="max-w-3xl">
                <p
                    class="text-sm font-bold tracking-[0.18em] text-[#25775a] uppercase"
                >
                    Soluciones
                </p>
                <h2
                    class="mt-3 text-4xl leading-tight font-semibold text-[#16201d]"
                >
                    Tecnologia hecha para la operacion, no para el cajon de
                    ideas.
                </h2>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <article
                    v-for="capability in capabilities"
                    :key="capability.title"
                    class="rounded-md border border-[#dfd7cb] bg-white p-6 shadow-sm"
                >
                    <component
                        :is="capability.icon"
                        class="h-8 w-8 text-[#25775a]"
                    />
                    <h3 class="mt-7 text-xl font-semibold">
                        {{ capability.title }}
                    </h3>
                    <p class="mt-3 text-sm leading-7 text-[#53635e]">
                        {{ capability.description }}
                    </p>
                </article>
            </div>
        </section>

        <section id="process" class="bg-white">
            <div
                class="mx-auto grid max-w-7xl gap-10 px-5 py-20 sm:px-8 lg:grid-cols-[0.8fr_1.2fr]"
            >
                <div>
                    <p
                        class="text-sm font-bold tracking-[0.18em] text-[#25775a] uppercase"
                    >
                        Proceso
                    </p>
                    <h2 class="mt-3 text-4xl leading-tight font-semibold">
                        De problema visible a sistema funcionando.
                    </h2>
                </div>
                <div class="space-y-4">
                    <div
                        v-for="(step, index) in process"
                        :key="step"
                        class="flex gap-5 rounded-md border border-[#e8e0d6] bg-[#fbfaf7] p-5"
                    >
                        <span
                            class="grid h-9 w-9 shrink-0 place-items-center rounded-md bg-[#17372f] text-sm font-bold text-white"
                        >
                            {{ index + 1 }}
                        </span>
                        <p class="self-center leading-7 text-[#42534d]">
                            {{ step }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="results" class="mx-auto max-w-7xl px-5 py-20 sm:px-8">
            <div class="rounded-md bg-[#17372f] p-7 text-white sm:p-10 lg:p-12">
                <div
                    class="grid gap-10 lg:grid-cols-[1fr_0.8fr] lg:items-center"
                >
                    <div>
                        <p
                            class="text-sm font-bold tracking-[0.18em] text-[#8ae4b8] uppercase"
                        >
                            Resultados
                        </p>
                        <h2 class="mt-3 text-4xl leading-tight font-semibold">
                            Menos friccion, mas trazabilidad y mejores
                            decisiones.
                        </h2>
                        <p class="mt-5 max-w-2xl leading-8 text-white/72">
                            Construimos con una mirada integral: experiencia de
                            usuario, arquitectura, seguridad y medicion continua
                            para que cada entrega tenga impacto real.
                        </p>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <CheckCircle2
                                class="mt-1 h-5 w-5 shrink-0 text-[#8ae4b8]"
                            />
                            <p class="text-white/78">
                                Aplicaciones web listas para crecer con tu
                                negocio.
                            </p>
                        </div>
                        <div class="flex items-start gap-3">
                            <CheckCircle2
                                class="mt-1 h-5 w-5 shrink-0 text-[#8ae4b8]"
                            />
                            <p class="text-white/78">
                                Integraciones entre herramientas, APIs y bases
                                de datos.
                            </p>
                        </div>
                        <div class="flex items-start gap-3">
                            <LockKeyhole
                                class="mt-1 h-5 w-5 shrink-0 text-[#8ae4b8]"
                            />
                            <p class="text-white/78">
                                Buenas practicas de seguridad desde el diseno.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Diálogos de contacto: disponibles desde cualquier sección -->
    <ContactDialog v-model:open="contactOpen" />
    <WhatsAppPrompt :blocked="contactOpen" />
</template>
