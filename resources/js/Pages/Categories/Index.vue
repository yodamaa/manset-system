<template>
  <AuthenticatedLayout>
    <Head title="Manajemen Kategori" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Manajemen Kategori
      </h2>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Flash Messages -->
        <div v-if="$page.props.flash?.success" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
          {{ $page.props.flash?.success }}
        </div>

        <!-- Header dengan Tombol Tambah -->
        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-base font-semibold text-slate-800">Daftar Kategori</h3>
          <Link
            :href="route('categories.create')"
            class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition"
          >
            + Tambah Kategori
          </Link>
        </div>

        <!-- Tabel Kategori -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
          <div v-if="categories.data.length > 0" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
              <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <tr>
                  <th scope="col" class="px-5 py-3.5 text-left">Kode Kategori</th>
                  <th scope="col" class="px-5 py-3.5 text-left">Nama</th>
                  <th scope="col" class="px-5 py-3.5 text-left">Depreciation Rate</th>
                  <th scope="col" class="px-5 py-3.5 text-left">Jumlah Aset</th>
                  <th scope="col" class="px-5 py-3.5 text-left">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="category in categories.data" :key="category.id" class="border-b border-slate-100 hover:bg-slate-50/70 transition-colors">
                  <td class="px-5 py-3.5 font-medium text-slate-900 whitespace-nowrap">{{ category.category_code }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ category.name }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ category.depreciation_rate }}%</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ category.assets_count }}</td>
                  <td class="px-5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                    <Link
                      :href="route('categories.edit', category.id)"
                      class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-blue-700 hover:bg-blue-50"
                    >
                      Edit
                    </Link>
                    <button
                      @click="deleteCategory(category.id)"
                      class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50"
                    >
                      Hapus
                    </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="px-6 py-12 text-center text-sm text-slate-500">
            Tidak ada kategori. <Link :href="route('categories.create')" class="font-medium text-blue-600 hover:text-blue-700">Buat yang baru</Link>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="categories.links" class="mt-4 flex justify-center gap-2">
                    <template v-for="link in categories.links" :key="link.label">
            <Link v-if="link.url" :href="link.url" :class="['px-3 py-2 text-sm border rounded-lg', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50']" v-html="link.label" />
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
