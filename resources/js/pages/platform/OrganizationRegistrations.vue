<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader } from '@/components/ui/card';
import { index, provision } from '@/routes/platform/organization-registrations';

const props = defineProps<{
    requests: { id: number; organization_name: string; owner_name: string; email: string; status: string; email_verified_at: string | null }[];
    automaticDatabaseCreation: boolean;
    databaseDefaults: { host: string; port: string | number; hostPortEditable: boolean };
}>();

defineOptions({
    layout: () => ({ breadcrumbs: [{ title: 'Solicitudes de clientes', href: index() }] }),
});
</script>

<template>
    <Head title="Solicitudes de clientes" />
    <div class="flex min-w-0 flex-1 flex-col gap-4 p-4">
        <Card>
            <CardHeader><h1 class="text-lg font-semibold">Bandeja de solicitudes de clientes</h1></CardHeader>
            <CardContent>
                <p v-if="requests.length === 0" class="text-sm text-muted-foreground">No hay solicitudes pendientes.</p>
                <div v-else class="space-y-5">
                    <Card v-for="registration in requests" :key="registration.id" class="shadow-none">
                        <CardContent class="space-y-4 p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div><h2 class="font-semibold">{{ registration.organization_name }}</h2><p class="text-sm text-muted-foreground">{{ registration.owner_name }} · {{ registration.email }}</p><p class="text-xs text-muted-foreground">{{ registration.email_verified_at ? `Correo confirmado: ${registration.email_verified_at}` : 'Esperando confirmación del correo' }}</p></div>
                                <Badge :variant="registration.status === 'pending_review' ? 'default' : 'secondary'">{{ registration.status === 'pending_review' ? 'Pendiente de revisión' : 'Pendiente de correo' }}</Badge>
                            </div>

                            <template v-if="registration.status === 'pending_review'">
                                <Form v-bind="provision.form(registration.id)" v-slot="{ errors, processing }" class="space-y-4 rounded-lg border p-4">
                                    <input type="hidden" name="name" :value="registration.organization_name" />
                                    <input type="hidden" name="owner_name" :value="registration.owner_name" />
                                    <input type="hidden" name="owner_email" :value="registration.email" />
                                    <InputError :message="errors.tenant_database" />
                                    <p class="text-sm text-muted-foreground">{{ automaticDatabaseCreation ? 'Se creará automáticamente la base de datos de la organización.' : databaseDefaults.hostPortEditable ? 'Ingresa la conexión de la base MySQL vacía. Puedes usar un servidor y puerto independientes para esta organización.' : 'Ingresa la conexión de la base MySQL vacía. El servidor y puerto se toman de la configuración y no se pueden editar aquí.' }} Al aprobar se validará y se ejecutarán las migraciones.</p>
                                    <div v-if="!automaticDatabaseCreation" class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                                        <div class="space-y-2"><Label :for="`host-${registration.id}`">Servidor MySQL</Label><Input :id="`host-${registration.id}`" name="database_host" :default-value="databaseDefaults.host" :disabled="!databaseDefaults.hostPortEditable" required autocomplete="off"/><InputError :message="errors.database_host"/></div>
                                        <div class="space-y-2"><Label :for="`port-${registration.id}`">Puerto</Label><Input :id="`port-${registration.id}`" name="database_port" type="number" :default-value="databaseDefaults.port" :disabled="!databaseDefaults.hostPortEditable" required/><InputError :message="errors.database_port"/></div>
                                        <div class="space-y-2"><Label :for="`database-${registration.id}`">Nombre de la base</Label><Input :id="`database-${registration.id}`" name="database_name" required autocomplete="off"/><InputError :message="errors.database_name"/></div>
                                        <div class="space-y-2"><Label :for="`username-${registration.id}`">Usuario MySQL</Label><Input :id="`username-${registration.id}`" name="database_username" required autocomplete="username"/><InputError :message="errors.database_username"/></div>
                                        <div class="space-y-2"><Label :for="`password-${registration.id}`">Contraseña MySQL</Label><Input :id="`password-${registration.id}`" name="database_password" type="password" required autocomplete="new-password"/><InputError :message="errors.database_password"/></div>
                                    </div>
                                    <Button type="submit" :disabled="processing">Aprobar, preparar y activar</Button>
                                </Form>
                            </template>
                        </CardContent>
                    </Card>
                </div>
            </CardContent>
        </Card>
    </div>
</template>
