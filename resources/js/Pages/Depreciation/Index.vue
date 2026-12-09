<template>
  <AuthenticatedLayout>
    <Head title="Depresiasi Aset" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Depresiasi Aset</h2>
    </template>
    <div class="py-6">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm text-center">
          <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-600">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" /></svg>
          </div>
          <h3 class="text-lg font-semibold text-slate-900">Modul Depresiasi</h3>
          <p class="mt-2 text-sm text-slate-500">Halaman depresiasi siap dihubungkan. Gunakan endpoint perhitungan depresiasi dari menu aksi saat data aset tersedia.</p>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
</script>