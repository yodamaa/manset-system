<template>
  <AuthenticatedLayout>
    <Head title="Ubah Departemen" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah Departemen</h2>
    </template>

    <div class="py-6">
      <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="submitForm">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Kode *</label>
              <input v-model="form.code" type="text" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
              <span v-if="errors.code" class="text-sm text-red-600">{{ errors.code }}</span>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Nama *</label>
              <input v-model="form.name" type="text" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
              <span v-if="errors.name" class="text-sm text-red-600">{{ errors.name }}</span>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Lokasi</label>
              <select v-model="form.location_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option :value="null">-- Pilih Lokasi --</option>
                <option v-for="loc in locations" :key="loc.id" :value="loc.id">{{ loc.code }} - {{ loc.name }}</option>
              </select>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Kepala Departemen</label>
              <select v-model="form.head_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option :value="null">-- Pilih Kepala --</option>
                <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }} ({{ user.email }})</option>
              </select>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
              <textarea v-model="form.description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
            </div>

            <div class="flex justify-end gap-2">
              <Link :href="route('departments.index')" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</Link>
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
  department: Object,
  locations: Object,
  users: Object,
  errors: Object,
});

const form = useForm({
  code: props.department.code,
  name: props.department.name,
  location_id: props.department.location_id,
  head_id: props.department.head_id,
  description: props.department.description,
});

const submitForm = () => {
  form.patch(route('departments.update', props.department.id));
};
</script>