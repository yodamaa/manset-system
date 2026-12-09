<template>
  <AuthenticatedLayout>
    <Head title="Edit Jadwal Maintenance" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Jadwal Maintenance</h2>
    </template>

    <div class="py-6">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="submitForm">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Aset</label>
              <input type="text" :value="schedule.asset?.asset_code" disabled class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100" />
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Schedule Type *</label>
                <input v-model="form.schedule_type" type="text" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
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
                  <input v-model="form.frequency_value" type="number" required min="1" class="mt-1 block w-1/2 rounded-md border-gray-300 shadow-sm" />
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
                <input v-model="form.assigned_to" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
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

            <div class="flex justify-end gap-2">
              <Link :href="route('maintenance-schedules.index')" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</Link>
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
  schedule: Object,
  errors: Object,
});

const form = useForm({
  asset_id: props.schedule.asset_id,
  schedule_type: props.schedule.schedule_type,
  next_maintenance_date: props.schedule.next_maintenance_date,
  frequency_value: props.schedule.frequency_value,
  frequency_unit: props.schedule.frequency_unit,
  maintenance_type: props.schedule.maintenance_type,
  description: props.schedule.description,
  assigned_to: props.schedule.assigned_to,
  estimated_hours: props.schedule.estimated_hours,
  estimated_cost: props.schedule.estimated_cost,
  status: props.schedule.status,
  notes: props.schedule.notes,
});

const submitForm = () => {
  form.patch(route('maintenance-schedules.update', props.schedule.id));
};
</script>