<template>
  <AuthenticatedLayout>
    <Head title="Buat Request Pengadaan" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Request Pengadaan</h2>
    </template>
    <div class="py-6">
      <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="form.post(route('procurement-requests.store'))">
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">No. Request *</label><input v-model="form.request_number" readonly class="mt-1 block w-full rounded-md border-gray-300" value="REQ-" /></div>
            <div class="grid grid-cols-2 gap-4 mb-4">
              <div><label class="block text-sm font-medium text-gray-700">Kategori *</label><select v-model="form.category_id" required class="mt-1 block w-full rounded-md border-gray-300"><option value="">-- Pilih --</option><option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option></select></div>
              <div><label class="block text-sm font-medium text-gray-700">Departemen *</label><select v-model="form.department_id" required class="mt-1 block w-full rounded-md border-gray-300"><option value="">-- Pilih --</option><option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option></select></div>
            </div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Judul *</label><input v-model="form.title" required class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Deskripsi *</label><textarea v-model="form.description" rows="3" required class="mt-1 block w-full rounded-md border-gray-300"></textarea></div>
            <div class="grid grid-cols-2 gap-4 mb-4">
              <div><label class="block text-sm font-medium text-gray-700">Jumlah *</label><input v-model="form.quantity" type="number" min="1" required class="mt-1 block w-full rounded-md border-gray-300" /></div>
              <div><label class="block text-sm font-medium text-gray-700">Satuan *</label><select v-model="form.unit_of_measure" required class="mt-1 block w-full rounded-md border-gray-300"><option value="pcs">Pcs</option><option value="unit">Unit</option><option value="set">Set</option><option value="hour">Hour</option></select></div>
            </div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Harga Perkiraan (Rp)</label><input v-model="form.estimated_unit_price" type="number" step="0.01" class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Prioritas *</label><select v-model="form.priority" required class="mt-1 block w-full rounded-md border-gray-300"><option value="low">Low</option><option value="medium">Medium</option><option value="high">High</option><option value="critical">Critical</option></select></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Tgl Dibutuhkan</label><input v-model="form.required_by" type="date" class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Alasan</label><textarea v-model="form.justification" rows="2" class="mt-1 block w-full rounded-md border-gray-300"></textarea></div>
            <div class="flex justify-end gap-2"><Link :href="route('procurement-requests.index')" class="px-4 py-2 border rounded">Batal</Link><button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Ajukan</button></div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
<script setup>
import { Head, useForm, Link  } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
const props = defineProps({ categories: Array, departments: Array });
const form = useForm({ request_number: 'REQ-', category_id: null, department_id: null, title: '', description: '', quantity: 1, unit_of_measure: 'pcs', estimated_unit_price: null, priority: 'medium', required_by: null, justification: '' });
</script>