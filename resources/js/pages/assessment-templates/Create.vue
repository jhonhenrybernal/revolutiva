<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, store } from '@/routes/assessment-templates';

const props = defineProps<{ sources: Array<{ value: string; label: string }>; initialSource: string }>();
const page = usePage();
const teamSlug = page.props.currentTeam?.slug ?? '';
const form = useForm({ name: '', source: props.initialSource });
function submit() { form.post(store({ current_team: teamSlug }).url); }
</script>

<template>
    <Head title="Crear plantilla" />
    <div class="px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
        <div class="mx-auto w-full max-w-3xl space-y-6">
            <Button variant="ghost" size="sm" as-child><Link :href="index({ current_team: teamSlug })"><ArrowLeft /> Volver a plantillas</Link></Button>
            <Heading variant="default" title="Crear formulario" description="Elige cómo empezar. Tu formulario se guardará como una plantilla propia de la organización." />
            <Card>
                <CardHeader><CardTitle>Datos iniciales</CardTitle><CardDescription>Después podrás cambiar el nombre, agregar preguntas y ajustar sus opciones.</CardDescription></CardHeader>
                <CardContent class="space-y-6">
                    <div class="space-y-2"><Label for="template-name">Nombre del formulario</Label><Input id="template-name" v-model="form.name" maxlength="160" placeholder="Ej. Evaluación de competencias para ingeniería" autofocus /><InputError :message="form.errors.name" /></div>
                    <div class="space-y-2"><Label for="template-source">Empezar desde</Label><select id="template-source" v-model="form.source" class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm"><option v-for="source in sources" :key="source.value" :value="source.value">{{ source.label }}</option></select><p class="text-xs leading-5 text-muted-foreground">Las plantillas base y las copias anteriores no se modifican: se crea una versión independiente para tu organización.</p><InputError :message="form.errors.source" /></div>
                    <div class="flex justify-end"><Button :disabled="form.processing || form.name.trim().length < 3" @click="submit">Continuar al constructor <ArrowRight /></Button></div>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
