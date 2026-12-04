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
export type BrandPatternName = 'ir' | 'humans' | 'humans-heads';

/** Qué pasa al hacer clic en el botón de una tarjeta de servicio. */
export type ServiceAction =
    | { kind: 'link'; href: string; external?: boolean }
    /** Abre el formulario "Avísame del lanzamiento" de THiNK OS. */
    | { kind: 'launch' };

/** Tarjeta de la sección Servicios: parte del problema del cliente y lleva a la acción. */
export type ServiceCard = {
    title: string;
    /** Etiqueta opcional junto al ícono ("Próximo lanzamiento"). */
    badge?: string;
    icon: Component;
    /** Problema con el que se identifica la empresa ("Si te pasa esto"). */
    pain: string;
    description: string;
    cta: string;
    action: ServiceAction;
    /** `light`: tarjeta blanca con detalles fucsia. `dark`: azul con detalles amarillos. */
    tone: 'light' | 'dark';
};
