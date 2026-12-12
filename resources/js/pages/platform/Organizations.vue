<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader } from '@/components/ui/card';
import { index as organizationsIndex, store } from '@/routes/platform/organizations';

defineProps<{
    organizations: { id: string; name: string; status: string }[];
    automaticDatabaseCreation: boolean;
    databaseDefaults: { host: string; port: string | number; hostPortEditable: boolean };
}>();

defineOptions({
    layout: () => ({
        breadcrumbs: [
            { title: 'Organizaciones cliente', href: organizationsIndex() },
        ],
    }),
});

const statuses: Record<string, string> = {
    ready: 'Activa',
    provisioning: 'En preparación',
    failed: 'Requiere revisión',
};
</script>

<template>
    <Head title="Organizaciones cliente" />

    <div class="flex min-w-0 flex-1 flex-col gap-4 p-4">
        <Card>
            <CardHeader>
                <h2 class="text-lg font-semibold">Dar de alta una empresa</h2>
            </CardHeader>
            <CardContent>
                <Form v-bind="store.form()" reset-on-success class="space-y-4" v-slot="{ errors, processing }">
                    <p class="text-sm text-muted-foreground">
                        {{ automaticDatabaseCreation
                            ? 'La aplicación creará y preparará una base MySQL independiente para esta organización.'
                            : databaseDefaults.hostPortEditable
                                ? 'Conecta una base MySQL vacía. Puedes indicar un servidor y puerto independientes para esta organización; se validará la conexión y se ejecutarán las migraciones antes de activarla.'
                                : 'Conecta una base MySQL vacía. El servidor y puerto se toman de la configuración y no se pueden editar aquí; se validará la conexión y se ejecutarán las migraciones antes de activarla.' }}
                    </p>
                    <InputError :message="errors.tenant_database" />

                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <div class="space-y-2">
                            <Label for="name">Nombre de la empresa</Label>
                            <Input id="name" name="name" required />
                            <InputError :message="errors.name" />
                        </div>
                        <div class="space-y-2">
                            <Label for="owner_name">Nombre del administrador</Label>
                            <Input id="owner_name" name="owner_name" required />
                            <InputError :message="errors.owner_name" />
                        </div>
                        <div class="space-y-2">
                            <Label for="owner_email">Correo del administrador</Label>
                            <Input id="owner_email" name="owner_email" type="email" required />
                            <InputError :message="errors.owner_email" />
                        </div>

                        <template v-if="!automaticDatabaseCreation">
                            <div class="space-y-2">
                                <Label for="database_host">Servidor MySQL</Label>
                                <Input id="database_host" name="database_host" :default-value="databaseDefaults.host" :disabled="!databaseDefaults.hostPortEditable" required autocomplete="off" />
                                <InputError :message="errors.database_host" />
                            </div>
                            <div class="space-y-2">
                                <Label for="database_port">Puerto</Label>
                                <Input id="database_port" name="database_port" type="number" min="1" max="65535" :default-value="databaseDefaults.port" :disabled="!databaseDefaults.hostPortEditable" required />
                                <InputError :message="errors.database_port" />
                            </div>
                            <div class="space-y-2">
                                <Label for="database_name">Nombre de la base existente</Label>
                                <Input id="database_name" name="database_name" required autocomplete="off" />
                                <InputError :message="errors.database_name" />
                            </div>
                            <div class="space-y-2">
                                <Label for="database_username">Usuario MySQL</Label>
                                <Input id="database_username" name="database_username" required autocomplete="username" />
                                <InputError :message="errors.database_username" />
                            </div>
                            <div class="space-y-2">
                                <Label for="database_password">Contraseña MySQL</Label>
                                <Input id="database_password" name="database_password" type="password" required autocomplete="new-password" />
                                <InputError :message="errors.database_password" />
                            </div>
                        </template>
                    </div>
                    <Button type="submit" :disabled="processing">Crear / reintentar organización</Button>
                </Form>
            </CardContent>
        </Card>

        <Card>
            <CardHeader>
                <h1 class="text-lg font-semibold">Organizaciones cliente</h1>
            </CardHeader>

            <CardContent>
                <p v-if="organizations.length === 0" class="text-sm text-muted-foreground">
                    Aún no hay organizaciones registradas.
                </p>

                <div v-else class="overflow-x-auto rounded-lg border">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b bg-muted/50">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-medium">Empresa</th>
                                <th scope="col" class="px-4 py-3 font-medium">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="organization in organizations" :key="organization.id">
                                <th scope="row" class="px-4 py-3 text-left font-medium">
                                    <div>{{ organization.name }}</div>
                                    <p v-if="organization.status === 'failed'" class="mt-1 text-xs font-normal text-muted-foreground">
                                        Para reintentar, vuelve a enviar en el formulario el mismo nombre de empresa y correo administrador con los datos corregidos.
                                    </p>
                                </th>
                                <td class="px-4 py-3">
                                    <Badge :variant="organization.status === 'failed' ? 'destructive' : 'secondary'">
                                        {{ statuses[organization.status] ?? organization.status }}
                                    </Badge>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </CardContent>
        </Card>
    </div>
</template>
