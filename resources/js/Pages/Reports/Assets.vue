<script setup>
import { Head, Link } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const dateRange = ref({
    start: '',
    end: '',
});

const applyFilters = () => {
    router.get(window.location.pathname, { start: dateRange.value.start, end: dateRange.value.end }, { preserveState: true, preserveScroll: true, replace: true });
};
</script>

<template>
  <MaterioLayout>
    <Head title="Laporan Aset" />
    <PageHeader title="Laporan Aset" :actions="[
      { label: 'Filter', variant: 'outline' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200 p-6">
          <div class="mt-4">
            <VRow>
              <VCol cols="12">
                <VTextField v-model="dateRange.start" label="Tanggal Mulai" type="date" />
              </VCol>
              <VCol cols="12">
                <VTextField v-model="dateRange.end" label="Tanggal Akhir" type="date" />
              </VCol>
            </VRow>
          </div>

          <div class="mt-6 text-sm text-slate-600">
            <!-- Report data table / summary -->
            <p>Data laporan aset akan muncul di sini setelah filter diterapkan.</p>
          </div>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
