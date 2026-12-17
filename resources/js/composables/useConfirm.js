import { confirmStore } from '@/Components/App/confirmStore'

export function useConfirm() {
    return {
        store: confirmStore,
        ask: (opts = {}) => confirmStore.ask(opts),
        confirm: (opts = {}) => confirmStore.ask(opts),
        close: () => confirmStore.cancel(),
    }
}
