<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowLeft,
    BookOpen,
    CalendarDays,
    Monitor,
    Package,
    Pencil,
    Settings2,
} from '@lucide/vue';
import { usePermisos } from '@/composables/usePermisos';

const { puedeEscribir } = usePermisos();

interface Item {
    id: number;
    nombre: string;
}

interface Curso {
    id: number;
    cod_especialidad: string;
    nombre_curso: string;
    duracion: number | null;
    h_practicas: number | null;
    software_pliego: boolean;
    material_pliego: boolean;
    software: Item[];
    materiales: Item[];
}

interface Edicion {
    id: number;
    num_curso: string;
    num_ediciones: number | null;
    f_inicio: string | null;
    f_final: string | null;
    profesor: { id: number; nombre: string } | null;
    aula: { id: number; num_aula: string } | null;
    turno: { id: number; nombre: string } | null;
}

defineProps<{
    curso: Curso;
    ediciones: Edicion[];
}>();

function soloFecha(fecha: string | null) {
    return fecha ? fecha.slice(0, 10) : null;
}

function formatearFecha(fecha: string | null) {
    const iso = soloFecha(fecha);

    return iso ? iso.split('-').reverse().join('/') : '—';
}

function verEdicion(edicion: Edicion) {
    router.visit(`/ediciones/${edicion.id}`);
}
</script>

<template>
    <Head :title="`Curso ${curso.cod_especialidad}`" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Volver -->
        <div>
            <Link
                href="/cursos"
                class="inline-flex items-center gap-1.5 text-sm text-muted-foreground hover:text-foreground hover:underline"
            >
                <ArrowLeft class="size-4" />
                Volver a cursos
            </Link>
        </div>

        <!-- Cabecera -->
        <section
            class="flex flex-col justify-between gap-4 rounded-xl border border-sidebar-border bg-card p-6 lg:flex-row lg:items-center"
        >
            <div class="min-w-0">
                <p
                    class="inline-block rounded-lg bg-muted px-3 py-1 font-mono text-sm font-semibold"
                >
                    {{ curso.cod_especialidad }}
                </p>

                <h1 class="mt-3 text-2xl font-bold tracking-tight">
                    {{ curso.nombre_curso }}
                </h1>

                <div class="mt-3 flex flex-wrap gap-1.5">
                    <span
                        class="rounded-full px-2.5 py-0.5 text-xs font-medium"
                        :class="
                            curso.software_pliego
                                ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300'
                                : 'bg-muted text-muted-foreground'
                        "
                    >
                        Software del pliego:
                        {{ curso.software_pliego ? 'sí' : 'no' }}
                    </span>
                    <span
                        class="rounded-full px-2.5 py-0.5 text-xs font-medium"
                        :class="
                            curso.material_pliego
                                ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300'
                                : 'bg-muted text-muted-foreground'
                        "
                    >
                        Material del pliego:
                        {{ curso.material_pliego ? 'sí' : 'no' }}
                    </span>
                </div>
            </div>

            <div class="flex shrink-0 flex-wrap gap-2">
                <Link
                    v-if="puedeEscribir('pliego')"
                    :href="`/software-materiales?curso=${curso.id}`"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-input px-4 py-2 text-sm font-medium hover:bg-muted"
                >
                    <Settings2 class="size-4" />
                    Configurar pliego
                </Link>

                <Link
                    v-if="puedeEscribir('cursos')"
                    :href="`/cursos/${curso.id}/edit`"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90"
                >
                    <Pencil class="size-4" />
                    Editar curso
                </Link>
            </div>
        </section>

        <!-- Resumen -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-sidebar-border bg-card p-5">
                <p
                    class="text-xs tracking-wide text-muted-foreground uppercase"
                >
                    Duración
                </p>
                <p class="mt-1 text-lg font-semibold">
                    {{ curso.duracion ? `${curso.duracion} h` : '—' }}
                </p>
            </div>

            <div class="rounded-xl border border-sidebar-border bg-card p-5">
                <p
                    class="text-xs tracking-wide text-muted-foreground uppercase"
                >
                    Horas prácticas
                </p>
                <p class="mt-1 text-lg font-semibold">
                    {{ curso.h_practicas ? `${curso.h_practicas} h` : '—' }}
                </p>
            </div>

            <div class="rounded-xl border border-sidebar-border bg-card p-5">
                <p
                    class="text-xs tracking-wide text-muted-foreground uppercase"
                >
                    Ediciones
                </p>
                <p class="mt-1 text-lg font-semibold tabular-nums">
                    {{ ediciones.length }}
                </p>
            </div>

            <div class="rounded-xl border border-sidebar-border bg-card p-5">
                <p
                    class="text-xs tracking-wide text-muted-foreground uppercase"
                >
                    Elementos del pliego
                </p>
                <p class="mt-1 text-lg font-semibold tabular-nums">
                    {{ curso.software.length + curso.materiales.length }}
                </p>
            </div>
        </div>

        <!-- Software y materiales -->
        <div class="grid items-start gap-6 lg:grid-cols-2">
            <!-- Software -->
            <section
                class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
            >
                <header
                    class="flex items-center justify-between gap-3 border-b p-6"
                >
                    <div>
                        <h2 class="flex items-center gap-2 font-semibold">
                            <Monitor class="size-4 text-muted-foreground" />
                            Software del pliego
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            Programas que debe tener el aula para impartirlo.
                        </p>
                    </div>
                    <span
                        class="rounded-full bg-muted px-3 py-1 text-sm font-semibold tabular-nums"
                    >
                        {{ curso.software.length }}
                    </span>
                </header>

                <ul v-if="curso.software.length" class="divide-y">
                    <li
                        v-for="item in curso.software"
                        :key="item.id"
                        class="flex items-center gap-3 px-6 py-3 text-sm"
                    >
                        <span class="size-1.5 rounded-full bg-primary"></span>
                        {{ item.nombre }}
                    </li>
                </ul>

                <div v-else class="px-6 py-10 text-center">
                    <p class="text-sm text-muted-foreground">
                        Este curso no tiene software del pliego asignado.
                    </p>
                    <Link
                        v-if="puedeEscribir('pliego')"
                        :href="`/software-materiales?curso=${curso.id}`"
                        class="mt-2 inline-block text-sm font-medium text-primary hover:underline"
                    >
                        Añadir software
                    </Link>
                </div>
            </section>

            <!-- Materiales -->
            <section
                class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
            >
                <header
                    class="flex items-center justify-between gap-3 border-b p-6"
                >
                    <div>
                        <h2 class="flex items-center gap-2 font-semibold">
                            <Package class="size-4 text-muted-foreground" />
                            Materiales del pliego
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            Materiales que debe aportar o tener el centro.
                        </p>
                    </div>
                    <span
                        class="rounded-full bg-muted px-3 py-1 text-sm font-semibold tabular-nums"
                    >
                        {{ curso.materiales.length }}
                    </span>
                </header>

                <ul v-if="curso.materiales.length" class="divide-y">
                    <li
                        v-for="item in curso.materiales"
                        :key="item.id"
                        class="flex items-center gap-3 px-6 py-3 text-sm"
                    >
                        <span class="size-1.5 rounded-full bg-primary"></span>
                        {{ item.nombre }}
                    </li>
                </ul>

                <div v-else class="px-6 py-10 text-center">
                    <p class="text-sm text-muted-foreground">
                        Este curso no tiene materiales del pliego asignados.
                    </p>
                    <Link
                        v-if="puedeEscribir('pliego')"
                        :href="`/software-materiales?curso=${curso.id}`"
                        class="mt-2 inline-block text-sm font-medium text-primary hover:underline"
                    >
                        Añadir materiales
                    </Link>
                </div>
            </section>
        </div>

        <!-- Ediciones -->
        <section
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
        >
            <header class="border-b p-6">
                <h2 class="flex items-center gap-2 font-semibold">
                    <BookOpen class="size-4 text-muted-foreground" />
                    Ediciones de este curso
                </h2>
                <p class="text-sm text-muted-foreground">
                    {{ ediciones.length }} ediciones programadas o impartidas.
                </p>
            </header>

            <div v-if="ediciones.length" class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-muted/50">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Nº curso</th>
                            <th class="px-6 py-3 font-semibold">Profesor</th>
                            <th class="px-6 py-3 font-semibold">Aula</th>
                            <th class="px-6 py-3 font-semibold">Turno</th>
                            <th class="px-6 py-3 font-semibold">Inicio</th>
                            <th class="px-6 py-3 font-semibold">Fin</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        <tr
                            v-for="edicion in ediciones"
                            :key="edicion.id"
                            class="cursor-pointer hover:bg-muted/30"
                            @click="verEdicion(edicion)"
                        >
                            <td class="px-6 py-3 font-medium whitespace-nowrap">
                                {{ edicion.num_curso }}
                            </td>
                            <td class="px-6 py-3">
                                {{ edicion.profesor?.nombre ?? '—' }}
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap">
                                {{ edicion.aula?.num_aula ?? '—' }}
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap">
                                {{ edicion.turno?.nombre ?? '—' }}
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5">
                                    <CalendarDays
                                        class="size-3.5 text-muted-foreground"
                                    />
                                    {{ formatearFecha(edicion.f_inicio) }}
                                </span>
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap">
                                {{ formatearFecha(edicion.f_final) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p v-else class="p-6 text-sm text-muted-foreground">
                Este curso todavía no tiene ediciones registradas.
            </p>
        </section>
    </div>
</template>
