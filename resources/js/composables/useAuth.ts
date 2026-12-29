import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

interface User {
    id: number
    name: string
    email: string
}

interface Permission {
    id: number
    name: string
}

interface Notification {
    id: string
    type: string
    data: {
        title?: string
        message?: string
        url?: string
    }
    read_at: string | null
    created_at: string
}

interface SharedProps {
    auth: {
        user: User | null
        permissions: Permission | null
        notifications: Notification[]
    }
}

export function useAuth() {

    const page = usePage<SharedProps>()

    const user = computed(() => page.props.auth.user)

    const isAuthenticated = computed(() => !!user.value)

    return {
        user,
        isAuthenticated
    }
}
