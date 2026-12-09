<template>
  <AuthenticatedLayout>
    <Head title="Log Maintenance Aset" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Log Maintenance Aset</h2>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div v-if="$page.props.flash?.success" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
          {{ $page.props.flash?.success }}
        </div>

        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-base font-semibold text-slate-800">Riwayat Perawatan</h3>
          <Link :href="route('maintenance-logs.create')" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">+ Catat Maintenance</Link>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
          <div v-if="logs.data.length > 0" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
              <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <tr>
                  <th class="px-5 py-3.5 text-left">Aset</th>
                  <th class="px-5 py-3.5 text-left">Tgl Perawatan</th>
                  <th class="px-5 py-3.5 text-left">Tipe</th>
                  <th class="px-5 py-3.5 text-left">Deskripsi Pekerjaan</th>
                  <th class="px-5 py-3.5 text-left">Teknisi/Vendor</th>
                  <th class="px-5 py-3.5 text-left">Biaya</th>
                  <th class="px-5 py-3.5 text-left">Status</th>
                  <th class="px-5 py-3.5 text-left">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="log in logs.data" :key="log.id" class="border-b border-slate-100 hover:bg-slate-50/70 transition-colors">
                  <td class="px-5 py-3.5 font-medium text-slate-900 whitespace-nowrap">{{ log.asset?.asset_code }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ log.maintenance_date }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ log.maintenance_type }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ log.work_description }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ log.technician_name || log.vendor_name || '-' }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">Rp {{ log.actual_cost ? Number(log.actual_cost).toLocaleString('id-ID') : '-' }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap"><span :class="statusBadge(log.status)">{{ log.status }}</span></td>
                  <td class="px-5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                    <Link :href="route('maintenance-logs.edit', log.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-blue-700 hover:bg-blue-50">Edit</Link>
                    <button @click="deleteLog(log.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">Hapus</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="px-6 py-12 text-center text-sm text-slate-500">Belum ada riwayat maintenance.</div>
        </div>

        <div v-if="logs.links" class="mt-4 flex justify-center gap-2">
          <template v-for="link in logs.links" :key="link.label">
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

defineProps({ logs: Object });

const statusBadge = (status) => {
  const classes = {
    scheduled: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20',
    in_progress: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/20',
    completed: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
    cancelled: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-500/20',
    postponed: 'px-2 py-1 text-xs rounded bg-purple-100 text-purple-800',
  };
  return classes[status] || 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-500/20';
};

const deleteLog = (id) => {
  if (confirm('Hapus log maintenance ini?')) {
    router.delete(route('maintenance-logs.destroy', id));
  }
};
</script>