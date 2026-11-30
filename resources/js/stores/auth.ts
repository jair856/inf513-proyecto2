import axios from 'axios';
import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

// Instancia global de Axios
export const api = axios.create({
    baseURL: '',
    headers: {
        Accept: 'application/json',
    },
});

api.interceptors.request.use((config) => {
    const token = localStorage.getItem('aupfich_token');

    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }

    return config;
});

export const useAuthStore = defineStore('auth', () => {
    const user = ref<any>(null);
    const token = ref<string | null>(localStorage.getItem('aupfich_token'));
    const passwordChangeRequired = ref(false);
    const sessionTimeoutMinutes = 15;
    let inactivityTimer: any = null;

    const isLoggedIn = computed(() => !!token.value && !!user.value);
    const isPresidente = computed(() => user.value?.cargo === 'presidente');
    const isSecretarioGeneral = computed(
        () => user.value?.cargo === 'secretario_general',
    );
    const isSecretarioHacienda = computed(
        () => user.value?.cargo === 'secretario_hacienda',
    );
    const isDocenteAfiliado = computed(
        () => user.value?.cargo === 'docente_afiliado',
    );
    const hasDirectivaRole = computed(() => {
        return (
            !!user.value?.cargo_institucional &&
            user.value?.cargo_institucional !== 'docente_afiliado'
        );
    });
    const mustChangePassword = computed(
        () =>
            !!user.value?.must_change_password || passwordChangeRequired.value,
    );

    // Reiniciar temporizador de inactividad de 15 minutos (HU-03, CU-03)
    const resetInactivityTimer = () => {
        if (inactivityTimer) {
            clearTimeout(inactivityTimer);
        }

        if (!token.value) {
            return;
        }

        inactivityTimer = setTimeout(
            () => {
                void logout(
                    'Tu sesión se ha cerrado por 15 minutos de inactividad.',
                );
            },
            sessionTimeoutMinutes * 60 * 1000,
        );
    };

    const setupActivityListeners = () => {
        window.addEventListener('mousemove', resetInactivityTimer);
        window.addEventListener('keydown', resetInactivityTimer);
        window.addEventListener('click', resetInactivityTimer);
        window.addEventListener('scroll', resetInactivityTimer);
        resetInactivityTimer();
    };

    const removeActivityListeners = () => {
        window.removeEventListener('mousemove', resetInactivityTimer);
        window.removeEventListener('keydown', resetInactivityTimer);
        window.removeEventListener('click', resetInactivityTimer);
        window.removeEventListener('scroll', resetInactivityTimer);

        if (inactivityTimer) {
            clearTimeout(inactivityTimer);
        }
    };

    const login = async (arg1: any, arg2?: string) => {
        let payload: any = {};

        if (typeof arg1 === 'object') {
            payload = arg1;
        } else {
            payload = { email: arg1, password: arg2 };
        }

        const res = await api.post('/api/auth/login', payload);
        token.value = res.data.token;
        user.value = res.data.user;
        passwordChangeRequired.value = false;
        localStorage.setItem('aupfich_token', res.data.token);
        setupActivityListeners();

        return res.data;
    };

    const fetchMe = async () => {
        if (!token.value) {
            return null;
        }

        try {
            const res = await api.get('/api/auth/me');
            user.value = res.data;
            passwordChangeRequired.value = false;
            setupActivityListeners();

            return res.data;
        } catch {
            void logout();

            return null;
        }
    };

    const requirePasswordChange = () => {
        passwordChangeRequired.value = true;

        if (user.value) {
            user.value.must_change_password = true;
        }
    };

    const changePassword = async (
        current_password: string,
        new_password: string,
        new_password_confirmation: string,
    ) => {
        const res = await api.post('/api/auth/change-password', {
            current_password,
            new_password,
            new_password_confirmation,
        });

        if (user.value) {
            user.value.must_change_password = false;
        }

        passwordChangeRequired.value = false;

        return res.data;
    };

    const switchRole = async (targetCargo: string) => {
        const res = await api.post('/api/auth/switch-role', {
            cargo: targetCargo,
        });
        token.value = res.data.token;
        localStorage.setItem('aupfich_token', res.data.token);
        user.value = res.data.user;

        return res.data;
    };

    const clearSession = () => {
        token.value = null;
        user.value = null;
        passwordChangeRequired.value = false;
        localStorage.removeItem('aupfich_token');

        try {
            sessionStorage.removeItem('aupfich_redirect_after_login');
        } catch {}

        removeActivityListeners();
    };

    const logout = async (message?: string) => {
        try {
            if (token.value) {
                await api.post('/api/auth/logout');
            }
        } catch {}

        clearSession();

        if (message) {
            try {
                sessionStorage.setItem('aupfich_aviso_sesion', message);
            } catch {}
        }

        window.location.href = '/login';
    };

    return {
        user,
        token,
        isLoggedIn,
        isPresidente,
        isSecretarioGeneral,
        isSecretarioHacienda,
        isDocenteAfiliado,
        hasDirectivaRole,
        mustChangePassword,
        login,
        fetchMe,
        requirePasswordChange,
        changePassword,
        switchRole,
        clearSession,
        logout,
        resetInactivityTimer,
    };
});

let redirectingToLogin = false;

api.interceptors.response.use(
    (response) => response,
    (error: any) => {
        const status = error.response?.status;
        const url = String(error.config?.url ?? '');
        const isLoginRequest = url.includes('/api/auth/login');
        const isLogoutRequest = url.includes('/api/auth/logout');

        if (
            status === 403 &&
            error.response?.data?.code === 'password_change_required'
        ) {
            try {
                useAuthStore().requirePasswordChange();
            } catch {}
        }

        if (
            status === 401 &&
            !isLoginRequest &&
            !isLogoutRequest &&
            !redirectingToLogin &&
            window.location.pathname !== '/login'
        ) {
            redirectingToLogin = true;

            try {
                useAuthStore().clearSession();
            } catch {
                localStorage.removeItem('aupfich_token');
            }

            window.location.href = '/login';
        }

        return Promise.reject(error);
    },
);
