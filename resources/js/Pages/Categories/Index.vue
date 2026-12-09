<template>
  <AuthenticatedLayout>
    <Head title="Manajemen Kategori" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Manajemen Kategori
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Flash Messages -->
        <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
          {{ $page.props.flash?.success }}
        </div>

        <!-- Header dengan Tombol Tambah -->
        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-lg font-semibold text-gray-900">Daftar Kategori</h3>
          <Link
            :href="route('categories.create')"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
          >
            + Tambah Kategori
          </Link>
        </div>

        <!-- Tabel Kategori -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div v-if="categories.data.length > 0" class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
              <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                  <th scope="col" class="px-6 py-3">Kode Kategori</th>
                  <th scope="col" class="px-6 py-3">Nama</th>
                  <th scope="col" class="px-6 py-3">Depreciation Rate</th>
                  <th scope="col" class="px-6 py-3">Jumlah Aset</th>
                  <th scope="col" class="px-6 py-3">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="category in categories.data" :key="category.id" class="border-b hover:bg-gray-50">
                  <td class="px-6 py-4 font-medium text-gray-900">{{ category.category_code }}</td>
                  <td class="px-6 py-4">{{ category.name }}</td>
                  <td class="px-6 py-4">{{ category.depreciation_rate }}%</td>
                  <td class="px-6 py-4">{{ category.assets_count }}</td>
                  <td class="px-6 py-4 flex gap-2">
                    <Link
                      :href="route('categories.edit', category.id)"
                      class="text-blue-600 hover:text-blue-900"
                    >
                      Edit
                    </Link>
                    <button
                      @click="deleteCategory(category.id)"
                      class="text-red-600 hover:text-red-900"
                    >
                      Hapus
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="p-6 text-center text-gray-500">
            Tidak ada kategori. <Link :href="route('categories.create')" class="text-blue-600">Buat yang baru</Link>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="categories.links" class="mt-4 flex justify-center gap-2">
                    <template v-for="link in categories.links" :key="link.label">
            <Link v-if="link.url" :href="link.url" :class="['px-3 py-2 text-sm border rounded', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50']" v-html="link.label" />
            <span v-else :class="['px-3 py-2 text-sm border rounded text-gray-400']" v-html="link.label" />
          </template>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { usePage, router } from '@inertiajs/vue3';

defineProps({
  categories: Object,
});

const deleteCategory = (id) => {
  if (confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
    router.delete(route('categories.destroy', id));
  }
};
</script>
