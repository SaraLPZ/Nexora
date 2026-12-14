<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    nombre: '',
    email: '',
    telefono: '',
    observaciones: '',
});

function guardar() {
    form.post('/profesores');
}
</script>

<template>
    <Head title="Nuevo profesor" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div>
            <Link
                href="/profesores"
                class="text-sm text-muted-foreground hover:underline"
            >
                ← Volver a profesores
            </Link>

            <h1 class="mt-3 text-2xl font-bold">Nuevo profesor</h1>

            <p class="text-sm text-muted-foreground">
                Registra un nuevo profesor del centro.
            </p>
        </div>

        <form
            @submit.prevent="guardar"
            class="max-w-3xl space-y-6 rounded-xl border border-sidebar-border bg-card p-6"
        >
            <div class="grid gap-5 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="text-sm font-medium"> Nombre * </label>

                    <input
                        v-model="form.nombre"
                        type="text"
                        placeholder="Ej. Ana García López"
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
                    <label class="text-sm font-medium"> Email </label>

                    <input
                        v-model="form.email"
                        type="email"
                        placeholder="ana.garcia@centro.edu"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.email"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.email }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium"> Teléfono </label>

                    <input
                        v-model="form.telefono"
                        type="text"
                        maxlength="30"
                        placeholder="Ej. 600123456"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />

                    <p
                        v-if="form.errors.telefono"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.telefono }}
                    </p>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium"> Observaciones </label>

                <textarea
                    v-model="form.observaciones"
                    rows="4"
                    class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                ></textarea>

                <p
                    v-if="form.errors.observaciones"
                    class="text-sm text-destructive"
                >
                    {{ form.errors.observaciones }}
                </p>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t pt-5">
                <Link
                    href="/profesores"
                    class="rounded-lg border px-4 py-2 text-sm font-medium hover:bg-muted"
                >
                    Cancelar
                </Link>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-primary px-5 py-2 text-sm font-medium text-primary-foreground hover:opacity-90 disabled:opacity-50"
                >
                    {{ form.processing ? 'Guardando...' : 'Guardar profesor' }}
                </button>
            </div>
        </form>
    </div>
</template>
