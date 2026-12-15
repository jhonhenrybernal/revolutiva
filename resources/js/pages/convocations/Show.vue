<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { Copy, Upload } from '@lucide/vue';
import { toast } from 'vue-sonner';
import { index as convocationsIndex, publish as publishConvocationRoute } from '@/routes/convocations';
defineProps<{team:string;convocation:{id:number;title:string;description:string;area:string|null;location:string|null;workMode:string|null;contractType:string|null;seniority:string|null;requirements:string|null;status:string;closesAt:string|null;applicationCount:number;publicUrl:string;assessments:Array<{id:number;name:string;fieldCount:number}>;applications:Array<{id:number;candidate:string;email:string;status:string;appliedAt:string|null}>}}>();
const publishForm = useForm<{ publication: string }>({ publication: '' });
async function copyUrl(url:string){
    try {
        if (navigator.clipboard?.writeText) {
            await navigator.clipboard.writeText(url);
        } else {
            const input = document.createElement('textarea');
            input.value = url;
            input.setAttribute('readonly', '');
            input.style.position = 'fixed';
            input.style.opacity = '0';
            document.body.append(input);
            input.select();
            const copied = document.execCommand('copy');
            input.remove();

            if (!copied) {
                throw new Error('El navegador no permitió copiar el enlace.');
            }
        }

        toast.success('Enlace copiado al portapapeles.');
    } catch {
        toast.error('No se pudo copiar el enlace. Revisa los permisos del navegador e inténtalo de nuevo.');
    }
}
function publishConvocation(team: string, id: number) { publishForm.post(publishConvocationRoute({ current_team: team, convocation: id }).url); }
</script>
<template><main class="mx-auto max-w-6xl space-y-6 p-6"><header><Link :href="convocationsIndex(team).url" class="text-sm underline">← Convocatorias</Link><h1 class="mt-3 text-2xl font-semibold">{{ convocation.title }}</h1><div class="flex flex-wrap items-center gap-3"><p>{{ convocation.area }} · {{ convocation.location }} · {{ convocation.status === 'open' ? 'Publicada' : 'Borrador' }}</p><button v-if="convocation.status === 'draft'" :disabled="publishForm.processing || !convocation.assessments.length" class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50" @click="publishConvocation(team, convocation.id)"><Upload class="size-4"/>Publicar convocatoria</button></div><p v-if="publishForm.errors.publication" class="text-sm text-destructive">{{ publishForm.errors.publication }}</p><p v-if="convocation.status === 'draft' && !convocation.assessments.length" class="text-sm text-muted-foreground">Asigna al menos una evaluación para poder publicarla.</p></header>
    <section class="grid gap-6 md:grid-cols-2"><article class="space-y-3 rounded-lg border p-5"><h2 class="font-semibold">Detalles</h2><p class="whitespace-pre-line">{{ convocation.description }}</p><p v-if="convocation.requirements"><b>Requisitos:</b> {{ convocation.requirements }}</p><p class="text-sm text-muted-foreground">{{ convocation.workMode }} · {{ convocation.contractType }} · {{ convocation.seniority }} · Cierre {{ convocation.closesAt || 'sin fecha' }}</p><button v-if="convocation.status==='open'" class="rounded border px-3 py-2" @click="copyUrl(convocation.publicUrl)"><Copy class="mr-2 inline size-4"/>Copiar enlace público</button></article>
    <article class="space-y-3 rounded-lg border p-5"><h2 class="font-semibold">Evaluaciones asignadas</h2><p v-for="assessment in convocation.assessments" :key="assessment.id" class="rounded border p-3">{{ assessment.name }} <span class="text-muted-foreground">· {{ assessment.fieldCount }} preguntas</span></p><p v-if="!convocation.assessments.length" class="text-muted-foreground">Sin evaluaciones asignadas.</p></article></section>
    <section class="space-y-3 rounded-lg border p-5"><h2 class="font-semibold">Postulaciones ({{ convocation.applicationCount }})</h2><div class="overflow-x-auto"><table class="w-full text-sm"><thead><tr class="border-b text-left"><th class="p-3">Candidato</th><th class="p-3">Correo</th><th class="p-3">Estado</th><th class="p-3">Fecha</th></tr></thead><tbody><tr v-for="application in convocation.applications" :key="application.id" class="border-b"><td class="p-3">{{ application.candidate }}</td><td class="p-3">{{ application.email }}</td><td class="p-3">{{ application.status }}</td><td class="p-3">{{ application.appliedAt }}</td></tr><tr v-if="!convocation.applications.length"><td colspan="4" class="p-6 text-center text-muted-foreground">Todavía no hay postulaciones.</td></tr></tbody></table></div></section>
</main></template>
