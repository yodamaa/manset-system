<template>
  <AuthenticatedLayout>
    <Head title="Log Maintenance Aset" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Log Maintenance Aset</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
          {{ $page.props.flash?.success }}
        </div>

        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-lg font-semibold text-gray-900">Riwayat Perawatan</h3>
          <Link :href="route('maintenance-logs.create')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ Catat Maintenance</Link>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div v-if="logs.data.length > 0" class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
              <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                  <th class="px-6 py-3">Aset</th>
                  <th class="px-6 py-3">Tgl Perawatan</th>
                  <th class="px-6 py-3">Tipe</th>
                  <th class="px-6 py-3">Deskripsi Pekerjaan</th>
                  <th class="px-6 py-3">Teknisi/Vendor</th>
                  <th class="px-6 py-3">Biaya</th>
                  <th class="px-6 py-3">Status</th>
                  <th class="px-6 py-3">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="log in logs.data" :key="log.id" class="border-b hover:bg-gray-50">
                  <td class="px-6 py-4 font-medium text-gray-900">{{ log.asset?.asset_code }}</td>
                  <td class="px-6 py-4">{{ log.maintenance_date }}</td>
                  <td class="px-6 py-4">{{ log.maintenance_type }}</td>
                  <td class="px-6 py-4">{{ log.work_description }}</td>
                  <td class="px-6 py-4">{{ log.technician_name || log.vendor_name || '-' }}</td>
                  <td class="px-6 py-4">Rp {{ log.actual_cost ? Number(log.actual_cost).toLocaleString('id-ID') : '-' }}</td>
                  <td class="px-6 py-4"><span :class="statusBadge(log.status)">{{ log.status }}</span></td>
                  <td class="px-6 py-4 flex gap-2">
                    <Link :href="route('maintenance-logs.edit', log.id)" class="text-blue-600 hover:text-blue-900">Edit</Link>
                    <button @click="deleteLog(log.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="p-6 text-center text-gray-500">Belum ada riwayat maintenance.</div>
        </div>

        <div v-if="logs.links" class="mt-4 flex justify-center gap-2">
          <template v-for="link in logs.links" :key="link.label">
            <Link v-if="link.url" :href="link.url" :class="['px-3 py-2 text-sm border rounded', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50']"  v-html="link.label" />
            <span v-else :class="['px-3 py-2 text-sm border rounded', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50']"  v-html="link.label" />
          </template>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({ logs: Object });

const statusBadge = (status) => {
  const classes = {
    scheduled: 'px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800',
    in_progress: 'px-2 py-1 text-xs rounded bg-blue-100 text-blue-800',
    completed: 'px-2 py-1 text-xs rounded bg-green-100 text-green-800',
    cancelled: 'px-2 py-1 text-xs rounded bg-gray-100 text-gray-800',
    postponed: 'px-2 py-1 text-xs rounded bg-purple-100 text-purple-800',
  };
  return classes[status] || 'px-2 py-1 text-xs rounded bg-gray-100 text-gray-800';
};

const deleteLog = (id) => {
  if (confirm('Hapus log maintenance ini?')) {
    router.delete(route('maintenance-logs.destroy', id));
  }
};
</script>