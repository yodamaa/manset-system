<script setup>
import { Head, Link } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';
</script>

<template>
  <MaterioLayout>
    <Head title="Laporan" />
    <PageHeader title="Pusat Laporan" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <VCard class="pa-6" elevation="2">
            <VCardTitle>Laporan Aset</VCardTitle>
            <VCardText>Lihat laporan detail aset berdasarkan kategori, lokasi, dan status.</VCardText>
            <VCardActions>
              <Link :href="route('reports.assets')" class="text-blue-600 hover underline font-medium">Buka Laporan &rarr;</Link>
            </VCardActions>
          </VCard>

          <VCard class="pa-6" elevation="2">
            <VCardTitle>Laporan Maintenance</VCardTitle>
            <VCardText>Lihat riwayat dan jadwal pemeliharaan aset secara komprehensif.</VCardText>
            <VCardActions>
              <Link :href="route('reports.maintenance')" class="text-blue-600 hover underline font-medium">Buka Laporan &rarr;</Link>
            </VCardActions>
          </VCard>

          <VCard class="pa-6" elevation="2">
            <VCardTitle>Laporan Depresiasi</VCardTitle>
            <VCardText>Hitung dan tinjau depresiasi nilai buku aset saat ini.</VCardText>
            <VCardActions>
              <Link :href="route('reports.depreciation')" class="text-blue-600 hover underline font-medium">Buka Laporan &rarr;</Link>
            </VCardActions>
          </VCard>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
