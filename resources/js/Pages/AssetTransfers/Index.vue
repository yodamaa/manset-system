<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { usePage, router } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import DataTable from '@/components/App/DataTable.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';

const page = usePage();
const paginator = page.props.transfers ?? { data: [], total: 0, current_page: 1, last_page: 1 };
const filterForm = page.props.filters ?? {};

const headers = [
    { text: 'Aset', align: 'start', sortable: false },
    { text: 'Dari', align: 'start', sortable: false },
    { text: 'Ke', align: 'start', sortable: false },
    { text: 'Tanggal', align: 'start', sortable: false },
    { text: 'Alasan', align: 'start', sortable: false },
];

const applyFilters = () => {
    router.get(window.location.pathname, { search: filterForm.search }, { preserveState: true, preserveScroll: true, replace: true });
};
</script>

<template>
  <MaterioLayout>
    <Head title="Transfer Aset" />
    <PageHeader title="Daftar Transfer" :actions="[
      { label: '+ Transfer Baru', to: route('asset-transfers.create'), variant: 'primary' }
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
          />
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
