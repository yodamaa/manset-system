<template>
  <AuthenticatedLayout>
    <Head title="Buat Jadwal Maintenance" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Jadwal Maintenance</h2>
    </template>

    <div class="py-6">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="submitForm">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Aset *</label>
              <select v-model="form.asset_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option value="">-- Pilih Aset --</option>
                <option v-for="asset in assets" :key="asset.id" :value="asset.id">{{ asset.asset_code }} - {{ asset.name }}</option>
              </select>
              <span v-if="errors.asset_id" class="text-sm text-red-600">{{ errors.asset_id }}</span>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Schedule Type *</label>
                <input v-model="form.schedule_type" type="text" required placeholder="daily, weekly, monthly" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Maintenance Type *</label>
                <select v-model="form.maintenance_type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                  <option value="preventive">Preventive</option>
                  <option value="corrective">Corrective</option>
                  <option value="emergency">Emergency</option>
                  <option value="calibration">Calibration</option>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Next Maintenance Date *</label>
                <input v-model="form.next_maintenance_date" type="date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Frekuensi *</label>
                <div class="flex gap-2">
                  <input v-model="form.frequency_value" type="number" required min="1" class="mt-1 block w-1/2 rounded-md border-gray-300 shadow-sm" placeholder="30" />
                  <select v-model="form.frequency_unit" required class="mt-1 block w-1/2 rounded-md border-gray-300 shadow-sm">
                    <option value="days">Days</option>
                    <option value="weeks">Weeks</option>
                    <option value="months">Months</option>
                    <option value="years">Years</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Description</label>
              <textarea v-model="form.description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Assigned To</label>
                <input v-model="form.assigned_to" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="User/Team" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select v-model="form.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                  <option value="active">Active</option>
                  <option value="paused">Paused</option>
                  <option value="completed">Completed</option>
                  <option value="cancelled">Cancelled</option>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Estimated Hours</label>
                <input v-model="form.estimated_hours" type="number" step="0.5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Estimated Cost</label>
                <input v-model="form.estimated_cost" type="number" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
              </div>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Notes</label>
              <textarea v-model="form.notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>

            <div class="flex justify-end gap-2">
              <Link :href="route('maintenance-schedules.index')" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</Link>
              <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan</button>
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
  assets: Object,
  errors: Object,
});

const form = useForm({
  asset_id: null,
  schedule_type: 'monthly',
  next_maintenance_date: '',
  frequency_value: 30,
  frequency_unit: 'days',
  maintenance_type: 'preventive',
  description: '',
  assigned_to: '',
  estimated_hours: null,
  estimated_cost: null,
  status: 'active',
  notes: '',
});

const submitForm = () => {
  form.post(route('maintenance-schedules.store'));
};
</script>