<template>
  <AuthenticatedLayout>
    <Head title="Tambah Vendor" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Vendor</h2>
    </template>
    <div class="py-6">
      <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="form.post(route('vendors.store'))">
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Kode *</label><input v-model="form.code" required class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Nama *</label><input v-model="form.name" required class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Tipe</label><input v-model="form.type" class="mt-1 block w-full rounded-md border-gray-300" placeholder="supplier, service, both" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Kontak Person</label><input v-model="form.contact_person" class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Phone</label><input v-model="form.phone" class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Email</label><input v-model="form.email" type="email" class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Status</label><select v-model="form.status" class="mt-1 block w-full rounded-md border-gray-300"><option value="active">Active</option><option value="inactive">Inactive</option><option value="blacklisted">Blacklisted</option></select></div>
            <div class="flex justify-end gap-2"><Link :href="route('vendors.index')" class="px-4 py-2 border rounded">Batal</Link><button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button></div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
<script setup>
import { Head, useForm, Link  } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
const form = useForm({ code:'', name:'', type:'', contact_person:'', phone:'', email:'', website:'', address:'', tax_id:'', notes:'', status:'active' });
</script>