import { ref } from 'vue'
import { createConfirmStore } from '@/components/App/confirmStore'

export function useConfirm() {
    const store = createConfirmStore()

    const confirm = (opts = {}) => {
        store.ask(opts)
        return store.state.open ? Promise.resolve(store.state) : Promise.reject(new Error('Cancelled'))
    }

    const close = () => { store.state.open = false }

    return { store, confirm, close }
}
