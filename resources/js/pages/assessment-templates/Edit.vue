<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Eye, EyeOff, Save } from '@lucide/vue';
import { nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, update } from '@/routes/assessment-templates';

type FormField = { type: string; label: string; name?: string; required?: boolean; subtype?: string; values?: Array<{ label: string; value: string; selected?: boolean }> };
const props = defineProps<{ template: { id: number; name: string; sourceName: string | null; formData: FormField[]; status: 'draft' | 'published' } }>();
const page = usePage();
const teamSlug = page.props.currentTeam?.slug ?? '';
const editor = ref<HTMLElement | null>(null);
const preview = ref<HTMLElement | null>(null);
const loading = ref(true);
const loadError = ref('');
const previewOpen = ref(false);
const builder = ref<{ actions: { getData: (format: 'json') => string } } | null>(null);
const form = useForm({ name: props.template.name, formData: props.template.formData as FormField[] });
let jquery: typeof import('jquery') extends { default: infer T } ? T : never;

const translations = {
    'NATIVE_NAME': 'Español', 'ENGLISH_NAME': 'Spanish', 'addOption': 'Agregar opción', 'allFieldsRemoved': 'Se eliminaron todos los campos.',
    'allowSelect': 'Permitir seleccionar', 'autocomplete': 'Autocompletar', 'button': 'Botón', 'cannotBeEmpty': 'Este campo no puede estar vacío',
    'checkboxGroup': 'Casillas de selección múltiple', 'checkbox': 'Casilla', 'checkboxes': 'Casillas', 'class': 'Clase',
    'clearAllMessage': '¿Quieres eliminar todos los campos?', 'clear': 'Eliminar todo', 'close': 'Cerrar', 'content': 'Contenido',
    'copy': 'Copiar', 'copyButton': '+', 'copyButtonTooltip': 'Copiar campo', 'dateField': 'Fecha', 'description': 'Texto de ayuda',
    'descriptionField': 'Descripción', 'devMode': 'Modo desarrollador', 'editNames': 'Editar nombres', 'editorTitle': 'Campos del formulario',
    'editXML': 'Editar XML', 'enableOther': 'Permitir «Otro»', 'enableOtherMsg': 'Agregar opción «Otro»', 'fieldVars': 'Variables del campo',
    'fieldNonEditable': 'Este campo no se puede editar.', 'fieldRemoveWarning': '¿Quieres eliminar este campo?', 'fileUpload': 'Subir archivo',
    'formUpdated': 'Formulario actualizado', 'getStarted': 'Arrastra un campo a esta área', 'header': 'Título', 'hide': 'Editar',
    'hidden': 'Campo oculto', 'inline': 'En línea', 'inlineDesc': 'Mostrar opciones en línea', 'label': 'Pregunta o etiqueta',
    'labelEmpty': 'La pregunta no puede estar vacía', 'limitRole': 'Limitar acceso a estos roles:', 'mandatory': 'Obligatorio',
    'maxlength': 'Longitud máxima', 'minOptionMessage': 'Agrega al menos dos opciones', 'name': 'Nombre interno', 'no': 'No',
    'noFieldsToClear': 'No hay campos para eliminar', 'number': 'Número', 'off': 'Inactivo', 'on': 'Activo', 'option': 'Opción',
    'optional': 'opcional', 'optionEmpty': 'La opción requiere un valor', 'paragraph': 'Texto informativo', 'other': 'Otro',
    'placeholder': 'Texto de ejemplo', 'placeholders.value': 'Valor', 'placeholders.label': 'Etiqueta', 'placeholders.text': 'Escribe una respuesta',
    'placeholders.textarea': 'Escribe una respuesta', 'placeholders.email': 'Escribe un correo', 'placeholders.placeholder': 'Texto de ejemplo',
    'placeholders.className': 'Clases separadas por espacios', 'placeholders.password': 'Escribe una contraseña', 'preview': 'Vista previa',
    'radioGroup': 'Selección única', 'radio': 'Opción única', 'removeMessage': 'Eliminar elemento', 'remove': '×', 'required': 'Obligatorio',
    'richText': 'Texto enriquecido', 'roles': 'Acceso', 'save': 'Guardar', 'selectOptions': 'Opciones', 'select': 'Lista desplegable',
    'selectColor': 'Seleccionar color', 'selectionsMessage': 'Permitir varias selecciones', 'size': 'Tamaño', 'sizes': 'Tamaños',
    'sizes.xs': 'Muy pequeño', 'sizes.sm': 'Pequeño', 'sizes.m': 'Mediano', 'sizes.lg': 'Grande', 'style': 'Estilo', 'styles': 'Estilos',
    'styles.btn': 'Estilo del botón', 'styles.btn.default': 'Predeterminado', 'styles.btn.danger': 'Peligro', 'styles.btn.info': 'Información',
    'styles.btn.primary': 'Principal', 'styles.btn.success': 'Éxito', 'styles.btn.warning': 'Aviso', 'subtype': 'Tipo', 'text': 'Respuesta corta',
    'textArea': 'Respuesta larga', 'toggle': 'Interruptor', 'warning': 'Aviso', 'value': 'Valor', 'viewXML': 'Ver XML', 'viewJSON': 'Ver JSON', 'yes': 'Sí',
};

async function mountBuilder() {
    if (!editor.value) return;
    try {
        const module = await import('jquery');
        jquery = module.default;
        window.$ = window.jQuery = jquery;
        await import('jquery-ui-sortable');
        await import('formBuilder');
        await import('formBuilder/dist/form-render.min.js');
        // Inertia page props are Vue proxies; formBuilder clones each field with structuredClone.
        // Pass a plain JSON copy so the browser can clone the initial fields safely.
        const initialFormData = JSON.parse(JSON.stringify(props.template.formData)) as FormField[];
        const instance = jquery(editor.value).formBuilder({
            formData: initialFormData,
            disableFields: ['autocomplete', 'button', 'checkbox', 'file', 'hidden'],
            disableHTMLLabels: true,
            controlOrder: ['header', 'paragraph', 'text', 'textarea', 'number', 'date', 'select', 'radio-group', 'checkbox-group'],
            i18n: { locale: 'es-ES', override: { 'es-ES': translations } },
        });
        await instance.promise;
        builder.value = instance;
    } catch (error) {
        loadError.value = 'No se pudo cargar el constructor. Recarga la página para intentarlo de nuevo.';
        console.error('No fue posible iniciar formBuilder', error);
    } finally {
        loading.value = false;
    }
}

async function togglePreview() {
    previewOpen.value = !previewOpen.value;
    if (!previewOpen.value) return;

    // The preview element is conditional, so wait for Vue to create it first.
    await nextTick();
    if (!preview.value || !builder.value || !jquery) return;

    try {
        const data = JSON.parse(builder.value.actions.getData('json')) as FormField[];
        jquery(preview.value).empty();

        if (data.length === 0) {
            preview.value.textContent = 'Agrega preguntas al formulario para ver la vista previa.';
            preview.value.classList.add('text-sm', 'text-muted-foreground');
            return;
        }

        preview.value.classList.remove('text-sm', 'text-muted-foreground');
        jquery(preview.value).formRender({ formData: data, disableHTMLLabels: true });
    } catch (error) {
        console.error('No fue posible generar la vista previa del formulario', error);
        preview.value.textContent = 'No se pudo generar la vista previa. Revisa los campos e inténtalo de nuevo.';
        preview.value.classList.add('text-sm', 'text-destructive');
    }
}

function submit() {
    if (!builder.value) return;
    try {
        form.formData = JSON.parse(builder.value.actions.getData('json')) as FormField[];
    } catch {
        loadError.value = 'Revisa los campos del formulario e inténtalo de nuevo.';
        return;
    }
    form.put(update({ current_team: teamSlug, template: props.template.id }).url);
}

onMounted(async () => { await nextTick(); await mountBuilder(); });
onBeforeUnmount(() => {
    if (editor.value && jquery) jquery(editor.value).empty();
    if (preview.value && jquery) jquery(preview.value).empty();
});
</script>

<template>
    <Head :title="`Editar ${template.name}`" />
    <div class="mx-auto w-full max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-3"><Button variant="ghost" size="sm" as-child><Link :href="index({ current_team: teamSlug })"><ArrowLeft /> Volver a plantillas</Link></Button><Heading variant="small" title="Constructor de formularios" description="Agrega preguntas, elige sus tipos de respuesta y ajusta sus opciones." /></div>
            <div class="flex gap-2"><Button variant="outline" :disabled="loading || !!loadError" @click="togglePreview"> <component :is="previewOpen ? EyeOff : Eye" /> {{ previewOpen ? 'Ocultar vista previa' : 'Vista previa' }}</Button><Button :disabled="loading || form.processing || !!loadError" @click="submit"><Save /> Guardar plantilla</Button></div>
        </div>

        <Card><CardContent class="grid gap-4 pt-6 md:grid-cols-[minmax(0,1fr)_auto] md:items-end">
            <div class="space-y-2"><Label for="form-name">Nombre del formulario</Label><Input id="form-name" v-model="form.name" maxlength="160" /><InputError :message="form.errors.name" /></div>
            <p v-if="template.sourceName" class="text-sm text-muted-foreground">Copia editable de: {{ template.sourceName }}</p>
        </CardContent></Card>
        <div v-if="loading" class="rounded-lg border p-8 text-center text-sm text-muted-foreground">Cargando el constructor…</div>
        <div v-if="loadError" role="alert" class="rounded-lg border border-destructive/40 bg-destructive/5 p-4 text-sm text-destructive">{{ loadError }}</div>
        <div v-if="Object.entries(form.errors).some(([field]) => field !== 'name')" role="alert" class="rounded-lg border border-destructive/40 bg-destructive/5 p-4 text-sm text-destructive">
            <p class="font-medium">No se pudo guardar la plantilla. Revisa estos campos:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                <li v-for="[field, message] in Object.entries(form.errors).filter(([field]) => field !== 'name')" :key="field">{{ message }}</li>
            </ul>
        </div>
        <div v-show="!loading && !loadError" class="grid gap-6" :class="previewOpen ? 'xl:grid-cols-2' : ''">
            <Card><CardContent class="pt-6"><div id="assessment-form-builder" ref="editor" /></CardContent></Card>
            <Card v-if="previewOpen"><CardContent class="pt-6"><div id="assessment-form-preview" ref="preview" /></CardContent></Card>
        </div>
        <p class="text-sm text-muted-foreground">Los tipos disponibles incluyen respuesta corta y larga, número, fecha, selección única, casillas de selección múltiple y lista desplegable. Estado: {{ template.status === 'published' ? 'publicada y disponible para nuevas convocatorias' : 'borrador; publícala desde el listado cuando esté lista' }}. Cada convocatoria conserva su propia copia de la evaluación.</p>
    </div>
</template>
