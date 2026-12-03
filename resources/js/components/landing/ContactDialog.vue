<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { ArrowRight, Check, X } from '@lucide/vue';
import { ref, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import BrandPattern from '@/components/landing/BrandPattern.vue';
import LandingButton from '@/components/landing/LandingButton.vue';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogTitle,
} from '@/components/ui/dialog';
import { whatsappUrl } from '@/data/landing';
import { store } from '@/routes/contact-leads';

/*
 * Formulario "Hablemos de tu próxima contratación".
 * Envía nombre, correo y celular a ContactLeadController@store.
 * La autorización de datos es obligatoria (Ley 1581 de 2012).
 */
const open = defineModel<boolean>('open', { required: true });

// Al cerrar, el formulario se vuelve a crear vacío (mismo patrón que CreateTeamModal).
const formKey = ref(0);

watch(open, (isOpen) => {
    if (!isOpen) {
        formKey.value++;
    }
});

const inputClass =
    'w-full rounded-xl border-2 border-rv-azul/18 bg-white px-3.5 pt-2 pb-2.5 text-xl font-semibold text-rv-azul outline-none transition placeholder:text-rv-azul/40 focus:border-rv-fucsia focus:ring-4 focus:ring-rv-fucsia/15 aria-invalid:border-red-600';
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent
            :show-close-button="false"
            class="bg-rv-beige font-rv text-rv-azul max-h-[calc(100dvh-2rem)] gap-0 overflow-y-auto rounded-3xl border-0 p-0 sm:max-w-[500px]"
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

            <div class="px-5 pt-6 pb-7 sm:px-7">
                <Form
                    :key="formKey"
                    v-bind="store.form()"
                    :options="{ preserveScroll: true, preserveState: true }"
                    reset-on-success
                    v-slot="{ errors, processing, wasSuccessful }"
                >
                    <div v-if="wasSuccessful" class="py-4 text-center">
                        <div
                            class="bg-rv-amarillo mx-auto mb-3 grid size-[72px] place-items-center rounded-full"
                        >
                            <Check class="size-9" stroke-width="3" />
                        </div>
                        <DialogTitle
                            class="text-[32px] leading-none font-black"
                        >
                            ¡Gracias!
                        </DialogTitle>
                        <DialogDescription
                            class="text-rv-azul mt-2 text-xl font-semibold"
                        >
                            Recibimos tus datos. Nos contactaremos contigo
                            pronto.
                        </DialogDescription>
                    </div>

                    <template v-else>
                        <DialogTitle
                            class="text-[30px] leading-[0.95] font-black sm:text-4xl"
                        >
                            Hablemos de tu
                            <span class="text-rv-fucsia"
                                >próxima contratación</span
                            >
                        </DialogTitle>
                        <DialogDescription
                            class="text-rv-azul/85 mt-2 text-xl font-semibold"
                        >
                            Déjanos tus datos y nos contactaremos contigo.
                        </DialogDescription>

                        <div class="mt-4 grid gap-1">
                            <label
                                for="contact-name"
                                class="text-lg font-extrabold"
                                >Nombre</label
                            >
                            <input
                                id="contact-name"
                                name="name"
                                autocomplete="name"
                                required
                                placeholder="Tu nombre y apellido"
                                :aria-invalid="!!errors.name"
                                :class="inputClass"
                            />
                            <InputError :message="errors.name" />
                        </div>

                        <div class="mt-4 grid gap-1">
                            <label
                                for="contact-email"
                                class="text-lg font-extrabold"
                                >Correo</label
                            >
                            <input
                                id="contact-email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                required
                                placeholder="tu@empresa.com"
                                :aria-invalid="!!errors.email"
                                :class="inputClass"
                            />
                            <InputError :message="errors.email" />
                        </div>

                        <div class="mt-4 grid gap-1">
                            <label
                                for="contact-phone"
                                class="text-lg font-extrabold"
                                >Celular</label
                            >
                            <div class="flex">
                                <span
                                    class="border-rv-azul/18 bg-rv-azul/6 grid place-items-center rounded-l-xl border-2 border-r-0 px-3 text-lg font-extrabold"
                                    >+57</span
                                >
                                <input
                                    id="contact-phone"
                                    name="phone"
                                    type="tel"
                                    inputmode="numeric"
                                    autocomplete="tel-national"
                                    required
                                    maxlength="10"
                                    placeholder="300 000 0000"
                                    :aria-invalid="!!errors.phone"
                                    :class="[inputClass, 'rounded-l-none']"
                                />
                            </div>
                            <InputError :message="errors.phone" />
                        </div>

                        <label
                            class="mt-4 flex items-start gap-2.5 text-[17px] leading-tight font-semibold"
                        >
                            <input
                                type="checkbox"
                                name="data_consent"
                                value="1"
                                required
                                class="accent-rv-fucsia mt-0.5 size-5 shrink-0"
                            />
                            <span>
                                Autorizo a Revolutiva THiNK LAB a tratar mis
                                datos para contactarme, según la
                                <!-- TODO: enlazar la política de tratamiento de datos cuando esté publicada -->
                                <a
                                    href="#"
                                    class="decoration-rv-fucsia underline underline-offset-3"
                                    >política de tratamiento de datos
                                    personales</a
                                >.
                            </span>
                        </label>
                        <InputError :message="errors.data_consent" />

                        <LandingButton
                            type="submit"
                            size="lg"
                            class="mt-5 w-full"
                            :disabled="processing"
                        >
                            Quiero que me contacten
                            <ArrowRight class="size-5 shrink-0" />
                        </LandingButton>

                        <p class="mt-3.5 text-center text-lg font-semibold">
                            ¿Prefieres escribirnos ya?
                            <a
                                :href="whatsappUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="decoration-rv-whatsapp font-extrabold underline decoration-2 underline-offset-3"
                                >Abre WhatsApp</a
                            >
                        </p>
                    </template>
                </Form>
            </div>
        </DialogContent>
    </Dialog>
</template>
