<template>
  <AuthenticatedLayout>
    <Head title="Manajemen Aset" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Aset</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
          {{ $page.props.flash.success }}
        </div>

        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-lg font-semibold text-gray-900">Daftar Aset</h3>
          <Link :href="route('assets.create')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ Tambah Aset</Link>
        </div>

        <div class="mb-4 bg-white p-4 rounded-lg shadow">
          <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <input v-model="filterForm.search" @input="applyFilters" type="text" placeholder="Cari kode/nama/serial..." class="rounded-md border-gray-300 shadow-sm" />
            <select v-model="filterForm.category_id" @change="applyFilters" class="rounded-md border-gray-300 shadow-sm">
              <option value="">Semua Kategori</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
            </select>
            <select v-model="filterForm.location_id" @change="applyFilters" class="rounded-md border-gray-300 shadow-sm">
              <option value="">Semua Lokasi</option>
              <option v-for="loc in locations" :key="loc.id" :value="loc.id">{{ loc.name }}</option>
            </select>
            <select v-model="filterForm.status" @change="applyFilters" class="rounded-md border-gray-300 shadow-sm">
              <option value="">Semua Status</option>
              <option value="available">Available</option>
              <option value="assigned">Assigned</option>
              <option value="under_maintenance">Under Maintenance</option>
              <option value="retired">Retired</option>
            </select>
            <select v-model="filterForm.condition" @change="applyFilters" class="rounded-md border-gray-300 shadow-sm">
              <option value="">Semua Kondisi</option>
              <option value="new">New</option>
              <option value="good">Good</option>
              <option value="fair">Fair</option>
              <option value="poor">Poor</option>
              <option value="damaged">Damaged</option>
            </select>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div v-if="assets.data.length > 0" class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
              <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                  <th class="px-6 py-3">Kode</th>
                  <th class="px-6 py-3">Nama</th>
                  <th class="px-6 py-3">Kategori</th>
                  <th class="px-6 py-3">Lokasi</th>
                  <th class="px-6 py-3">Status</th>
                  <th class="px-6 py-3">Kondisi</th>
                  <th class="px-6 py-3">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="asset in assets.data" :key="asset.id" class="border-b hover:bg-gray-50">
                  <td class="px-6 py-4 font-medium text-gray-900">{{ asset.asset_code }}</td>
                  <td class="px-6 py-4">{{ asset.name }}</td>
                  <td class="px-6 py-4">{{ asset.category?.name || '-' }}</td>
                  <td class="px-6 py-4">{{ asset.location?.name || '-' }}</td>
                  <td class="px-6 py-4">
                    <span :class="statusClass(asset.status)">{{ asset.status }}</span>
                  </td>
                  <td class="px-6 py-4">{{ asset.condition }}</td>
                  <td class="px-6 py-4 flex gap-2">
                    <Link :href="route('assets.show', asset.id)" class="text-green-600 hover:text-green-900">Detail</Link>
                    <Link :href="route('assets.edit', asset.id)" class="text-blue-600 hover:text-blue-900">Edit</Link>
                    <button @click="deleteItem(asset.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="p-6 text-center text-gray-500">Tidak ada aset.</div>
        </div>

        <div v-if="assets.links && assets.links.length > 3" class="mt-4 flex justify-center gap-2">
          <template v-for="link in assets.links" :key="link.label">
            <Link v-if="link.url" :href="link.url" preserve-state :class="['px-3 py-2 text-sm border rounded', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50']" v-html="link.label" />
            <span v-else :class="['px-3 py-2 text-sm border rounded text-gray-400', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white']" v-html="link.label" />
          </template>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { reactive } from 'vue';

const props = defineProps({
  assets: Object,
  categories: Array,
  locations: Array,
  filters: Object,
});

const filterForm = reactive({
  search: props.filters?.search || '',
  category_id: props.filters?.category_id || '',
  location_id: props.filters?.location_id || '',
  status: props.filters?.status || '',
  condition: props.filters?.condition || '',
});

const applyFilters = () => {
  router.get(route('assets.index'), filterForm, { preserveState: true, replace: true });
};

const deleteItem = (id) => {
  if (confirm('Hapus aset ini?')) {
    router.delete(route('assets.destroy', id));
  }
};

const statusClass = (status) => {
  const classes = {
    available: 'px-2 py-1 text-xs rounded bg-green-100 text-green-800',
    assigned: 'px-2 py-1 text-xs rounded bg-blue-100 text-blue-800',
    under_maintenance: 'px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800',
    retired: 'px-2 py-1 text-xs rounded bg-gray-100 text-gray-800',
  };
  return classes[status] || 'px-2 py-1 text-xs rounded bg-gray-100 text-gray-800';
};
</script>