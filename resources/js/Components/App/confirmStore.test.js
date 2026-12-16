import { describe, expect, it } from 'vitest';
import { createConfirmStore } from './confirmStore';

describe('confirmStore', () => {
    it('resolves true on accept', async () => {
        const store = createConfirmStore();
        const answer = store.ask({ message: 'Hapus?' });
        expect(store.state.open).toBe(true);
        store.accept();
        await expect(answer).resolves.toBe(true);
        expect(store.state.open).toBe(false);
    });

    it('resolves false on cancel', async () => {
        const store = createConfirmStore();
        const answer = store.ask({ message: 'Hapus?' });
        store.cancel();
        await expect(answer).resolves.toBe(false);
    });
});
