import { describe, expect, it } from 'vitest';
import { buildIndexQuery, tablePageMeta } from './inertiaTable';

describe('buildIndexQuery', () => {
    it('keeps active filters when changing page', () => {
        expect(buildIndexQuery({ search: 'laptop', category_id: 2 }, 3))
            .toEqual({ search: 'laptop', category_id: 2, page: 3 });
    });

    it('drops empty and nullish filters', () => {
        expect(buildIndexQuery({ search: '', category_id: null, status: 'available' }, 1))
            .toEqual({ status: 'available' });
    });
});

describe('tablePageMeta', () => {
    it('maps laravel paginator to vuetify table meta', () => {
        expect(tablePageMeta({ current_page: 2, last_page: 5, per_page: 10, total: 47, from: 11, to: 20 }))
            .toEqual({ page: 2, itemsPerPage: 10, pageCount: 5, total: 47, from: 11, to: 20 });
    });
});
