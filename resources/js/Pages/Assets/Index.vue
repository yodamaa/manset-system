<template>
  <AuthenticatedLayout>
    <Head title="Manajemen Aset" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Aset</h2>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div v-if="$page.props.flash?.success" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
          {{ $page.props.flash.success }}
        </div>

        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-base font-semibold text-slate-800">Daftar Aset</h3>
          <Link :href="route('assets.create')" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">+ Tambah Aset</Link>
        </div>

        <div class="mb-4 bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
          <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <input v-model="filterForm.search" @input="applyFilters" type="text" placeholder="Cari kode/nama/serial..." class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            <select v-model="filterForm.category_id" @change="applyFilters" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
              <option value="">Semua Kategori</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
            </select>
            <select v-model="filterForm.location_id" @change="applyFilters" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
              <option value="">Semua Lokasi</option>
              <option v-for="loc in locations" :key="loc.id" :value="loc.id">{{ loc.name }}</option>
            </select>
            <select v-model="filterForm.status" @change="applyFilters" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
              <option value="">Semua Status</option>
              <option value="available">Available</option>
              <option value="assigned">Assigned</option>
              <option value="under_maintenance">Under Maintenance</option>
              <option value="retired">Retired</option>
            </select>
            <select v-model="filterForm.condition" @change="applyFilters" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
              <option value="">Semua Kondisi</option>
              <option value="new">New</option>
              <option value="good">Good</option>
              <option value="fair">Fair</option>
              <option value="poor">Poor</option>
              <option value="damaged">Damaged</option>
            </select>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
          <div v-if="assets.data.length > 0" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
              <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <tr>
                  <th class="px-5 py-3.5 text-left">Kode</th>
                  <th class="px-5 py-3.5 text-left">Nama</th>
                  <th class="px-5 py-3.5 text-left">Kategori</th>
                  <th class="px-5 py-3.5 text-left">Lokasi</th>
                  <th class="px-5 py-3.5 text-left">Status</th>
                  <th class="px-5 py-3.5 text-left">Kondisi</th>
                  <th class="px-5 py-3.5 text-left">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="asset in assets.data" :key="asset.id" class="border-b border-slate-100 hover:bg-slate-50/70 transition-colors">
                  <td class="px-5 py-3.5 font-medium text-slate-900 whitespace-nowrap">{{ asset.asset_code }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ asset.name }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ asset.category?.name || '-' }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ asset.location?.name || '-' }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                    <span :class="statusClass(asset.status)">{{ asset.status }}</span>
                  </td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ asset.condition }}</td>
                  <td class="px-5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                    <Link :href="route('assets.show', asset.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-emerald-700 hover:bg-emerald-50">Detail</Link>
                    <Link :href="route('assets.edit', asset.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-blue-700 hover:bg-blue-50">Edit</Link>
                    <button @click="deleteItem(asset.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">Hapus</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="px-6 py-12 text-center text-sm text-slate-500">Tidak ada aset.</div>
        </div>

        <div v-if="assets.links && assets.links.length > 3" class="mt-4 flex justify-center gap-2">
          <template v-for="link in assets.links" :key="link.label">
            <Link v-if="link.url" :href="link.url" preserve-state :class="['px-3 py-2 text-sm border rounded-lg', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50']" v-html="link.label" />
            <span v-else :class="['px-3 py-2 text-sm border rounded-lg text-slate-400', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white border-slate-200']" v-html="link.label" />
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
    available: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
    assigned: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/20',
    under_maintenance: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20',
    retired: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-500/20',
  };
  return classes[status] || 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-500/20';
};
</script>