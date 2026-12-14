<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface Rol {
    id: number;
    nombre: string;
}

interface User {
    id: number;
    name: string;
    email: string;
    activo: boolean;
    rol: Rol | null;
}

const props = defineProps<{
    users: User[];
    roles: Rol[];
}>();

const showModal = ref(false);
const editando = ref<User | null>(null);

const page = usePage();
const usuarioActualId = computed(() => page.props.auth.user.id);

function openModal() {
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    form.reset();
    form.clearErrors();
}

const form = useForm({
    name: '',
    email: '',
    password: '',
    rol_id: '' as string | number,
});

function submit() {
    form.post('/users', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            closeModal();
        },
    });
}

const formEdicion = useForm({
    rol_id: '' as string | number,
    activo: true,
});

function abrirEdicion(user: User) {
    editando.value = user;
    formEdicion.rol_id = user.rol?.id ?? '';
    formEdicion.activo = user.activo;
    formEdicion.clearErrors();
}

function cerrarEdicion() {
    editando.value = null;
    formEdicion.reset();
    formEdicion.clearErrors();
}

function guardarEdicion() {
    if (!editando.value) {
        return;
    }

    formEdicion.put(`/users/${editando.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editando.value = null;
            formEdicion.reset();
        },
    });
}

function rolClasses(nombre: string | undefined): string {
    switch (nombre) {
        case 'super_admin':
            return 'bg-red-100 text-red-700';
        case 'administracion':
            return 'bg-blue-100 text-blue-700';
        case 'recepcion':
            return 'bg-amber-100 text-amber-700';
        case 'informaticos':
            return 'bg-violet-100 text-violet-700';
        case 'practicas':
            return 'bg-emerald-100 text-emerald-700';
        default:
            return 'bg-gray-100 text-gray-600';
    }
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Usuarios',
                href: '/users',
            },
        ],
    },
});
</script>

<template>
    <Head title="Usuarios" />

    <div class="p-6">
        <button
            @click="openModal"
            class="mb-4 rounded-xl bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
        >
            + Crear usuario
        </button>
        <h1 class="mb-4 text-2xl font-bold">Usuarios</h1>

        <div class="rounded-xl border bg-white shadow-sm">
            <table class="w-full table-auto border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2 text-left">ID</th>
                        <th class="border p-2 text-left">Nombre</th>
                        <th class="border p-2 text-left">Email</th>
                        <th class="border p-2 text-left">Rol</th>
                        <th class="border p-2 text-left">Estado</th>
                        <th class="border p-2 text-left">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="user in props.users"
                        :key="user.id"
                        class="hover:bg-gray-50"
                    >
                        <td class="border p-2">{{ user.id }}</td>
                        <td class="border p-2">{{ user.name }}</td>
                        <td class="border p-2">{{ user.email }}</td>
                        <td class="border p-2">
                            <span
                                class="rounded-full px-2 py-1 text-xs font-medium"
                                :class="rolClasses(user.rol?.nombre)"
                            >
                                {{ user.rol?.nombre ?? 'Sin rol' }}
                            </span>
                        </td>
                        <td class="border p-2">
                            <span
                                class="rounded-full px-2 py-1 text-xs font-medium"
                                :class="
                                    user.activo
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-gray-100 text-gray-600'
                                "
                            >
                                {{ user.activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="border p-2">
                            <button
                                v-if="user.id !== usuarioActualId"
                                type="button"
                                class="rounded-lg bg-gray-100 px-3 py-1 text-sm hover:bg-gray-200"
                                @click="abrirEdicion(user)"
                            >
                                Editar
                            </button>
                            <span v-else class="text-xs text-gray-400">
                                Tu cuenta
                            </span>
                        </td>
                    </tr>

                    <tr v-if="props.users.length === 0">
                        <td colspan="6" class="p-6 text-center text-gray-500">
                            No hay usuarios registrados
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div
        v-if="showModal"
        class="fixed inset-0 flex items-center justify-center bg-black/50"
    >
        <div class="w-full max-w-md rounded-xl bg-white p-6">
            <h2 class="mb-4 text-xl font-bold">Crear usuario</h2>

            <form @submit.prevent="submit" class="space-y-3">
                <div>
                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="Nombre"
                        class="w-full rounded border p-2"
                    />
                    <p
                        v-if="form.errors.name"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ form.errors.name }}
                    </p>
                </div>

                <div>
                    <input
                        v-model="form.email"
                        type="email"
                        placeholder="Email"
                        class="w-full rounded border p-2"
                    />
                    <p
                        v-if="form.errors.email"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ form.errors.email }}
                    </p>
                </div>

                <div>
                    <input
                        v-model="form.password"
                        type="password"
                        placeholder="Password"
                        class="w-full rounded border p-2"
                    />
                    <p
                        v-if="form.errors.password"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ form.errors.password }}
                    </p>
                </div>

                <div>
                    <select
                        v-model="form.rol_id"
                        class="w-full rounded border p-2"
                    >
                        <option value="">Sin rol</option>
                        <option
                            v-for="rol in props.roles"
                            :key="rol.id"
                            :value="String(rol.id)"
                        >
                            {{ rol.nombre }}
                        </option>
                    </select>
                    <p
                        v-if="form.errors.rol_id"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ form.errors.rol_id }}
                    </p>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" @click="closeModal">Cancelar</button>

                    <button
                        type="submit"
                        class="rounded bg-blue-600 px-4 py-2 text-white"
                        :disabled="form.processing"
                    >
                        Crear
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div
        v-if="editando"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div class="w-full max-w-md rounded-xl bg-white p-6">
            <h2 class="mb-1 text-xl font-bold">Editar usuario</h2>
            <p class="mb-4 text-sm text-gray-500">
                {{ editando.name }} · {{ editando.email }}
            </p>

            <form class="space-y-3" @submit.prevent="guardarEdicion">
                <div>
                    <label class="mb-1 block text-sm font-medium">Rol</label>
                    <select
                        v-model="formEdicion.rol_id"
                        class="w-full rounded border p-2"
                    >
                        <option value="">Sin rol</option>
                        <option
                            v-for="rol in props.roles"
                            :key="rol.id"
                            :value="String(rol.id)"
                        >
                            {{ rol.nombre }}
                        </option>
                    </select>
                    <p
                        v-if="formEdicion.errors.rol_id"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ formEdicion.errors.rol_id }}
                    </p>
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input
                        v-model="formEdicion.activo"
                        type="checkbox"
                        class="size-4"
                    />
                    Usuario activo
                </label>
                <p
                    v-if="formEdicion.errors.activo"
                    class="mt-1 text-xs text-red-600"
                >
                    {{ formEdicion.errors.activo }}
                </p>

                <div class="flex justify-end gap-2">
                    <button type="button" @click="cerrarEdicion">
                        Cancelar
                    </button>

                    <button
                        type="submit"
                        class="rounded bg-blue-600 px-4 py-2 text-white disabled:opacity-50"
                        :disabled="formEdicion.processing"
                    >
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
