import { api } from '@/stores/auth';
import { avisar } from '@/composables/useAviso';

type MostrarError = (mensaje: string) => void;

const mostrarErrorPorDefecto: MostrarError = (mensaje) => avisar(mensaje, 'error');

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

        const contentType =
            response.headers['content-type'] || 'application/octet-stream';
        const blob = new Blob([response.data], { type: contentType });
        const objectUrl = URL.createObjectURL(blob);

        ventana.location.href = objectUrl;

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
