<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    CheckCircle2,
    Monitor,
    Package,
    Plus,
    Search,
    Trash2,
} from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import { Button } from '@/components/ui/button';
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
    software_pliego: boolean;
    material_pliego: boolean;
    software: Item[];
    materiales: Item[];
}

const props = defineProps<{
    cursos: Curso[];
    software: Item[];
    materiales: Item[];
    filters: {
        curso: number | null;
    };
}>();

/* ───────── Selección de curso ───────── */
const selectedId = ref<number | null>(
    props.filters.curso ?? props.cursos[0]?.id ?? null,
);
const busqueda = ref('');

const cursosFiltrados = computed(() => {
    const q = busqueda.value.trim().toLowerCase();

    if (!q) {
        return props.cursos;
    }

    return props.cursos.filter(
        (curso) =>
            curso.nombre_curso.toLowerCase().includes(q) ||
            curso.cod_especialidad.toLowerCase().includes(q),
    );
});

const cursoSeleccionado = computed(
    () => props.cursos.find((curso) => curso.id === selectedId.value) ?? null,
);

/* ───────── Pliego del curso ───────── */
const form = useForm({
    software_pliego: false,
    material_pliego: false,
    software_ids: [] as number[],
    material_ids: [] as number[],
});

function cargarFormulario(curso: Curso | null) {
    if (!curso) {
        return;
    }

    form.software_pliego = curso.software_pliego;
    form.material_pliego = curso.material_pliego;
    form.software_ids = curso.software.map((item) => item.id);
    form.material_ids = curso.materiales.map((item) => item.id);
    form.defaults({
        software_pliego: curso.software_pliego,
        material_pliego: curso.material_pliego,
        software_ids: [...form.software_ids],
        material_ids: [...form.material_ids],
    });
    form.clearErrors();
}

watch(
    selectedId,
    () => {
        cargarFormulario(cursoSeleccionado.value);
    },
    { immediate: true },
);

function seleccionar(curso: Curso) {
    selectedId.value = curso.id;
}

function guardar() {
    if (!selectedId.value) {
        return;
    }

    form.put(`/cursos/${selectedId.value}/pliego`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => form.defaults(),
    });
}

/* ───────── Catálogo de software ───────── */
const softwareForm = useForm({ nombre: '' });

function agregarSoftware() {
    softwareForm.post('/software', {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => softwareForm.reset(),
    });
}

function borrarSoftware(item: Item) {
    if (!confirm(`¿Eliminar «${item.nombre}» del catálogo de software?`)) {
        return;
    }

    router.delete(`/software/${item.id}`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => cargarFormulario(cursoSeleccionado.value),
    });
}

/* ───────── Catálogo de materiales ───────── */
const materialForm = useForm({ nombre: '' });

function agregarMaterial() {
    materialForm.post('/materiales', {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => materialForm.reset(),
    });
}

function borrarMaterial(item: Item) {
    if (!confirm(`¿Eliminar «${item.nombre}» del catálogo de materiales?`)) {
        return;
    }

    router.delete(`/materiales/${item.id}`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => cargarFormulario(cursoSeleccionado.value),
    });
}
</script>

<template>
    <Head title="Software y materiales" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Cabecera -->
        <div>
            <h1 class="text-2xl font-bold tracking-tight">
                Software y materiales
            </h1>
            <p class="text-sm text-muted-foreground">
                Define el software y los materiales que exige el pliego de cada
                curso.
            </p>
        </div>

        <div
            class="grid items-start gap-6 lg:grid-cols-[minmax(0,340px)_minmax(0,1fr)]"
        >
            <!-- Listado de cursos -->
            <section
                class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
            >
                <header class="border-b p-4">
                    <h2 class="font-semibold">Cursos</h2>
                    <p class="text-sm text-muted-foreground">
                        {{ cursos.length }} cursos registrados
                    </p>

                    <div class="relative mt-3">
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                        />
                        <input
                            v-model="busqueda"
                            type="search"
                            placeholder="Buscar curso o código..."
                            class="w-full rounded-lg border border-input bg-background py-2 pr-3 pl-9 text-sm outline-none focus:ring-2 focus:ring-ring"
                        />
                    </div>
                </header>

                <ul class="max-h-[65vh] divide-y overflow-y-auto">
                    <li v-for="curso in cursosFiltrados" :key="curso.id">
                        <button
                            type="button"
                            class="flex w-full items-start justify-between gap-3 border-l-4 px-4 py-3 text-left transition-colors hover:bg-muted/40"
                            :class="
                                selectedId === curso.id
                                    ? 'border-primary bg-muted/50'
                                    : 'border-transparent'
                            "
                            @click="seleccionar(curso)"
                        >
                            <span class="min-w-0">
                                <span
                                    class="block text-sm font-medium break-words"
                                >
                                    {{ curso.nombre_curso }}
                                </span>
                                <span
                                    class="mt-0.5 block font-mono text-xs text-muted-foreground"
                                >
                                    {{ curso.cod_especialidad }}
                                </span>
                            </span>

                            <span class="flex shrink-0 gap-1">
                                <span
                                    class="rounded-full bg-muted px-2 py-0.5 text-xs font-medium tabular-nums"
                                    :title="`${curso.software.length} software asignados`"
                                >
                                    {{ curso.software.length }} SW
                                </span>
                                <span
                                    class="rounded-full bg-muted px-2 py-0.5 text-xs font-medium tabular-nums"
                                    :title="`${curso.materiales.length} materiales asignados`"
                                >
                                    {{ curso.materiales.length }} MAT
                                </span>
                            </span>
                        </button>
                    </li>

                    <li
                        v-if="cursosFiltrados.length === 0"
                        class="px-4 py-10 text-center text-sm text-muted-foreground"
                    >
                        No hay cursos que coincidan con la búsqueda.
                    </li>
                </ul>
            </section>

            <!-- Pliego del curso seleccionado -->
            <div v-if="cursoSeleccionado" class="flex flex-col gap-6">
                <section
                    class="flex flex-col justify-between gap-4 rounded-xl border border-sidebar-border bg-card p-6 sm:flex-row sm:items-center"
                >
                    <div class="min-w-0">
                        <p class="font-mono text-sm text-muted-foreground">
                            {{ cursoSeleccionado.cod_especialidad }}
                        </p>
                        <h2 class="text-xl font-bold tracking-tight">
                            {{ cursoSeleccionado.nombre_curso }}
                        </h2>
                        <p class="mt-1 text-sm text-muted-foreground">
                            Marca el software y los materiales que exige el
                            pliego de este curso.
                        </p>
                    </div>

                    <Link
                        :href="`/cursos/${cursoSeleccionado.id}`"
                        class="inline-flex shrink-0 items-center justify-center rounded-lg border border-input px-4 py-2 text-sm font-medium hover:bg-muted"
                    >
                        Ver ficha del curso
                    </Link>
                </section>

                <!-- Avisos del pliego -->
                <div class="grid gap-4 sm:grid-cols-2">
                    <label
                        class="flex cursor-pointer items-start gap-3 rounded-xl border border-sidebar-border bg-card p-4"
                    >
                        <input
                            v-model="form.software_pliego"
                            type="checkbox"
                            class="mt-0.5 size-4 accent-primary"
                            :disabled="!puedeEscribir('pliego')"
                        />
                        <span>
                            <span class="block font-medium">
                                Requiere software del pliego
                            </span>
                            <span class="block text-sm text-muted-foreground">
                                El pliego exige software específico.
                            </span>
                        </span>
                    </label>

                    <label
                        class="flex cursor-pointer items-start gap-3 rounded-xl border border-sidebar-border bg-card p-4"
                    >
                        <input
                            v-model="form.material_pliego"
                            type="checkbox"
                            class="mt-0.5 size-4 accent-primary"
                            :disabled="!puedeEscribir('pliego')"
                        />
                        <span>
                            <span class="block font-medium">
                                Requiere material del pliego
                            </span>
                            <span class="block text-sm text-muted-foreground">
                                El pliego exige material específico.
                            </span>
                        </span>
                    </label>
                </div>

                <div class="grid items-start gap-6 xl:grid-cols-2">
                    <!-- Software -->
                    <section
                        class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
                    >
                        <header
                            class="flex items-center justify-between gap-3 border-b p-4"
                        >
                            <h3 class="flex items-center gap-2 font-semibold">
                                <Monitor class="size-4 text-muted-foreground" />
                                Software requerido
                            </h3>
                            <span
                                class="rounded-full bg-muted px-2.5 py-0.5 text-xs font-medium tabular-nums"
                            >
                                {{ form.software_ids.length }} seleccionados
                            </span>
                        </header>

                        <ul class="max-h-64 divide-y overflow-y-auto p-2">
                            <li
                                v-for="item in software"
                                :key="item.id"
                                class="flex items-center gap-2 rounded-md px-2 py-1.5 hover:bg-muted/40"
                            >
                                <label
                                    class="flex flex-1 cursor-pointer items-center gap-3 text-sm"
                                >
                                    <input
                                        v-model="form.software_ids"
                                        type="checkbox"
                                        :value="item.id"
                                        class="size-4 accent-primary"
                                        :disabled="!puedeEscribir('pliego')"
                                    />
                                    <span class="break-words">
                                        {{ item.nombre }}
                                    </span>
                                </label>

                                <button
                                    v-if="puedeEscribir('pliego')"
                                    type="button"
                                    title="Eliminar del catálogo"
                                    class="rounded-md p-1.5 text-muted-foreground hover:bg-destructive/10 hover:text-destructive"
                                    @click="borrarSoftware(item)"
                                >
                                    <Trash2 class="size-3.5" />
                                </button>
                            </li>

                            <li
                                v-if="software.length === 0"
                                class="px-3 py-8 text-center text-sm text-muted-foreground"
                            >
                                Aún no hay software en el catálogo.
                            </li>
                        </ul>

                        <form
                            v-if="puedeEscribir('pliego')"
                            class="flex gap-2 border-t p-3"
                            @submit.prevent="agregarSoftware"
                        >
                            <input
                                v-model="softwareForm.nombre"
                                type="text"
                                placeholder="Añadir software..."
                                class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                            />
                            <Button
                                type="submit"
                                size="sm"
                                :disabled="softwareForm.processing"
                            >
                                <Plus class="size-4" />
                                Añadir
                            </Button>
                        </form>

                        <p
                            v-if="softwareForm.errors.nombre"
                            class="px-3 pb-3 text-sm text-destructive"
                        >
                            {{ softwareForm.errors.nombre }}
                        </p>
                    </section>

                    <!-- Materiales -->
                    <section
                        class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
                    >
                        <header
                            class="flex items-center justify-between gap-3 border-b p-4"
                        >
                            <h3 class="flex items-center gap-2 font-semibold">
                                <Package class="size-4 text-muted-foreground" />
                                Materiales requeridos
                            </h3>
                            <span
                                class="rounded-full bg-muted px-2.5 py-0.5 text-xs font-medium tabular-nums"
                            >
                                {{ form.material_ids.length }} seleccionados
                            </span>
                        </header>

                        <ul class="max-h-64 divide-y overflow-y-auto p-2">
                            <li
                                v-for="item in materiales"
                                :key="item.id"
                                class="flex items-center gap-2 rounded-md px-2 py-1.5 hover:bg-muted/40"
                            >
                                <label
                                    class="flex flex-1 cursor-pointer items-center gap-3 text-sm"
                                >
                                    <input
                                        v-model="form.material_ids"
                                        type="checkbox"
                                        :value="item.id"
                                        class="size-4 accent-primary"
                                        :disabled="!puedeEscribir('pliego')"
                                    />
                                    <span class="break-words">
                                        {{ item.nombre }}
                                    </span>
                                </label>

                                <button
                                    v-if="puedeEscribir('pliego')"
                                    type="button"
                                    title="Eliminar del catálogo"
                                    class="rounded-md p-1.5 text-muted-foreground hover:bg-destructive/10 hover:text-destructive"
                                    @click="borrarMaterial(item)"
                                >
                                    <Trash2 class="size-3.5" />
                                </button>
                            </li>

                            <li
                                v-if="materiales.length === 0"
                                class="px-3 py-8 text-center text-sm text-muted-foreground"
                            >
                                Aún no hay materiales en el catálogo.
                            </li>
                        </ul>

                        <form
                            v-if="puedeEscribir('pliego')"
                            class="flex gap-2 border-t p-3"
                            @submit.prevent="agregarMaterial"
                        >
                            <input
                                v-model="materialForm.nombre"
                                type="text"
                                placeholder="Añadir material..."
                                class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                            />
                            <Button
                                type="submit"
                                size="sm"
                                :disabled="materialForm.processing"
                            >
                                <Plus class="size-4" />
                                Añadir
                            </Button>
                        </form>

                        <p
                            v-if="materialForm.errors.nombre"
                            class="px-3 pb-3 text-sm text-destructive"
                        >
                            {{ materialForm.errors.nombre }}
                        </p>
                    </section>
                </div>

                <div
                    class="flex flex-wrap items-center justify-end gap-3 rounded-xl border border-sidebar-border bg-card p-4"
                >
                    <p
                        v-if="form.hasErrors"
                        class="mr-auto text-sm text-destructive"
                    >
                        Revisa los datos del pliego.
                    </p>
                    <p
                        v-else-if="!form.isDirty"
                        class="mr-auto flex items-center gap-1.5 text-sm text-muted-foreground"
                    >
                        <CheckCircle2 class="size-4" />
                        Sin cambios pendientes.
                    </p>

                    <p
                        v-if="!puedeEscribir('pliego')"
                        class="mr-auto text-sm text-muted-foreground"
                    >
                        Solo lectura: no tienes permiso de escritura.
                    </p>

                    <Button
                        v-if="puedeEscribir('pliego')"
                        type="button"
                        :disabled="form.processing || !form.isDirty"
                        @click="guardar"
                    >
                        Guardar cambios
                    </Button>
                </div>
            </div>

            <!-- Sin curso -->
            <div
                v-else
                class="rounded-xl border border-sidebar-border bg-card p-12 text-center text-muted-foreground"
            >
                Selecciona un curso de la izquierda para configurar su pliego.
            </div>
        </div>
    </div>
</template>
