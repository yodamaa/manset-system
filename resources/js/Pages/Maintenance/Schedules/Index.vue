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
const paginator = page.props.schedules ?? { data: [], total: 0, current_page: 1, last_page: 1 };
const filterForm = page.props.filters ?? {};

const headers = [
    { text: 'Aset', align: 'start', sortable: false },
    { text: 'Tipe', align: 'start', sortable: false },
    { text: 'Jadwal', align: 'start', sortable: false },
    { text: 'Status', align: 'center', sortable: false },
    { text: 'Aksi', align: 'end', sortable: false },
];

const destroy = async (id) => {
    if (await ask({ title: 'Hapus Jadwal', message: 'Jadwal akan dihapus. Lanjutkan?' })) {
        router.delete(route('maintenance.schedules.destroy', id), { preserveScroll: true });
    }
};

const applyFilters = () => {
    router.get(window.location.pathname, { search: filterForm.search }, { preserveState: true, preserveScroll: true, replace: true });
};
</script>

<template>
  <MaterioLayout>
    <Head title="Jadwal Maintenance" />
    <PageHeader title="Daftar Jadwal" :actions="[
      { label: '+ Tambah Jadwal', to: route('maintenance.schedules.create'), variant: 'primary' }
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
              <Link :href="route('maintenance.schedules.edit', item.id)" class="text-blue-600 hover underline mr-2">Edit</Link>
              <button @click="destroy(item.id)" class="text-rose-600 hover underline">Hapus</button>
            </template>
          </DataTable>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
