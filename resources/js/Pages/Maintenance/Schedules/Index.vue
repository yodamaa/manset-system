<template>
  <AuthenticatedLayout>
    <Head title="Jadwal Maintenance" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Jadwal Maintenance</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
          {{ $page.props.flash?.success }}
        </div>

        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-lg font-semibold text-gray-900">Daftar Jadwal</h3>
          <Link :href="route('maintenance-schedules.create')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ Buat Jadwal</Link>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div v-if="schedules.data.length > 0" class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
              <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                  <th class="px-6 py-3">Aset</th>
                  <th class="px-6 py-3">Tipe</th>
                  <th class="px-6 py-3">Next Maintenance</th>
                  <th class="px-6 py-3">Frekuensi</th>
                  <th class="px-6 py-3">Status</th>
                  <th class="px-6 py-3">Assigned To</th>
                  <th class="px-6 py-3">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="schedule in schedules.data" :key="schedule.id" class="border-b hover:bg-gray-50">
                  <td class="px-6 py-4 font-medium text-gray-900">{{ schedule.asset?.asset_code }}</td>
                  <td class="px-6 py-4">{{ schedule.maintenance_type }}</td>
                  <td class="px-6 py-4">{{ schedule.next_maintenance_date }}</td>
                  <td class="px-6 py-4">{{ schedule.frequency_value }} {{ schedule.frequency_unit }}</td>
                  <td class="px-6 py-4"><span :class="statusBadge(schedule.status)">{{ schedule.status }}</span></td>
                  <td class="px-6 py-4">{{ schedule.assigned_to || '-' }}</td>
                  <td class="px-6 py-4 flex gap-2">
                    <Link :href="route('maintenance-schedules.edit', schedule.id)" class="text-blue-600 hover:text-blue-900">Edit</Link>
                    <button @click="deleteSchedule(schedule.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="p-6 text-center text-gray-500">Tidak ada jadwal maintenance.</div>
        </div>

        <div v-if="schedules.links" class="mt-4 flex justify-center gap-2">
          <template v-for="link in schedules.links" :key="link.label">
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

defineProps({ schedules: Object });

const statusBadge = (status) => {
  const classes = {
    active: 'px-2 py-1 text-xs rounded bg-green-100 text-green-800',
    paused: 'px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800',
    completed: 'px-2 py-1 text-xs rounded bg-blue-100 text-blue-800',
    cancelled: 'px-2 py-1 text-xs rounded bg-gray-100 text-gray-800',
  };
  return classes[status] || 'px-2 py-1 text-xs rounded bg-gray-100 text-gray-800';
};

const deleteSchedule = (id) => {
  if (confirm('Hapus jadwal ini?')) {
    router.delete(route('maintenance-schedules.destroy', id));
  }
};
</script>