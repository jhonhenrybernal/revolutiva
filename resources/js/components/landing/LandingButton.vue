<script setup lang="ts">
import { cva } from 'class-variance-authority';
import type { VariantProps } from 'class-variance-authority';
import { cn } from '@/lib/utils';

/*
 * Botón de la landing con los colores de marca.
 * Con `href` se dibuja como enlace; sin `href`, como botón.
 */
const buttonVariants = cva(
    'focus-visible:ring-rv-fucsia/30 inline-flex items-center justify-center gap-2 rounded-[10px] font-extrabold transition duration-200 focus-visible:ring-4 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-60',
    {
        variants: {
            variant: {
                primary:
                    'bg-rv-fucsia text-rv-beige hover:bg-rv-fucsia-hover hover:-translate-y-0.5',
                outline:
                    'border-rv-azul text-rv-azul hover:bg-rv-azul hover:text-rv-beige border-2',
                soft: 'bg-rv-azul/7 text-rv-azul hover:bg-rv-azul/13',
                // Sobre fondos azules: amarillo de marca con texto azul.
                accent: 'bg-rv-amarillo text-rv-azul hover:-translate-y-0.5 hover:brightness-105',
                // Enlaces a WhatsApp sobre fondos azules.
                whatsapp:
                    'bg-rv-whatsapp text-rv-azul hover:-translate-y-0.5 hover:brightness-105',
            },
            size: {
                md: 'px-5 py-2 text-xl',
                lg: 'px-6 py-3.5 text-[22px]',
            },
        },
        defaultVariants: { variant: 'primary', size: 'md' },
    },
);

type ButtonVariants = VariantProps<typeof buttonVariants>;

const props = withDefaults(
    defineProps<{
        variant?: ButtonVariants['variant'];
        size?: ButtonVariants['size'];
        href?: string;
        type?: 'button' | 'submit';
        external?: boolean;
        class?: string;
    }>(),
    { type: 'button' },
);
</script>

<template>
    <a
        v-if="href"
        :href="href"
        :target="external ? '_blank' : undefined"
        :rel="external ? 'noopener noreferrer' : undefined"
        :class="cn(buttonVariants({ variant, size }), props.class)"
    >
        <slot />
    </a>
    <button
        v-else
        :type="type"
        :class="cn(buttonVariants({ variant, size }), props.class)"
    >
        <slot />
    </button>
</template>
