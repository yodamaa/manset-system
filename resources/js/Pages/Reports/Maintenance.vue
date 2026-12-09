<template>
  <AuthenticatedLayout>
    <Head title="Laporan Maintenance" />
    <template #header><h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Maintenance</h2></template>
    <div class="py-6"><div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"><div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm text-center text-sm text-slate-500">Laporan maintenance akan tampil di sini.</div></div></div>
  </AuthenticatedLayout>
</template>
<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
</script>