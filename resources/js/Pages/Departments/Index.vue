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
const paginator = page.props.departments ?? { data: [], total: 0, current_page: 1, last_page: 1 };
const filterForm = page.props.filters ?? {};

const headers = [
    { text: 'Kode', align: 'start', sortable: false },
    { text: 'Nama Departemen', align: 'start', sortable: false },
    { text: 'Lokasi', align: 'start', sortable: false },
    { text: 'Kepala', align: 'start', sortable: false },
    { text: 'Aksi', align: 'end', sortable: false },
];

const destroy = async (id) => {
    if (await ask({ title: 'Hapus Departemen', message: 'Departemen akan dihapus. Lanjutkan?' })) {
        router.delete(route('departments.destroy', id), { preserveScroll: true });
    }
};

const applyFilters = () => {
    router.get(window.location.pathname, { search: filterForm.search }, { preserveState: true, preserveScroll: true, replace: true });
};
</script>

<template>
  <MaterioLayout>
    <Head title="Departemen" />
    <PageHeader title="Daftar Departemen" :actions="[
      { label: '+ Tambah Departemen', to: route('departments.create'), variant: 'primary' }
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
            <template #item.actions="{ item }">
              <Link :href="route('departments.edit', item.id)" class="text-blue-600 hover underline mr-2">Edit</Link>
              <button @click="destroy(item.id)" class="text-rose-600 hover underline">Hapus</button>
            </template>
          </DataTable>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
