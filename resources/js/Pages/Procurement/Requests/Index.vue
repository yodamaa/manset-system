<template>
  <AuthenticatedLayout>
    <Head title="Request Pengadaan" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Request Pengadaan</h2>
    </template>
    <div class="py-6">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-lg font-semibold text-slate-900">Daftar Request</h3>
          <Link :href="route('procurement-requests.create')" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">+ Buat Request</Link>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm text-center text-sm text-slate-500">
          Belum ada data request pengadaan.
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>