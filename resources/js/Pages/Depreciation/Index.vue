<script setup>
import { Head } from '@inertiajs/vue3';
import { usePage, router } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import DataTable from '@/Components/App/DataTable.vue';
import FlashSnackbar from '@/Components/App/FlashSnackbar.vue';
import { useConfirm } from '@/composables/useConfirm';

const page = usePage();
const { ask } = useConfirm();
const paginator = page.props.assets ?? { data: [], total: 0, current_page: 1, last_page: 1, per_page: 20 };

const headers = [
    { title: 'Aset', key: 'asset', sortable: false },
    { title: 'Nilai Awal', align: 'end', key: 'initial_value', sortable: false },
    { title: 'Nilai Buku', align: 'end', key: 'book_value', sortable: false },
    { title: 'Metode', align: 'center', key: 'depreciation_method', sortable: false },
];

const calculate = async () => {
    if (await ask({ title: 'Hitung Depresiasi', message: 'Hitung depresiasi untuk semua aset sekarang?' })) {
        router.post(route('depreciation.calculate'), {}, { preserveScroll: true });
    }
};

const formatRp = (v) => v ? 'Rp ' + Number(v).toLocaleString('id-ID') : '-';
</script>

<template>
  <MaterioLayout>
    <Head title="Depresiasi Aset" />
    <PageHeader title="Data Depresiasi" :actions="[
      { label: 'Hitung Depresiasi', variant: 'primary', action: calculate }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
          <DataTable
            :paginator="paginator"
            :headers="headers"
          >
            <template #item.asset="{ item }">
              {{ item.asset_code }} — {{ item.name }}
            </template>
            <template #item.initial_value="{ item }">
              {{ formatRp(item.initial_value) }}
            </template>
            <template #item.book_value="{ item }">
              {{ item.book_value ? formatRp(item.book_value) : '-' }}
            </template>
            <template #item.depreciation_method="{ item }">
              {{ item.depreciation_method || '-' }}
            </template>
          </DataTable>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
