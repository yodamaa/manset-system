<template>
  <AuthenticatedLayout>
    <Head title="Manajemen Lokasi" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Lokasi</h2>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div v-if="$page.props.flash?.success" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
          {{ $page.props.flash?.success }}
        </div>

        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-base font-semibold text-slate-800">Daftar Lokasi</h3>
          <Link :href="route('locations.create')" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">+ Tambah Lokasi</Link>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
          <div v-if="locations.data.length > 0" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
              <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <tr>
                  <th class="px-5 py-3.5 text-left">Kode</th>
                  <th class="px-5 py-3.5 text-left">Nama</th>
                  <th class="px-5 py-3.5 text-left">Parent</th>
                  <th class="px-5 py-3.5 text-left">Aset</th>
                  <th class="px-5 py-3.5 text-left">Dept</th>
                  <th class="px-5 py-3.5 text-left">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="loc in locations.data" :key="loc.id" class="border-b border-slate-100 hover:bg-slate-50/70 transition-colors">
                  <td class="px-5 py-3.5 font-medium text-slate-900 whitespace-nowrap">{{ loc.code }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ loc.name }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ loc.parent ? loc.parent.name : '-' }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ loc.assets_count }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ loc.departments_count }}</td>
                  <td class="px-5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                    <Link :href="route('locations.edit', loc.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-blue-700 hover:bg-blue-50">Edit</Link>
                    <button @click="deleteItem(loc.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">Hapus</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="px-6 py-12 text-center text-sm text-slate-500">Tidak ada lokasi.</div>
        </div>

        <div v-if="locations.links" class="mt-4 flex justify-center gap-2">
          <template v-for="link in locations.links" :key="link.label">
            <Link v-if="link.url" :href="link.url" :class="['px-3 py-2 text-sm border rounded-lg', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50']"  v-html="link.label" />
            <span v-else :class="['px-3 py-2 text-sm border rounded-lg', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50']"  v-html="link.label" />
          </template>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({ locations: Object });

const deleteItem = (id) => {
  if (confirm('Hapus lokasi ini?')) {
    router.delete(route('locations.destroy', id));
  }
};
</script>
