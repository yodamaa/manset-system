<script setup>
import { Head, Link } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';
import { ref } from 'vue';

const fiscalYear = ref(new Date().getFullYear());

const applyFilters = () => {
    router.get(window.location.pathname, { year: fiscalYear.value }, { preserveState: true, preserveScroll: true, replace: true });
};
</script>

<template>
  <MaterioLayout>
    <Head title="Laporan Depresiasi" />
    <PageHeader title="Laporan Depresiasi" :actions="[
      { label: 'Filter', action: applyFilters, variant: 'outline' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200 p-6">
          <VRow>
            <VCol cols="12">
              <VTextField v-model="fiscalYear" label="Tahun Fiskal" type="number" />
            </VCol>
          </VRow>

          <div class="mt-6 text-sm text-slate-600">
            <p>Data laporan depresiasi akan muncul di sini setelah filter diterapkan.</p>
          </div>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
