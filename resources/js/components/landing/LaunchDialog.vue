<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { BellRing } from '@lucide/vue';
import DataConsentField from '@/components/landing/DataConsentField.vue';
import DialogSuccess from '@/components/landing/DialogSuccess.vue';
import LandingButton from '@/components/landing/LandingButton.vue';
import LandingDialog from '@/components/landing/LandingDialog.vue';
import LandingField from '@/components/landing/LandingField.vue';
import { DialogDescription, DialogTitle } from '@/components/ui/dialog';
import { store } from '@/routes/launch-subscribers';

/*
 * Formulario "Avísame del lanzamiento" de THiNK OS.
 * Envía nombre y correo a LaunchSubscriberController@store.
 */
const open = defineModel<boolean>('open', { required: true });
</script>

<template>
    <LandingDialog v-model:open="open" v-slot="{ formKey }">
        <Form
            :key="formKey"
            v-bind="store.form()"
            :options="{ preserveScroll: true, preserveState: true }"
            reset-on-success
            v-slot="{ errors, processing, wasSuccessful }"
        >
            <DialogSuccess
                v-if="wasSuccessful"
                title="¡Listo!"
                message="Te enviaremos una notificación cuando el demo de THiNK OS esté disponible."
            />

            <div v-else class="grid gap-4">
                <div>
                    <p
                        class="bg-rv-amarillo w-fit rounded-full px-3 pb-0.5 text-base font-extrabold"
                    >
                        Próximo lanzamiento
                    </p>
                    <DialogTitle
                        class="mt-3 text-[30px] leading-[0.95] font-black sm:text-4xl"
                    >
                        Sé de los primeros en
                        <span class="text-rv-fucsia">probar THiNK OS</span>
                    </DialogTitle>
                    <DialogDescription
                        class="text-rv-azul/85 mt-2 text-xl font-semibold"
                    >
                        Déjanos tu nombre y correo, y te avisamos cuando el demo
                        esté listo.
                    </DialogDescription>
                </div>

                <LandingField
                    id="launch-name"
                    name="name"
                    label="Nombre"
                    autocomplete="name"
                    required
                    placeholder="Tu nombre y apellido"
                    :error="errors.name"
                />
                <LandingField
                    id="launch-email"
                    name="email"
                    label="Correo"
                    type="email"
                    autocomplete="email"
                    required
                    placeholder="tu@empresa.com"
                    :error="errors.email"
                />
                <DataConsentField
                    purpose="avisarme del lanzamiento de THiNK OS"
                    :error="errors.data_consent"
                />

                <LandingButton
                    type="submit"
                    size="lg"
                    class="mt-1 w-full"
                    :disabled="processing"
                >
                    Avísame del lanzamiento
                    <BellRing class="size-5 shrink-0" />
                </LandingButton>
            </div>
        </Form>
    </LandingDialog>
</template>
