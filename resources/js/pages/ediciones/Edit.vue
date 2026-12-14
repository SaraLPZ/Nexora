<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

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
    f_inicio: string | null;
    f_final: string | null;
    curso: Curso | null;
}

const props = defineProps<{
    edicion: Edicion;
    cursos: Curso[];
    profesores: Profesor[];
    aulas: Aula[];
    turnos: Turno[];
}>();

function soloFecha(fecha: string | null) {
    return fecha ? fecha.slice(0, 10) : '';
}

const form = useForm({
    curso_id: String(props.edicion.curso_id),
    num_curso: props.edicion.num_curso,
    num_ediciones: props.edicion.num_ediciones,
    profesor_id: props.edicion.profesor_id
        ? String(props.edicion.profesor_id)
        : '',
    aula_id: props.edicion.aula_id ? String(props.edicion.aula_id) : '',
    turno_id: props.edicion.turno_id ? String(props.edicion.turno_id) : '',
    f_inicio: soloFecha(props.edicion.f_inicio),
    f_final: soloFecha(props.edicion.f_final),
});

function actualizar() {
    form.put(`/ediciones/${props.edicion.id}`);
}
</script>

<template>
    <Head title="Editar edición" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div>
            <Link
                href="/ediciones"
                class="text-sm text-muted-foreground hover:underline"
            >
                ← Volver a ediciones
            </Link>

            <h1 class="mt-3 text-2xl font-bold tracking-tight">
                Editar edición
            </h1>

            <p class="text-sm text-muted-foreground">
                Modifica los datos de la edición
                {{ edicion.num_curso
                }}<template v-if="edicion.curso">
                    de {{ edicion.curso.nombre_curso }}</template
                >.
            </p>
        </div>

        <form
            @submit.prevent="actualizar"
            class="max-w-3xl space-y-6 rounded-xl border border-sidebar-border bg-card p-6"
        >
            <!-- Curso -->
            <div class="space-y-2">
                <label class="text-sm font-medium">Curso</label>

                <select
                    v-model="form.curso_id"
                    class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                >
                    <option value="" disabled>Selecciona un curso</option>

                    <option
                        v-for="curso in cursos"
                        :key="curso.id"
                        :value="String(curso.id)"
                    >
                        {{ curso.cod_especialidad }} -
                        {{ curso.nombre_curso }}
                    </option>
                </select>

                <p v-if="form.errors.curso_id" class="text-sm text-red-500">
                    {{ form.errors.curso_id }}
                </p>
            </div>

            <!-- Número de curso -->
            <div class="space-y-2">
                <label class="text-sm font-medium">Número de curso</label>

                <input
                    v-model="form.num_curso"
                    type="text"
                    placeholder="Ej. 23/3456"
                    class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                />

                <p v-if="form.errors.num_curso" class="text-sm text-red-500">
                    {{ form.errors.num_curso }}
                </p>
            </div>

            <!-- Número de edición -->
            <div class="space-y-2">
                <label class="text-sm font-medium">Número de edición</label>

                <input
                    v-model.number="form.num_ediciones"
                    type="number"
                    min="1"
                    class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                />

                <p
                    v-if="form.errors.num_ediciones"
                    class="text-sm text-red-500"
                >
                    {{ form.errors.num_ediciones }}
                </p>
            </div>

            <!-- Profesor, aula y turno -->
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="space-y-2">
                    <label class="text-sm font-medium">Profesor</label>

                    <select
                        v-model="form.profesor_id"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    >
                        <option value="">Sin asignar</option>

                        <option
                            v-for="profesor in profesores"
                            :key="profesor.id"
                            :value="String(profesor.id)"
                        >
                            {{ profesor.nombre }}
                        </option>
                    </select>

                    <p
                        v-if="form.errors.profesor_id"
                        class="text-sm text-red-500"
                    >
                        {{ form.errors.profesor_id }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium">Aula</label>

                    <select
                        v-model="form.aula_id"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    >
                        <option value="">Sin asignar</option>

                        <option
                            v-for="aula in aulas"
                            :key="aula.id"
                            :value="String(aula.id)"
                        >
                            {{ aula.num_aula }}
                        </option>
                    </select>

                    <p v-if="form.errors.aula_id" class="text-sm text-red-500">
                        {{ form.errors.aula_id }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium">Turno</label>

                    <select
                        v-model="form.turno_id"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    >
                        <option value="">Sin asignar</option>

                        <option
                            v-for="turno in turnos"
                            :key="turno.id"
                            :value="String(turno.id)"
                        >
                            {{ turno.nombre }}
                        </option>
                    </select>

                    <p v-if="form.errors.turno_id" class="text-sm text-red-500">
                        {{ form.errors.turno_id }}
                    </p>
                </div>
            </div>

            <!-- Fechas -->
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="space-y-2">
                    <label class="text-sm font-medium">Fecha de inicio</label>

                    <input
                        v-model="form.f_inicio"
                        type="date"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p v-if="form.errors.f_inicio" class="text-sm text-red-500">
                        {{ form.errors.f_inicio }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium"
                        >Fecha de finalización</label
                    >

                    <input
                        v-model="form.f_final"
                        type="date"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p v-if="form.errors.f_final" class="text-sm text-red-500">
                        {{ form.errors.f_final }}
                    </p>
                </div>
            </div>

            <!-- Botones -->
            <div class="flex justify-end gap-3 border-t pt-4">
                <Link
                    href="/ediciones"
                    class="rounded-lg border px-4 py-2 text-sm hover:bg-muted"
                >
                    Cancelar
                </Link>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-primary px-4 py-2 text-sm text-primary-foreground hover:opacity-90 disabled:opacity-50"
                >
                    {{
                        form.processing ? 'Actualizando...' : 'Guardar cambios'
                    }}
                </button>
            </div>
        </form>
    </div>
</template>
