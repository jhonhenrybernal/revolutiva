import type { Component } from 'vue';

export type LandingNavItem = {
    label: string;
    href: string;
};

/** Dato con fuente verificable que se muestra en la tarjeta rotativa del hero. */
export type HeroStat = {
    /** Palabra pequeña antes de la cifra ("Solo", "Hasta"). */
    prefix?: string;
    value: string;
    label: string;
    source: string;
    url: string;
    /** Color de los detalles (gráfico y subrayado de la fuente). */
    accent: 'amarillo' | 'fucsia';
    visual: 'people' | 'salary' | 'ring';
};

export type ClientLogo = {
    name: string;
    src: string;
    /** Alto en px: compensa la forma de cada logo para que todos se perciban del mismo tamaño. */
    height: number;
    /** Sitio oficial o Instagram. Sin url, el logo no es un enlace. */
    url?: string;
    /** `web`: tiene sitio oficial y sale primero, centrado. `instagram`: aparece después. */
    tier: 'web' | 'instagram';
};

/** Patrones del manual de marca (archivos en public/images/patrones). */
export type BrandPatternName = 'ir' | 'humans' | 'humans-dark' | 'humans-heads';

/** Qué pasa al hacer clic en el botón de una tarjeta de servicio. */
export type ServiceAction =
    | { kind: 'link'; href: string; external?: boolean }
    /** Abre el formulario "Avísame del lanzamiento" de THiNK OS. */
    | { kind: 'launch' };

/** Funciones de un producto: las que trae al lanzarse y las que vienen después. */
export type ServiceFeatures = {
    /** Incluidas en la primera versión (fase 1 del documento de THiNK OS). */
    launch: string[];
    /** Fases posteriores: se muestran como "Próximamente". */
    upcoming: string[];
};

/** Tarjeta de la sección Servicios: parte del problema del cliente y lleva a la acción. */
export type ServiceCard = {
    /** Ancla opcional de la tarjeta (p. ej. "think-os" para el botón del hero). */
    id?: string;
    title: string;
    /** Etiqueta opcional junto al ícono ("Próximo lanzamiento"). */
    badge?: string;
    icon: Component;
    /** Para qué tipo de empresa es el servicio. */
    audience: string;
    /** Problema con el que se identifica la empresa ("Si te pasa esto"). */
    pain: string;
    description: string;
    features?: ServiceFeatures;
    /** Foto opcional que llena el espacio libre de la tarjeta (de banco de imágenes: el alt no debe decir que es el equipo). */
    image?: { src: string; alt: string };
    /** Frase final antes del botón. */
    closing?: string;
    cta: string;
    action: ServiceAction;
    /** `light`: tarjeta blanca con detalles fucsia. `dark`: azul con detalles amarillos. */
    tone: 'light' | 'dark';
};

/** Una de las cinco dimensiones de la metodología THiNK (T, H, I, N, K). */
export type MethodDimension = {
    letter: string;
    /** Nombre original de la dimensión, en inglés. */
    name: string;
    title: string;
    description: string;
};

/** Razón de la lista "Por qué funciona" de la sección Metodología. */
export type MethodReason = {
    title: string;
    text: string;
};

/** Hallazgo de investigación citado con su fuente. */
export type ResearchFinding = {
    text: string;
    source: string;
    url: string;
};

/** Datos de contacto oficiales de Revolutiva. */
export type ContactChannels = {
    email: string;
    /** `display` se muestra en pantalla; `international` se usa en el enlace tel:. */
    phone: { display: string; international: string };
    linkedin: string;
    location: string;
};

/** Respuesta específica de un servicio dentro de una pregunta frecuente. */
export type FaqServiceNote = {
    service: string;
    text: string;
    /** Color de la línea lateral: fucsia (Consultoría) o amarillo (THiNK OS). */
    accent: 'fucsia' | 'amarillo';
};

/** Pregunta frecuente. Todo lo opcional se muestra solo si existe. */
export type FaqItem = {
    question: string;
    answer: string;
    /** Cómo se responde desde cada servicio. */
    byService?: FaqServiceNote[];
    /** Frase final después de las notas por servicio. */
    closing?: string;
    /** Fuente del dato citado en la respuesta. */
    source?: { label: string; url: string };
    /** Texto de un enlace que abre el formulario de lanzamiento de THiNK OS. */
    launchCta?: string;
};
