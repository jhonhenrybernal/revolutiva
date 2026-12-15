<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { Copy, FilePlus2, Pencil, Plus, Upload } from '@lucide/vue';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { create, edit, publish as publishTemplate } from '@/routes/assessment-templates';

type SavedTemplate = {
    id: number;
    name: string;
    sourceName: string | null;
    fieldCount: number;
    updatedAt: string | null;
    status: 'draft' | 'published';
};

type BaseTemplate = {
    key: string;
    name: string;
    jobFamily: string;
    reviewStatus: string;
    fieldCount: number;
};

const props = defineProps<{
    templates: SavedTemplate[];
    baseTemplates: BaseTemplate[];
}>();

const page = usePage();
const teamSlug = () => page.props.currentTeam?.slug ?? '';
const publishForm = useForm<{ publication: string }>({ publication: '' });
const publishingTemplateId = ref<number | null>(null);
function publish(templateId: number) {
    publishingTemplateId.value = templateId;
    publishForm.post(publishTemplate({ current_team: teamSlug(), template: templateId }).url, {
        onSuccess: () => { publishingTemplateId.value = null; },
    });
}

const reviewStatusLabels: Record<string, string> = {
    pendiente_revision_de_seleccion_y_del_cargo: 'Pendiente de revisión de selección',
    pendiente_definir_especialidad_nivel_y_revision_tecnica:
        'Pendiente de especialidad y revisión técnica',
    pendiente_revision_por_profesional_medico_de_la_especialidad:
        'Pendiente de revisión médica especializada',
};

const reviewStatusLabel = (status: string) =>
    reviewStatusLabels[status] ?? status.replaceAll('_', ' ');
</script>

<template>
    <Head title="Plantillas de evaluación" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-10 px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
        <header class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div class="space-y-2">
                <p class="text-xs font-semibold tracking-[0.12em] text-muted-foreground uppercase">
                    Evaluación de talento
                </p>
                <Heading
                    variant="default"
                    title="Plantillas de evaluación"
                    description="Crea un formulario desde cero o adapta una plantilla base para tu organización."
                />
            </div>
            <Button class="shrink-0" as-child>
                <Link :href="create({ current_team: teamSlug() })">
                    <Plus /> Crear formulario
                </Link>
            </Button>
        </header>

        <section class="space-y-5" aria-labelledby="my-templates-heading">
            <div class="flex flex-col gap-1">
                <h2 id="my-templates-heading" class="text-lg font-semibold tracking-tight">
                    Mis plantillas
                </h2>
                <p class="max-w-3xl text-sm leading-6 text-muted-foreground">
                    Cada plantilla pertenece a esta organización. Publícala cuando esté lista para seleccionarla en nuevas convocatorias.
                </p>
            </div>

            <div v-if="templates.length" class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-3">
                <Card
                    v-for="template in templates"
                    :key="template.id"
                    class="h-full shadow-sm transition-shadow hover:shadow-md"
                >
                    <CardHeader class="flex-row items-start justify-between gap-4 space-y-0 pb-3">
                        <CardTitle class="min-w-0 text-base leading-6">
                            {{ template.name }}
                        </CardTitle>
                        <Badge class="shrink-0" :variant="template.status === 'published' ? 'default' : 'secondary'">
                            {{ template.status === 'published' ? 'Publicada' : 'Borrador' }}
                        </Badge>
                    </CardHeader>
                    <CardContent class="flex flex-1 flex-col gap-5">
                        <p class="text-sm text-muted-foreground">
                            {{ template.fieldCount }} elementos
                            <span v-if="template.sourceName"> · Copia de {{ template.sourceName }}</span>
                        </p>
                        <div class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t pt-4">
                            <span class="text-xs text-muted-foreground">
                                Actualizada {{ template.updatedAt ?? '—' }}
                            </span>
                            <div class="flex items-center gap-2">
                            <Button v-if="template.status === 'draft'" size="sm" :disabled="publishForm.processing || template.fieldCount === 0" @click="publish(template.id)">
                                <Upload /> Publicar
                            </Button>
                            <Button variant="outline" size="sm" as-child>
                                <Link :href="edit({ current_team: teamSlug(), template: template.id })">
                                    <Pencil /> Editar
                                </Link>
                            </Button>
                            </div>
                        </div>
                        <p v-if="template.status === 'draft' && template.fieldCount === 0" class="text-xs text-muted-foreground">Agrega preguntas antes de publicar.</p>
                        <p v-if="publishingTemplateId === template.id && publishForm.errors.publication" class="text-sm text-destructive">{{ publishForm.errors.publication }}</p>
                    </CardContent>
                </Card>
            </div>

            <Card v-else class="border-dashed shadow-none">
                <CardContent class="flex flex-col items-center gap-3 py-10 text-center">
                    <span class="flex size-11 items-center justify-center rounded-full bg-muted text-muted-foreground">
                        <FilePlus2 class="size-5" />
                    </span>
                    <p class="font-medium">Aún no hay plantillas de tu organización</p>
                    <p class="max-w-lg text-sm leading-6 text-muted-foreground">
                        Crea una plantilla en blanco o parte de una base. La copia será independiente y podrás editarla después.
                    </p>
                    <Button class="mt-1" as-child>
                        <Link :href="create({ current_team: teamSlug() })">
                            <Plus /> Crear la primera plantilla
                        </Link>
                    </Button>
                </CardContent>
            </Card>
        </section>

        <section class="space-y-5" aria-labelledby="base-templates-heading">
            <div class="flex flex-col gap-1">
                <h2 id="base-templates-heading" class="text-lg font-semibold tracking-tight">
                    Plantillas base
                </h2>
                <p class="max-w-3xl text-sm leading-6 text-muted-foreground">
                    Elige una para crear una copia editable dentro de tu organización.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-3">
                <Card
                    v-for="template in props.baseTemplates"
                    :key="template.key"
                    class="h-full shadow-sm transition-shadow hover:shadow-md"
                >
                    <CardHeader class="pb-3">
                        <CardTitle class="text-base leading-6">{{ template.name }}</CardTitle>
                    </CardHeader>
                    <CardContent class="flex h-full flex-col gap-4">
                        <div class="flex flex-wrap items-start gap-2">
                            <Badge class="max-w-full whitespace-normal text-left" variant="outline">
                                {{ template.jobFamily }}
                            </Badge>
                            <Badge class="max-w-full whitespace-normal text-left" variant="secondary">
                                {{ reviewStatusLabel(template.reviewStatus) }}
                            </Badge>
                        </div>
                        <p class="text-sm text-muted-foreground">
                            {{ template.fieldCount }} preguntas o elementos
                        </p>
                        <Button class="mt-auto self-start" variant="outline" size="sm" as-child>
                            <Link
                                :href="create.url(
                                    { current_team: teamSlug() },
                                    { query: { source: `base:${template.key}` } },
                                )"
                            >
                                <Copy /> Usar como base
                            </Link>
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </section>

        <p class="rounded-xl border bg-muted/30 px-4 py-3 text-sm leading-6 text-muted-foreground">
            Una plantilla publicada queda disponible para convocatorias nuevas. Cada convocatoria guarda una copia de las preguntas; editar después la plantilla no modifica convocatorias existentes.
        </p>
    </div>
</template>
