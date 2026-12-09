<template>
  <AuthenticatedLayout>
    <Head title="Laporan" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan</h2>
    </template>
    <div class="py-6">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
          <Link :href="route('reports.assets')" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-blue-300 hover:shadow transition">
            <h3 class="text-base font-semibold text-slate-900">Laporan Aset</h3>
            <p class="mt-2 text-sm text-slate-500">Daftar aset, status, dan nilai.</p>
          </Link>
          <Link :href="route('reports.maintenance')" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-blue-300 hover:shadow transition">
            <h3 class="text-base font-semibold text-slate-900">Laporan Maintenance</h3>
            <p class="mt-2 text-sm text-slate-500">Riwayat perawatan dan biaya.</p>
          </Link>
          <Link :href="route('reports.depreciation')" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-blue-300 hover:shadow transition">
            <h3 class="text-base font-semibold text-slate-900">Laporan Depresiasi</h3>
            <p class="mt-2 text-sm text-slate-500">Nilai buku dan penyusutan aset.</p>
          </Link>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>