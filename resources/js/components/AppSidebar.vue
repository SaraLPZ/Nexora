<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    BookCopy,
    BookOpen,
    Clock,
    DoorOpen,
    FolderGit2,
    GraduationCap,
    LayoutGrid,
    ListTodo,
    MessageCircle,
    Package,
    ShieldCheck,
    Users as UsersIcon,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import {
    dashboard,
    cursos,
    ediciones,
    profesores,
    aulas,
    turnos,
    pliego,
    users,
    permisos,
    chat,
} from '@/routes';
import todo from '@/routes/todo';
import { usePermisos } from '@/composables/usePermisos';

import type { NavItem } from '@/types';

const { esSuperAdmin, puedeLeer } = usePermisos();

const mainNavItems = computed<NavItem[]>(() => [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Chat',
        href: chat(),
        icon: MessageCircle,
    },
    ...(puedeLeer('cursos')
        ? [
              {
                  title: 'Cursos',
                  href: cursos(),
                  icon: LayoutGrid,
              },
          ]
        : []),
    ...(puedeLeer('pliego')
        ? [
              {
                  title: 'Software y materiales',
                  href: pliego(),
                  icon: Package,
              },
          ]
        : []),
    ...(puedeLeer('ediciones')
        ? [
              {
                  title: 'Ediciones',
                  href: ediciones(),
                  icon: BookCopy,
              },
          ]
        : []),
    ...(puedeLeer('profesores')
        ? [
              {
                  title: 'Profesores',
                  href: profesores(),
                  icon: GraduationCap,
              },
          ]
        : []),
    ...(puedeLeer('aulas')
        ? [
              {
                  title: 'Aulas',
                  href: aulas(),
                  icon: DoorOpen,
              },
          ]
        : []),
    ...(puedeLeer('turnos')
        ? [
              {
                  title: 'Turnos',
                  href: turnos(),
                  icon: Clock,
              },
          ]
        : []),
    ...(esSuperAdmin.value
        ? [
              {
                  title: 'Usuarios',
                  href: users(),
                  icon: UsersIcon,
              },
              {
                  title: 'Permisos',
                  href: permisos(),
                  icon: ShieldCheck,
              },
          ]
        : []),
    {
        title: 'To-do',
        href: todo.index(),
        icon: ListTodo,
    },
]);

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Documentation',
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
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
