<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { logout } from '@/routes';
</script>

<template>
    <Head title="Cuenta de candidato" />

    <section class="space-y-4">
        <h1 class="text-xl font-semibold">Cuenta de candidato</h1>
        <p class="text-sm text-muted-foreground">Abre el enlace que te compartió la empresa para continuar con tu registro.</p>
        <Link :href="logout()" as="button" class="text-sm underline">Cerrar sesión</Link>
    </section>
</template>
