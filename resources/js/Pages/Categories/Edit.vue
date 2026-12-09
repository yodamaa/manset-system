<template>
  <AuthenticatedLayout>
    <Head title="Ubah Kategori Aset" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Ubah Kategori Aset
      </h2>
    </template>

    <div class="py-6">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="submitForm">
            <!-- Kode Kategori -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Kode Kategori *</label>
              <input
                v-model="form.category_code"
                type="text"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                placeholder="Contoh: COMP, FURN, ELC"
              />
              <span v-if="errors.category_code" class="text-sm text-red-600">{{ errors.category_code }}</span>
            </div>

            <!-- Nama Kategori -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Nama Kategori *</label>
              <input
                v-model="form.name"
                type="text"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                placeholder="Contoh: Komputer, Furnitur"
              />
              <span v-if="errors.name" class="text-sm text-red-600">{{ errors.name }}</span>
            </div>

            <!-- Depreciation Rate -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Depreciation Rate (%) *</label>
              <input
                v-model="form.depreciation_rate"
                type="number"
                step="0.01"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                placeholder="Contoh: 20.00"
              />
              <span v-if="errors.depreciation_rate" class="text-sm text-red-600">{{ errors.depreciation_rate }}</span>
            </div>

            <!-- Deskripsi -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
              <textarea
                v-model="form.description"
                rows="3"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                placeholder="Deskripsi kategori..."
              ></textarea>
              <span v-if="errors.description" class="text-sm text-red-600">{{ errors.description }}</span>
            </div>

            <!-- Aset terkait -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Jumlah Aset Terkait</label>
              <p class="mt-1 text-sm text-gray-500">{{ category.assets_count }}</p>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2">
              <Link
                :href="route('categories.index')"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50"
              >
                Batal
              </Link>
              <button
                type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
              >
                Perbarui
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
  category: Object,
  errors: Object,
});

const form = useForm({
  category_code: props.category.category_code,
  name: props.category.name,
  depreciation_rate: props.category.depreciation_rate,
  description: props.category.description,
});

const submitForm = () => {
  form.patch(route('categories.update', props.category.id));
};
</script>