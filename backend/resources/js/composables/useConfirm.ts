import { readonly, ref } from 'vue';

export interface ConfirmarOpciones {
    titulo: string;
    mensaje: string;
    textoConfirmar: string;
    textoCancelar?: string;
    peligro?: boolean;
}

const dialogo = ref<ConfirmarOpciones | null>(null);
let resolver: ((confirmado: boolean) => void) | null = null;
let elementoAnterior: HTMLElement | null = null;

export function confirmar(opciones: ConfirmarOpciones): Promise<boolean> {
    resolver?.(false);
    elementoAnterior =
        document.activeElement instanceof HTMLElement
            ? document.activeElement
            : null;
    dialogo.value = {
        ...opciones,
        textoCancelar: opciones.textoCancelar ?? 'Cancelar',
        peligro: opciones.peligro ?? false,
    };

    return new Promise((resolve) => {
        resolver = resolve;
    });
}

export function resolverConfirmacion(confirmado: boolean): HTMLElement | null {
    const resolverActual = resolver;
    const focoAnterior = elementoAnterior;
    resolver = null;
    elementoAnterior = null;
    dialogo.value = null;
    resolverActual?.(confirmado);

    return focoAnterior;
}

export function useConfirm() {
    return { dialogo: readonly(dialogo), confirmar };
}
