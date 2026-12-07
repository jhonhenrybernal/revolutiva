<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Search, UsersRound } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { index as candidatesIndex, show as candidateShow } from '@/routes/candidates';

type CandidateRow = {
    id: number;
    name: string;
    email: string;
    createdAt: string | null;
    registrationComplete: boolean;
};

type CandidatePage = {
    data: CandidateRow[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

const props = defineProps<{
    candidates: CandidatePage;
    stats: { total: number; complete: number; pending: number };
    filters: { search: string; registration: 'all' | 'complete' | 'pending' };
}>();

const page = usePage();
const teamSlug = () => page.props.currentTeam?.slug ?? '';
const listUrl = () => candidatesIndex({ current_team: teamSlug() }).url;

const formatDate = (value: string | null) =>
    value
        ? new Intl.DateTimeFormat('es-CO', {
              dateStyle: 'medium',
              timeStyle: 'short',
          }).format(new Date(value))
        : '—';
</script>

<template>
    <Head title="Candidatos" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-8 px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
        <header class="space-y-2">
            <p class="text-xs font-semibold tracking-[0.12em] text-muted-foreground uppercase">
                Gestión de talento
            </p>
            <Heading
                variant="default"
                title="Candidatos"
                description="Consulta los registros recibidos por esta organización."
            />
        </header>

        <section class="grid gap-4 sm:grid-cols-3" aria-label="Resumen de registros">
            <Card>
                <CardContent class="flex flex-col gap-1 p-5">
                    <span class="text-sm text-muted-foreground">Total</span>
                    <span class="text-2xl font-semibold tabular-nums">{{ props.stats.total }}</span>
                </CardContent>
            </Card>
            <Card>
                <CardContent class="flex flex-col gap-1 p-5">
                    <span class="text-sm text-muted-foreground">Registro completado</span>
                    <span class="text-2xl font-semibold tabular-nums">{{ props.stats.complete }}</span>
                </CardContent>
            </Card>
            <Card>
                <CardContent class="flex flex-col gap-1 p-5">
                    <span class="text-sm text-muted-foreground">Pendiente de completar</span>
                    <span class="text-2xl font-semibold tabular-nums">{{ props.stats.pending }}</span>
                </CardContent>
            </Card>
        </section>

        <section class="flex flex-col gap-4" aria-label="Listado de candidatos">
            <form
                :action="listUrl()"
                method="get"
                class="flex flex-col gap-3 rounded-xl border bg-card p-4 sm:flex-row"
            >
                <label class="relative min-w-0 flex-1">
                    <span class="sr-only">Buscar por nombre o correo</span>
                    <Search class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                    <input
                        name="search"
                        type="search"
                        :value="props.filters.search"
                        placeholder="Buscar por nombre o correo"
                        class="h-10 w-full rounded-md border border-input bg-background pr-3 pl-9 text-sm outline-none placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring"
                    />
                </label>
                <label class="sm:w-64">
                    <span class="sr-only">Filtrar por estado de registro</span>
                    <select
                        name="registration"
                        :value="props.filters.registration"
                        class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        <option value="all">Todos los registros</option>
                        <option value="complete">Registro completado</option>
                        <option value="pending">Pendiente de completar</option>
                    </select>
                </label>
                <Button type="submit" class="shrink-0">Buscar</Button>
            </form>

            <div class="overflow-hidden rounded-xl border bg-card">
                <div v-if="props.candidates.data.length" class="overflow-x-auto">
                    <table class="w-full min-w-[42rem] text-left text-sm">
                        <thead class="bg-muted/50 text-xs text-muted-foreground">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-medium">Candidato</th>
                                <th scope="col" class="px-5 py-3 font-medium">Correo</th>
                                <th scope="col" class="px-5 py-3 font-medium">Registro en plataforma</th>
                                <th scope="col" class="px-5 py-3 font-medium">Ingreso</th>
                                <th scope="col" class="px-5 py-3"><span class="sr-only">Detalle</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="candidate in props.candidates.data" :key="candidate.id" class="hover:bg-muted/30">
                                <td class="px-5 py-4 font-medium">{{ candidate.name }}</td>
                                <td class="px-5 py-4 text-muted-foreground">{{ candidate.email }}</td>
                                <td class="px-5 py-4">
                                    <Badge :variant="candidate.registrationComplete ? 'secondary' : 'outline'">
                                        {{ candidate.registrationComplete ? 'Completado' : 'Pendiente' }}
                                    </Badge>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-muted-foreground">
                                    {{ formatDate(candidate.createdAt) }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <Button variant="outline" size="sm" as-child>
                                        <Link :href="candidateShow({ current_team: teamSlug(), candidate: candidate.id })">
                                            Ver detalle
                                        </Link>
                                    </Button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="flex flex-col items-center gap-3 px-6 py-12 text-center">
                    <span class="flex size-11 items-center justify-center rounded-full bg-muted text-muted-foreground">
                        <UsersRound class="size-5" />
                    </span>
                    <p class="font-medium">
                        {{ props.stats.total === 0 ? 'Aún no hay candidatos en esta organización' : 'No encontramos candidatos con esos filtros' }}
                    </p>
                    <p class="max-w-lg text-sm leading-6 text-muted-foreground">
                        Los registros recibidos por enlace, por el equipo o desde una integración aparecerán aquí.
                    </p>
                    <Button v-if="props.filters.search || props.filters.registration !== 'all'" variant="outline" as-child>
                        <Link :href="listUrl()">Quitar filtros</Link>
                    </Button>
                </div>

                <footer
                    v-if="props.candidates.total"
                    class="flex flex-col items-center justify-between gap-3 border-t px-5 py-4 text-sm text-muted-foreground sm:flex-row"
                >
                    <span>
                        Mostrando {{ props.candidates.from }}–{{ props.candidates.to }} de {{ props.candidates.total }}
                    </span>
                    <nav class="flex items-center gap-2" aria-label="Paginación de candidatos">
                        <Button variant="outline" size="sm" :disabled="!props.candidates.prev_page_url" as-child>
                            <Link v-if="props.candidates.prev_page_url" :href="props.candidates.prev_page_url">
                                <ArrowLeft /> Anterior
                            </Link>
                            <span v-else><ArrowLeft /> Anterior</span>
                        </Button>
                        <span class="px-1 tabular-nums">{{ props.candidates.current_page }} / {{ props.candidates.last_page }}</span>
                        <Button variant="outline" size="sm" :disabled="!props.candidates.next_page_url" as-child>
                            <Link v-if="props.candidates.next_page_url" :href="props.candidates.next_page_url">
                                Siguiente <ArrowRight />
                            </Link>
                            <span v-else>Siguiente <ArrowRight /></span>
                        </Button>
                    </nav>
                </footer>
            </div>

            <p class="text-xs leading-5 text-muted-foreground">
                “Pendiente” indica que aún no se completó el registro de acceso y consentimiento. No representa una etapa de selección.
            </p>
        </section>
    </div>
</template>
