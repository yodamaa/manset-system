<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';

const page = usePage();
const asset = page.props.asset;
</script>

<template>
  <MaterioLayout>
    <Head title="Detail Aset" />
    <PageHeader title="Detail Aset" :actions="[
      { label: 'Edit', to: route('assets.edit', asset.id), variant: 'outline' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-6 p-6">
            <div class="md:col-span-8">
              <VCard>
                <VCardTitle>Kode Aset: {{ asset.asset_code }}</VCardTitle>
                <VCardText>
                  <VRow>
                    <VCol cols="12">
                      <span class="font-medium text-slate-700">Nama</span><br />
                      {{ asset.name }}
                    </VCol>
                    <VCol cols="12">
                      <span class="font-medium text-slate-700">Kategori</span><br />
                      {{ asset.category?.name || '-' }}
                    </VCol>
                  </VRow>
                  <VRow>
                    <VCol cols="12">
                      <span class="font-medium text-slate-700">Lokasi</span><br />
                      {{ asset.location?.name || '-' }}
                    </VCol>
                    <VCol cols="12">
                      <span class="font-medium text-slate-700">Departemen</span><br />
                      {{ asset.department?.name || '-' }}
                    </VCol>
                  </VRow>
                  <VRow>
                    <VCol cols="12">
                      <span class="font-medium text-slate-700">Status</span><br />
                      {{ asset.status || '-' }}
                    </VCol>
                    <VCol cols="12">
                      <span class="font-medium text-slate-700">Kondisi</span><br />
                      {{ asset.condition || '-' }}
                    </VCol>
                  </VRow>
                </VCardText>
              </VCard>
            </div>
            
            <div class="md:col-span-4 p-4 bg-gray-50">
              <VCard>
                <VCardTitle>Galeri Foto</VCardTitle>
                <VCardText>
                  <div class="grid grid-cols-2 gap-2">
                    <img v-for="(photo, i) in (asset.photos || [])" :key="i" :src="photo" :alt="`asset-photo-${i}`" class="img-thumbnail" />
                  </div>
                </VCardText>
              </VCard>
            </div>
          </div>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>