import { reactive } from 'vue';

export function createConfirmStore() {
    const state = reactive({ open: false, title: 'Konfirmasi', message: '' });
    let resolver = null;

    const close = () => { state.open = false; resolver = null; };

    return {
        state,
        ask({ title = 'Konfirmasi', message = '' } = {}) {
            state.title = title;
            state.message = message;
            state.open = true;
            return new Promise((resolve) => { resolver = resolve; });
        },
        accept() { resolver?.(true); close(); },
        cancel() { resolver?.(false); close(); },
    };
}

export const confirmStore = createConfirmStore();
