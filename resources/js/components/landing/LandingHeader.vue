<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, ChevronRight, Menu, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import LandingButton from '@/components/landing/LandingButton.vue';
import { navItems } from '@/data/landing';
import { dashboard, login } from '@/routes';
import { create as registerOrganization } from '@/routes/organizations/register';

const emit = defineEmits<{
    /** Abre el formulario "Hablemos". */
    contact: [];
}>();

const page = usePage();
const menuOpen = ref(false);

// "Ingresar" lleva a THiNK OS; si ya hay sesión, va directo al panel del equipo.
const dashboardUrl = computed(() =>
    page.props.currentTeam ? dashboard(page.props.currentTeam.slug).url : '/',
);

function openContact() {
    menuOpen.value = false;
    emit('contact');
}
</script>

<template>
    <header class="mx-auto max-w-7xl px-4 sm:px-8">
        <div class="flex items-center justify-between gap-6 py-5">
            <a
                href="#"
                class="shrink-0"
                aria-label="Revolutiva THiNK LAB, ir al inicio"
            >
                <!-- Reducido para alinearlo con los botones del menú (el manual pide mínimo 242 x 80 px) -->
                <img
                    src="/images/brand/logo-revolutiva-fondo-claro.png"
                    alt="Revolutiva THiNK LAB"
                    width="242"
                    height="78"
                    class="h-auto w-[150px] sm:w-[196px]"
                />
            </a>

            <nav
                class="hidden items-center gap-8 text-[21px] font-semibold lg:flex"
                aria-label="Principal"
            >
                <a
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    class="opacity-75 transition hover:opacity-100"
                >
                    {{ item.label }}
                </a>
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                <Link
                    v-if="$page.props.auth.user"
                    :href="dashboardUrl"
                    class="border-rv-azul/25 hover:border-rv-azul/60 inline-flex items-center gap-2 rounded-[10px] border px-4 py-2 text-xl font-bold transition"
                >
                    Ir a THiNK OS
                    <ChevronRight class="size-4" />
                </Link>
                <Link
                    v-else
                    :href="login()"
                    class="px-3 py-2 text-xl font-bold opacity-85 transition hover:opacity-100"
                >
                    Ingresar
                </Link>
                <Link :href="registerOrganization().url" class="px-3 py-2 text-lg font-semibold opacity-85 transition hover:opacity-100">
                    Registrar empresa
                </Link>
                <LandingButton @click="openContact">
                    Hablemos
                    <ArrowRight class="size-5" />
                </LandingButton>
            </div>

            <button
                type="button"
                class="border-rv-azul/20 grid size-11 shrink-0 place-items-center rounded-[10px] border lg:hidden"
                :aria-label="menuOpen ? 'Cerrar menú' : 'Abrir menú'"
                :aria-expanded="menuOpen"
                @click="menuOpen = !menuOpen"
            >
                <X v-if="menuOpen" class="size-5" />
                <Menu v-else class="size-5" />
            </button>
        </div>

        <div
            v-if="menuOpen"
            class="border-rv-azul/10 bg-rv-beige rounded-[10px] border p-4 shadow-lg lg:hidden"
        >
            <a
                v-for="item in navItems"
                :key="item.href"
                :href="item.href"
                class="block py-3 text-xl font-semibold opacity-85"
                @click="menuOpen = false"
            >
                {{ item.label }}
            </a>
            <div class="mt-3 grid gap-3">
                <Link
                    :href="$page.props.auth.user ? dashboardUrl : login()"
                    class="border-rv-azul/25 inline-flex w-full items-center justify-center rounded-[10px] border px-4 py-3 text-xl font-bold"
                >
                    {{ $page.props.auth.user ? 'Ir a THiNK OS' : 'Ingresar' }}
                </Link>
                <Link :href="registerOrganization().url" class="inline-flex w-full items-center justify-center rounded-[10px] border px-4 py-3 text-lg font-semibold">
                    Registrar empresa
                </Link>
                <LandingButton class="w-full py-3" @click="openContact">
                    Hablemos
                    <ArrowRight class="size-5" />
                </LandingButton>
            </div>
        </div>
    </header>
</template>
