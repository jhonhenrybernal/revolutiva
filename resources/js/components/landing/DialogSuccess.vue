<script setup lang="ts">
import { Check } from '@lucide/vue';
import { DialogDescription, DialogTitle } from '@/components/ui/dialog';

/* Mensaje de confirmación que reemplaza al formulario después de un envío correcto. */
defineProps<{
    title: string;
    message: string;
}>();
</script>

<template>
    <div class="py-4 text-center">
        <div
            class="bg-rv-amarillo mx-auto mb-3 grid size-[72px] place-items-center rounded-full"
        >
            <Check class="size-9" stroke-width="3" />
        </div>
        <DialogTitle class="text-[32px] leading-none font-black">
            {{ title }}
        </DialogTitle>
        <DialogDescription class="text-rv-azul mt-2 text-xl font-semibold">
            {{ message }}
        </DialogDescription>
    </div>
</template>
