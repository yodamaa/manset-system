<template>
  <AuthenticatedLayout>
    <Head title="Penugasan Aset" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Penugasan Aset</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
          {{ $page.props.flash.success }}
        </div>

        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-lg font-semibold text-gray-900">Daftar Penugasan</h3>
          <Link :href="route('asset-assignments.create')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ Buat Penugasan</Link>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div v-if="assignments.data.length > 0" class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
              <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                  <th class="px-6 py-3">Aset</th>
                  <th class="px-6 py-3">User</th>
                  <th class="px-6 py-3">Tgl Penugasan</th>
                  <th class="px-6 py-3">Tgl Kembali</th>
                  <th class="px-6 py-3">Status</th>
                  <th class="px-6 py-3">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="assignment in assignments.data" :key="assignment.id" class="border-b hover:bg-gray-50">
                  <td class="px-6 py-4 font-medium text-gray-900">{{ assignment.asset?.asset_code }}</td>
                  <td class="px-6 py-4">{{ assignment.user?.name || '-' }}</td>
                  <td class="px-6 py-4">{{ assignment.assigned_at }}</td>
                  <td class="px-6 py-4">{{ assignment.returned_at || '-' }}</td>
                  <td class="px-6 py-4">
                    <span :class="statusBadge(assignment.status)">{{ assignment.status }}</span>
                  </td>
                  <td class="px-6 py-4 flex gap-2">
                    <Link :href="route('asset-assignments.show', assignment.id)" class="text-green-600 hover:text-green-900">Detail</Link>
                    <Link :href="route('asset-assignments.edit', assignment.id)" class="text-blue-600 hover:text-blue-900">Edit</Link>
                    <button @click="deleteAssignment(assignment.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="p-6 text-center text-gray-500">Belum ada penugasan.</div>
        </div>

        <div v-if="assignments.links && assignments.links.length > 3" class="mt-4 flex justify-center gap-2">
          <template v-for="link in assignments.links" :key="link.label">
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
  assignments: Object,
  flash: Object,
});

const deleteAssignment = (id) => {
  if (confirm('Hapus penugasan ini?')) {
    router.delete(route('asset-assignments.destroy', id));
  }
};
</script>