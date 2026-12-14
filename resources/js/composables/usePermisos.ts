import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function usePermisos() {
    const page = usePage();

    const esSuperAdmin = computed(() => page.props.auth.esSuperAdmin === true);
    const permisos = computed(() => new Set(page.props.auth.permisos ?? []));

    function puedeLeer(modulo: string): boolean {
        return esSuperAdmin.value || permisos.value.has(`${modulo}.lectura`);
    }

    function puedeEscribir(modulo: string): boolean {
        return esSuperAdmin.value || permisos.value.has(`${modulo}.escritura`);
    }

    return { esSuperAdmin, puedeLeer, puedeEscribir };
}
