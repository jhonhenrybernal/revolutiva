/*
 * Contenido de la landing de Revolutiva.
 * Aquí se cambian textos de listas, datos, logos y enlaces sin tocar los componentes.
 *
 * Reglas (ver CLAUDE.md):
 * - Cada cifra lleva su fuente verificable. No inventar métricas.
 * - Un logo de cliente solo se publica con autorización escrita de la empresa.
 */
import { Handshake, Sparkles } from '@lucide/vue';
import type {
    ClientLogo,
    ContactChannels,
    FaqItem,
    HeroStat,
    LandingNavItem,
    MethodDimension,
    MethodReason,
    ResearchFinding,
    ServiceCard,
} from '@/types';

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

/** Enlace a WhatsApp con un mensaje listo para enviar. */
export function whatsappLink(message: string): string {
    return `https://wa.me/${whatsapp.phone}?text=${encodeURIComponent(message)}`;
}

export const whatsappUrl = whatsappLink(whatsapp.message);

/** Canales oficiales de contacto (footer). */
export const contactChannels: ContactChannels = {
    email: 'revolutivath@gmail.com',
    phone: { display: '350 504 5195', international: '+573505045195' },
    linkedin: 'https://www.linkedin.com/company/revolutivath/',
    location: 'Bogotá, Colombia',
};

/*
 * Sección Servicios: dos formas de aplicar la metodología THiNK.
 * Las funciones de THiNK OS siguen el documento "Definición y análisis de
 * THINK OS" (DEF-TH-001, v0.4): `launch` = fase 1 (MVP); `upcoming` = fases 2 y 3.
 * Si cambia el alcance del lanzamiento, mueve las funciones entre las dos listas.
 */
export const services: ServiceCard[] = [
    {
        title: 'Consultoría de Talento',
        icon: Handshake,
        audience:
            'Para empresas sin un equipo de talento humano, o que necesitan contratar a varias personas en una etapa de crecimiento.',
        pain: 'Necesitas contratar y no tienes quién lleve los procesos, o tu equipo no da abasto.',
        description:
            'Nuestros consultores aplican la metodología THiNK y se encargan de tus procesos de selección de principio a fin, para que tú te enfoques en hacer crecer tu empresa.',
        image: {
            src: '/images/landing/entrevista.jpg',
            alt: 'Entrevista de selección: dos personas revisan una hoja de vida en una mesa.',
        },
        cta: 'Hablemos por WhatsApp',
        action: {
            kind: 'link',
            href: whatsappLink(
                'Hola Revolutiva, quiero información sobre la consultoría de talento.',
            ),
            external: true,
        },
        tone: 'light',
    },
    {
        title: 'THiNK OS',
        badge: 'Próximo lanzamiento',
        icon: Sparkles,
        audience:
            'Para empresas con equipo de RR. HH. listas para automatizar y escalar su selección.',
        pain: 'Tu equipo salta entre hojas de cálculo, correos y herramientas sueltas, y cada proceso empieza de cero.',
        description:
            'La metodología THiNK convertida en software: todo tu proceso de selección en un solo lugar. Tu equipo no tiene que aprender a usar herramientas de IA por su cuenta, porque ya viene integrada.',
        features: {
            launch: [
                'Perfil del cargo y criterios de evaluación',
                'Revisión de hojas de vida con IA, con explicación',
                'Vacantes y fuentes de cada candidato',
                'Pruebas psicotécnicas y DISC',
                'Guía de entrevista estructurada por cargo',
                'Agenda de entrevistas',
                'Informe de cada candidato con su evidencia',
            ],
            upcoming: [
                'Publicación en portales como LinkedIn',
                'Dashboards y analítica',
                'Portal para candidatos',
            ],
        },
        closing:
            'Ahorras tiempo y dinero, y llegas al equipo que necesitas para alcanzar tus metas.',
        cta: 'Avísame del lanzamiento',
        action: { kind: 'launch' },
        tone: 'dark',
    },
];

/*
 * Sección Metodología THiNK. Las dimensiones siguen el documento
 * "Definición y análisis de THINK OS" (DEF-TH-001, v0.4).
 */
export const methodDimensions: MethodDimension[] = [
    {
        letter: 'T',
        name: 'Talent Strategy',
        title: 'Estrategia del cargo',
        description:
            'Antes de buscar, definimos el contexto, el perfil y qué significa tener éxito en ese cargo.',
    },
    {
        letter: 'H',
        name: 'Human Assessment',
        title: 'Evaluación humana',
        description:
            'Pruebas y entrevista por competencias para medir habilidades, motivación y ajuste cultural.',
    },
    {
        letter: 'I',
        name: 'Intelligent Analytics',
        title: 'Análisis con IA',
        description:
            'La IA compara cada hoja de vida con el perfil y prioriza con explicación. No descarta a nadie.',
    },
    {
        letter: 'N',
        name: 'Network and Attraction',
        title: 'Atracción',
        description:
            'Buscamos en los canales correctos: publicaciones, búsqueda directa y referidos.',
    },
    {
        letter: 'K',
        name: 'Knowledge Integration',
        title: 'Evidencia integrada',
        description:
            'Unimos hoja de vida, pruebas y entrevistas en un informe con concepto profesional. Tú decides.',
    },
];

export const methodReasons: MethodReason[] = [
    {
        title: 'Empieza por el cargo, no por la hoja de vida.',
        text: 'Sabemos qué buscar antes de ver candidatos.',
    },
    {
        title: 'Evalúa lo técnico y lo cultural.',
        text: 'Así baja el riesgo de contratar a alguien que se vaya a los pocos meses.',
    },
    {
        title: 'La IA acelera, las personas deciden.',
        text: 'Revisamos más hojas de vida en menos tiempo, sin dejar candidatos por fuera.',
    },
    {
        title: 'Decides con un informe, no con una corazonada.',
        text: 'Sabes por qué elegiste a cada persona.',
    },
];

// Verificado en el resumen del artículo: "Structured interviews emerged as the top-ranked selection procedure".
export const methodFinding: ResearchFinding = {
    text: 'La entrevista estructurada es el procedimiento de selección que mejor predice el desempeño en el trabajo.',
    source: 'Sackett et al., 2022, Journal of Applied Psychology',
    url: 'https://doi.org/10.1037/apl0000994',
};

/*
 * Sección Preguntas frecuentes. Cada pregunta parte de una duda o un dolor
 * de la empresa. Cifras: solo con fuente enlazada (campo `source`).
 */
export const faqs: FaqItem[] = [
    {
        question:
            '¿Cómo se aseguran de hacer una buena entrevista y cómo sabré si el candidato es el indicado para mi empresa?',
        answer: 'Todo parte de una reunión inicial en la que definimos contigo el cargo, la cultura de tu equipo y qué significa tener éxito en ese puesto. Con eso armamos una guía de entrevista estructurada para ese cargo: las mismas preguntas y los mismos criterios para todos los candidatos, para compararlos de forma justa. Es el procedimiento de selección que mejor predice el desempeño en el trabajo.',
        source: {
            label: 'Sackett et al., 2022, Journal of Applied Psychology',
            url: 'https://doi.org/10.1037/apl0000994',
        },
        byService: [
            {
                service: 'Con la Consultoría de Talento',
                text: 'nuestros consultores hacen las entrevistas y te entregan un informe de cada finalista con sus fortalezas, sus riesgos y su ajuste técnico y cultural, cada punto respaldado por evidencia.',
                accent: 'fucsia',
            },
            {
                service: 'Con THiNK OS',
                text: 'la plataforma genera la guía de entrevista para cada cargo, tu equipo la aplica y registra lo que observa, y el informe reúne en un solo lugar la hoja de vida, las pruebas y la entrevista.',
                accent: 'amarillo',
            },
        ],
        closing:
            'En los dos casos la decisión es tuya, pero la tomas con evidencia y sabes por qué elegiste a esa persona.',
    },
    {
        question:
            'No tenemos equipo de RR. HH. y necesitamos contratar a varias personas para crecer. ¿Pueden encargarse?',
        answer: 'Sí. Con la Consultoría de Talento, nuestro equipo lleva tus procesos de selección de principio a fin, aunque necesites cubrir varios cargos al mismo tiempo. Tú te enfocas en hacer crecer tu empresa.',
    },
    {
        question: '¿Cuánto cuesta y cómo sé que vale la pena?',
        answer: 'Depende del servicio y de los cargos que necesites cubrir; escríbenos y te preparamos una propuesta. Ten en cuenta que reemplazar a una persona puede costar hasta 2 veces su salario anual, según el cargo. Contratar bien desde el inicio cuesta menos que corregir una mala contratación.',
        source: {
            label: 'Gallup',
            url: 'https://www.gallup.com/workplace/247391/fixable-problem-costs-businesses-trillion.aspx',
        },
    },
    {
        question: 'Ya tenemos equipo de RR. HH. ¿Qué ganamos con THiNK OS?',
        answer: 'Todo tu proceso de selección en un solo lugar, con la metodología THiNK integrada. La IA revisa todas las hojas de vida y prioriza con explicación, sin descartar a nadie. Tu equipo deja de perder tiempo en tareas manuales y se enfoca en decidir. THiNK OS está por lanzarse.',
        launchCta: 'Déjanos tus datos y te avisamos cuando el demo esté listo',
    },
    {
        question: '¿La IA decide a quién contratamos?',
        answer: 'No. La IA acelera la revisión y organiza la evidencia, pero la decisión siempre la toman personas: tu equipo, con el criterio de nuestros consultores. Y tratamos los datos de los candidatos según la Ley 1581 de 2012, con su autorización previa.',
    },
];

/** Botón "¿Tienes otra pregunta?" de la sección Preguntas frecuentes. */
export const faqWhatsappUrl = whatsappLink(
    'Hola Revolutiva, tengo una pregunta sobre sus servicios.',
);
