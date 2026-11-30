import { avisar } from '@/composables/useAviso';
import { api } from '@/stores/auth';

type MostrarError = (mensaje: string) => void;

const mostrarErrorPorDefecto: MostrarError = (mensaje) =>
    avisar(mensaje, 'error');

const mensajeError = async (error: any): Promise<string> => {
    let mensaje = error.response?.data?.message;

    if (error.response?.data instanceof Blob) {
        try {
            const body = JSON.parse(await error.response.data.text());
            mensaje = body.message;
        } catch {
            // Usar el mensaje genérico si la respuesta no es JSON.
        }
    }

    return mensaje || 'No se pudo abrir el archivo. Intenta nuevamente.';
};

export async function abrirArchivo(
    endpoint: string,
    mostrarError: MostrarError = mostrarErrorPorDefecto,
): Promise<void> {
    // Abrir la pestaña de forma síncrona dentro del clic para evitar el bloqueo.
    const ventana = window.open('', '_blank');

    if (!ventana) {
        mostrarError(
            'El navegador bloqueó la ventana emergente. Permite las ventanas emergentes para este sitio e intenta nuevamente.',
        );

        return;
    }

    try {
        const response = await api.get(endpoint, {
            responseType: 'blob',
        });

        const contentType = String(
            response.headers['content-type'] || 'application/octet-stream',
        ).toLowerCase();
        const blob = new Blob([response.data], { type: contentType });
        const objectUrl = URL.createObjectURL(blob);

        const esPrevisualizable =
            contentType.includes('pdf') ||
            contentType.includes('image') ||
            contentType.includes('text/plain');

        if (esPrevisualizable) {
            ventana.location.href = objectUrl;
        } else {
            ventana.close();
            const link = document.createElement('a');
            link.href = objectUrl;

            const disposition = response.headers['content-disposition'] || '';
            const match = disposition.match(
                /filename\*?=['"]?(?:UTF-\d['"]*)?([^;\r\n"']*)['"]?/i,
            );
            const nombreDescarga =
                match && match[1] ? decodeURIComponent(match[1]) : 'documento';
            link.setAttribute('download', nombreDescarga);

            document.body.appendChild(link);
            link.click();
            link.remove();
        }

        window.setTimeout(() => URL.revokeObjectURL(objectUrl), 60000);
    } catch (error: any) {
        ventana.close();

        // El interceptor de la sesión ya redirige al login ante un 401.
        if (error.response?.status === 401) {
            return;
        }

        mostrarError(await mensajeError(error));
    }
}
