<template>
  <AuthenticatedLayout>
    <Head title="Ubah Lokasi" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Ubah Lokasi
      </h2>
    </template>

    <div class="py-6">
      <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="submitForm">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Kode Lokasi *</label>
              <input v-model="form.code" type="text" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
              <span v-if="errors.code" class="text-sm text-red-600">{{ errors.code }}</span>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Nama Lokasi *</label>
              <input v-model="form.name" type="text" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
              <span v-if="errors.name" class="text-sm text-red-600">{{ errors.name }}</span>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
              <textarea v-model="form.description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Parent Lokasi</label>
              <select v-model="form.parent_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">-- Tanpa Parent --</option>
                <option v-for="parent in parents" :key="parent.id" :value="parent.id">
                  {{ parent.code }} - {{ parent.name }}
                </option>
              </select>
            </div>

            <div class="flex justify-end gap-2">
              <Link :href="route('locations.index')" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</Link>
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
  location: Object,
  parents: Object,
  errors: Object,
});

const form = useForm({
  code: props.location.code,
  name: props.location.name,
  description: props.location.description,
  parent_id: props.location.parent_id,
});

const submitForm = () => {
  form.patch(route('locations.update', props.location.id));
};
</script>