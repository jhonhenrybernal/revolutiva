interface FormBuilderOptions {
    formData?: unknown[];
    disableFields?: string[];
    disableHTMLLabels?: boolean;
    controlOrder?: string[];
    i18n?: { locale?: string; override?: Record<string, Record<string, string>> };
}

interface FormBuilderInstance {
    promise: Promise<unknown>;
    actions: { getData(format: 'json'): string };
}

interface JQueryPluginCollection {
    formBuilder(options?: FormBuilderOptions): FormBuilderInstance;
    formRender(options: { formData: string | unknown[]; disableHTMLLabels?: boolean }): JQueryPluginCollection;
    empty(): JQueryPluginCollection;
}

interface JQueryStatic {
    (element: Element | string): JQueryPluginCollection;
}

declare module 'jquery' { const jquery: JQueryStatic; export default jquery; }
declare module 'jquery-ui-sortable';
declare module 'formBuilder';
declare module 'formBuilder/dist/form-render.min.js';

interface Window { $: JQueryStatic; jQuery: JQueryStatic; }
