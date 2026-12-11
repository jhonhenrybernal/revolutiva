<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { BookOpen, Building2, FolderGit2, LayoutGrid, UsersRound } from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import TeamSwitcher from '@/components/TeamSwitcher.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { index as assessmentTemplatesIndex } from '@/routes/assessment-templates';
import { index as candidatesIndex } from '@/routes/candidates';
import { index as convocationsIndex } from '@/routes/convocations';
import { index as organizationsIndex } from '@/routes/platform/organizations';
import { index as organizationRegistrationsIndex } from '@/routes/platform/organization-registrations';
import type { NavItem } from '@/types';

const page = usePage();
const isPlatform = computed(() => page.component.startsWith('platform/'));

const dashboardUrl = computed(() =>
    isPlatform.value
        ? organizationsIndex().url
        : page.props.currentTeam
          ? dashboard(page.props.currentTeam.slug).url
          : '/',
);

const mainNavSections = computed(() => {
    if (isPlatform.value) {
        return [
            {
                title: 'Administración',
                items: [
                    {
                        title: 'Organizaciones cliente',
                        href: organizationsIndex().url,
                        icon: Building2,
                    },
                    {
                        title: 'Solicitudes de empresas',
                        href: organizationRegistrationsIndex().url,
                        icon: UsersRound,
                    },
                ],
            },
        ];
    }

    const sections: Array<{ title: string; items: NavItem[] }> = [
        {
            title: 'General',
            items: [{ title: 'Panel', href: dashboardUrl.value, icon: LayoutGrid }],
        },
    ];

    if (
        page.props.currentTeam &&
        ['owner', 'admin'].includes(page.props.currentTeam.role ?? '')
    ) {
        sections.push({
            title: 'Evaluación de talento',
            items: [
                {
                    title: 'Candidatos',
                    href: candidatesIndex(page.props.currentTeam.slug).url,
                    icon: UsersRound,
                },
                {
                    title: 'Convocatorias',
                    href: convocationsIndex(page.props.currentTeam.slug).url,
                    icon: LayoutGrid,
                },
                {
                    title: 'Plantillas de evaluación',
                    href: assessmentTemplatesIndex(page.props.currentTeam.slug).url,
                    icon: BookOpen,
                },
            ],
        });
    }

    return sections;
});

const footerNavItems: NavItem[] = [
    {
        title: 'Repositorio',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Documentación',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboardUrl">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
            <SidebarMenu v-if="!isPlatform">
                <SidebarMenuItem>
                    <TeamSwitcher />
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :sections="mainNavSections" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter v-if="!isPlatform" :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
