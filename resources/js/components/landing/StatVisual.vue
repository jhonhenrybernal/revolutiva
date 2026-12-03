<script setup lang="ts">
import type { HeroStat } from '@/types';

/*
 * Pequeño gráfico que acompaña cada dato de la tarjeta rotativa del hero.
 * - people: 5 personas, la primera resaltada ("1 de cada 5").
 * - salary: barra de 1 salario frente a barra de hasta 2 salarios.
 * - ring: anillo con el 61 %.
 */
defineProps<{
    visual: HeroStat['visual'];
    accent: HeroStat['accent'];
}>();

const fill = { amarillo: 'fill-rv-amarillo', fucsia: 'fill-rv-fucsia' };
const stroke = { amarillo: 'stroke-rv-amarillo', fucsia: 'stroke-rv-fucsia' };
const background = { amarillo: 'bg-rv-amarillo', fucsia: 'bg-rv-fucsia' };
</script>

<template>
    <div class="flex h-10 items-end gap-1.5" aria-hidden="true">
        <template v-if="visual === 'people'">
            <svg
                v-for="person in 5"
                :key="person"
                class="h-9 w-[30px]"
                :class="person === 1 ? fill[accent] : 'fill-rv-azul/18'"
                viewBox="0 0 30 36"
            >
                <circle cx="15" cy="9" r="7" />
                <path d="M2 36c0-9 6-15 13-15s13 6 13 15z" />
            </svg>
        </template>

        <div
            v-else-if="visual === 'salary'"
            class="grid w-full gap-1.5 self-center"
        >
            <div class="flex items-center gap-2">
                <span class="bg-rv-azul/15 h-3.5 w-[38%] rounded-full" />
                <span class="text-sm font-extrabold">1 salario</span>
            </div>
            <div class="flex items-center gap-2">
                <span
                    class="h-3.5 w-[76%] rounded-full"
                    :class="background[accent]"
                />
                <span class="text-sm font-extrabold">hasta 2</span>
            </div>
        </div>

        <svg v-else class="size-10" viewBox="0 0 40 40">
            <circle
                cx="20"
                cy="20"
                r="15"
                fill="none"
                class="stroke-rv-azul/15"
                stroke-width="7"
            />
            <!-- 61 % de una circunferencia de r=15 (94,2): 57,5 -->
            <circle
                cx="20"
                cy="20"
                r="15"
                fill="none"
                :class="stroke[accent]"
                stroke-width="7"
                stroke-dasharray="57.5 94.2"
                transform="rotate(-90 20 20)"
            />
        </svg>
    </div>
</template>
