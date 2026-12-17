<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { usePage, router } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import DataTable from '@/Components/App/DataTable.vue';
import FlashSnackbar from '@/Components/App/FlashSnackbar.vue';
import { useConfirm } from '@/composables/useConfirm';
import { ref } from 'vue';

const page = usePage();
const { ask } = useConfirm();

// Filter state
const filterForm = page.props.filters ?? {};
const categories = page.props.categories ?? [];
const locations = page.props.locations ?? [];
const statuses = page.props.statuses ?? [];
const conditions = page.props.conditions ?? [];

// DataTable meta & handlers
const paginator = page.props.assets ?? { data: [], total: 0, current_page: 1, last_page: 1, per_page: 10, from: 0, to: 0 };
const headers = [
    { text: 'Kode Aset', align: 'start', sortable: false },
    { text: 'Nama', align: 'start', sortable: false },
    { text: 'Kategori', align: 'start', sortable: false },
    { text: 'Lokasi', align: 'start', sortable: false },
    { text: 'Status', align: 'center', sortable: false },
    { text: 'Kondisi', align: 'center', sortable: false },
    { text: 'Aksi', align: 'end', sortable: false },
];

// Fungsi hapus
const destroy = async (id) => {
    if (await ask({ title: 'Hapus Aset', message: 'Aset akan dihapus. Lanjutkan?' })) {
        router.delete(route('assets.destroy', id), { preserveScroll: true });
    }
};

// Fungsi filter
const applyFilters = () => {
    router.get(window.location.pathname, {
        preserveState: true, preserveScroll: true, replace: true,
        state: { search: filterForm.search, category_id: filterForm.category_id, location_id: filterForm.location_id, status: filterForm.status, condition: filterForm.condition },
    });
};
</script>

<template>
  <MaterioLayout>
    <Head title="Manajemen Aset" />
    <PageHeader title="Daftar Aset" :actions="[
      { label: '+ Tambah Aset', to: route('assets.create'), variant: 'primary' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div v-if="paginator.data.length > 0" class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
          <DataTable
            :paginator="paginator"
            :headers="headers"
            :search-value="filterForm.search"
            @search="applyFilters"
          >
            <template #item.actions="{ item }">
              <Link :href="route('assets.edit', item.id)" class="text-blue-600 hover underline mr-2">Edit</Link>
              <button @click="destroy(item.id)" class="text-rose-600 hover underline">Hapus</button>
            </template>
          </DataTable>
        </div>

        <div v-else class="px-6 py-12 text-center text-sm text-slate-500">
            Tidak ada aset. <Link :href="route('assets.create')" class="font-medium text-blue-600 hover:text-blue-700">Buat yang baru</Link>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>