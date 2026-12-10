<script setup lang="ts">
import { X } from '@lucide/vue';
import { ref, watch } from 'vue';
import BrandPattern from '@/components/landing/BrandPattern.vue';
import { Dialog, DialogClose, DialogContent } from '@/components/ui/dialog';

/*
 * Ventana emergente de la landing: franja del patrón de marca arriba,
 * botón de cerrar y el contenido en el slot.
 * La usan ContactDialog y LaunchDialog.
 *
 * El slot recibe `formKey`: cambia cada vez que la ventana se cierra.
 * Úsalo como :key del <Form> para que vuelva a abrir vacío.
 */
const open = defineModel<boolean>('open', { required: true });

const formKey = ref(0);

watch(open, (isOpen) => {
    if (!isOpen) {
        formKey.value++;
    }
});
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent
            :show-close-button="false"
            class="bg-rv-beige font-rv text-rv-azul max-h-[calc(100dvh-2rem)] grid-rows-[auto_minmax(0,1fr)] gap-0 overflow-hidden rounded-3xl border-0 p-0 sm:max-w-[500px]"
        >
            <DialogClose
                class="border-rv-azul/25 bg-rv-beige hover:border-rv-azul/60 absolute top-3.5 right-3.5 z-10 grid size-10 place-items-center rounded-full border-2 transition"
            >
                <X class="size-[18px]" stroke-width="2.5" />
                <span class="sr-only">Cerrar</span>
            </DialogClose>

            <!-- Patrón 01 recortado: solo cabeza y primer triángulo -->
            <BrandPattern
                pattern="humans-heads"
                :tile-width="440"
                class="bg-rv-azul"
            />

            <!-- Solo el formulario se desplaza: así la barra de scroll no recorta el patrón -->
            <div class="overflow-y-auto px-5 pt-6 pb-7 sm:px-7">
                <slot :form-key="formKey" />
            </div>
        </DialogContent>
    </Dialog>
</template>
