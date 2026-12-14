<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { MessageCircle, Plus, Search } from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref } from 'vue';

interface Usuario {
    id: number;
    name: string;
    email: string;
}

interface UltimoMensaje {
    cuerpo: string;
    hora: string | null;
    propio: boolean;
}

interface Conversacion {
    id: number;
    otro_usuario: Usuario | null;
    ultimo_mensaje: UltimoMensaje | null;
    no_leidos: number;
}

const props = defineProps<{
    conversaciones: Conversacion[];
    usuarios: Usuario[];
}>();

const showModal = ref(false);
const busqueda = ref('');

const usuariosFiltrados = computed(() => {
    const q = busqueda.value.trim().toLowerCase();

    if (!q) {
        return props.usuarios;
    }

    return props.usuarios.filter(
        (usuario) =>
            usuario.name.toLowerCase().includes(q) ||
            usuario.email.toLowerCase().includes(q),
    );
});

function abrirModal() {
    busqueda.value = '';
    showModal.value = true;
}

function cerrarModal() {
    showModal.value = false;
}

function iniciarConversacion(usuario: Usuario) {
    router.post(
        '/chat',
        { user_id: usuario.id },
        {
            preserveScroll: true,
            onSuccess: () => cerrarModal(),
        },
    );
}

function iniciales(nombre: string | undefined): string {
    if (!nombre) {
        return '?';
    }

    return nombre
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((parte) => parte.charAt(0).toUpperCase())
        .join('');
}

let intervalo: ReturnType<typeof setInterval> | undefined;

function refrescarLista() {
    if (document.hidden || showModal.value) {
        return;
    }

    router.reload({
        only: ['conversaciones'],
    });
}

function alVolverVisible() {
    if (!document.hidden) {
        refrescarLista();
    }
}

onMounted(() => {
    intervalo = setInterval(refrescarLista, 3000);
    document.addEventListener('visibilitychange', alVolverVisible);
    window.addEventListener('focus', alVolverVisible);
});

onUnmounted(() => {
    if (intervalo) {
        clearInterval(intervalo);
    }

    document.removeEventListener('visibilitychange', alVolverVisible);
    window.removeEventListener('focus', alVolverVisible);
});

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Chat',
                href: '/chat',
            },
        ],
    },
});
</script>

<template>
    <Head title="Chat" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Chat</h1>
                <p class="text-sm text-muted-foreground">
                    Habla directamente con otros usuarios del centro.
                </p>
            </div>

            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                @click="abrirModal"
            >
                <Plus class="size-4" />
                Nueva conversación
            </button>
        </div>

        <div
            v-if="props.conversaciones.length === 0"
            class="flex flex-col items-center justify-center gap-3 rounded-xl border border-sidebar-border bg-card py-16 text-center"
        >
            <MessageCircle class="size-10 text-muted-foreground" />
            <div>
                <p class="font-medium">Todavía no tienes conversaciones</p>
                <p class="text-sm text-muted-foreground">
                    Pulsa en “Nueva conversación” para empezar a chatear.
                </p>
            </div>
        </div>

        <div
            v-else
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
        >
            <Link
                v-for="conversacion in props.conversaciones"
                :key="conversacion.id"
                :href="`/chat/${conversacion.id}`"
                class="flex items-center gap-4 border-b p-4 transition last:border-b-0 hover:bg-muted/50"
            >
                <div
                    class="flex size-11 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700"
                >
                    {{ iniciales(conversacion.otro_usuario?.name) }}
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-3">
                        <p class="truncate font-medium">
                            {{ conversacion.otro_usuario?.name ?? 'Usuario' }}
                        </p>
                        <span
                            v-if="conversacion.ultimo_mensaje?.hora"
                            class="shrink-0 text-xs text-muted-foreground"
                        >
                            {{ conversacion.ultimo_mensaje.hora }}
                        </span>
                    </div>

                    <div class="mt-0.5 flex items-center justify-between gap-3">
                        <p class="truncate text-sm text-muted-foreground">
                            <template v-if="conversacion.ultimo_mensaje">
                                <span
                                    v-if="conversacion.ultimo_mensaje.propio"
                                    class="text-muted-foreground"
                                >
                                    Tú:
                                </span>
                                {{ conversacion.ultimo_mensaje.cuerpo }}
                            </template>
                            <template v-else> Sin mensajes todavía </template>
                        </p>

                        <span
                            v-if="conversacion.no_leidos > 0"
                            class="inline-flex min-w-6 shrink-0 items-center justify-center rounded-full bg-blue-600 px-1.5 py-0.5 text-xs font-semibold text-white"
                        >
                            {{ conversacion.no_leidos }}
                        </span>
                    </div>
                </div>
            </Link>
        </div>
    </div>

    <div
        v-if="showModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div
            class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl dark:bg-neutral-900"
        >
            <h2 class="mb-4 text-xl font-bold">Nueva conversación</h2>

            <div class="relative mb-4">
                <Search
                    class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                />
                <input
                    v-model="busqueda"
                    type="text"
                    placeholder="Buscar usuario..."
                    class="w-full rounded-lg border border-input bg-background py-2 pr-3 pl-9 text-sm"
                />
            </div>

            <div class="max-h-80 space-y-1 overflow-y-auto">
                <button
                    v-for="usuario in usuariosFiltrados"
                    :key="usuario.id"
                    type="button"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left transition hover:bg-muted"
                    @click="iniciarConversacion(usuario)"
                >
                    <div
                        class="flex size-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-700"
                    >
                        {{ iniciales(usuario.name) }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium">
                            {{ usuario.name }}
                        </p>
                        <p class="truncate text-xs text-muted-foreground">
                            {{ usuario.email }}
                        </p>
                    </div>
                </button>

                <p
                    v-if="usuariosFiltrados.length === 0"
                    class="px-3 py-6 text-center text-sm text-muted-foreground"
                >
                    No hay usuarios que coincidan con la búsqueda.
                </p>
            </div>

            <div class="mt-4 flex justify-end">
                <button
                    type="button"
                    class="rounded-lg border px-4 py-2 text-sm"
                    @click="cerrarModal"
                >
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</template>
