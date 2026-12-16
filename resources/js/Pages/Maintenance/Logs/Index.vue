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
    { text: 'Vendor', align: 'start', sortable: false },
    { text: 'Tanggal', align: 'start', sortable: false },
    { text: 'Biaya', align: 'end', sortable: false },
    { text: 'Status', align: 'center', sortable: false },
    { text: 'Aksi', align: 'end', sortable: false },
];

const destroy = async (id) => {
    if (await ask({ title: 'Hapus Log', message: 'Log akan dihapus. Lanjutkan?' })) {
        router.delete(route('maintenance.logs.destroy', id), { preserveScroll: true });
    }
};

const applyFilters = () => {
    router.get(window.location.pathname, { search: filterForm.search }, { preserveState: true, preserveScroll: true, replace: true });
};
</script>

<template>
  <MaterioLayout>
    <Head title="Log Maintenance" />
    <PageHeader title="Daftar Log" :actions="[
      { label: '+ Tambah Log', to: route('maintenance.logs.create'), variant: 'primary' }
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
            <template #item.status="{ item }">
              <VChip :color="item.status === 'completed' ? 'success' : 'warning'">{{ item.status }}</VChip>
            </template>
            <template #item.actions="{ item }">
              <Link :to="route('maintenance.logs.edit', item.id)" class="text-blue-600 hover underline mr-2">Edit</Link>
              <button @click="destroy(item.id)" class="text-rose-600 hover underline">Hapus</button>
            </template>
          </DataTable>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
