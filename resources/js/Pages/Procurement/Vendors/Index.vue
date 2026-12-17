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
const paginator = page.props.vendors ?? { data: [], total: 0, current_page: 1, last_page: 1 };
const filterForm = page.props.filters ?? {};

const headers = [
    { text: 'Nama', align: 'start', sortable: false },
    { text: 'Email', align: 'start', sortable: false },
    { text: 'Phone', align: 'start', sortable: false },
    { text: 'Status', align: 'center', sortable: false },
    { text: 'Aksi', align: 'end', sortable: false },
];

const destroy = async (id) => {
    if (await ask({ title: 'Hapus Supplier', message: 'Supplier akan dihapus. Lanjutkan?' })) {
        router.delete(route('vendors.destroy', id), { preserveScroll: true });
    }
};

const applyFilters = () => {
    router.get(window.location.pathname, { search: filterForm.search }, { preserveState: true, preserveScroll: true, replace: true });
};
</script>

<template>
  <MaterioLayout>
    <Head title="Vendor" />
    <PageHeader title="Daftar Vendor" :actions="[
      { label: '+ Tambah Vendor', to: route('vendors.create'), variant: 'primary' }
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
              <VChip :color="item.status === 'active' ? 'success' : 'warning'">{{ item.status }}</VChip>
            </template>
            <template #item.actions="{ item }">
              <Link :href="route('vendors.edit', item.id)" class="text-blue-600 hover underline mr-2">Edit</Link>
              <button @click="destroy(item.id)" class="text-rose-600 hover underline">Hapus</button>
            </template>
          </DataTable>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
