<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { EllipsisVertical, Eye, Pencil } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { usePermisos } from '@/composables/usePermisos';

const { puedeEscribir } = usePermisos();

interface Curso {
    id: number;
    cod_especialidad: string;
    nombre_curso: string;
}

interface Profesor {
    id: number;
    nombre: string;
}

interface Aula {
    id: number;
    num_aula: string;
}

interface Turno {
    id: number;
    nombre: string;
}

interface Edicion {
    id: number;
    curso_id: number;
    num_curso: string;
    num_ediciones: number | null;
    profesor_id: number | null;
    aula_id: number | null;
    turno_id: number | null;
    usuario_id: number | null;
    f_inicio: string | null;
    f_final: string | null;
    curso: Curso | null;
    profesor: Profesor | null;
    aula: Aula | null;
    turno: Turno | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginatedEdiciones {
    data: Edicion[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    total: number;
}

const props = defineProps<{
    ediciones: PaginatedEdiciones;
    // Ediciones cuya fecha de fin cae en el mes actual (sin paginar).
    finalizanEsteMes?: Edicion[];
    filters: {
        search?: string;
    };
}>();

/* ───────── Buscador ───────── */
const search = ref(props.filters.search ?? '');

let searchTimeout: ReturnType<typeof setTimeout>;

watch(search, (value) => {
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        router.get(
            '/ediciones',
            { search: value },
            {
                preserveState: true,
                replace: true,
            },
        );
    }, 350);
});

/* ───────── Fechas ───────── */
function aISO(d: Date) {
    const mes = String(d.getMonth() + 1).padStart(2, '0');
    const dia = String(d.getDate()).padStart(2, '0');

    return `${d.getFullYear()}-${mes}-${dia}`;
}

const hoy = aISO(new Date());

function diasEntre(desde: string, hasta: string) {
    const a = new Date(`${desde}T00:00:00`).getTime();
    const b = new Date(`${hasta}T00:00:00`).getTime();

    return Math.round((b - a) / 86_400_000);
}

function formatearFecha(fecha: string | null) {
    if (!fecha) {
        return '-';
    }

    return fecha.slice(0, 10).split('-').reverse().join('/');
}

/* ───────── Estado de cada edición ───────── */
type Estado = 'en_curso' | 'finalizado' | 'pendiente' | 'sin_fechas';

const ESTADOS: Record<
    Estado,
    { label: string; fila: string; borde: string; badge: string; punto: string }
> = {
    en_curso: {
        label: 'En marcha',
        fila: 'bg-green-50/70 hover:bg-green-100/70 dark:bg-green-950/25 dark:hover:bg-green-950/40',
        borde: 'border-l-green-500',
        badge: 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300',
        punto: 'bg-green-500',
    },
    finalizado: {
        label: 'Finalizado',
        fila: 'bg-red-50/70 hover:bg-red-100/70 dark:bg-red-950/25 dark:hover:bg-red-950/40',
        borde: 'border-l-red-500',
        badge: 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300',
        punto: 'bg-red-500',
    },
    pendiente: {
        label: 'Por iniciar',
        fila: 'bg-amber-50/80 hover:bg-amber-100/70 dark:bg-amber-950/25 dark:hover:bg-amber-950/40',
        borde: 'border-l-amber-500',
        badge: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300',
        punto: 'bg-amber-500',
    },
    sin_fechas: {
        label: 'Sin fechas',
        fila: 'hover:bg-muted/30',
        borde: 'border-l-transparent',
        badge: 'bg-muted text-muted-foreground',
        punto: 'bg-muted-foreground/50',
    },
};

function estadoDe(edicion: Edicion): Estado {
    const inicio = edicion.f_inicio?.slice(0, 10) ?? null;
    const fin = edicion.f_final?.slice(0, 10) ?? null;

    if (fin && fin < hoy) {
        return 'finalizado';
    }

    if (inicio && inicio > hoy) {
        return 'pendiente';
    }

    return inicio ? 'en_curso' : 'sin_fechas';
}

function textoPlazo(edicion: Edicion) {
    const estado = estadoDe(edicion);
    const inicio = edicion.f_inicio?.slice(0, 10);
    const fin = edicion.f_final?.slice(0, 10);

    if (estado === 'pendiente' && inicio) {
        const n = diasEntre(hoy, inicio);

        return n === 1 ? 'Empieza mañana' : `Empieza en ${n} días`;
    }

    if (estado === 'finalizado' && fin) {
        const n = diasEntre(fin, hoy);

        return n === 1 ? 'Finalizó ayer' : `Finalizó hace ${n} días`;
    }

    if (estado === 'en_curso' && fin) {
        const n = diasEntre(hoy, fin);

        if (n === 0) {
            return 'Termina hoy';
        }

        return n === 1 ? 'Termina mañana' : `Termina en ${n} días`;
    }

    return '';
}

/* ───────── Desplegable: finalizan este mes ───────── */
const abierto = ref(false);
const mesActual = new Date().toLocaleDateString('es-ES', { month: 'long' });
const finalizan = computed(() => props.finalizanEsteMes ?? []);

const resumenMes = computed(() => {
    const n = finalizan.value.length;

    if (n === 0) {
        return 'Ningún curso termina este mes.';
    }

    const ya = finalizan.value.filter(
        (e) => estadoDe(e) === 'finalizado',
    ).length;
    const base = `${n} ${n === 1 ? 'curso termina' : 'cursos terminan'} este mes`;

    if (ya === 0) {
        return `${base}.`;
    }

    return `${base}, ${ya} ${ya === 1 ? 'ya ha terminado' : 'ya han terminado'}.`;
});

/* ───────── Navegación al detalle ───────── */
function verEdicion(edicion: Edicion) {
    router.visit(`/ediciones/${edicion.id}`);
}
</script>

<template>
    <Head title="Ediciones" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Cabecera -->
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Ediciones</h1>
                <p class="text-sm text-muted-foreground">
                    Gestiona las ediciones de los cursos del centro.
                </p>
            </div>

            <Link
                v-if="puedeEscribir('ediciones')"
                href="/ediciones/create"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90"
            >
                + Nueva edición
            </Link>
        </div>

        <!-- Desplegable: cursos que finalizan este mes -->
        <section class="rounded-xl border border-sidebar-border bg-card">
            <button
                type="button"
                class="flex w-full items-center justify-between gap-3 rounded-xl p-4 text-left focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                :aria-expanded="abierto"
                aria-controls="finalizan-mes"
                @click="abierto = !abierto"
            >
                <div class="flex items-center gap-3">
                    <span
                        class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300"
                    >
                        <svg
                            viewBox="0 0 20 20"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="size-5"
                            aria-hidden="true"
                        >
                            <rect x="3" y="4.5" width="14" height="12" rx="2" />
                            <path d="M3 8.5h14M7 3v3M13 3v3" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="font-semibold">
                            Finalizan en {{ mesActual }}
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            {{ resumenMes }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span
                        class="rounded-full bg-muted px-2.5 py-0.5 text-sm font-semibold tabular-nums"
                    >
                        {{ finalizan.length }}
                    </span>
                    <svg
                        viewBox="0 0 20 20"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="size-5 text-muted-foreground transition-transform"
                        :class="{ 'rotate-180': abierto }"
                        aria-hidden="true"
                    >
                        <path d="m5 8 5 5 5-5" />
                    </svg>
                </div>
            </button>

            <ul v-show="abierto" id="finalizan-mes" class="divide-y border-t">
                <li
                    v-for="edicion in finalizan"
                    :key="edicion.id"
                    class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-3"
                >
                    <div class="min-w-0">
                        <p class="font-medium">
                            {{ edicion.curso?.nombre_curso ?? '-' }}
                        </p>
                        <p class="text-sm text-muted-foreground">
                            Curso {{ edicion.num_curso }}, aula
                            {{ edicion.aula?.num_aula ?? '-' }},
                            {{ edicion.profesor?.nombre ?? 'sin profesor' }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 text-sm">
                        <span class="text-muted-foreground">
                            Termina el {{ formatearFecha(edicion.f_final) }}
                        </span>
                        <span
                            class="rounded-full px-2.5 py-0.5 text-xs font-medium"
                            :class="ESTADOS[estadoDe(edicion)].badge"
                        >
                            {{ ESTADOS[estadoDe(edicion)].label }}
                        </span>

                        <DropdownMenu>
                            <DropdownMenuTrigger as-child>
                                <button
                                    type="button"
                                    class="inline-flex size-8 items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground"
                                    :title="`Acciones de ${edicion.num_curso}`"
                                >
                                    <EllipsisVertical class="size-4" />
                                    <span class="sr-only">
                                        Acciones de {{ edicion.num_curso }}
                                    </span>
                                </button>
                            </DropdownMenuTrigger>

                            <DropdownMenuContent align="end" class="w-40">
                                <DropdownMenuItem as-child>
                                    <Link
                                        :href="`/ediciones/${edicion.id}`"
                                        class="cursor-pointer"
                                    >
                                        <Eye class="size-4" />
                                        Ver
                                    </Link>
                                </DropdownMenuItem>

                                <DropdownMenuItem as-child>
                                    <Link
                                        :href="`/ediciones/${edicion.id}/edit`"
                                        class="cursor-pointer"
                                    >
                                        <Pencil class="size-4" />
                                        Editar
                                    </Link>
                                </DropdownMenuItem>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </div>
                </li>

                <li
                    v-if="finalizan.length === 0"
                    class="px-4 py-6 text-center text-sm text-muted-foreground"
                >
                    No hay cursos con fecha de fin este mes.
                </li>
            </ul>
        </section>

        <!-- Buscador y leyenda -->
        <div class="rounded-xl border border-sidebar-border bg-card p-4">
            <div
                class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h2 class="font-semibold">Listado de ediciones</h2>
                    <p class="text-sm text-muted-foreground">
                        {{ ediciones.total }} ediciones registradas
                    </p>
                </div>

                <input
                    v-model="search"
                    type="search"
                    placeholder="Buscar por curso o nº de curso..."
                    class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring sm:max-w-sm"
                />
            </div>

            <ul
                class="mt-4 flex flex-wrap gap-x-5 gap-y-1 border-t pt-3 text-sm text-muted-foreground"
            >
                <li
                    v-for="estado in [
                        'en_curso',
                        'pendiente',
                        'finalizado',
                    ] as Estado[]"
                    :key="estado"
                    class="flex items-center gap-2"
                >
                    <span
                        class="size-2.5 rounded-full"
                        :class="ESTADOS[estado].punto"
                    ></span>
                    {{ ESTADOS[estado].label }}
                </li>
            </ul>
        </div>

        <!-- Tabla -->
        <div
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
        >
            <div class="overflow-x-auto">
                <table
                    class="w-full min-w-[980px] table-fixed text-left text-sm"
                >
                    <colgroup>
                        <col class="w-[8%]" />
                        <col class="w-[22%]" />
                        <col class="w-[7%]" />
                        <col class="w-[14%]" />
                        <col class="w-[6%]" />
                        <col class="w-[8%]" />
                        <col class="w-[8%]" />
                        <col class="w-[8%]" />
                        <col class="w-[12%]" />
                        <col class="w-[7%]" />
                    </colgroup>

                    <thead class="border-b bg-muted/50">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Nº curso</th>
                            <th class="px-5 py-3 font-semibold">Curso</th>
                            <th class="px-5 py-3 font-semibold">Nº edición</th>
                            <th class="px-5 py-3 font-semibold">Profesor</th>
                            <th class="px-5 py-3 font-semibold">Aula</th>
                            <th class="px-5 py-3 font-semibold">Turno</th>
                            <th class="px-5 py-3 font-semibold">Inicio</th>
                            <th class="px-5 py-3 font-semibold">Fin</th>
                            <th class="px-5 py-3 font-semibold">Estado</th>
                            <th class="px-5 py-3 text-right font-semibold">
                                Acciones
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        <tr
                            v-for="edicion in ediciones.data"
                            :key="edicion.id"
                            class="cursor-pointer"
                            :class="ESTADOS[estadoDe(edicion)].fila"
                            @click="verEdicion(edicion)"
                        >
                            <td
                                class="border-l-4 px-5 py-4 font-medium whitespace-nowrap"
                                :class="ESTADOS[estadoDe(edicion)].borde"
                            >
                                {{ edicion.num_curso }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="line-clamp-2 break-words"
                                    :title="edicion.curso?.nombre_curso ?? '-'"
                                >
                                    {{ edicion.curso?.nombre_curso ?? '-' }}
                                </span>
                                <span
                                    v-if="edicion.curso?.cod_especialidad"
                                    class="block truncate text-xs text-muted-foreground"
                                >
                                    {{ edicion.curso.cod_especialidad }}
                                </span>
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ edicion.num_ediciones ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="line-clamp-2 break-words"
                                    :title="edicion.profesor?.nombre ?? '-'"
                                >
                                    {{ edicion.profesor?.nombre ?? '-' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                {{ edicion.aula?.num_aula ?? '-' }}
                            </td>

                            <td class="truncate px-5 py-4 whitespace-nowrap">
                                {{ edicion.turno?.nombre ?? '-' }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ formatearFecha(edicion.f_inicio) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ formatearFecha(edicion.f_final) }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="ESTADOS[estadoDe(edicion)].badge"
                                >
                                    {{ ESTADOS[estadoDe(edicion)].label }}
                                </span>
                                <span
                                    v-if="textoPlazo(edicion)"
                                    class="mt-1 block text-xs text-muted-foreground"
                                >
                                    {{ textoPlazo(edicion) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <DropdownMenu>
                                    <DropdownMenuTrigger as-child>
                                        <button
                                            type="button"
                                            class="inline-flex size-8 items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground"
                                            :title="`Acciones de ${edicion.num_curso}`"
                                            @click.stop
                                        >
                                            <EllipsisVertical class="size-4" />
                                            <span class="sr-only">
                                                Acciones de
                                                {{ edicion.num_curso }}
                                            </span>
                                        </button>
                                    </DropdownMenuTrigger>

                                    <DropdownMenuContent
                                        align="end"
                                        class="w-40"
                                    >
                                        <DropdownMenuItem as-child>
                                            <Link
                                                :href="`/ediciones/${edicion.id}`"
                                                class="cursor-pointer"
                                            >
                                                <Eye class="size-4" />
                                                Ver
                                            </Link>
                                        </DropdownMenuItem>

                                        <DropdownMenuItem
                                            v-if="puedeEscribir('ediciones')"
                                            as-child
                                        >
                                            <Link
                                                :href="`/ediciones/${edicion.id}/edit`"
                                                class="cursor-pointer"
                                            >
                                                <Pencil class="size-4" />
                                                Editar
                                            </Link>
                                        </DropdownMenuItem>
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </td>
                        </tr>

                        <tr v-if="ediciones.data.length === 0">
                            <td colspan="10" class="px-5 py-12 text-center">
                                <p class="font-medium">
                                    No hay ediciones registradas
                                </p>
                                <p class="mt-1 text-muted-foreground">
                                    Prueba a cambiar la búsqueda.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div
                class="flex flex-wrap items-center justify-between gap-3 border-t p-4"
            >
                <p class="text-sm text-muted-foreground">
                    Página {{ ediciones.current_page }} de
                    {{ ediciones.last_page }}
                </p>

                <div class="flex flex-wrap gap-1">
                    <template
                        v-for="(link, index) in ediciones.links"
                        :key="index"
                    >
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            preserve-scroll
                            class="rounded-md border px-3 py-1.5 text-sm"
                            :class="
                                link.active
                                    ? 'bg-primary text-primary-foreground'
                                    : 'hover:bg-muted'
                            "
                        >
                            <span v-html="link.label"></span>
                        </Link>

                        <span
                            v-else
                            class="rounded-md border px-3 py-1.5 text-sm opacity-40"
                        >
                            <span v-html="link.label"></span>
                        </span>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
