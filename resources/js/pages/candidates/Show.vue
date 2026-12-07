<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Mail, UserRound } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { index as candidatesIndex } from '@/routes/candidates';

const props = defineProps<{
    candidate: {
        id: number;
        name: string;
        email: string;
        createdAt: string | null;
        registrationComplete: boolean;
        consentedAt: string | null;
    };
}>();

const page = usePage();
const teamSlug = () => page.props.currentTeam?.slug ?? '';

const formatDate = (value: string | null) =>
    value
        ? new Intl.DateTimeFormat('es-CO', {
              dateStyle: 'long',
              timeStyle: 'short',
          }).format(new Date(value))
        : '—';
</script>

<template>
    <Head :title="props.candidate.name" />

    <div class="mx-auto flex w-full max-w-5xl flex-col gap-8 px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
        <Button class="w-fit" variant="ghost" as-child>
            <Link :href="candidatesIndex({ current_team: teamSlug() })">
                <ArrowLeft /> Volver a candidatos
            </Link>
        </Button>

        <header class="flex flex-col justify-between gap-5 sm:flex-row sm:items-start">
            <div class="space-y-2">
                <p class="text-xs font-semibold tracking-[0.12em] text-muted-foreground uppercase">
                    Detalle del candidato
                </p>
                <Heading variant="default" :title="props.candidate.name" description="Información disponible en esta organización." />
            </div>
            <Badge :variant="props.candidate.registrationComplete ? 'secondary' : 'outline'" class="w-fit">
                {{ props.candidate.registrationComplete ? 'Registro completado' : 'Pendiente de completar registro' }}
            </Badge>
        </header>

        <div class="grid gap-5 md:grid-cols-2">
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-base">
                        <UserRound class="size-4 text-muted-foreground" /> Información básica
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-5">
                    <div class="space-y-1">
                        <p class="text-xs font-medium text-muted-foreground">Nombre</p>
                        <p class="font-medium">{{ props.candidate.name }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-medium text-muted-foreground">Correo electrónico</p>
                        <a class="inline-flex items-center gap-2 font-medium text-primary hover:underline" :href="`mailto:${props.candidate.email}`">
                            <Mail class="size-4" /> {{ props.candidate.email }}
                        </a>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle class="text-base">Registro en la plataforma</CardTitle>
                </CardHeader>
                <CardContent class="space-y-5">
                    <div class="space-y-1">
                        <p class="text-xs font-medium text-muted-foreground">Estado</p>
                        <p class="font-medium">
                            {{ props.candidate.registrationComplete ? 'Cuenta vinculada y registro completado' : 'Pendiente de completar el registro' }}
                        </p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-medium text-muted-foreground">Ingreso a la organización</p>
                        <p class="font-medium">{{ formatDate(props.candidate.createdAt) }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-medium text-muted-foreground">Consentimiento</p>
                        <p class="font-medium">
                            {{ props.candidate.consentedAt ? formatDate(props.candidate.consentedAt) : 'Pendiente' }}
                        </p>
                    </div>
                </CardContent>
            </Card>
        </div>

        <p class="text-sm leading-6 text-muted-foreground">
            Este detalle muestra los datos básicos guardados actualmente. El sistema aún no registra perfil laboral completo, hoja de vida ni etapas del proceso de selección.
        </p>
    </div>
</template>
