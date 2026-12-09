<template>
  <AuthenticatedLayout>
    <Head title="Edit Log Maintenance" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Log Maintenance</h2>
    </template>

    <div class="py-6">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="submitForm">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Aset</label>
              <input type="text" :value="log.asset?.asset_code" disabled class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100" />
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Tgl Maintenance *</label>
                <input v-model="form.maintenance_date" type="date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Tipe *</label>
                <select v-model="form.maintenance_type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                  <option value="preventive">Preventive</option>
                  <option value="corrective">Corrective</option>
                  <option value="emergency">Emergency</option>
                  <option value="calibration">Calibration</option>
                  <option value="inspection">Inspection</option>
                </select>
              </div>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Deskripsi Pekerjaan *</label>
              <textarea v-model="form.work_description" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Rincian pekerjaan..."></textarea>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Tindakan Dilakukan</label>
              <textarea v-model="form.action_taken" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Sparepart Digunakan</label>
              <input v-model="form.parts_used" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Nama Teknisi/Vendor</label>
                <input v-model="form.technician_name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Biaya Aktual</label>
                <input v-model="form.actual_cost" type="number" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
              </div>
            </div>

            <div class="flex justify-end gap-2">
              <Link :href="route('maintenance-logs.index')" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</Link>
              <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Perbarui</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Head, useForm, Link  } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  log: Object,
  errors: Object,
  assets: Array,
});

const form = useForm({
  maintenance_date: props.log.maintenance_date,
  maintenance_type: props.log.maintenance_type,
  work_description: props.log.work_description,
  action_taken: props.log.action_taken,
  parts_used: props.log.parts_used,
  technician_name: props.log.technician_name,
  actual_cost: props.log.actual_cost,
});

const submitForm = () => {
  form.patch(route('maintenance-logs.update', props.log.id));
};
</script>