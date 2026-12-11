<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import AuthLayout from '@/layouts/auth/AuthSimpleLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { login } from '@/routes';
import { resend } from '@/routes/organizations/register';

defineOptions({ layout: AuthLayout });

defineProps<{ status?: string | null }>();
</script>

<template>
    <Head title="Revisa tu correo" />
    <div class="space-y-4"><h1 class="text-center text-xl font-semibold">Revisa tu correo</h1><p class="text-center text-sm text-muted-foreground">Si los datos son válidos, recibirás un enlace para confirmar el correo y crear la cuenta administradora. El enlace vence en 24 horas.</p><p v-if="status" role="status" class="text-center text-sm text-muted-foreground">{{ status }}</p><Form v-bind="resend.form()" v-slot="{ errors, processing }" class="space-y-3"><div class="space-y-2"><Label for="email">¿No recibiste el correo? Solicita otro enlace</Label><Input id="email" name="email" type="email" required autocomplete="email"/><InputError :message="errors.email"/></div><Button type="submit" variant="outline" class="w-full" :disabled="processing">Reenviar enlace</Button></Form><div class="text-center"><Link :href="login()" class="text-sm underline">Volver al inicio de sesión</Link></div></div>
</template>
