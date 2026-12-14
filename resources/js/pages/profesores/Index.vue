<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { usePermisos } from '@/composables/usePermisos';

const { puedeEscribir } = usePermisos();

interface Profesor {
    id: number;
    nombre: string;
    email: string | null;
    telefono: string | null;
    observaciones: string | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginatedProfesores {
    data: Profesor[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    total: number;
}

const props = defineProps<{
    profesores: PaginatedProfesores;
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
            '/profesores',
            { search: value },
            {
                preserveState: true,
                replace: true,
            },
        );
    }, 350);
});

function eliminarProfesor(profesor: Profesor) {
    if (confirm(`¿Quieres eliminar el profesor ${profesor.nombre}?`)) {
        router.delete(`/profesores/${profesor.id}`);
    }
}
</script>

<template>
    <Head title="Profesores" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Cabecera -->
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Profesores</h1>
                <p class="text-sm text-muted-foreground">
                    Gestiona el profesorado del centro.
                </p>
            </div>

            <Link
                v-if="puedeEscribir('profesores')"
                href="/profesores/create"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground hover:opacity-90"
            >
                + Nuevo profesor
            </Link>
        </div>

        <!-- Buscador -->
        <div class="rounded-xl border border-sidebar-border bg-card p-4">
            <div
                class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h2 class="font-semibold">Listado de profesores</h2>
                    <p class="text-sm text-muted-foreground">
                        {{ profesores.total }} profesores registrados
                    </p>
                </div>

                <input
                    v-model="search"
                    type="search"
                    placeholder="Buscar por nombre, email o teléfono..."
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
                            <th class="px-5 py-3 font-semibold">Nombre</th>
                            <th class="px-5 py-3 font-semibold">Email</th>
                            <th class="px-5 py-3 font-semibold">Teléfono</th>
                            <th class="px-5 py-3 text-right font-semibold">
                                Acciones
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        <tr
                            v-for="profesor in profesores.data"
                            :key="profesor.id"
                            class="hover:bg-muted/30"
                        >
                            <td class="px-5 py-4 font-medium">
                                {{ profesor.nombre }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ profesor.email ?? '-' }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ profesor.telefono ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="flex justify-end gap-3">
                                    <Link
                                        v-if="puedeEscribir('profesores')"
                                        :href="`/profesores/${profesor.id}/edit`"
                                        class="font-medium text-primary hover:underline"
                                    >
                                        Editar
                                    </Link>

                                    <button
                                        v-if="puedeEscribir('profesores')"
                                        @click="eliminarProfesor(profesor)"
                                        class="font-medium text-destructive hover:underline"
                                    >
                                        Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="profesores.data.length === 0">
                            <td colspan="4" class="px-5 py-12 text-center">
                                <p class="font-medium">
                                    No hay profesores registrados
                                </p>
                                <p class="mt-1 text-muted-foreground">
                                    Prueba a cambiar la búsqueda o crea un
                                    profesor nuevo.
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
                    Página {{ profesores.current_page }} de
                    {{ profesores.last_page }}
                </p>

                <div class="flex flex-wrap gap-1">
                    <template
                        v-for="(link, index) in profesores.links"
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
