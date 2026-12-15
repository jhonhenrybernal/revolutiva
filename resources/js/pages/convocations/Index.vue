<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Eye, Plus, Copy } from '@lucide/vue';
import { toast } from 'vue-sonner';
import { create as createConvocation, show as showConvocation } from '@/routes/convocations';

defineProps<{ team: string; convocations: Array<{id:number;title:string;status:string;closesAt:string|null;applicationCount:number;publicUrl:string}> }>();

async function copyUrl(url: string) {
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
</script>

<template>
    <main class="mx-auto max-w-6xl space-y-6 p-6">
        <header class="flex items-center justify-between gap-4">
            <div><h1 class="text-2xl font-semibold">Convocatorias</h1><p class="text-muted-foreground">Administra vacantes, evaluaciones y postulaciones de tu organización.</p></div>
            <Link :href="createConvocation(team).url" class="rounded-md bg-primary px-4 py-2 text-primary-foreground"><Plus class="mr-2 inline size-4"/>Crear convocatoria</Link>
        </header>
        <div class="overflow-x-auto rounded-lg border bg-card">
            <table class="w-full text-left text-sm">
                <thead class="border-b bg-muted/40"><tr><th class="p-4">Convocatoria</th><th class="p-4">Estado</th><th class="p-4">Cierre</th><th class="p-4">Postulaciones</th><th class="p-4">Enlace público</th><th class="p-4 text-right">Detalle</th></tr></thead>
                <tbody><tr v-for="item in convocations" :key="item.id" class="border-b last:border-0">
                    <td class="p-4 font-medium">{{ item.title }}</td><td class="p-4 capitalize">{{ item.status === 'open' ? 'Abierta' : 'Borrador' }}</td><td class="p-4">{{ item.closesAt || 'Sin fecha' }}</td><td class="p-4">{{ item.applicationCount }}</td>
                    <td class="p-4"><button v-if="item.status === 'open'" type="button" class="inline-flex items-center gap-2 underline" @click="copyUrl(item.publicUrl)"><Copy class="size-4"/>Copiar URL</button><span v-else class="text-muted-foreground">Disponible al publicar</span></td>
                    <td class="p-4 text-right"><Link :href="showConvocation({current_team:team,convocation:item.id}).url" :aria-label="`Ver ${item.title}`" title="Ver convocatoria" class="inline-flex rounded p-2 hover:bg-muted"><Eye class="size-4"/></Link></td>
                </tr><tr v-if="!convocations.length"><td colspan="6" class="p-10 text-center text-muted-foreground">Aún no hay convocatorias.</td></tr></tbody>
            </table>
        </div>
    </main>
</template>
