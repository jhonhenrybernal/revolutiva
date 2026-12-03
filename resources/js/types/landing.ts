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
