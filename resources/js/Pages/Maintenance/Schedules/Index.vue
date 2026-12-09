<template>
  <AuthenticatedLayout>
    <Head title="Jadwal Maintenance" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Jadwal Maintenance</h2>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div v-if="$page.props.flash?.success" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
          {{ $page.props.flash?.success }}
        </div>

        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-base font-semibold text-slate-800">Daftar Jadwal</h3>
          <Link :href="route('maintenance-schedules.create')" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">+ Buat Jadwal</Link>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
          <div v-if="schedules.data.length > 0" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
              <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <tr>
                  <th class="px-5 py-3.5 text-left">Aset</th>
                  <th class="px-5 py-3.5 text-left">Tipe</th>
                  <th class="px-5 py-3.5 text-left">Next Maintenance</th>
                  <th class="px-5 py-3.5 text-left">Frekuensi</th>
                  <th class="px-5 py-3.5 text-left">Status</th>
                  <th class="px-5 py-3.5 text-left">Assigned To</th>
                  <th class="px-5 py-3.5 text-left">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="schedule in schedules.data" :key="schedule.id" class="border-b border-slate-100 hover:bg-slate-50/70 transition-colors">
                  <td class="px-5 py-3.5 font-medium text-slate-900 whitespace-nowrap">{{ schedule.asset?.asset_code }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ schedule.maintenance_type }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ schedule.next_maintenance_date }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ schedule.frequency_value }} {{ schedule.frequency_unit }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap"><span :class="statusBadge(schedule.status)">{{ schedule.status }}</span></td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ schedule.assigned_to || '-' }}</td>
                  <td class="px-5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                    <Link :href="route('maintenance-schedules.edit', schedule.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-blue-700 hover:bg-blue-50">Edit</Link>
                    <button @click="deleteSchedule(schedule.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">Hapus</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="px-6 py-12 text-center text-sm text-slate-500">Tidak ada jadwal maintenance.</div>
        </div>

        <div v-if="schedules.links" class="mt-4 flex justify-center gap-2">
          <template v-for="link in schedules.links" :key="link.label">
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

defineProps({ schedules: Object });

const statusBadge = (status) => {
  const classes = {
    active: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
    paused: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20',
    completed: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/20',
    cancelled: 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-500/20',
  };
  return classes[status] || 'inline-flex rounded-full px-2.5 py-1 text-xs font-medium bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-500/20';
};

const deleteSchedule = (id) => {
  if (confirm('Hapus jadwal ini?')) {
    router.delete(route('maintenance-schedules.destroy', id));
  }
};
</script>