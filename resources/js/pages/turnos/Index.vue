<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { usePermisos } from '@/composables/usePermisos';

const { puedeEscribir } = usePermisos();

interface Turno {
    id: number;
    nombre: string;
    h_inicio: string;
    h_fin: string;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginatedTurnos {
    data: Turno[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    total: number;
}

const props = defineProps<{
    turnos: PaginatedTurnos;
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
            '/turnos',
            { search: value },
            {
                preserveState: true,
                replace: true,
            },
        );
    }, 350);
});

function eliminarTurno(turno: Turno) {
    if (confirm(`¿Quieres eliminar el turno ${turno.nombre}?`)) {
        router.delete(`/turnos/${turno.id}`);
    }
}

function formatearHora(hora: string) {
    return hora.slice(0, 5);
}
</script>

<template>
    <Head title="Turnos" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Cabecera -->
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Turnos</h1>
                <p class="text-sm text-muted-foreground">
                    Gestiona los turnos horarios del centro.
                </p>
            </div>

            <Link
                v-if="puedeEscribir('turnos')"
                href="/turnos/create"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground hover:opacity-90"
            >
                + Nuevo turno
            </Link>
        </div>

        <!-- Buscador -->
        <div class="rounded-xl border border-sidebar-border bg-card p-4">
            <div
                class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h2 class="font-semibold">Listado de turnos</h2>
                    <p class="text-sm text-muted-foreground">
                        {{ turnos.total }} turnos registrados
                    </p>
                </div>

                <input
                    v-model="search"
                    type="search"
                    placeholder="Buscar por nombre..."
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
                            <th class="px-5 py-3 font-semibold">Hora inicio</th>
                            <th class="px-5 py-3 font-semibold">Hora fin</th>
                            <th class="px-5 py-3 text-right font-semibold">
                                Acciones
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        <tr
                            v-for="turno in turnos.data"
                            :key="turno.id"
                            class="hover:bg-muted/30"
                        >
                            <td class="px-5 py-4 font-medium">
                                {{ turno.nombre }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ formatearHora(turno.h_inicio) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ formatearHora(turno.h_fin) }}
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="flex justify-end gap-3">
                                    <Link
                                        v-if="puedeEscribir('turnos')"
                                        :href="`/turnos/${turno.id}/edit`"
                                        class="font-medium text-primary hover:underline"
                                    >
                                        Editar
                                    </Link>

                                    <button
                                        v-if="puedeEscribir('turnos')"
                                        @click="eliminarTurno(turno)"
                                        class="font-medium text-destructive hover:underline"
                                    >
                                        Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="turnos.data.length === 0">
                            <td colspan="4" class="px-5 py-12 text-center">
                                <p class="font-medium">
                                    No hay turnos registrados
                                </p>
                                <p class="mt-1 text-muted-foreground">
                                    Prueba a cambiar la búsqueda o crea un turno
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
                    Página {{ turnos.current_page }} de {{ turnos.last_page }}
                </p>

                <div class="flex flex-wrap gap-1">
                    <template
                        v-for="(link, index) in turnos.links"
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
