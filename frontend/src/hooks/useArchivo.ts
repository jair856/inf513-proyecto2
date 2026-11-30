import { useCallback, useState } from 'react';
import { api } from '@/services/api';
import { useAviso } from '@/hooks/useAviso';

export const useArchivo = () => {
  const [descargando, setDescargando] = useState<boolean>(false);
  const { avisar } = useAviso();

  const abrirArchivo = useCallback(
    async (endpoint: string) => {
      setDescargando(true);
      try {
        const response = await api.get(endpoint, { responseType: 'blob' });
        const contentType = String(response.headers['content-type'] || 'application/pdf');
        const blob = new Blob([response.data], {
          type: contentType,
        });
        const url = window.URL.createObjectURL(blob);
        window.open(url, '_blank');
        setTimeout(() => window.URL.revokeObjectURL(url), 60000);
      } catch {
        avisar('No se pudo abrir el archivo. Verifique sus permisos.', 'danger');
      } finally {
        setDescargando(false);
      }
    },
    [avisar]
  );

  const descargarArchivo = useCallback(
    async (endpoint: string, nombreSugerido?: string) => {
      setDescargando(true);
      try {
        const response = await api.get(endpoint, { responseType: 'blob' });
        let nombre = nombreSugerido;

        if (!nombre) {
          const disposition = String(response.headers['content-disposition'] || '');
          if (disposition && disposition.includes('filename=')) {
            const matches = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/.exec(disposition);
            if (matches && matches[1]) {
              nombre = matches[1].replace(/['"]/g, '');
            }
          }
        }

        const blob = new Blob([response.data]);
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = nombre || 'archivo_aupfich';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => window.URL.revokeObjectURL(url), 10000);
      } catch {
        avisar('Error al descargar el archivo.', 'danger');
      } finally {
        setDescargando(false);
      }
    },
    [avisar]
  );

  return {
    abrirArchivo,
    descargarArchivo,
    descargando,
  };
};
