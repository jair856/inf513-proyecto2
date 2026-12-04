import { useCallback } from 'react';

export const useFechas = () => {
  const formatearFecha = useCallback((fechaStr?: string | null): string => {
    if (!fechaStr) return '-';
    try {
      const fecha = new Date(fechaStr);
      if (Number.isNaN(fecha.getTime())) return fechaStr;
      return new Intl.DateTimeFormat('es-BO', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
      }).format(fecha);
    } catch {
      return fechaStr;
    }
  }, []);

  const formatearFechaHora = useCallback((fechaStr?: string | null): string => {
    if (!fechaStr) return '-';
    try {
      const fecha = new Date(fechaStr);
      if (Number.isNaN(fecha.getTime())) return fechaStr;
      return new Intl.DateTimeFormat('es-BO', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      }).format(fecha);
    } catch {
      return fechaStr;
    }
  }, []);

  return {
    formatearFecha,
    formatearFechaHora,
  };
};
