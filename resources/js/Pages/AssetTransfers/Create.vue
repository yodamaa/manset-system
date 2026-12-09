<template>
  <AuthenticatedLayout>
    <Head title="Buat Transfer Aset" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Buat Transfer Aset
      </h2>
    </template>

    <div class="py-6">
      <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="submitForm">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Aset *</label>
              <select v-model="form.asset_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option value="">-- Pilih Aset --</option>
                <option v-for="asset in assets" :key="asset.id" :value="asset.id">
                  {{ asset.asset_code }} - {{ asset.name }} (Lokasi: {{ asset.location?.name }}, Dept: {{ asset.department?.name }})
                </option>
              </select>
              <span v-if="errors.asset_id" class="text-sm text-red-600">{{ errors.asset_id }}</span>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Ke Lokasi</label>
              <select v-model="form.to_location_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option :value="null">-- Sama --</option>
                <option v-for="loc in locations" :key="loc.id" :value="loc.id">{{ loc.name }}</option>
              </select>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Ke Departemen</label>
              <select v-model="form.to_department_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option :value="null">-- Sama --</option>
                <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
              </select>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Tgl Transfer *</label>
              <input v-model="form.transfer_date" type="date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Alasan Transfer</label>
              <textarea v-model="form.transfer_reason" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>

            <div class="flex justify-end gap-2">
              <Link :href="route('asset-transfers.index')" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</Link>
              <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Transfer</button>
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
  locations: Object,
  departments: Object,
  errors: Object,
});

const form = useForm({
  asset_id: null,
  to_location_id: null,
  to_department_id: null,
  transfer_date: '',
  transfer_reason: '',
});

const submitForm = () => {
  form.post(route('asset-transfers.store'));
};
</script>