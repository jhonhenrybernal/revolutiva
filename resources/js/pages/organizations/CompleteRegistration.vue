<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/auth/AuthSimpleLayout.vue';

defineOptions({ layout: AuthLayout });

const props = defineProps<{ organizationName: string; ownerName: string; email: string; completionUrl: string; }>();
</script>

<template>
    <Head title="Completar registro de empresa" />
    <Form :action="props.completionUrl" method="post" v-slot="{ errors, processing }" class="space-y-5">
        <div><h1 class="text-xl font-semibold">Completa la cuenta administradora</h1><p class="mt-1 text-sm text-muted-foreground">{{ props.organizationName }} · {{ props.ownerName }} · {{ props.email }}</p></div>
        <div class="space-y-2"><Label for="password">Crea una contraseña</Label><PasswordInput id="password" name="password" required autocomplete="new-password"/><InputError :message="errors.password"/></div>
        <div class="space-y-2"><Label for="password_confirmation">Confirma la contraseña</Label><PasswordInput id="password_confirmation" name="password_confirmation" required autocomplete="new-password"/><InputError :message="errors.password_confirmation"/></div>
        <Button class="w-full" type="submit" :disabled="processing">Confirmar correo y enviar a revisión</Button>
    </Form>
</template>
