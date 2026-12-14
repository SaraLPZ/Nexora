<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { usePermisos } from '@/composables/usePermisos';

const { puedeEscribir } = usePermisos();

interface Aula {
    id: number;
    num_aula: string;
    planta: string | null;
    n_equipos: number;
    modelo: string | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginatedAulas {
    data: Aula[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    total: number;
}

const props = defineProps<{
    aulas: PaginatedAulas;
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
            '/aulas',
            { search: value },
            {
                preserveState: true,
                replace: true,
            },
        );
    }, 350);
});

function eliminarAula(aula: Aula) {
    if (confirm(`¿Quieres eliminar el aula ${aula.num_aula}?`)) {
        router.delete(`/aulas/${aula.id}`);
    }
}
</script>

<template>
    <Head title="Aulas" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Cabecera -->
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Aulas</h1>
                <p class="text-sm text-muted-foreground">
                    Gestiona las aulas y sus equipos del centro.
                </p>
            </div>

            <Link
                v-if="puedeEscribir('aulas')"
                href="/aulas/create"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground hover:opacity-90"
            >
                + Nueva aula
            </Link>
        </div>

        <!-- Buscador -->
        <div class="rounded-xl border border-sidebar-border bg-card p-4">
            <div
                class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h2 class="font-semibold">Listado de aulas</h2>
                    <p class="text-sm text-muted-foreground">
                        {{ aulas.total }} aulas registradas
                    </p>
                </div>

                <input
                    v-model="search"
                    type="search"
                    placeholder="Buscar por número, planta o modelo..."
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
                            <th class="px-5 py-3 font-semibold">Nº aula</th>
                            <th class="px-5 py-3 font-semibold">Planta</th>
                            <th class="px-5 py-3 font-semibold">Equipos</th>
                            <th class="px-5 py-3 font-semibold">Modelo</th>
                            <th class="px-5 py-3 text-right font-semibold">
                                Acciones
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        <tr
                            v-for="aula in aulas.data"
                            :key="aula.id"
                            class="hover:bg-muted/30"
                        >
                            <td class="px-5 py-4 font-medium whitespace-nowrap">
                                {{ aula.num_aula }}
                            </td>

                            <td class="px-5 py-4">
                                {{ aula.planta ?? '-' }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ aula.n_equipos }}
                            </td>

                            <td class="px-5 py-4">
                                {{ aula.modelo ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="flex justify-end gap-3">
                                    <Link
                                        v-if="puedeEscribir('aulas')"
                                        :href="`/aulas/${aula.id}/edit`"
                                        class="font-medium text-primary hover:underline"
                                    >
                                        Editar
                                    </Link>

                                    <button
                                        v-if="puedeEscribir('aulas')"
                                        @click="eliminarAula(aula)"
                                        class="font-medium text-destructive hover:underline"
                                    >
                                        Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="aulas.data.length === 0">
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="font-medium">
                                    No hay aulas registradas
                                </p>
                                <p class="mt-1 text-muted-foreground">
                                    Prueba a cambiar la búsqueda o crea un aula
                                    nueva.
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
                    Página {{ aulas.current_page }} de {{ aulas.last_page }}
                </p>

                <div class="flex flex-wrap gap-1">
                    <template v-for="(link, index) in aulas.links" :key="index">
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
