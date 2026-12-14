<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    AlertTriangle,
    CalendarDays,
    Check,
    CheckCircle2,
    EllipsisVertical,
    Flag,
    Inbox,
    ListTodo,
    Pencil,
    Plus,
    Trash2,
} from '@lucide/vue';
import { ref, watch } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';

type Prioridad = 'baja' | 'media' | 'alta';
type Filtro = 'todas' | 'pendientes' | 'completadas';

interface Tarea {
    id: number;
    titulo: string;
    descripcion: string | null;
    prioridad: Prioridad;
    fecha_limite: string | null;
    completada: boolean;
    completada_en: string | null;
    created_at: string;
}

const props = defineProps<{
    tareas: Tarea[];
    filtro: Filtro;
    resumen: {
        total: number;
        pendientes: number;
        completadas: number;
        vencidas: number;
        hoy: number;
    };
}>();

/* ───────── Alta y edición de tareas ───────── */
const form = useForm({
    titulo: '',
    descripcion: '',
    prioridad: 'media' as Prioridad,
    fecha_limite: '',
});

const dialogAbierto = ref(false);
const editando = ref<Tarea | null>(null);

watch(dialogAbierto, (abierto) => {
    if (!abierto) {
        form.clearErrors();
        form.reset();
        editando.value = null;
    }
});

function abrirCrear() {
    editando.value = null;
    form.reset();
    form.clearErrors();
}

function abrirEditar(tarea: Tarea) {
    editando.value = tarea;
    form.titulo = tarea.titulo;
    form.descripcion = tarea.descripcion ?? '';
    form.prioridad = tarea.prioridad;
    form.fecha_limite = tarea.fecha_limite
        ? tarea.fecha_limite.slice(0, 10)
        : '';
    form.clearErrors();
    dialogAbierto.value = true;
}

function guardar() {
    if (editando.value) {
        form.patch(`/todo/${editando.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                form.reset();
                dialogAbierto.value = false;
            },
        });

        return;
    }

    form.post('/todo', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            dialogAbierto.value = false;
        },
    });
}

/* ───────── Acciones sobre tareas ───────── */
function alternar(tarea: Tarea) {
    router.patch(
        `/todo/${tarea.id}`,
        { completada: !tarea.completada },
        { preserveScroll: true, preserveState: true },
    );
}

const tareaAEliminar = ref<Tarea | null>(null);

function pedirEliminar(tarea: Tarea) {
    tareaAEliminar.value = tarea;
}

function cerrarConfirmacion(abierto: boolean) {
    if (!abierto) {
        tareaAEliminar.value = null;
    }
}

function eliminar() {
    if (!tareaAEliminar.value) {
        return;
    }

    router.delete(`/todo/${tareaAEliminar.value.id}`, {
        preserveScroll: true,
        onFinish: () => (tareaAEliminar.value = null),
    });
}

/* ───────── Fechas ───────── */
function hoyISO() {
    const d = new Date();
    const mes = String(d.getMonth() + 1).padStart(2, '0');
    const dia = String(d.getDate()).padStart(2, '0');

    return `${d.getFullYear()}-${mes}-${dia}`;
}

const HOY = hoyISO();

function soloFecha(fecha: string | null) {
    return fecha ? fecha.slice(0, 10) : null;
}

function formatearFecha(fecha: string | null) {
    const iso = soloFecha(fecha);

    return iso ? iso.split('-').reverse().join('/') : 'Sin fecha';
}

function estaVencida(tarea: Tarea) {
    const fecha = soloFecha(tarea.fecha_limite);

    return !tarea.completada && fecha !== null && fecha < HOY;
}

function venceHoy(tarea: Tarea) {
    return !tarea.completada && soloFecha(tarea.fecha_limite) === HOY;
}

/* ───────── Estilos ───────── */
const PRIORIDADES: Record<
    Prioridad,
    { label: string; badge: string; punto: string }
> = {
    alta: {
        label: 'Alta',
        badge: 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300',
        punto: 'bg-rose-500',
    },
    media: {
        label: 'Media',
        badge: 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
        punto: 'bg-amber-500',
    },
    baja: {
        label: 'Baja',
        badge: 'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-300',
        punto: 'bg-sky-500',
    },
};

const FILTROS: { key: Filtro; label: string; href: string }[] = [
    { key: 'todas', label: 'Todas', href: '/todo' },
    { key: 'pendientes', label: 'Pendientes', href: '/todo?estado=pendientes' },
    {
        key: 'completadas',
        label: 'Completadas',
        href: '/todo?estado=completadas',
    },
];
</script>

<template>
    <Head title="To-do" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- Cabecera -->
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">To-do</h1>
                <p class="text-sm text-muted-foreground">
                    Organiza las tareas pendientes del centro: prioridades,
                    fechas límite y seguimiento.
                </p>
            </div>

            <Dialog v-model:open="dialogAbierto">
                <DialogTrigger as-child>
                    <Button class="shrink-0" @click="abrirCrear">
                        <Plus class="size-4" />
                        Nueva tarea
                    </Button>
                </DialogTrigger>

                <DialogContent class="sm:max-w-lg">
                    <form class="space-y-4" @submit.prevent="guardar">
                        <DialogHeader>
                            <DialogTitle>
                                {{ editando ? 'Editar tarea' : 'Nueva tarea' }}
                            </DialogTitle>
                            <DialogDescription>
                                {{
                                    editando
                                        ? 'Actualiza los datos de la tarea.'
                                        : 'Añade una tarea y asígnala una prioridad y, si quieres, una fecha límite.'
                                }}
                            </DialogDescription>
                        </DialogHeader>

                        <div class="space-y-1.5">
                            <label
                                for="tarea-titulo"
                                class="text-sm font-medium"
                            >
                                Título
                            </label>
                            <input
                                id="tarea-titulo"
                                v-model="form.titulo"
                                type="text"
                                placeholder="¿Qué hay que hacer?"
                                autocomplete="off"
                                class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                            />
                            <p
                                v-if="form.errors.titulo"
                                class="text-sm text-destructive"
                            >
                                {{ form.errors.titulo }}
                            </p>
                        </div>

                        <div class="space-y-1.5">
                            <label
                                for="tarea-descripcion"
                                class="text-sm font-medium"
                            >
                                Descripción
                                <span class="font-normal text-muted-foreground">
                                    (opcional)
                                </span>
                            </label>
                            <textarea
                                id="tarea-descripcion"
                                v-model="form.descripcion"
                                rows="3"
                                placeholder="Detalles, contexto, personas implicadas..."
                                class="w-full resize-none rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                            ></textarea>
                            <p
                                v-if="form.errors.descripcion"
                                class="text-sm text-destructive"
                            >
                                {{ form.errors.descripcion }}
                            </p>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <label
                                    for="tarea-prioridad"
                                    class="text-sm font-medium"
                                >
                                    Prioridad
                                </label>
                                <select
                                    id="tarea-prioridad"
                                    v-model="form.prioridad"
                                    class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                                >
                                    <option value="alta">Alta</option>
                                    <option value="media">Media</option>
                                    <option value="baja">Baja</option>
                                </select>
                                <p
                                    v-if="form.errors.prioridad"
                                    class="text-sm text-destructive"
                                >
                                    {{ form.errors.prioridad }}
                                </p>
                            </div>

                            <div class="space-y-1.5">
                                <label
                                    for="tarea-fecha"
                                    class="text-sm font-medium"
                                >
                                    Fecha límite
                                    <span
                                        class="font-normal text-muted-foreground"
                                    >
                                        (opcional)
                                    </span>
                                </label>
                                <input
                                    id="tarea-fecha"
                                    v-model="form.fecha_limite"
                                    type="date"
                                    class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                                />
                                <p
                                    v-if="form.errors.fecha_limite"
                                    class="text-sm text-destructive"
                                >
                                    {{ form.errors.fecha_limite }}
                                </p>
                            </div>
                        </div>

                        <DialogFooter>
                            <DialogClose as-child>
                                <Button type="button" variant="secondary">
                                    Cancelar
                                </Button>
                            </DialogClose>

                            <Button type="submit" :disabled="form.processing">
                                <Plus class="size-4" />
                                {{
                                    editando ? 'Guardar cambios' : 'Crear tarea'
                                }}
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
        </div>

        <!-- Resumen -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div
                class="flex items-center gap-4 rounded-xl border border-sidebar-border bg-card p-5"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-lg bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300"
                >
                    <ListTodo class="size-5" />
                </span>
                <div>
                    <p
                        class="text-xs tracking-wide text-muted-foreground uppercase"
                    >
                        Pendientes
                    </p>
                    <p class="text-lg font-semibold tabular-nums">
                        {{ resumen.pendientes }}
                        <span class="text-sm font-normal text-muted-foreground">
                            / {{ resumen.total }}
                        </span>
                    </p>
                </div>
            </div>

            <div
                class="flex items-center gap-4 rounded-xl border border-sidebar-border bg-card p-5"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300"
                >
                    <CalendarDays class="size-5" />
                </span>
                <div>
                    <p
                        class="text-xs tracking-wide text-muted-foreground uppercase"
                    >
                        Para hoy
                    </p>
                    <p class="text-lg font-semibold tabular-nums">
                        {{ resumen.hoy }}
                    </p>
                </div>
            </div>

            <div
                class="flex items-center gap-4 rounded-xl border border-sidebar-border bg-card p-5"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-lg bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300"
                >
                    <AlertTriangle class="size-5" />
                </span>
                <div>
                    <p
                        class="text-xs tracking-wide text-muted-foreground uppercase"
                    >
                        Vencidas
                    </p>
                    <p class="text-lg font-semibold tabular-nums">
                        {{ resumen.vencidas }}
                    </p>
                </div>
            </div>

            <div
                class="flex items-center gap-4 rounded-xl border border-sidebar-border bg-card p-5"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300"
                >
                    <CheckCircle2 class="size-5" />
                </span>
                <div>
                    <p
                        class="text-xs tracking-wide text-muted-foreground uppercase"
                    >
                        Completadas
                    </p>
                    <p class="text-lg font-semibold tabular-nums">
                        {{ resumen.completadas }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div
            class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center"
        >
            <div class="flex flex-wrap gap-1 rounded-lg border p-1">
                <Link
                    v-for="filtro in FILTROS"
                    :key="filtro.key"
                    :href="filtro.href"
                    preserve-scroll
                    class="rounded-md px-3 py-1.5 text-sm font-medium"
                    :class="
                        props.filtro === filtro.key
                            ? 'bg-primary text-primary-foreground'
                            : 'text-muted-foreground hover:bg-muted'
                    "
                >
                    {{ filtro.label }}
                </Link>
            </div>

            <p class="text-sm text-muted-foreground">
                {{ tareas.length }} tarea(s) · primero las pendientes, por
                prioridad y fecha
            </p>
        </div>

        <!-- Listado -->
        <div class="rounded-xl border border-sidebar-border bg-card p-3 sm:p-4">
            <ul v-if="tareas.length" class="space-y-2">
                <li
                    v-for="tarea in tareas"
                    :key="tarea.id"
                    class="flex items-start gap-3 rounded-lg border p-4 transition-colors"
                    :class="
                        tarea.completada ? 'bg-muted/30' : 'hover:bg-muted/20'
                    "
                >
                    <button
                        type="button"
                        :aria-pressed="tarea.completada"
                        :title="
                            tarea.completada
                                ? 'Marcar como pendiente'
                                : 'Marcar como completada'
                        "
                        class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full border transition-colors"
                        :class="
                            tarea.completada
                                ? 'border-emerald-600 bg-emerald-600 text-white'
                                : 'border-muted-foreground/40 hover:border-primary'
                        "
                        @click="alternar(tarea)"
                    >
                        <Check v-if="tarea.completada" class="size-3.5" />
                    </button>

                    <div class="min-w-0 flex-1">
                        <p
                            class="break-words"
                            :class="
                                tarea.completada
                                    ? 'text-muted-foreground line-through'
                                    : 'font-medium'
                            "
                        >
                            {{ tarea.titulo }}
                        </p>

                        <p
                            v-if="tarea.descripcion"
                            class="mt-1 line-clamp-2 text-sm text-muted-foreground"
                        >
                            {{ tarea.descripcion }}
                        </p>

                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium"
                                :class="PRIORIDADES[tarea.prioridad].badge"
                            >
                                <span
                                    class="size-1.5 rounded-full"
                                    :class="PRIORIDADES[tarea.prioridad].punto"
                                ></span>
                                {{ PRIORIDADES[tarea.prioridad].label }}
                            </span>

                            <span
                                v-if="tarea.fecha_limite"
                                class="inline-flex items-center gap-1 text-xs"
                                :class="
                                    estaVencida(tarea)
                                        ? 'font-medium text-rose-600 dark:text-rose-400'
                                        : 'text-muted-foreground'
                                "
                            >
                                <CalendarDays class="size-3.5" />
                                {{ formatearFecha(tarea.fecha_limite) }}
                                <template v-if="estaVencida(tarea)">
                                    · Vencida
                                </template>
                                <template v-else-if="venceHoy(tarea)">
                                    · Hoy
                                </template>
                            </span>

                            <span
                                v-if="tarea.completada && tarea.completada_en"
                                class="inline-flex items-center gap-1 text-xs text-muted-foreground"
                            >
                                <CheckCircle2 class="size-3.5" />
                                Completada el
                                {{ formatearFecha(tarea.completada_en) }}
                            </span>
                        </div>
                    </div>

                    <div class="shrink-0">
                        <DropdownMenu>
                            <DropdownMenuTrigger as-child>
                                <button
                                    type="button"
                                    class="inline-flex size-8 items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground"
                                    :title="`Acciones de ${tarea.titulo}`"
                                >
                                    <EllipsisVertical class="size-4" />
                                    <span class="sr-only">
                                        Acciones de {{ tarea.titulo }}
                                    </span>
                                </button>
                            </DropdownMenuTrigger>

                            <DropdownMenuContent align="end" class="w-40">
                                <DropdownMenuItem @select="abrirEditar(tarea)">
                                    <Pencil class="size-4" />
                                    Editar
                                </DropdownMenuItem>

                                <DropdownMenuItem
                                    variant="destructive"
                                    @select="pedirEliminar(tarea)"
                                >
                                    <Trash2 class="size-4" />
                                    Eliminar
                                </DropdownMenuItem>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </div>
                </li>
            </ul>

            <div v-else class="px-4 py-12 text-center">
                <span
                    class="mx-auto flex size-12 items-center justify-center rounded-full bg-muted text-muted-foreground"
                >
                    <Inbox class="size-5" />
                </span>
                <p class="mt-3 font-medium">
                    {{
                        filtro === 'completadas'
                            ? 'Todavía no has completado ninguna tarea'
                            : 'No hay tareas pendientes'
                    }}
                </p>
                <p class="mt-1 text-sm text-muted-foreground">
                    Añade una nueva tarea con el botón «Nueva tarea».
                </p>
            </div>
        </div>

        <!-- Confirmar eliminación -->
        <Dialog
            :open="tareaAEliminar !== null"
            @update:open="cerrarConfirmacion"
        >
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Eliminar tarea</DialogTitle>
                    <DialogDescription>
                        ¿Seguro que quieres eliminar «{{
                            tareaAEliminar?.titulo
                        }}»? Esta acción no se puede deshacer.
                    </DialogDescription>
                </DialogHeader>

                <DialogFooter>
                    <Button
                        type="button"
                        variant="secondary"
                        @click="tareaAEliminar = null"
                    >
                        Cancelar
                    </Button>
                    <Button
                        type="button"
                        variant="destructive"
                        @click="eliminar"
                    >
                        <Trash2 class="size-4" />
                        Eliminar
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Leyenda -->
        <p class="flex items-center gap-1.5 text-xs text-muted-foreground">
            <Flag class="size-3.5" />
            Las tareas vencidas se resaltan en rojo y las completadas quedan
            tachadas.
        </p>
    </div>
</template>
