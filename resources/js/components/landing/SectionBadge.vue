<template>
    <!-- Etiqueta corta sobre los títulos de cada sección.
         La doble flecha sale de los rombos del patrón de marca (fucsia + amarillo). -->
    <p
        class="border-rv-azul/15 bg-rv-beige inline-flex items-center gap-2.5 rounded-full border py-1 pr-4 pl-3 text-lg font-bold sm:text-xl"
    >
        <svg
            class="motion-safe:animate-rv-nudge h-[18px] w-[30px] shrink-0"
            viewBox="0 0 30 18"
            fill="none"
            stroke-width="3.2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M4 2.5 10.5 9 4 15.5" class="stroke-rv-fucsia" />
            <path d="M14 2.5 20.5 9 14 15.5" class="stroke-rv-amarillo" />
        </svg>
        <slot />
    </p>
</template>
