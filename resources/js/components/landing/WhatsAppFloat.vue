<script setup lang="ts">
import WhatsAppIcon from '@/components/landing/WhatsAppIcon.vue';
import { whatsappUrl } from '@/data/landing';

/*
 * Botón flotante de WhatsApp: siempre visible en la esquina inferior derecha.
 * El número y el mensaje salen de data/landing.ts → whatsapp.
 */
</script>

<template>
    <a
        :href="whatsappUrl"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Escríbenos por WhatsApp (se abre en una pestaña nueva)"
        class="bg-rv-whatsapp focus-visible:ring-rv-whatsapp/40 fixed right-4 bottom-4 z-40 grid size-14 place-items-center rounded-full shadow-[0_8px_24px_-6px_rgb(37_211_102/0.6)] transition focus-visible:ring-4 focus-visible:outline-none motion-safe:hover:scale-105 sm:right-6 sm:bottom-6 sm:size-16"
    >
        <WhatsAppIcon class="size-8 fill-white sm:size-9" />
    </a>
</template>
