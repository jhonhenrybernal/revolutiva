<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/auth/AuthSimpleLayout.vue';
import { login } from '@/routes';
import { store } from '@/routes/organizations/register';

defineOptions({ layout: AuthLayout });
</script>

<template>
    <Head title="Registrar empresa" />
    <Form v-bind="store.form()" v-slot="{ errors, processing }" class="space-y-5">
        <p class="text-sm text-muted-foreground">Registra los datos básicos. Te enviaremos un enlace para confirmar el correo y crear la cuenta administradora. Revolutiva revisará la solicitud y configurará la organización.</p>
        <div class="space-y-2"><Label for="organization_name">Nombre de la empresa</Label><Input id="organization_name" name="organization_name" required autocomplete="organization"/><InputError :message="errors.organization_name"/></div>
        <div class="space-y-2"><Label for="owner_name">Nombre de quien administrará la cuenta</Label><Input id="owner_name" name="owner_name" required autocomplete="name"/><InputError :message="errors.owner_name"/></div>
        <div class="space-y-2"><Label for="email">Correo de trabajo</Label><Input id="email" name="email" type="email" required autocomplete="email"/><InputError :message="errors.email"/></div>
        <Button class="w-full" type="submit" :disabled="processing">Enviar solicitud</Button>
        <p class="text-center text-sm text-muted-foreground">¿Ya tienes cuenta? <Link :href="login()" class="underline">Inicia sesión</Link></p>
    </Form>
</template>
