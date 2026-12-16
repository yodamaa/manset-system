export function buildIndexQuery(filters = {}, page) {
    const query = {};
    Object.entries(filters).forEach(([key, value]) => {
        if (value !== '' && value !== null && value !== undefined) query[key] = value;
    });
    if (page && page > 1) query.page = page;
    return query;
}

export function tablePageMeta(paginator) {
    return {
        page: paginator?.current_page ?? 1,
        itemsPerPage: paginator?.per_page ?? 10,
        pageCount: paginator?.last_page ?? 1,
        total: paginator?.total ?? 0,
        from: paginator?.from ?? 0,
        to: paginator?.to ?? 0,
    };
}
