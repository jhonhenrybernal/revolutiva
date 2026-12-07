<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { index as convocationsIndex, store as storeConvocation } from '@/routes/convocations';

const props = defineProps<{team:string;templates:Array<{value:string;label:string}>}>();
const form = useForm({title:'',description:'',area:'',location:'',work_mode:'',contract_type:'',seniority:'',requirements:'',closes_at:'',status:'draft',templates:[] as string[]});
function submit(){form.post(storeConvocation(props.team).url);}
</script>

<template>
    <main class="mx-auto max-w-3xl space-y-6 p-6"><header><Link :href="convocationsIndex(team).url" class="text-sm underline">← Convocatorias</Link><h1 class="mt-3 text-2xl font-semibold">Crear convocatoria</h1><p class="text-muted-foreground">Define la oportunidad y asigna evaluaciones guardadas como una copia.</p></header>
        <form class="space-y-5 rounded-lg border bg-card p-6" @submit.prevent="submit">
            <label class="block">Nombre del cargo *<input v-model="form.title" required maxlength="180" class="mt-1 w-full rounded-md border bg-background p-2"/><span class="text-sm text-destructive">{{ form.errors.title }}</span></label>
            <label class="block">Descripción *<textarea v-model="form.description" required rows="5" class="mt-1 w-full rounded-md border bg-background p-2"/><span class="text-sm text-destructive">{{ form.errors.description }}</span></label>
            <div class="grid gap-4 sm:grid-cols-2"><label>Área<input v-model="form.area" class="mt-1 w-full rounded-md border bg-background p-2"/></label><label>Ubicación<input v-model="form.location" class="mt-1 w-full rounded-md border bg-background p-2"/></label><label>Modalidad<input v-model="form.work_mode" placeholder="Presencial, híbrido, remoto" class="mt-1 w-full rounded-md border bg-background p-2"/></label><label>Tipo de contrato<input v-model="form.contract_type" class="mt-1 w-full rounded-md border bg-background p-2"/></label><label>Nivel de experiencia<input v-model="form.seniority" class="mt-1 w-full rounded-md border bg-background p-2"/></label><label>Fecha de cierre<input v-model="form.closes_at" type="date" class="mt-1 w-full rounded-md border bg-background p-2"/></label></div>
            <label class="block">Requisitos<textarea v-model="form.requirements" rows="3" class="mt-1 w-full rounded-md border bg-background p-2"/></label>
            <fieldset class="space-y-2"><legend class="font-medium">Evaluaciones para quienes se postulen</legend><p class="text-sm text-muted-foreground">Se conserva una copia de cada plantilla en esta convocatoria.</p><label v-for="template in templates" :key="template.value" class="flex items-center gap-2 rounded border p-3"><input v-model="form.templates" type="checkbox" :value="template.value"/>{{ template.label }}</label><p v-if="!templates.length" class="text-sm">Crea primero una plantilla de evaluación.</p><span class="text-sm text-destructive">{{ form.errors.templates }}</span></fieldset>
            <label class="flex items-center gap-2"><input v-model="form.status" type="checkbox" true-value="open" false-value="draft"/>Publicar al guardar</label>
            <div class="flex justify-end gap-3"><Link :href="convocationsIndex(team).url" class="rounded-md border px-4 py-2">Cancelar</Link><button :disabled="form.processing" class="rounded-md bg-primary px-4 py-2 text-primary-foreground">Guardar convocatoria</button></div>
        </form>
    </main>
</template>
