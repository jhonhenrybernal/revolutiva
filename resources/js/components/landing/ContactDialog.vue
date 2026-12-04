<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import DataConsentField from '@/components/landing/DataConsentField.vue';
import DialogSuccess from '@/components/landing/DialogSuccess.vue';
import LandingButton from '@/components/landing/LandingButton.vue';
import LandingDialog from '@/components/landing/LandingDialog.vue';
import LandingField from '@/components/landing/LandingField.vue';
import { DialogDescription, DialogTitle } from '@/components/ui/dialog';
import { whatsappUrl } from '@/data/landing';
import { store } from '@/routes/contact-leads';

/*
 * Formulario "Hablemos de tu próxima contratación".
 * Envía nombre, correo y celular a ContactLeadController@store.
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
                title="¡Gracias!"
                message="Recibimos tus datos. Nuestro equipo se contactará contigo pronto."
            />

            <div v-else class="grid gap-4">
                <div>
                    <DialogTitle
                        class="text-[30px] leading-[0.95] font-black sm:text-4xl"
                    >
                        Hablemos de tu
                        <span class="text-rv-fucsia">próxima contratación</span>
                    </DialogTitle>
                    <DialogDescription
                        class="text-rv-azul/85 mt-2 text-xl font-semibold"
                    >
                        Déjanos tus datos y nuestro equipo se contactará
                        contigo.
                    </DialogDescription>
                </div>

                <LandingField
                    id="contact-name"
                    name="name"
                    label="Nombre"
                    autocomplete="name"
                    required
                    placeholder="Tu nombre y apellido"
                    :error="errors.name"
                />
                <LandingField
                    id="contact-email"
                    name="email"
                    label="Correo"
                    type="email"
                    autocomplete="email"
                    required
                    placeholder="tu@empresa.com"
                    :error="errors.email"
                />
                <LandingField
                    id="contact-phone"
                    name="phone"
                    label="Celular"
                    prefix="+57"
                    type="tel"
                    inputmode="numeric"
                    autocomplete="tel-national"
                    required
                    maxlength="10"
                    placeholder="300 000 0000"
                    :error="errors.phone"
                />
                <DataConsentField
                    purpose="contactarme"
                    :error="errors.data_consent"
                />

                <LandingButton
                    type="submit"
                    size="lg"
                    class="mt-1 w-full"
                    :disabled="processing"
                >
                    Quiero que me contacten
                    <ArrowRight class="size-5 shrink-0" />
                </LandingButton>

                <p class="text-center text-lg font-semibold">
                    ¿Prefieres escribirnos ya?
                    <a
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="decoration-rv-whatsapp font-extrabold underline decoration-2 underline-offset-3"
                        >Abre WhatsApp</a
                    >
                </p>
            </div>
        </Form>
    </LandingDialog>
</template>
