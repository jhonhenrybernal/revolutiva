<script setup lang="ts">
import InputError from '@/components/InputError.vue';

/*
 * Campo de texto de los formularios de la landing: etiqueta, campo y error.
 * `prefix` muestra un texto fijo antes del campo (por ejemplo "+57").
 * Los atributos extra (type, autocomplete, maxlength...) pasan al <input>.
 */
defineOptions({ inheritAttrs: false });

defineProps<{
    id: string;
    name: string;
    label: string;
    error?: string;
    prefix?: string;
}>();
</script>

<template>
    <div class="grid gap-1">
        <label :for="id" class="text-lg font-extrabold">{{ label }}</label>
        <div class="flex">
            <span
                v-if="prefix"
                class="border-rv-azul/18 bg-rv-azul/6 grid place-items-center rounded-l-xl border-2 border-r-0 px-3 text-lg font-extrabold"
                >{{ prefix }}</span
            >
            <input
                :id="id"
                :name="name"
                :aria-invalid="!!error"
                v-bind="$attrs"
                class="border-rv-azul/18 text-rv-azul placeholder:text-rv-azul/40 focus:border-rv-fucsia focus:ring-rv-fucsia/15 w-full rounded-xl border-2 bg-white px-3.5 pt-2 pb-2.5 text-xl font-semibold transition outline-none focus:ring-4 aria-invalid:border-red-600"
                :class="{ 'rounded-l-none': prefix }"
            />
        </div>
        <InputError :message="error" />
    </div>
</template>
