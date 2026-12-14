<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { EllipsisVertical, Eye, Pencil, Trash2 } from '@lucide/vue';
import { ref, watch } from 'vue';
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
    duracion: number | null;
    h_practicas: number | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginatedCursos {
    data: Curso[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    total: number;
}

const props = defineProps<{
    cursos: PaginatedCursos;
    filters: {
        search?: string;
    };
}>();

const search = ref(props.filters.search ?? '');

let searchTimeout: ReturnType<typeof setTimeout>;

watch(search, (value) => {
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        router.get(
            '/cursos',
            { search: value },
            {
                preserveState: true,
                replace: true,
            },
        );
    }, 350);
});

function eliminarCurso(curso: Curso) {
    if (confirm(`¿Quieres eliminar el curso ${curso.nombre_curso}?`)) {
        router.delete(`/cursos/${curso.id}`);
    }
}

function verCurso(curso: Curso) {
    router.visit(`/cursos/${curso.id}`);
}
</script>

<template>
    <Head title="Cursos" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Cabecera -->
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Cursos</h1>
                <p class="text-sm text-muted-foreground">
                    Gestiona las especialidades formativas del centro.
                </p>
            </div>

            <Link
                v-if="puedeEscribir('cursos')"
                href="/cursos/create"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground hover:opacity-90"
            >
                + Nuevo curso
            </Link>
        </div>

        <!-- Buscador -->
        <div class="rounded-xl border border-sidebar-border bg-card p-4">
            <div
                class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h2 class="font-semibold">Listado de cursos</h2>
                    <p class="text-sm text-muted-foreground">
                        {{ cursos.total }} cursos registrados
                    </p>
                </div>

                <input
                    v-model="search"
                    type="search"
                    placeholder="Buscar por nombre o código..."
                    class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring sm:max-w-sm"
                />
            </div>
        </div>

        <!-- Tabla -->
        <div
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
        >
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-muted/50">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Código</th>
                            <th class="px-5 py-3 font-semibold">
                                Nombre del curso
                            </th>
                            <th class="px-5 py-3 font-semibold">Duración</th>
                            <th class="px-5 py-3 font-semibold">
                                Horas prácticas
                            </th>
                            <th class="px-5 py-3 text-right font-semibold">
                                Acciones
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        <tr
                            v-for="curso in cursos.data"
                            :key="curso.id"
                            class="cursor-pointer hover:bg-muted/30"
                            @click="verCurso(curso)"
                        >
                            <td class="px-5 py-4 font-medium whitespace-nowrap">
                                {{ curso.cod_especialidad }}
                            </td>

                            <td class="px-5 py-4">
                                {{ curso.nombre_curso }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ curso.duracion ?? '-' }} h
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ curso.h_practicas ?? '-' }} h
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <DropdownMenu>
                                    <DropdownMenuTrigger as-child>
                                        <button
                                            type="button"
                                            class="inline-flex size-8 items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground"
                                            :title="`Acciones de ${curso.nombre_curso}`"
                                            @click.stop
                                        >
                                            <EllipsisVertical class="size-4" />
                                            <span class="sr-only">
                                                Acciones de
                                                {{ curso.nombre_curso }}
                                            </span>
                                        </button>
                                    </DropdownMenuTrigger>

                                    <DropdownMenuContent
                                        align="end"
                                        class="w-40"
                                    >
                                        <DropdownMenuItem as-child>
                                            <Link
                                                :href="`/cursos/${curso.id}`"
                                                class="cursor-pointer"
                                            >
                                                <Eye class="size-4" />
                                                Ver
                                            </Link>
                                        </DropdownMenuItem>

                                        <DropdownMenuItem
                                            v-if="puedeEscribir('cursos')"
                                            as-child
                                        >
                                            <Link
                                                :href="`/cursos/${curso.id}/edit`"
                                                class="cursor-pointer"
                                            >
                                                <Pencil class="size-4" />
                                                Editar
                                            </Link>
                                        </DropdownMenuItem>

                                        <DropdownMenuItem
                                            v-if="puedeEscribir('cursos')"
                                            variant="destructive"
                                            @select="eliminarCurso(curso)"
                                        >
                                            <Trash2 class="size-4" />
                                            Eliminar
                                        </DropdownMenuItem>
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </td>
                        </tr>

                        <tr v-if="cursos.data.length === 0">
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="font-medium">
                                    No hay cursos registrados
                                </p>
                                <p class="mt-1 text-muted-foreground">
                                    Prueba a cambiar la búsqueda o crea un curso
                                    nuevo.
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
                    Página {{ cursos.current_page }} de {{ cursos.last_page }}
                </p>

                <div class="flex flex-wrap gap-1">
                    <template
                        v-for="(link, index) in cursos.links"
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
