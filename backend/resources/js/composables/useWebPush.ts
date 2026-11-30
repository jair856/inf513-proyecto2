import { computed, readonly, shallowRef } from 'vue';
import { avisar } from '@/composables/useAviso';
import { api } from '@/stores/auth';

const SNOOZE_KEY = 'aupfich_push_prompt_snooze_until';
const MANUAL_OFF_KEY = 'aupfich_push_manual_off';

const soportado = shallowRef(false);
const requiereHttps = shallowRef(false);
const esMovil = shallowRef(false);
const esIos = shallowRef(false);
const esStandalone = shallowRef(false);
const servidorHabilitado = shallowRef(false);
const permiso = shallowRef<NotificationPermission | 'unsupported'>(
    'unsupported',
);
const suscrito = shallowRef(false);
const cargando = shallowRef(false);
const dispositivosCount = shallowRef(0);
const promptPosposto = shallowRef(false);
const bannerCerradoEnSesion = shallowRef(false);
const errorMensaje = shallowRef('');

let publicKeyCache: string | null = null;
let serviceWorkerListenerAttached = false;
let onPushReceivedCallback: (() => void) | null = null;
let onNavigateCallback: ((url: string) => void) | null = null;

function urlBase64ToUint8Array(base64String: string): Uint8Array<ArrayBuffer> {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding)
        .replace(/-/g, '+')
        .replace(/_/g, '/');
    const rawData = window.atob(base64);
    const buffer = new ArrayBuffer(rawData.length);
    const outputArray = new Uint8Array(buffer);

    for (let i = 0; i < rawData.length; ++i) {
        outputArray[i] = rawData.charCodeAt(i);
    }

    return outputArray;
}

function detectarDispositivo(): {
    tipo: 'mobile' | 'tablet' | 'desktop';
    nombre: string;
} {
    const ua = navigator.userAgent || '';

    let sistema = 'Equipo';

    if (/iPhone/i.test(ua)) {
        sistema = 'iPhone';
    } else if (
        /iPad/i.test(ua) ||
        (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1)
    ) {
        sistema = 'iPad';
    } else if (/Android/i.test(ua)) {
        sistema = 'Android';
    } else if (/Windows/i.test(ua)) {
        sistema = 'Windows';
    } else if (/Macintosh|Mac OS X/i.test(ua)) {
        sistema = 'macOS';
    } else if (/Linux/i.test(ua)) {
        sistema = 'Linux';
    }

    let navegador = 'Navegador';

    if (/Edg\//i.test(ua)) {
        navegador = 'Edge';
    } else if (/SamsungBrowser/i.test(ua)) {
        navegador = 'Samsung Internet';
    } else if (/OPR\//i.test(ua)) {
        navegador = 'Opera';
    } else if (/Firefox|FxiOS/i.test(ua)) {
        navegador = 'Firefox';
    } else if (/Chrome|CriOS/i.test(ua)) {
        navegador = 'Chrome';
    } else if (/Safari/i.test(ua)) {
        navegador = 'Safari';
    }

    const tipo: 'mobile' | 'tablet' | 'desktop' = /iPad|Tablet/i.test(ua)
        ? 'tablet'
        : /Android|iPhone|iPod|Mobile|Opera Mini/i.test(ua)
          ? 'mobile'
          : 'desktop';

    return {
        tipo,
        nombre: `${navegador} en ${sistema}`.slice(0, 120),
    };
}

function detectarSoporte(): void {
    const ua = navigator.userAgent || '';
    const secure = Boolean(window.isSecureContext);
    const ios =
        /iPhone|iPad|iPod/i.test(ua) ||
        (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const standalone =
        window.matchMedia?.('(display-mode: standalone)').matches === true ||
        (navigator as unknown as { standalone?: boolean }).standalone === true;
    const mobile = /Android|iPhone|iPad|iPod|Mobile|Opera Mini/i.test(ua);

    requiereHttps.value = !secure;
    esIos.value = ios;
    esStandalone.value = standalone;
    esMovil.value = mobile;

    const hasWebPush =
        secure &&
        'serviceWorker' in navigator &&
        'PushManager' in window &&
        'Notification' in window;

    soportado.value = hasWebPush;
    permiso.value = hasWebPush ? Notification.permission : 'unsupported';

    try {
        const snoozeUntil = Number(localStorage.getItem(SNOOZE_KEY) || '0');
        promptPosposto.value =
            Number.isFinite(snoozeUntil) && snoozeUntil > Date.now();
    } catch {
        promptPosposto.value = false;
    }
}

function resolverContentEncoding(): 'aes128gcm' | 'aesgcm' {
    const supported = (
        PushManager as unknown as { supportedContentEncodings?: string[] }
    ).supportedContentEncodings;

    if (
        Array.isArray(supported) &&
        !supported.includes('aes128gcm') &&
        supported.includes('aesgcm')
    ) {
        return 'aesgcm';
    }

    return 'aes128gcm';
}

async function registrarServiceWorker(): Promise<ServiceWorkerRegistration> {
    const basePath =
        (window as unknown as { APP_CONFIG?: { basePath?: string } }).APP_CONFIG
            ?.basePath || '/';
    const normalizedBase = basePath.endsWith('/') ? basePath : `${basePath}/`;
    const swUrl = `${normalizedBase}sw.js`;

    const registration = await navigator.serviceWorker.register(swUrl, {
        scope: normalizedBase,
    });
    await navigator.serviceWorker.ready;

    return registration;
}

async function enviarSuscripcionAlServidor(
    subscription: PushSubscription,
): Promise<void> {
    const json = subscription.toJSON();

    if (!json.endpoint || !json.keys?.p256dh || !json.keys?.auth) {
        throw new Error(
            'La suscripción del navegador no devolvió claves válidas.',
        );
    }

    const info = detectarDispositivo();

    await api.post('/api/push/subscriptions', {
        endpoint: json.endpoint,
        keys: {
            p256dh: json.keys.p256dh,
            auth: json.keys.auth,
        },
        content_encoding: resolverContentEncoding(),
        dispositivo_tipo: info.tipo,
        dispositivo_nombre: info.nombre,
    });
}

function adjuntarListenerServiceWorker(): void {
    if (serviceWorkerListenerAttached || !('serviceWorker' in navigator)) {
        return;
    }

    serviceWorkerListenerAttached = true;

    navigator.serviceWorker.addEventListener(
        'message',
        (event: MessageEvent) => {
            const data = event.data;

            if (!data || typeof data !== 'object') {
                return;
            }

            if (data.type === 'AUPFICH_PUSH_RECEIVED') {
                onPushReceivedCallback?.();

                return;
            }

            if (
                data.type === 'AUPFICH_NAVIGATE' &&
                typeof data.url === 'string'
            ) {
                onNavigateCallback?.(data.url);

                return;
            }

            if (data.type === 'AUPFICH_PUSH_SUB_CHANGED' && data.subscription) {
                const sub = data.subscription as PushSubscriptionJSON;

                if (sub.endpoint && sub.keys?.p256dh && sub.keys?.auth) {
                    const info = detectarDispositivo();
                    void api
                        .post('/api/push/subscriptions', {
                            endpoint: sub.endpoint,
                            keys: {
                                p256dh: sub.keys.p256dh,
                                auth: sub.keys.auth,
                            },
                            content_encoding: resolverContentEncoding(),
                            dispositivo_tipo: info.tipo,
                            dispositivo_nombre: info.nombre,
                        })
                        .catch(() => {});
                }
            }
        },
    );
}

async function cargarConfigServidor(): Promise<void> {
    try {
        const res = await api.get('/api/push/config');
        servidorHabilitado.value = Boolean(
            res.data?.enabled && res.data?.public_key,
        );
        publicKeyCache =
            typeof res.data?.public_key === 'string'
                ? res.data.public_key
                : null;
        dispositivosCount.value = Number(res.data?.dispositivos_count || 0);
    } catch {
        servidorHabilitado.value = false;
    }
}

export async function inicializarWebPush(options?: {
    onPushReceived?: () => void;
    onNavigate?: (url: string) => void;
}): Promise<void> {
    if (options?.onPushReceived) {
        onPushReceivedCallback = options.onPushReceived;
    }

    if (options?.onNavigate) {
        onNavigateCallback = options.onNavigate;
    }

    detectarSoporte();
    adjuntarListenerServiceWorker();
    await cargarConfigServidor();

    if (!soportado.value || !servidorHabilitado.value) {
        suscrito.value = false;

        return;
    }

    try {
        const registration = await registrarServiceWorker();
        permiso.value = Notification.permission;

        let existing = await registration.pushManager.getSubscription();
        const manualOff = (() => {
            try {
                return localStorage.getItem(MANUAL_OFF_KEY) === '1';
            } catch {
                return false;
            }
        })();

        if (existing) {
            await enviarSuscripcionAlServidor(existing);
            suscrito.value = true;
            await cargarConfigServidor();

            return;
        }

        if (permiso.value === 'granted' && !manualOff && publicKeyCache) {
            existing = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(publicKeyCache),
            });
            await enviarSuscripcionAlServidor(existing);
            suscrito.value = true;
            await cargarConfigServidor();

            return;
        }

        suscrito.value = false;
    } catch {
        suscrito.value = false;
    }
}

export async function activarNotificaciones(): Promise<boolean> {
    errorMensaje.value = '';
    detectarSoporte();

    if (!soportado.value) {
        avisar(
            'Este navegador no permite notificaciones push en este contexto.',
            'info',
        );

        return false;
    }

    if (!servidorHabilitado.value || !publicKeyCache) {
        await cargarConfigServidor();
    }

    if (!servidorHabilitado.value || !publicKeyCache) {
        errorMensaje.value =
            'El servidor aún no tiene configuradas las claves de notificación.';
        avisar(errorMensaje.value, 'error');

        return false;
    }

    cargando.value = true;

    try {
        localStorage.removeItem(MANUAL_OFF_KEY);
    } catch {}

    try {
        const permissionResult = await Notification.requestPermission();
        permiso.value = permissionResult;

        if (permissionResult === 'denied') {
            errorMensaje.value =
                'Bloqueaste el permiso en tu navegador. Puedes habilitarlo desde el ícono de candado junto a la dirección web.';
            avisar(errorMensaje.value, 'info', true);

            return false;
        }

        if (permissionResult !== 'granted') {
            return false;
        }

        const registration = await registrarServiceWorker();
        let subscription = await registration.pushManager.getSubscription();

        if (!subscription) {
            subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(publicKeyCache),
            });
        }

        await enviarSuscripcionAlServidor(subscription);
        suscrito.value = true;
        bannerCerradoEnSesion.value = true;
        await cargarConfigServidor();
        avisar('Notificaciones activadas en este dispositivo.', 'exito');

        return true;
    } catch (err: any) {
        errorMensaje.value =
            err?.response?.data?.message ||
            'No se pudieron activar las notificaciones en este dispositivo.';
        avisar(errorMensaje.value, 'error');

        return false;
    } finally {
        cargando.value = false;
    }
}

export async function desactivarNotificaciones(): Promise<void> {
    if (!soportado.value) {
        return;
    }

    cargando.value = true;
    errorMensaje.value = '';

    try {
        localStorage.setItem(MANUAL_OFF_KEY, '1');
    } catch {}

    try {
        const registration = await navigator.serviceWorker.getRegistration();
        const subscription = await registration?.pushManager.getSubscription();

        if (subscription) {
            await api
                .delete('/api/push/subscriptions', {
                    data: { endpoint: subscription.endpoint },
                })
                .catch(() => {});

            await subscription.unsubscribe();
        }

        suscrito.value = false;
        await cargarConfigServidor();
        avisar('Notificaciones push desactivadas en este dispositivo.', 'info');
    } catch {
        avisar(
            'No se pudo desactivar la suscripción en este navegador.',
            'error',
        );
    } finally {
        cargando.value = false;
    }
}

export function posponerPrompt(): void {
    bannerCerradoEnSesion.value = true;
    promptPosposto.value = true;

    try {
        const sevenDaysMs = 7 * 24 * 60 * 60 * 1000;
        localStorage.setItem(SNOOZE_KEY, String(Date.now() + sevenDaysMs));
    } catch {}
}

const necesitaInstalarIos = computed(
    () => esIos.value && !esStandalone.value && !soportado.value,
);

const mostrarBannerInvitacion = computed(() => {
    if (
        bannerCerradoEnSesion.value ||
        promptPosposto.value ||
        requiereHttps.value
    ) {
        return false;
    }

    if (necesitaInstalarIos.value) {
        return true;
    }

    return (
        soportado.value &&
        servidorHabilitado.value &&
        permiso.value === 'default' &&
        !suscrito.value
    );
});

export function useWebPush() {
    return {
        soportado: readonly(soportado),
        requiereHttps: readonly(requiereHttps),
        esMovil: readonly(esMovil),
        esIos: readonly(esIos),
        esStandalone: readonly(esStandalone),
        necesitaInstalarIos,
        servidorHabilitado: readonly(servidorHabilitado),
        permiso: readonly(permiso),
        suscrito: readonly(suscrito),
        cargando: readonly(cargando),
        dispositivosCount: readonly(dispositivosCount),
        errorMensaje: readonly(errorMensaje),
        mostrarBannerInvitacion,
        inicializarWebPush,
        activarNotificaciones,
        desactivarNotificaciones,
        posponerPrompt,
    };
}
