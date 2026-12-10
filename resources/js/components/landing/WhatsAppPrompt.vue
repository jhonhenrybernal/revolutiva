<script setup lang="ts">
import { useIdle } from '@vueuse/core';
import { X } from '@lucide/vue';
import { ref, watch } from 'vue';
import LandingButton from '@/components/landing/LandingButton.vue';
import WhatsAppIcon from '@/components/landing/WhatsAppIcon.vue';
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
                <WhatsAppIcon class="size-[46px] fill-white" />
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
