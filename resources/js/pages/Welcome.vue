<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import ClientLogos from '@/components/landing/ClientLogos.vue';
import ContactDialog from '@/components/landing/ContactDialog.vue';
import FaqSection from '@/components/landing/FaqSection.vue';
import HeroSection from '@/components/landing/HeroSection.vue';
import LandingFooter from '@/components/landing/LandingFooter.vue';
import LandingHeader from '@/components/landing/LandingHeader.vue';
import LaunchDialog from '@/components/landing/LaunchDialog.vue';
import MethodologySection from '@/components/landing/MethodologySection.vue';
import ServicesSection from '@/components/landing/ServicesSection.vue';
import WhatsAppFloat from '@/components/landing/WhatsAppFloat.vue';
import WhatsAppPrompt from '@/components/landing/WhatsAppPrompt.vue';
import {
    clientLogos,
    faqs,
    faqWhatsappUrl,
    methodDimensions,
    methodFinding,
    methodReasons,
    services,
} from '@/data/landing';

/*
 * Landing de Revolutiva THiNK LAB.
 * Cada sección es un componente en resources/js/components/landing/.
 * Textos de listas, datos con fuente, logos y enlaces: resources/js/data/landing.ts.
 * Colores, tipografía y animaciones de marca: resources/css/app.css (prefijo `rv-`).
 */
const contactOpen = ref(false);
const launchOpen = ref(false);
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

        <!-- ===================== SECCIÓN 2: SERVICIOS ===================== -->
        <ServicesSection :services="services" @launch="launchOpen = true" />

        <!-- ===================== SECCIÓN 3: METODOLOGÍA THiNK ===================== -->
        <MethodologySection
            :dimensions="methodDimensions"
            :reasons="methodReasons"
            :finding="methodFinding"
            @contact="contactOpen = true"
        />

        <!-- ===================== SECCIÓN 4: PREGUNTAS FRECUENTES ===================== -->
        <FaqSection
            :faqs="faqs"
            :whatsapp-url="faqWhatsappUrl"
            @launch="launchOpen = true"
        />
    </main>

    <!-- ===================== SECCIÓN 5: FOOTER ===================== -->
    <LandingFooter />

    <!-- Diálogos de contacto: disponibles desde cualquier sección -->
    <ContactDialog v-model:open="contactOpen" />
    <LaunchDialog v-model:open="launchOpen" />
    <WhatsAppPrompt :blocked="contactOpen || launchOpen" />

    <!-- Botón de WhatsApp fijo en la esquina inferior derecha -->
    <WhatsAppFloat />
</template>
