<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Aula {
    id: number;
    num_aula: string;
    planta: string | null;
    n_equipos: number;
    modelo: string | null;
}

const props = defineProps<{
    aula: Aula;
}>();

const form = useForm({
    num_aula: props.aula.num_aula,
    planta: props.aula.planta ?? '',
    n_equipos: props.aula.n_equipos,
    modelo: props.aula.modelo ?? '',
});

function actualizar() {
    form.put(`/aulas/${props.aula.id}`);
}
</script>

<template>
    <Head title="Editar aula" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div>
            <Link
                href="/aulas"
                class="text-sm text-muted-foreground hover:underline"
            >
                ← Volver a aulas
            </Link>

            <h1 class="mt-3 text-2xl font-bold">Editar aula</h1>

            <p class="text-sm text-muted-foreground">
                Modifica los datos del aula {{ aula.num_aula }}.
            </p>
        </div>

        <form
            @submit.prevent="actualizar"
            class="max-w-3xl space-y-6 rounded-xl border border-sidebar-border bg-card p-6"
        >
            <div class="grid gap-5 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="text-sm font-medium">Número de aula *</label>

                    <input
                        v-model="form.num_aula"
                        type="text"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.num_aula"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.num_aula }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium">Planta</label>

                    <input
                        v-model="form.planta"
                        type="text"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.planta"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.planta }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium">Nº de equipos</label>

                    <input
                        v-model.number="form.n_equipos"
                        type="number"
                        min="0"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.n_equipos"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.n_equipos }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium">Modelo</label>

                    <input
                        v-model="form.modelo"
                        type="text"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.modelo"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.modelo }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t pt-5">
                <Link
                    href="/aulas"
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
