<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { usePage, router } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import DataTable from '@/components/App/DataTable.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';
import { useConfirm } from '@/composables/useConfirm';

const page = usePage();
const { ask } = useConfirm();
const paginator = page.props.paginator ?? { data: [], total: 0, current_page: 1, last_page: 1 };
const filterForm = page.props.filters ?? {};

const headers = [
    { text: 'Aset', align: 'start', sortable: false },
    { text: 'User', align: 'start', sortable: false },
    { text: 'Assigned At', align: 'start', sortable: false },
    { text: 'Expected Return', align: 'start', sortable: false },
    { text: 'Status', align: 'center', sortable: false },
    { text: 'Aksi', align: 'end', sortable: false },
];

const returnAsset = async (id) => {
    if (await ask({ title: 'Kembalikan Aset', message: 'Konfirmasi pengembalian aset?' })) {
        router.post(route('asset-assignments.return', id), {}, { preserveScroll: true });
    }
};

const applyFilters = () => {
    router.get(window.location.pathname, { search: filterForm.search }, { preserveState: true, preserveScroll: true, replace: true });
};
</script>

<template>
  <MaterioLayout>
    <Head title="Penugasan Aset" />
    <PageHeader title="Daftar Penugasan" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
          <DataTable
            :paginator="paginator"
            :headers="headers"
            :search-value="filterForm.search"
            @search="applyFilters"
          >
            <template #item.actions="{ item }">
              <button v-if="!item.returned_at" @click="returnAsset(item.id)" class="text-blue-600 hover underline">Return</button>
            </template>
          </DataTable>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
