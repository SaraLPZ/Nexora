<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    cod_especialidad: '',
    nombre_curso: '',
    duracion: null as number | null,
    h_practicas: null as number | null,
    software_pliego: false,
    material_pliego: false,
});

function guardar() {
    form.post('/cursos');
}
</script>

<template>
    <Head title="Nuevo curso" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div>
            <Link
                href="/cursos"
                class="text-sm text-muted-foreground hover:underline"
            >
                ← Volver a cursos
            </Link>

            <h1 class="mt-3 text-2xl font-bold">Nuevo curso</h1>

            <p class="text-sm text-muted-foreground">
                Registra una nueva especialidad formativa.
            </p>
        </div>

        <form
            @submit.prevent="guardar"
            class="max-w-3xl space-y-6 rounded-xl border border-sidebar-border bg-card p-6"
        >
            <div class="grid gap-5 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="text-sm font-medium">
                        Código de especialidad *
                    </label>

                    <input
                        v-model="form.cod_especialidad"
                        type="text"
                        placeholder="Ej. IFCT0110"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.cod_especialidad"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.cod_especialidad }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium">
                        Nombre del curso *
                    </label>

                    <input
                        v-model="form.nombre_curso"
                        type="text"
                        placeholder="Administración de redes departamentales"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.nombre_curso"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.nombre_curso }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium">
                        Duración (horas)
                    </label>

                    <input
                        v-model.number="form.duracion"
                        type="number"
                        min="0"
                        placeholder="Ej. 540"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.duracion"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.duracion }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium"> Horas prácticas </label>

                    <input
                        v-model.number="form.h_practicas"
                        type="number"
                        min="0"
                        placeholder="Ej. 120"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.h_practicas"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.h_practicas }}
                    </p>
                </div>
            </div>

            <div class="space-y-4 border-t pt-5">
                <h2 class="font-semibold">Requisitos del curso</h2>

                <label class="flex items-center gap-3 text-sm">
                    <input
                        v-model="form.software_pliego"
                        type="checkbox"
                        class="size-4 rounded border-input"
                    />
                    Requiere software según pliego
                </label>

                <label class="flex items-center gap-3 text-sm">
                    <input
                        v-model="form.material_pliego"
                        type="checkbox"
                        class="size-4 rounded border-input"
                    />
                    Requiere materiales según pliego
                </label>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t pt-5">
                <Link
                    href="/cursos"
                    class="rounded-lg border px-4 py-2 text-sm font-medium hover:bg-muted"
                >
                    Cancelar
                </Link>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-primary px-5 py-2 text-sm font-medium text-primary-foreground hover:opacity-90 disabled:opacity-50"
                >
                    {{ form.processing ? 'Guardando...' : 'Guardar curso' }}
                </button>
            </div>
        </form>
    </div>
</template>
