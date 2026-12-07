<script setup lang="ts">
import InputError from '@/components/InputError.vue';

/*
 * Autorización de tratamiento de datos personales (Ley 1581 de 2012).
 * Obligatoria en todo formulario de la landing que pida datos personales.
 */
defineProps<{
    /** Para qué se usarán los datos, p. ej. "contactarme". */
    purpose: string;
    error?: string;
}>();
</script>

<template>
    <div>
        <label
            class="flex items-start gap-2.5 text-[17px] leading-tight font-semibold"
        >
            <input
                type="checkbox"
                name="data_consent"
                value="1"
                required
                class="accent-rv-fucsia mt-0.5 size-5 shrink-0"
            />
            <span>
                Autorizo a Revolutiva THiNK LAB a tratar mis datos para
                {{ purpose }}, según la
                <!-- TODO: enlazar la política de tratamiento de datos cuando esté publicada -->
                <a
                    href="#"
                    class="decoration-rv-fucsia underline underline-offset-3"
                    >política de tratamiento de datos personales</a
                >.
            </span>
        </label>
        <InputError :message="error" />
    </div>
</template>
