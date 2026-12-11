<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AuthLayout from '@/layouts/auth/AuthSimpleLayout.vue';
import { login } from '@/routes';

defineOptions({ layout: AuthLayout });
</script>

<template>
    <Head title="Solicitud en revisión" />
    <div class="space-y-4 text-center"><h1 class="text-xl font-semibold">Solicitud enviada a revisión</h1><p class="text-sm text-muted-foreground">Confirmamos tu correo y recibimos la solicitud. El equipo de Revolutiva preparará la base de datos y activará la organización. Te avisaremos cuando puedas ingresar.</p><Link :href="login()" class="text-sm underline">Ir al inicio de sesión</Link></div>
</template>
