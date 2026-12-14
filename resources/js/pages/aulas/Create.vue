<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    num_aula: '',
    planta: '',
    n_equipos: 0,
    modelo: '',
});

function guardar() {
    form.post('/aulas');
}
</script>

<template>
    <Head title="Nueva aula" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div>
            <Link
                href="/aulas"
                class="text-sm text-muted-foreground hover:underline"
            >
                ← Volver a aulas
            </Link>

            <h1 class="mt-3 text-2xl font-bold">Nueva aula</h1>

            <p class="text-sm text-muted-foreground">
                Registra una nueva aula del centro.
            </p>
        </div>

        <form
            @submit.prevent="guardar"
            class="max-w-3xl space-y-6 rounded-xl border border-sidebar-border bg-card p-6"
        >
            <div class="grid gap-5 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="text-sm font-medium">Número de aula *</label>

                    <input
                        v-model="form.num_aula"
                        type="text"
                        placeholder="Ej. A101"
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
                        placeholder="Ej. Primera planta"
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
                        placeholder="Ej. Aula de informática"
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
                    {{ form.processing ? 'Guardando...' : 'Guardar aula' }}
                </button>
            </div>
        </form>
    </div>
</template>
