import axios, { AxiosError, InternalAxiosRequestConfig } from 'axios';

const rawBaseUrl = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';
const trimTrailingSlashes = (url: string): string => {
  let end = url.length;
  while (end > 0 && url[end - 1] === '/') {
    end -= 1;
  }
  return url.slice(0, end);
};
export const API_BASE_URL = trimTrailingSlashes(rawBaseUrl);

export const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
});

let routerNavigate: ((to: string) => void) | null = null;
let sessionExpiredCallback: (() => void) | null = null;
let isRedirectingToLogin = false;

export const setRouterNavigate = (navigate: (to: string) => void) => {
  routerNavigate = navigate;
};

export const setSessionExpiredCallback = (cb: () => void) => {
  sessionExpiredCallback = cb;
};

api.interceptors.request.use((config: InternalAxiosRequestConfig) => {
  const token = localStorage.getItem('aupfich_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }

  // Si la URL llamada empieza con /api/ y baseURL ya termina con /api, normalizar
  if (config.url && config.url.startsWith('/api/')) {
    config.url = config.url.substring(4);
  }

  return config;
});

api.interceptors.response.use(
  (response) => response,
  (error: AxiosError<any>) => {
    const status = error.response?.status;
    const url = String(error.config?.url ?? '');

    // Rutas públicas que no deben tratarse como sesión expirada en caso de 401
    const isPublicRoute =
      url.includes('auth/login') ||
      url.includes('visitas') ||
      url.includes('publico/');

    if (status === 401 && !isPublicRoute) {
      if (!isRedirectingToLogin) {
        isRedirectingToLogin = true;
        localStorage.removeItem('aupfich_token');

        try {
          sessionStorage.setItem(
            'aupfich_aviso_sesion',
            'Sesión expirada por inactividad. Ingrese nuevamente.'
          );
        } catch {}

        if (sessionExpiredCallback) {
          try {
            sessionExpiredCallback();
          } catch {}
        }

        if (routerNavigate && window.location.pathname !== '/login') {
          routerNavigate('/login');
        } else if (window.location.pathname !== '/login') {
          window.location.href = '/login';
        }

        setTimeout(() => {
          isRedirectingToLogin = false;
        }, 1000);
      }
    }

    return Promise.reject(error);
  }
);

export default api;
