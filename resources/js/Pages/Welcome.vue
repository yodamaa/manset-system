<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashSnackbar from '@/Components/App/FlashSnackbar.vue';

const page = usePage();
</script>

<template>
  <MaterioLayout>
    <Head title="Beranda" />
    <PageHeader title="Selamat Datang" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center py-12">
          <VCard elevation="2">
            <VCardTitle>Selamat Datang di MANSET</VCardTitle>
            <VCardText>
              Aplikasi manajemen aset kantor. Silakan mulai dengan memasukkan data aset atau mengecek status inventaris.
            </VCardText>
            <VCardActions class="justify-center">
              <Link href="/dashboard" class="text-blue-600 hover underline font-medium">Menuju Dashboard</Link>
            </VCardActions>
          </VCard>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
