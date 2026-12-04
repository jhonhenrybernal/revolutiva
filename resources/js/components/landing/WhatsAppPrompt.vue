<script setup lang="ts">
import { useIdle } from '@vueuse/core';
import { X } from '@lucide/vue';
import { ref, watch } from 'vue';
import LandingButton from '@/components/landing/LandingButton.vue';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogTitle,
} from '@/components/ui/dialog';
import { whatsappUrl } from '@/data/landing';

/*
 * Invitación a escribir por WhatsApp cuando la persona lleva un rato sin interactuar.
 * Aparece una sola vez por visita y nunca encima de otro diálogo abierto.
 */
const props = withDefaults(
    defineProps<{
        /** Ms sin actividad (mouse, teclado, scroll, toque) antes de mostrarse. */
        idleTime?: number;
        /** true mientras otro diálogo está abierto (p. ej. el formulario). */
        blocked?: boolean;
    }>(),
    { idleTime: 120_000, blocked: false },
);

const STORAGE_KEY = 'rv-whatsapp-prompt-shown';
const open = ref(false);
const { idle } = useIdle(props.idleTime);

function alreadyShown(): boolean {
    try {
        return sessionStorage.getItem(STORAGE_KEY) === '1';
    } catch {
        return false;
    }
}

watch(idle, (isIdle) => {
    if (!isIdle || props.blocked || alreadyShown()) {
        return;
    }

    open.value = true;

    try {
        sessionStorage.setItem(STORAGE_KEY, '1');
    } catch {
        // Sin almacenamiento (modo privado): se podría volver a mostrar; no es grave.
    }
});
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent
            :show-close-button="false"
            class="bg-rv-beige font-rv text-rv-azul overflow-hidden rounded-3xl border-0 px-5 pt-10 pb-8 text-center sm:max-w-[440px] sm:px-8"
        >
            <!-- Círculos decorativos de marca -->
            <span
                class="bg-rv-amarillo absolute -top-14 -left-12 size-[120px] rounded-full"
                aria-hidden="true"
            />
            <span
                class="bg-rv-fucsia absolute -right-6 -bottom-7 size-[70px] rounded-full"
                aria-hidden="true"
            />

            <DialogClose
                class="border-rv-azul/25 bg-rv-beige hover:border-rv-azul/60 absolute top-3.5 right-3.5 z-10 grid size-10 place-items-center rounded-full border-2 transition"
            >
                <X class="size-[18px]" stroke-width="2.5" />
                <span class="sr-only">Cerrar</span>
            </DialogClose>

            <div
                class="bg-rv-whatsapp motion-safe:animate-rv-pulse relative mx-auto grid size-[84px] place-items-center rounded-full shadow-[0_0_0_8px_rgb(37_211_102/0.15)]"
                aria-hidden="true"
            >
                <!-- Ícono de WhatsApp -->
                <svg viewBox="0 0 32 32" class="size-[46px] fill-white">
                    <path
                        d="M16 3C8.8 3 3 8.7 3 15.8c0 2.5.7 4.9 2 6.9L3 29l6.5-2c2 1.1 4.2 1.6 6.5 1.6 7.2 0 13-5.7 13-12.8S23.2 3 16 3zm0 23.3c-2.1 0-4.1-.6-5.8-1.6l-.4-.2-3.9 1.2 1.2-3.7-.3-.4c-1.2-1.8-1.8-3.8-1.8-5.9C5 9.9 10 5 16 5s11 4.9 11 10.8-4.9 10.5-11 10.5zm6-7.8c-.3-.2-2-1-2.3-1.1-.3-.1-.5-.2-.8.2-.2.3-.9 1.1-1.1 1.3-.2.2-.4.2-.7.1-.3-.2-1.4-.5-2.7-1.6-1-.9-1.7-2-1.9-2.3-.2-.3 0-.5.1-.7l.5-.6c.2-.2.2-.4.3-.6.1-.2 0-.4 0-.6l-1-2.5c-.3-.7-.6-.6-.8-.6h-.7c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.3 1.4 3.6c.2.2 2.4 3.6 5.8 5 .8.3 1.4.5 1.9.7.8.3 1.5.2 2.1.1.6-.1 2-.8 2.2-1.6.3-.8.3-1.5.2-1.6-.1-.2-.3-.3-.6-.4z"
                    />
                </svg>
            </div>

            <DialogTitle
                class="relative mt-4 text-[32px] leading-[0.95] font-black sm:text-[38px]"
            >
                ¡Hablemos por WhatsApp!
            </DialogTitle>
            <DialogDescription
                class="text-rv-azul/85 relative mt-2 text-[21px] font-semibold"
            >
                ¿Tienes una vacante por cubrir? Escríbenos y te orientamos.
            </DialogDescription>

            <div class="relative mt-6 flex flex-wrap justify-center gap-2.5">
                <LandingButton :href="whatsappUrl" external>
                    Habla con nuestro equipo
                </LandingButton>
                <DialogClose as-child>
                    <LandingButton variant="soft">Ahora no</LandingButton>
                </DialogClose>
            </div>
        </DialogContent>
    </Dialog>
</template>
