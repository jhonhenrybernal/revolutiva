/*
 * Contenido de la landing de Revolutiva.
 * Aquí se cambian textos de listas, datos, logos y enlaces sin tocar los componentes.
 *
 * Reglas (ver CLAUDE.md):
 * - Cada cifra lleva su fuente verificable. No inventar métricas.
 * - Un logo de cliente solo se publica con autorización escrita de la empresa.
 */
import type { ClientLogo, HeroStat, LandingNavItem } from '@/types';

// Los anclajes se completan a medida que se construye cada sección.
export const navItems: LandingNavItem[] = [
    { label: 'Servicios', href: '#servicios' },
    { label: 'Metodología THiNK', href: '#metodologia' },
    { label: 'THiNK OS', href: '#think-os' },
    { label: 'Candidatos', href: '#candidatos' },
];

export const heroStats: HeroStat[] = [
    {
        prefix: 'Solo',
        value: '1 de cada 5',
        label: 'organizaciones mide si sus contrataciones fueron buenas.',
        source: 'SHRM, 2025',
        url: 'https://www.shrm.org/content/dam/en/shrm/research/2025-recruiting-benchmarking-report.pdf',
        accent: 'amarillo',
        visual: 'people',
    },
    {
        // Dato general de Gallup con base en EE. UU. (2019): no decir "en Colombia".
        prefix: 'Hasta',
        value: '2 veces',
        label: 'el salario anual puede costar reemplazar a una persona, según el cargo.',
        source: 'Gallup',
        url: 'https://www.gallup.com/workplace/247391/fixable-problem-costs-businesses-trillion.aspx',
        accent: 'fucsia',
        visual: 'salary',
    },
    {
        value: '61 %',
        label: 'de los empleadores en Colombia tiene dificultades para encontrar personas con las habilidades que necesita.',
        source: 'ManpowerGroup, 2026 (vía INCP)',
        url: 'https://www.incp.org.co/publicaciones/infoincp-publicaciones/informacion-para-empresas/laboral/2026/03/el-61-de-empleadores-en-colombia-tiene-dificultades-para-contratar-nuevos-talentos/',
        accent: 'amarillo',
        visual: 'ring',
    },
];

// Orden: primero las empresas con sitio web oficial (salen centradas al cargar),
// luego las que solo tienen Instagram.
export const clientLogos: ClientLogo[] = [
    {
        name: 'DevQuick',
        src: '/images/clientes/devquick.png',
        height: 58,
        url: 'https://devquick.co/',
        tier: 'web',
    },
    {
        name: 'TumiPay',
        src: '/images/clientes/tumipay.svg',
        height: 46,
        url: 'https://tumipay.com/',
        tier: 'web',
    },
    {
        name: 'VeriHalal',
        src: '/images/clientes/verihalal.svg',
        height: 36,
        url: 'https://verihalal.com.co/',
        tier: 'web',
    },
    {
        name: 'Ilummen',
        src: '/images/clientes/ilummen.svg',
        height: 30,
        url: 'https://www.ilummen.com/',
        tier: 'web',
    },
    {
        name: 'iOffi',
        src: '/images/clientes/ioffi.svg',
        height: 46,
        url: 'https://www.instagram.com/ioffi.finanzas/',
        tier: 'instagram',
    },
    {
        name: 'Cocina Irreverente',
        src: '/images/clientes/cocina-irreverente.svg',
        height: 52,
        url: 'https://www.instagram.com/cocina.irreverente/',
        tier: 'instagram',
    },
    {
        name: 'Mamá Pollo',
        src: '/images/clientes/mama-pollo.svg',
        height: 58,
        url: 'https://www.instagram.com/mamapolloalcarbon/',
        tier: 'instagram',
    },
    {
        name: 'Pronti Broaster',
        src: '/images/clientes/pronti-broaster.svg',
        height: 34,
        url: 'https://www.instagram.com/prontibroasterbonanza/',
        tier: 'instagram',
    },
    {
        name: 'EcoSavia',
        src: '/images/clientes/ecosavia.svg',
        height: 60,
        url: 'https://www.instagram.com/ecosavia.organica/',
        tier: 'instagram',
    },
];

export const whatsapp = {
    phone: '573505045195', // Indicativo de Colombia (57) + celular.
    message: 'Hola Revolutiva, quiero hablar sobre una contratación.',
};

export const whatsappUrl = `https://wa.me/${whatsapp.phone}?text=${encodeURIComponent(whatsapp.message)}`;

/** Canales oficiales de contacto (footer y sección de contacto). */
export const contactChannels = {
    email: 'revolutivath@gmail.com',
    phone: '350 504 5195',
    linkedin: 'https://www.linkedin.com/company/revolutivath/',
};
