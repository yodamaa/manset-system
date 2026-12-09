<template>
  <AuthenticatedLayout>
    <Head :title="`Detail Aset: ${asset.asset_code} - ${asset.name}`" />
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          Detail Aset: {{ asset.asset_code }} - {{ asset.name }}
        </h2>
        <div class="flex gap-2">
          <Link :href="route('assets.edit', asset.id)" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Edit</Link>
          <Link :href="route('assets.index')" class="px-4 py-2 border rounded text-gray-700 hover:bg-gray-50">Kembali</Link>
        </div>
      </div>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Main Details -->
        <div class="bg-white p-6 rounded-lg shadow grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <h3 class="text-lg font-semibold mb-4 border-b pb-2">Informasi Umum</h3>
            <dl class="space-y-2">
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Kode Aset:</dt><dd class="font-bold">{{ asset.asset_code }}</dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Nama:</dt><dd>{{ asset.name }}</dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Kategori:</dt><dd>{{ asset.category?.name || '-' }}</dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Lokasi:</dt><dd>{{ asset.location?.name || '-' }}</dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Departemen:</dt><dd>{{ asset.department?.name || '-' }}</dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Status:</dt><dd><span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">{{ asset.status }}</span></dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Kondisi:</dt><dd>{{ asset.condition }}</dd></div>
            </dl>
          </div>

          <div>
            <h3 class="text-lg font-semibold mb-4 border-b pb-2">Detail & Pembelian</h3>
            <dl class="space-y-2">
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Brand/Pabrikan:</dt><dd>{{ asset.brand_manufacturer || '-' }}</dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Model/Tipe:</dt><dd>{{ asset.model_type || '-' }}</dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Nomor Seri:</dt><dd>{{ asset.serial_number || '-' }}</dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Supplier:</dt><dd>{{ asset.supplier || '-' }}</dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Harga Pembelian:</dt><dd>Rp {{ Number(asset.purchase_price).toLocaleString('id-ID') }}</dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Tgl Pembelian:</dt><dd>{{ asset.purchase_date || '-' }}</dd></div>
              <div class="flex justify-between"><dt class="font-medium text-gray-500">Garansi s/d:</dt><dd>{{ asset.warranty_expiry_date || '-' }}</dd></div>
            </dl>
          </div>
        </div>

        <!-- Description -->
        <div v-if="asset.description" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <h3 class="text-lg font-semibold mb-2">Deskripsi</h3>
          <p class="text-gray-700 whitespace-pre-line">{{ asset.description }}</p>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({ asset: Object });
</script>