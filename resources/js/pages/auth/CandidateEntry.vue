<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { login, logout } from '@/routes';
import { send } from '@/routes/verification';

defineProps<{
    organization: string;
    submitUrl: string;
    signedIn: boolean;
    verified: boolean;
    registered: boolean;
    continueUrl: string | null;
}>();
</script>

<template>
    <Head title="Registro de candidato" />

    <section class="space-y-4">
        <h1 class="text-xl font-semibold">Registro de candidato</h1>
        <p class="text-sm text-muted-foreground">{{ organization }}</p>

        <template v-if="registered">
            <p role="status">Tu registro de candidato quedó confirmado.</p>
            <Link v-if="continueUrl" :href="continueUrl" class="inline-flex rounded-md bg-primary px-4 py-2 text-primary-foreground">Continuar a la convocatoria</Link>
        </template>

        <template v-else-if="signedIn && !verified">
            <p>Confirma tu correo con el enlace de verificación para continuar.</p>
            <Form v-bind="send.form()" v-slot="{ processing }">
                <Button variant="outline" type="submit" :disabled="processing">Reenviar correo</Button>
            </Form>
        </template>

        <Form v-else-if="signedIn" :action="submitUrl" method="post" class="space-y-4" v-slot="{ errors, processing }">
            <label class="flex items-start gap-2 text-sm">
                <input type="checkbox" name="consent" value="1" required class="mt-1" />
                Autorizo a esta organización a guardar mi nombre y correo para gestionar mi registro como candidato.
            </label>
            <InputError :message="errors.consent" />
            <Button type="submit" :disabled="processing">Confirmar registro</Button>
        </Form>

        <template v-else>
            <Form :action="submitUrl" method="post" :reset-on-error="['password', 'password_confirmation']" class="space-y-4" v-slot="{ errors, processing }">
                <div class="space-y-2">
                    <Label for="name">Nombre completo</Label>
                    <Input id="name" name="name" required autocomplete="name" />
                    <InputError :message="errors.name" />
                </div>
                <div class="space-y-2">
                    <Label for="email">Correo electrónico</Label>
                    <Input id="email" type="email" name="email" required autocomplete="email" />
                    <InputError :message="errors.email" />
                </div>
                <div class="space-y-2">
                    <Label for="password">Contraseña</Label>
                    <Input id="password" type="password" name="password" required autocomplete="new-password" />
                    <InputError :message="errors.password" />
                </div>
                <div class="space-y-2">
                    <Label for="password_confirmation">Confirma la contraseña</Label>
                    <Input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>
                <Button type="submit" :disabled="processing">Crear cuenta de candidato</Button>
            </Form>
            <Link :href="login()" class="text-sm underline">Ya tengo una cuenta</Link>
        </template>

        <Link v-if="signedIn" :href="logout()" as="button" class="text-sm underline">Cerrar sesión</Link>
    </section>
</template>
