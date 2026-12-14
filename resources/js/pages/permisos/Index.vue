<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface Rol {
    id: number;
    nombre: string;
    permisos: string[];
}

interface Permiso {
    id_codigo: string;
    nombre: string;
    modulo: string | null;
}

const props = defineProps<{
    roles: Rol[];
    permisos: Permiso[];
}>();

const etiquetasModulo: Record<string, string> = {
    cursos: 'Cursos',
    ediciones: 'Ediciones',
    profesores: 'Profesores',
    aulas: 'Aulas',
    turnos: 'Turnos',
    pliego: 'Software y materiales',
};

const modulos = computed(() => {
    const agrupados = new Map<string, Permiso[]>();

    for (const permiso of props.permisos) {
        const modulo = permiso.modulo ?? 'general';
        const lista = agrupados.get(modulo) ?? [];
        lista.push(permiso);
        agrupados.set(modulo, lista);
    }

    return Array.from(agrupados, ([modulo, permisos]) => ({
        modulo,
        etiqueta: etiquetasModulo[modulo] ?? modulo,
        permisos,
    }));
});

const seleccion = ref<Record<number, string[]>>(
    Object.fromEntries(
        props.roles.map((rol) => [rol.id, [...rol.permisos]]),
    ) as Record<number, string[]>,
);

function tiene(rolId: number, codigo: string): boolean {
    return seleccion.value[rolId]?.includes(codigo) ?? false;
}

function alternar(rolId: number, permiso: Permiso) {
    const lista = new Set(seleccion.value[rolId] ?? []);
    const esEscritura = permiso.id_codigo.endsWith('.escritura');

    if (lista.has(permiso.id_codigo)) {
        lista.delete(permiso.id_codigo);

        if (!esEscritura) {
            lista.delete(permiso.id_codigo.replace('.lectura', '.escritura'));
        }
    } else {
        lista.add(permiso.id_codigo);

        if (esEscritura) {
            lista.add(permiso.id_codigo.replace('.escritura', '.lectura'));
        }
    }

    seleccion.value[rolId] = [...lista];
}

const guardando = ref(false);

function guardar() {
    router.put(
        '/permisos',
        { roles: seleccion.value },
        {
            preserveScroll: true,
            onStart: () => {
                guardando.value = true;
            },
            onFinish: () => {
                guardando.value = false;
            },
        },
    );
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Permisos',
                href: '/permisos',
            },
        ],
    },
});
</script>

<template>
    <Head title="Permisos" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Permisos</h1>
                <p class="text-sm text-muted-foreground">
                    Define qué puede leer y escribir cada rol. La escritura
                    incluye siempre la lectura del mismo módulo.
                </p>
            </div>

            <button
                type="button"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground hover:opacity-90 disabled:opacity-50"
                :disabled="guardando"
                @click="guardar"
            >
                {{ guardando ? 'Guardando...' : 'Guardar cambios' }}
            </button>
        </div>

        <div
            class="overflow-x-auto rounded-xl border border-sidebar-border bg-card"
        >
            <table class="w-full text-left text-sm">
                <thead class="border-b bg-muted/50">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Módulo</th>
                        <th class="px-5 py-3 font-semibold">Permiso</th>
                        <th
                            v-for="rol in roles"
                            :key="rol.id"
                            class="px-5 py-3 text-center font-semibold capitalize"
                        >
                            {{ rol.nombre.replace('_', ' ') }}
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    <template v-for="grupo in modulos" :key="grupo.modulo">
                        <tr
                            v-for="(permiso, index) in grupo.permisos"
                            :key="permiso.id_codigo"
                            class="hover:bg-muted/20"
                        >
                            <td
                                v-if="index === 0"
                                :rowspan="grupo.permisos.length"
                                class="px-5 py-4 align-top font-medium whitespace-nowrap"
                            >
                                {{ grupo.etiqueta }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ permiso.nombre }}
                            </td>
                            <td
                                v-for="rol in roles"
                                :key="rol.id"
                                class="px-5 py-4 text-center"
                            >
                                <input
                                    v-if="rol.nombre === 'super_admin'"
                                    type="checkbox"
                                    class="size-4 accent-primary"
                                    checked
                                    disabled
                                />
                                <input
                                    v-else
                                    type="checkbox"
                                    class="size-4 accent-primary"
                                    :checked="tiene(rol.id, permiso.id_codigo)"
                                    @change="alternar(rol.id, permiso)"
                                />
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <p class="text-sm text-muted-foreground">
            El rol <strong>super_admin</strong> siempre tiene todos los permisos
            y no se puede modificar. Los cambios se aplican al siguiente inicio
            de sesión o navegación del usuario.
        </p>
    </div>
</template>
