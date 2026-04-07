import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function usePermissions() {
    const page = usePage();

    const permissions = computed(() => page.props.auth?.permissions || []);
    const roles = computed(() => page.props.auth?.roles || []);

    const can = (permission) => {
        if (roles.value.includes('super_admin') || roles.value.includes('restaurant_owner')) {
            return true;
        }
        return permissions.value.includes(permission);
    };

    const hasRole = (role) => roles.value.includes(role);

    const canAny = (...perms) => perms.some(p => can(p));

    return { can, hasRole, canAny, permissions, roles };
}
