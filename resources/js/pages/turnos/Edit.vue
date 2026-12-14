<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Turno {
    id: number;
    nombre: string;
    h_inicio: string;
    h_fin: string;
}

const props = defineProps<{
    turno: Turno;
}>();

const form = useForm({
    nombre: props.turno.nombre,
    h_inicio: props.turno.h_inicio.slice(0, 5),
    h_fin: props.turno.h_fin.slice(0, 5),
});

function actualizar() {
    form.put(`/turnos/${props.turno.id}`);
}
</script>

<template>
    <Head title="Editar turno" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div>
            <Link
                href="/turnos"
                class="text-sm text-muted-foreground hover:underline"
            >
                ← Volver a turnos
            </Link>

            <h1 class="mt-3 text-2xl font-bold">Editar turno</h1>

            <p class="text-sm text-muted-foreground">
                Modifica los datos del turno {{ turno.nombre }}.
            </p>
        </div>

        <form
            @submit.prevent="actualizar"
            class="max-w-3xl space-y-6 rounded-xl border border-sidebar-border bg-card p-6"
        >
            <div class="grid gap-5 md:grid-cols-2">
                <div class="space-y-2 md:col-span-2">
                    <label class="text-sm font-medium">Nombre *</label>

                    <input
                        v-model="form.nombre"
                        type="text"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.nombre"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.nombre }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium">Hora de inicio *</label>

                    <input
                        v-model="form.h_inicio"
                        type="time"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.h_inicio"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.h_inicio }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium">Hora de fin *</label>

                    <input
                        v-model="form.h_fin"
                        type="time"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.h_fin"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.h_fin }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t pt-5">
                <Link
                    href="/turnos"
                    class="rounded-lg border px-4 py-2 text-sm font-medium hover:bg-muted"
                >
                    Cancelar
                </Link>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-primary px-5 py-2 text-sm font-medium text-primary-foreground hover:opacity-90 disabled:opacity-50"
                >
                    {{
                        form.processing ? 'Actualizando...' : 'Guardar cambios'
                    }}
                </button>
            </div>
        </form>
    </div>
</template>
