<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    AlertTriangle,
    ArrowLeft,
    CalendarDays,
    Clock,
    DoorOpen,
    Monitor,
    Package,
    Pencil,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import { usePermisos } from '@/composables/usePermisos';

const { puedeEscribir } = usePermisos();

interface Software {
    id: number;
    nombre: string;
}

interface Material {
    id: number;
    nombre: string;
}

interface Equipo {
    id: number;
    n_equipo: string;
    numero_serie: string | null;
    puesto: string | null;
}

interface Curso {
    id: number;
    cod_especialidad: string;
    nombre_curso: string;
    duracion: number | null;
    h_practicas: number | null;
    software_pliego: boolean;
    material_pliego: boolean;
    software: Software[];
    materiales: Material[];
}

interface Profesor {
    id: number;
    nombre: string;
    email: string | null;
    telefono: string | null;
    observaciones: string | null;
}

interface Aula {
    id: number;
    num_aula: string;
    planta: string | null;
    n_equipos: number;
    modelo: string | null;
    equipos: Equipo[];
}

interface Turno {
    id: number;
    nombre: string;
    h_inicio: string;
    h_fin: string;
}

interface Edicion {
    id: number;
    num_curso: string;
    num_ediciones: number | null;
    f_inicio: string | null;
    f_final: string | null;
    curso: Curso | null;
    profesor: Profesor | null;
    aula: Aula | null;
    turno: Turno | null;
}

interface OtraEdicion {
    id: number;
    num_curso: string;
    f_inicio: string | null;
    f_final: string | null;
}

const props = defineProps<{
    edicion: Edicion;
    resumen: {
        matriculas: number;
        incidencias: number;
    };
    otrasEdiciones: OtraEdicion[];
}>();

/* ───────── Fechas ───────── */
function aISO(d: Date) {
    const mes = String(d.getMonth() + 1).padStart(2, '0');
    const dia = String(d.getDate()).padStart(2, '0');

    return `${d.getFullYear()}-${mes}-${dia}`;
}

const hoy = aISO(new Date());

function soloFecha(fecha: string | null) {
    return fecha ? fecha.slice(0, 10) : null;
}

function formatearFecha(fecha: string | null) {
    const iso = soloFecha(fecha);

    if (!iso) {
        return 'Sin definir';
    }

    return iso.split('-').reverse().join('/');
}

function formatearHora(hora: string | null) {
    return hora ? hora.slice(0, 5) : '--:--';
}

const diasDuracion = computed(() => {
    const inicio = soloFecha(props.edicion.f_inicio);
    const fin = soloFecha(props.edicion.f_final);

    if (!inicio || !fin) {
        return null;
    }

    const a = new Date(`${inicio}T00:00:00`).getTime();
    const b = new Date(`${fin}T00:00:00`).getTime();

    return Math.round((b - a) / 86_400_000) + 1;
});

/* ───────── Estado ───────── */
type Estado = 'en_curso' | 'finalizado' | 'pendiente' | 'sin_fechas';

const ESTADOS: Record<Estado, { label: string; badge: string; punto: string }> =
    {
        en_curso: {
            label: 'En marcha',
            badge: 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300',
            punto: 'bg-green-500',
        },
        finalizado: {
            label: 'Finalizado',
            badge: 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300',
            punto: 'bg-red-500',
        },
        pendiente: {
            label: 'Por iniciar',
            badge: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300',
            punto: 'bg-amber-500',
        },
        sin_fechas: {
            label: 'Sin fechas',
            badge: 'bg-muted text-muted-foreground',
            punto: 'bg-muted-foreground/50',
        },
    };

const estado = computed<Estado>(() => {
    const inicio = soloFecha(props.edicion.f_inicio);
    const fin = soloFecha(props.edicion.f_final);

    if (fin && fin < hoy) {
        return 'finalizado';
    }

    if (inicio && inicio > hoy) {
        return 'pendiente';
    }

    return inicio ? 'en_curso' : 'sin_fechas';
});
</script>

<template>
    <Head :title="`Edición ${edicion.num_curso}`" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Volver -->
        <div>
            <Link
                href="/ediciones"
                class="inline-flex items-center gap-1.5 text-sm text-muted-foreground hover:text-foreground hover:underline"
            >
                <ArrowLeft class="size-4" />
                Volver a ediciones
            </Link>
        </div>

        <!-- Cabecera -->
        <section
            class="flex flex-col justify-between gap-4 rounded-xl border border-sidebar-border bg-card p-6 lg:flex-row lg:items-center"
        >
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-3">
                    <span
                        class="rounded-lg bg-muted px-3 py-1 font-mono text-lg font-semibold tracking-tight"
                    >
                        {{ edicion.num_curso }}
                    </span>

                    <span
                        class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium"
                        :class="ESTADOS[estado].badge"
                    >
                        <span
                            class="size-2 rounded-full"
                            :class="ESTADOS[estado].punto"
                        ></span>
                        {{ ESTADOS[estado].label }}
                    </span>
                </div>

                <h1 class="mt-3 text-2xl font-bold tracking-tight">
                    {{ edicion.curso?.nombre_curso ?? 'Curso sin asignar' }}
                </h1>

                <p
                    class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-muted-foreground"
                >
                    <span
                        v-if="edicion.curso?.cod_especialidad"
                        class="font-mono"
                    >
                        {{ edicion.curso.cod_especialidad }}
                    </span>
                    <span v-if="edicion.num_ediciones">
                        Edición nº {{ edicion.num_ediciones }}
                    </span>
                    <span v-if="edicion.turno">
                        Turno {{ edicion.turno.nombre }}
                    </span>
                </p>
            </div>

            <Link
                v-if="puedeEscribir('ediciones')"
                :href="`/ediciones/${edicion.id}/edit`"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90"
            >
                <Pencil class="size-4" />
                Editar edición
            </Link>
        </section>

        <!-- Stats -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div
                class="flex items-center gap-4 rounded-xl border border-sidebar-border bg-card p-5"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-lg bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300"
                >
                    <CalendarDays class="size-5" />
                </span>
                <div>
                    <p
                        class="text-xs tracking-wide text-muted-foreground uppercase"
                    >
                        Duración
                    </p>
                    <p class="text-lg font-semibold">
                        {{
                            diasDuracion !== null
                                ? `${diasDuracion} días`
                                : 'Sin fechas'
                        }}
                    </p>
                </div>
            </div>

            <div
                class="flex items-center gap-4 rounded-xl border border-sidebar-border bg-card p-5"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-lg bg-violet-100 text-violet-700 dark:bg-violet-900/40 dark:text-violet-300"
                >
                    <Monitor class="size-5" />
                </span>
                <div>
                    <p
                        class="text-xs tracking-wide text-muted-foreground uppercase"
                    >
                        Equipos del aula
                    </p>
                    <p class="text-lg font-semibold">
                        {{ edicion.aula?.equipos.length ?? 0 }}
                    </p>
                </div>
            </div>

            <div
                class="flex items-center gap-4 rounded-xl border border-sidebar-border bg-card p-5"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300"
                >
                    <Users class="size-5" />
                </span>
                <div>
                    <p
                        class="text-xs tracking-wide text-muted-foreground uppercase"
                    >
                        Matrículas
                    </p>
                    <p class="text-lg font-semibold">
                        {{ resumen.matriculas }}
                    </p>
                </div>
            </div>

            <div
                class="flex items-center gap-4 rounded-xl border border-sidebar-border bg-card p-5"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-lg bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300"
                >
                    <AlertTriangle class="size-5" />
                </span>
                <div>
                    <p
                        class="text-xs tracking-wide text-muted-foreground uppercase"
                    >
                        Incidencias
                    </p>
                    <p class="text-lg font-semibold">
                        {{ resumen.incidencias }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Datos principales -->
        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Profesor -->
            <section
                class="rounded-xl border border-sidebar-border bg-card p-6"
            >
                <h2 class="flex items-center gap-2 font-semibold">
                    <Users class="size-4 text-muted-foreground" />
                    Profesor
                </h2>

                <template v-if="edicion.profesor">
                    <p class="mt-4 text-lg font-medium">
                        {{ edicion.profesor.nombre }}
                    </p>

                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex gap-2">
                            <dt class="w-20 shrink-0 text-muted-foreground">
                                Email
                            </dt>
                            <dd class="min-w-0 break-all">
                                <a
                                    v-if="edicion.profesor.email"
                                    :href="`mailto:${edicion.profesor.email}`"
                                    class="text-primary hover:underline"
                                >
                                    {{ edicion.profesor.email }}
                                </a>
                                <span v-else class="text-muted-foreground">
                                    Sin email
                                </span>
                            </dd>
                        </div>

                        <div class="flex gap-2">
                            <dt class="w-20 shrink-0 text-muted-foreground">
                                Teléfono
                            </dt>
                            <dd>
                                <a
                                    v-if="edicion.profesor.telefono"
                                    :href="`tel:${edicion.profesor.telefono}`"
                                    class="hover:underline"
                                >
                                    {{ edicion.profesor.telefono }}
                                </a>
                                <span v-else class="text-muted-foreground">
                                    Sin teléfono
                                </span>
                            </dd>
                        </div>

                        <div
                            v-if="edicion.profesor.observaciones"
                            class="flex gap-2"
                        >
                            <dt class="w-20 shrink-0 text-muted-foreground">
                                Notas
                            </dt>
                            <dd class="text-muted-foreground">
                                {{ edicion.profesor.observaciones }}
                            </dd>
                        </div>
                    </dl>
                </template>

                <p v-else class="mt-4 text-sm text-muted-foreground">
                    Esta edición todavía no tiene profesor asignado.
                </p>
            </section>

            <!-- Aula -->
            <section
                class="rounded-xl border border-sidebar-border bg-card p-6"
            >
                <h2 class="flex items-center gap-2 font-semibold">
                    <DoorOpen class="size-4 text-muted-foreground" />
                    Aula
                </h2>

                <template v-if="edicion.aula">
                    <p class="mt-4 text-lg font-medium">
                        Aula {{ edicion.aula.num_aula }}
                    </p>

                    <dl class="mt-3 grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <dt class="text-muted-foreground">Planta</dt>
                            <dd>{{ edicion.aula.planta ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted-foreground">Modelo</dt>
                            <dd>{{ edicion.aula.modelo ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted-foreground">
                                Equipos previstos
                            </dt>
                            <dd>{{ edicion.aula.n_equipos }}</dd>
                        </div>
                    </dl>
                </template>

                <p v-else class="mt-4 text-sm text-muted-foreground">
                    Esta edición todavía no tiene aula asignada.
                </p>
            </section>

            <!-- Turno -->
            <section
                class="rounded-xl border border-sidebar-border bg-card p-6"
            >
                <h2 class="flex items-center gap-2 font-semibold">
                    <Clock class="size-4 text-muted-foreground" />
                    Turno y horario
                </h2>

                <template v-if="edicion.turno">
                    <p class="mt-4 text-lg font-medium">
                        {{ edicion.turno.nombre }}
                    </p>
                    <p class="mt-1 font-mono text-sm text-muted-foreground">
                        {{ formatearHora(edicion.turno.h_inicio) }} —
                        {{ formatearHora(edicion.turno.h_fin) }}
                    </p>
                </template>

                <p v-else class="mt-4 text-sm text-muted-foreground">
                    Esta edición todavía no tiene turno asignado.
                </p>
            </section>

            <!-- Fechas -->
            <section
                class="rounded-xl border border-sidebar-border bg-card p-6"
            >
                <h2 class="flex items-center gap-2 font-semibold">
                    <CalendarDays class="size-4 text-muted-foreground" />
                    Fechas
                </h2>

                <dl class="mt-4 grid grid-cols-2 gap-2 text-sm">
                    <div>
                        <dt class="text-muted-foreground">Inicio</dt>
                        <dd class="font-medium">
                            {{ formatearFecha(edicion.f_inicio) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Fin</dt>
                        <dd class="font-medium">
                            {{ formatearFecha(edicion.f_final) }}
                        </dd>
                    </div>
                </dl>
            </section>
        </div>

        <!-- Curso -->
        <section class="rounded-xl border border-sidebar-border bg-card">
            <header class="border-b p-6">
                <h2 class="font-semibold">Curso</h2>
                <p class="text-sm text-muted-foreground">
                    {{ edicion.curso?.nombre_curso ?? 'Sin curso asignado' }}
                </p>

                <dl
                    class="mt-4 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4"
                >
                    <div>
                        <dt class="text-muted-foreground">Código</dt>
                        <dd class="font-mono">
                            {{ edicion.curso?.cod_especialidad ?? '—' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Duración total</dt>
                        <dd>
                            {{
                                edicion.curso?.duracion
                                    ? `${edicion.curso.duracion} h`
                                    : '—'
                            }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Horas prácticas</dt>
                        <dd>
                            {{
                                edicion.curso?.h_practicas
                                    ? `${edicion.curso.h_practicas} h`
                                    : '—'
                            }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Requisitos</dt>
                        <dd class="mt-1 flex flex-wrap gap-1.5">
                            <span
                                class="rounded-full px-2.5 py-0.5 text-xs font-medium"
                                :class="
                                    edicion.curso?.software_pliego
                                        ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300'
                                        : 'bg-muted text-muted-foreground'
                                "
                            >
                                Software del pliego
                            </span>
                            <span
                                class="rounded-full px-2.5 py-0.5 text-xs font-medium"
                                :class="
                                    edicion.curso?.material_pliego
                                        ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300'
                                        : 'bg-muted text-muted-foreground'
                                "
                            >
                                Material del pliego
                            </span>
                        </dd>
                    </div>
                </dl>
            </header>

            <div class="grid gap-6 p-6 lg:grid-cols-2">
                <!-- Software -->
                <div>
                    <h3 class="flex items-center gap-2 text-sm font-semibold">
                        <Monitor class="size-4 text-muted-foreground" />
                        Software
                        <span
                            class="rounded-full bg-muted px-2 py-0.5 text-xs font-medium text-muted-foreground"
                        >
                            {{ edicion.curso?.software.length ?? 0 }}
                        </span>
                    </h3>

                    <ul
                        v-if="edicion.curso?.software.length"
                        class="mt-3 space-y-2"
                    >
                        <li
                            v-for="programa in edicion.curso.software"
                            :key="programa.id"
                            class="flex items-center gap-2 rounded-lg border px-3 py-2 text-sm"
                        >
                            <span
                                class="size-1.5 rounded-full bg-primary"
                            ></span>
                            {{ programa.nombre }}
                        </li>
                    </ul>

                    <p v-else class="mt-3 text-sm text-muted-foreground">
                        No hay software asociado a este curso.
                    </p>
                </div>

                <!-- Materiales -->
                <div>
                    <h3 class="flex items-center gap-2 text-sm font-semibold">
                        <Package class="size-4 text-muted-foreground" />
                        Materiales
                        <span
                            class="rounded-full bg-muted px-2 py-0.5 text-xs font-medium text-muted-foreground"
                        >
                            {{ edicion.curso?.materiales.length ?? 0 }}
                        </span>
                    </h3>

                    <ul
                        v-if="edicion.curso?.materiales.length"
                        class="mt-3 space-y-2"
                    >
                        <li
                            v-for="material in edicion.curso.materiales"
                            :key="material.id"
                            class="flex items-center gap-2 rounded-lg border px-3 py-2 text-sm"
                        >
                            <span
                                class="size-1.5 rounded-full bg-primary"
                            ></span>
                            {{ material.nombre }}
                        </li>
                    </ul>

                    <p v-else class="mt-3 text-sm text-muted-foreground">
                        No hay materiales asociados a este curso.
                    </p>
                </div>
            </div>
        </section>

        <!-- Equipos del aula -->
        <section
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
        >
            <header
                class="flex items-center justify-between gap-3 border-b p-6"
            >
                <div>
                    <h2 class="flex items-center gap-2 font-semibold">
                        <Monitor class="size-4 text-muted-foreground" />
                        Equipos del aula
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        {{
                            edicion.aula
                                ? `Aula ${edicion.aula.num_aula}`
                                : 'Sin aula asignada'
                        }}
                    </p>
                </div>

                <span
                    class="rounded-full bg-muted px-3 py-1 text-sm font-semibold tabular-nums"
                >
                    {{ edicion.aula?.equipos.length ?? 0 }}
                </span>
            </header>

            <div v-if="edicion.aula?.equipos.length" class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-muted/50">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Equipo</th>
                            <th class="px-6 py-3 font-semibold">Puesto</th>
                            <th class="px-6 py-3 font-semibold">Nº de serie</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr
                            v-for="equipo in edicion.aula.equipos"
                            :key="equipo.id"
                            class="hover:bg-muted/30"
                        >
                            <td class="px-6 py-3 font-medium">
                                {{ equipo.n_equipo }}
                            </td>
                            <td class="px-6 py-3">
                                {{ equipo.puesto ?? '—' }}
                            </td>
                            <td class="px-6 py-3 font-mono text-xs">
                                {{ equipo.numero_serie ?? '—' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p v-else class="p-6 text-sm text-muted-foreground">
                No hay equipos registrados en esta aula.
            </p>
        </section>

        <!-- Otras ediciones del mismo curso -->
        <section
            v-if="otrasEdiciones.length"
            class="rounded-xl border border-sidebar-border bg-card p-6"
        >
            <h2 class="font-semibold">Otras ediciones de este curso</h2>
            <p class="text-sm text-muted-foreground">
                {{ otrasEdiciones.length }} edición(es) más del mismo curso.
            </p>

            <ul class="mt-4 divide-y rounded-lg border">
                <li
                    v-for="otra in otrasEdiciones"
                    :key="otra.id"
                    class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 text-sm"
                >
                    <div class="flex items-center gap-3">
                        <span class="font-mono font-medium">
                            {{ otra.num_curso }}
                        </span>
                        <span class="text-muted-foreground">
                            {{ formatearFecha(otra.f_inicio) }} —
                            {{ formatearFecha(otra.f_final) }}
                        </span>
                    </div>

                    <Link
                        :href="`/ediciones/${otra.id}`"
                        class="font-medium text-primary hover:underline"
                    >
                        Ver edición
                    </Link>
                </li>
            </ul>
        </section>
    </div>
</template>
