<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { MessageCircle, Send } from '@lucide/vue';
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

interface Usuario {
    id: number;
    name: string;
}

interface Mensaje {
    id: number;
    cuerpo: string;
    user_id: number;
    autor: string | null;
    hora: string | null;
    fecha: string | null;
    propio: boolean;
}

interface Conversacion {
    id: number;
    otro_usuario: Usuario | null;
}

const props = defineProps<{
    conversacion: Conversacion;
    mensajes: Mensaje[];
}>();

const form = useForm({ cuerpo: '' });
const mensajes = ref<Mensaje[]>([...props.mensajes]);
const contenedor = ref<HTMLElement | null>(null);

let temporizador: ReturnType<typeof setTimeout> | undefined;
let activo = true;
let sincronizando = false;

watch(
    () => props.mensajes,
    (nuevos) => {
        mensajes.value = [...nuevos];
        scrollAbajo(true);
    },
);

function scrollAbajo(forzar = false) {
    const el = contenedor.value;

    if (!el) {
        return;
    }

    const cercaDelFondo =
        el.scrollHeight - el.scrollTop - el.clientHeight < 120;

    void nextTick(() => {
        if (forzar || cercaDelFondo) {
            el.scrollTop = el.scrollHeight;
        }
    });
}

function enviar() {
    const cuerpo = form.cuerpo.trim();

    if (!cuerpo) {
        return;
    }

    form.post(`/chat/${props.conversacion.id}/mensajes`, {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            scrollAbajo(true);
        },
    });
}

async function sincronizar() {
    if (sincronizando) {
        return;
    }

    sincronizando = true;

    const ultimo = mensajes.value[mensajes.value.length - 1]?.id ?? 0;

    try {
        const respuesta = await fetch(
            `/chat/${props.conversacion.id}/mensajes?despues=${ultimo}`,
            {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store',
            },
        );

        if (!respuesta.ok) {
            return;
        }

        const datos = (await respuesta.json()) as { mensajes: Mensaje[] };

        if (datos.mensajes.length === 0) {
            return;
        }

        const existentes = new Set(mensajes.value.map((mensaje) => mensaje.id));
        const nuevos = datos.mensajes.filter(
            (mensaje) => !existentes.has(mensaje.id),
        );

        if (nuevos.length === 0) {
            return;
        }

        mensajes.value.push(...nuevos);
        scrollAbajo();
    } catch {
        // Si falla el polling, se reintenta en el siguiente ciclo.
    } finally {
        sincronizando = false;
    }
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

async function ciclo() {
    if (!activo) {
        return;
    }

    if (!document.hidden) {
        await sincronizar();
    }

    if (activo) {
        temporizador = setTimeout(ciclo, 3000);
    }
}

function alVolverVisible() {
    if (!document.hidden) {
        void sincronizar();
    }
}

onMounted(() => {
    scrollAbajo(true);
    void ciclo();
    document.addEventListener('visibilitychange', alVolverVisible);
    window.addEventListener('focus', alVolverVisible);
});

onUnmounted(() => {
    activo = false;

    if (temporizador) {
        clearTimeout(temporizador);
    }

    document.removeEventListener('visibilitychange', alVolverVisible);
    window.removeEventListener('focus', alVolverVisible);
});
</script>

<template>
    <Head
        :title="`Chat con ${props.conversacion.otro_usuario?.name ?? 'usuario'}`"
    />

    <div class="flex flex-col gap-4 p-4 md:p-6">
        <div>
            <Link
                href="/chat"
                class="text-sm text-muted-foreground hover:underline"
            >
                ← Volver al chat
            </Link>
        </div>

        <div
            class="flex h-[calc(100vh-13rem)] flex-col overflow-hidden rounded-xl border border-sidebar-border bg-card"
        >
            <!-- Cabecera -->
            <div class="flex items-center gap-3 border-b p-4">
                <div
                    class="flex size-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700"
                >
                    {{ iniciales(props.conversacion.otro_usuario?.name) }}
                </div>
                <div>
                    <p class="font-semibold">
                        {{ props.conversacion.otro_usuario?.name ?? 'Usuario' }}
                    </p>
                    <p class="text-xs text-muted-foreground">
                        Conversación directa
                    </p>
                </div>
            </div>

            <!-- Mensajes -->
            <div
                ref="contenedor"
                class="flex-1 space-y-3 overflow-y-auto bg-muted/20 p-4"
            >
                <div
                    v-if="mensajes.length === 0"
                    class="flex h-full flex-col items-center justify-center gap-2 text-center text-muted-foreground"
                >
                    <MessageCircle class="size-8" />
                    <p class="text-sm">
                        Aún no hay mensajes. ¡Escribe el primero!
                    </p>
                </div>

                <div
                    v-for="mensaje in mensajes"
                    :key="mensaje.id"
                    class="flex"
                    :class="mensaje.propio ? 'justify-end' : 'justify-start'"
                >
                    <div
                        class="max-w-[75%] rounded-2xl px-4 py-2 text-sm shadow-sm"
                        :class="
                            mensaje.propio
                                ? 'rounded-br-sm bg-blue-600 text-white'
                                : 'rounded-bl-sm border bg-white text-foreground dark:bg-neutral-800'
                        "
                    >
                        <p class="break-words whitespace-pre-wrap">
                            {{ mensaje.cuerpo }}
                        </p>
                        <p
                            class="mt-1 text-right text-[10px] opacity-70"
                            :title="mensaje.fecha ?? ''"
                        >
                            {{ mensaje.hora }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Composer -->
            <form class="flex gap-2 border-t p-4" @submit.prevent="enviar">
                <div class="flex-1">
                    <input
                        v-model="form.cuerpo"
                        type="text"
                        autocomplete="off"
                        placeholder="Escribe un mensaje..."
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                    />
                    <p
                        v-if="form.errors.cuerpo"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ form.errors.cuerpo }}
                    </p>
                </div>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                    :disabled="form.processing || form.cuerpo.trim() === ''"
                >
                    <Send class="size-4" />
                    <span class="sr-only">Enviar</span>
                </button>
            </form>
        </div>
    </div>
</template>
