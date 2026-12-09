<template>
  <AuthenticatedLayout>
    <Head title="Tambah Lokasi" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Tambah Lokasi
      </h2>
    </template>

    <div class="py-6">
      <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="submitForm">
            <!-- Kode Lokasi -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Kode Lokasi *</label>
              <input
                v-model="form.code"
                type="text"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                placeholder="Contoh: B01, L01, R01"
              />
              <span v-if="errors.code" class="text-sm text-red-600">{{ errors.code }}</span>
            </div>

            <!-- Nama Lokasi -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Nama Lokasi *</label>
              <input
                v-model="form.name"
                type="text"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                placeholder="Contoh: Gedung A, Lantai 1, Ruang Rapat 1"
              />
              <span v-if="errors.name" class="text-sm text-red-600">{{ errors.name }}</span>
            </div>

            <!-- Deskripsi -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
              <textarea
                v-model="form.description"
                rows="3"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                placeholder="Deskripsi lokasi..."
              ></textarea>
              <span v-if="errors.description" class="text-sm text-red-600">{{ errors.description }}</span>
            </div>

            <!-- Parent Lokasi -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Parent Lokasi</label>
              <select v-model="form.parent_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">-- Tanpa Parent --</option>
                <option v-for="parent in parents" :key="parent.id" :value="parent.id">
                  {{ parent.code }} - {{ parent.name }}
                </option>
              </select>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2">
              <Link
                :href="route('locations.index')"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50"
              >
                Batal
              </Link>
              <button
                type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
              >
                Simpan
              </button>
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
  parents: Object,
  errors: Object,
});

const form = useForm({
  code: '',
  name: '',
  description: '',
  parent_id: null,
});

const submitForm = () => {
  form.post(route('locations.store'));
};
</script>