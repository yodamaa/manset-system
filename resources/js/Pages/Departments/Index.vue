<template>
  <AuthenticatedLayout>
    <Head title="Manajemen Departemen" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Departemen</h2>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div v-if="$page.props.flash?.success" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
          {{ $page.props.flash?.success }}
        </div>

        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-base font-semibold text-slate-800">Daftar Departemen</h3>
          <Link :href="route('departments.create')" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">+ Tambah Departemen</Link>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
          <div v-if="departments.data.length > 0" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
              <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <tr>
                  <th class="px-5 py-3.5 text-left">Kode</th>
                  <th class="px-5 py-3.5 text-left">Nama</th>
                  <th class="px-5 py-3.5 text-left">Lokasi</th>
                  <th class="px-5 py-3.5 text-left">Kepala</th>
                  <th class="px-5 py-3.5 text-left">Aset</th>
                  <th class="px-5 py-3.5 text-left">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="dept in departments.data" :key="dept.id" class="border-b border-slate-100 hover:bg-slate-50/70 transition-colors">
                  <td class="px-5 py-3.5 font-medium text-slate-900 whitespace-nowrap">{{ dept.code }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ dept.name }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ dept.location ? dept.location.name : '-' }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ dept.head ? dept.head.name : '-' }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ dept.assets_count }}</td>
                  <td class="px-5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                    <Link :href="route('departments.edit', dept.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-blue-700 hover:bg-blue-50">Edit</Link>
                    <button @click="deleteItem(dept.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">Hapus</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="px-6 py-12 text-center text-sm text-slate-500">Tidak ada departemen.</div>
        </div>

        <div v-if="departments.links" class="mt-4 flex justify-center gap-2">
          <template v-for="link in departments.links" :key="link.label">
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

defineProps({ departments: Object });

const deleteItem = (id) => {
  if (confirm('Hapus departemen ini?')) {
    router.delete(route('departments.destroy', id));
  }
};
</script>
