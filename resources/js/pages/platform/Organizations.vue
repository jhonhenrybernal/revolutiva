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
                    <div class="grid gap-4 md:grid-cols-3">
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
                    </div>
                    <Button type="submit" :disabled="processing">Crear organización</Button>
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
                                <th scope="row" class="px-4 py-3 font-medium">{{ organization.name }}</th>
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
