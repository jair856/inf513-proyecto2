import React, { useState, useEffect } from 'react';
import { Bell, X, Smartphone, Loader2 } from 'lucide-react';
import { api } from '@/services/api';
import { useAviso } from '@/hooks/useAviso';

const SNOOZE_KEY = 'aupfich_push_prompt_snooze';

function urlBase64ToUint8Array(base64String: string): Uint8Array<ArrayBuffer> {
  const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
  const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
  const rawData = window.atob(base64);
  const buffer = new ArrayBuffer(rawData.length);
  const outputArray = new Uint8Array(buffer);

  for (let i = 0; i < rawData.length; ++i) {
    outputArray[i] = rawData.charCodeAt(i);
  }

  return outputArray;
}

export const NotificacionesPushBanner: React.FC = () => {
  const { avisar } = useAviso();
  const [mostrar, setMostrar] = useState<boolean>(false);
  const [cargando, setCargando] = useState<boolean>(false);

  const esMovil = /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent || '');

  useEffect(() => {
    // Verificar si el navegador soporta Web Push
    if (!('Notification' in window) || !('serviceWorker' in navigator)) {
      return;
    }

    if (Notification.permission === 'granted' || Notification.permission === 'denied') {
      return;
    }

    const pospuesto = localStorage.getItem(SNOOZE_KEY);
    if (pospuesto) {
      const fechaPospuesto = Number(pospuesto);
      if (Date.now() < fechaPospuesto) {
        return;
      }
    }

    // Mostrar el banner a los 3 segundos de entrar al panel
    const timer = setTimeout(() => {
      setMostrar(true);
    }, 3000);

    return () => clearTimeout(timer);
  }, []);

  const handlePosponer = () => {
    setMostrar(false);
    // Posponer por 7 días
    localStorage.setItem(SNOOZE_KEY, (Date.now() + 7 * 24 * 60 * 60 * 1000).toString());
  };

  const handleActivar = async () => {
    setCargando(true);
    try {
      const permiso = await Notification.requestPermission();
      if (permiso !== 'granted') {
        setMostrar(false);
        return;
      }

      // Obtener clave pública VAPID de la API
      const resConfig = await api.get<{ vapid_public_key: string }>('/push/config');
      const publicKey = resConfig.data.vapid_public_key;

      if (!publicKey) {
        setMostrar(false);
        return;
      }

      const registration = await navigator.serviceWorker.register('/sw.js');
      await navigator.serviceWorker.ready;

      const subscription = await registration.pushManager.subscribe({
        userVisibleOnly: true,
        applicationServerKey: urlBase64ToUint8Array(publicKey),
      });

      const subJson = subscription.toJSON();
      await api.post('/push/subscriptions', {
        endpoint: subJson.endpoint,
        keys: {
          p256dh: subJson.keys?.p256dh,
          auth: subJson.keys?.auth,
        },
        content_encoding: 'aes128gcm',
        dispositivo_tipo: esMovil ? 'mobile' : 'desktop',
        dispositivo_nombre: navigator.userAgent.slice(0, 80),
      });

      avisar('Notificaciones push activadas en este dispositivo.', 'success');
      setMostrar(false);
    } catch {
      setMostrar(false);
    } finally {
      setCargando(false);
    }
  };

  if (!mostrar) return null;

  return (
    <div
      className="position-fixed bottom-0 end-0 m-3 z-3 shadow-lg rounded-3 border bg-body p-3"
      style={{ maxWidth: '380px' }}
      role="region"
      aria-label="Aviso de notificaciones push"
    >
      <div className="d-flex align-items-start gap-3">
        <div className="p-2 bg-primary-subtle text-primary rounded-circle flex-shrink-0">
          {esMovil ? <Smartphone size={22} /> : <Bell size={22} />}
        </div>
        <div className="flex-grow-1">
          <h6 className="fw-bold mb-1 text-body">
            {esMovil
              ? '¿Deseas recibir avisos en tu celular?'
              : '¿Deseas recibir avisos en este equipo?'}
          </h6>
          <p className="text-secondary small mb-3">
            Te notificaremos sobre comunicados oficiales, respuestas de tu buzón y novedades gremiales en tiempo real.
          </p>
          <div className="d-flex align-items-center gap-2">
            <button
              type="button"
              className="btn btn-sm btn-outline-secondary"
              onClick={handlePosponer}
              disabled={cargando}
            >
              Ahora no
            </button>
            <button
              type="button"
              className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
              onClick={handleActivar}
              disabled={cargando}
            >
              {cargando && <Loader2 size={13} className="animate-spin" />}
              <span>{cargando ? 'Activando...' : 'Activar Alertas'}</span>
            </button>
          </div>
        </div>
        <button
          type="button"
          className="btn-close p-1 flex-shrink-0"
          onClick={handlePosponer}
          aria-label="Cerrar aviso"
        >
          <X size={14} />
        </button>
      </div>
    </div>
  );
};
