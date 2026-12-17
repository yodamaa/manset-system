<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { usePage, router } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import DataTable from '@/Components/App/DataTable.vue';
import FlashSnackbar from '@/Components/App/FlashSnackbar.vue';
import { useConfirm } from '@/composables/useConfirm';

const page = usePage();
const { ask } = useConfirm();
const paginator = page.props.assignments ?? { data: [], total: 0, current_page: 1, last_page: 1, per_page: 10 };
const filterForm = page.props.filters ?? {};

const headers = [
    { title: 'Aset', key: 'asset', sortable: false },
    { title: 'User', key: 'user', sortable: false },
    { title: 'Assigned At', key: 'assigned_at', sortable: false },
    { title: 'Expected Return', key: 'expected_return_date', sortable: false },
    { title: 'Status', align: 'center', key: 'status', sortable: false },
    { title: 'Aksi', align: 'end', key: 'actions', sortable: false },
];

const destroy = async (id) => {
    if (await ask({ title: 'Hapus Penugasan', message: 'Penugasan akan dihapus dan aset dikembalikan ke available. Lanjutkan?' })) {
        router.delete(route('asset-assignments.destroy', id), { preserveScroll: true });
    }
};

const applyFilters = () => {
    router.get(window.location.pathname, { search: filterForm.search }, { preserveState: true, preserveScroll: true, replace: true });
};
</script>

<template>
  <MaterioLayout>
    <Head title="Penugasan Aset" />
    <PageHeader title="Daftar Penugasan" :actions="[
      { label: '+ Buat Penugasan', to: route('asset-assignments.create'), variant: 'primary' }
    ]" />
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
            <template #item.asset="{ item }">
              {{ item.asset?.asset_code }} — {{ item.asset?.name }}
            </template>
            <template #item.user="{ item }">
              {{ item.user?.name || '-' }}
            </template>
            <template #item.actions="{ item }">
              <Link :href="route('asset-assignments.show', item.id)" class="text-blue-600 hover underline mr-2">Detail</Link>
              <Link :href="route('asset-assignments.edit', item.id)" class="text-blue-600 hover underline mr-2">Edit</Link>
              <button @click="destroy(item.id)" class="text-rose-600 hover underline">Hapus</button>
            </template>
          </DataTable>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
