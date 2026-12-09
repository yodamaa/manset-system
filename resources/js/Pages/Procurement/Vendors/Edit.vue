<template>
  <AuthenticatedLayout>
    <Head title="Edit Vendor" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Vendor</h2>
    </template>
    <div class="py-6">
      <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="form.patch(route('vendors.update', vendor.id))">
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Kode *</label><input v-model="form.code" required class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Nama *</label><input v-model="form.name" required class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Tipe</label><input v-model="form.type" class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Kontak Person</label><input v-model="form.contact_person" class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Phone</label><input v-model="form.phone" class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Email</label><input v-model="form.email" type="email" class="mt-1 block w-full rounded-md border-gray-300" /></div>
            <div class="mb-4"><label class="block text-sm font-medium text-gray-700">Status</label><select v-model="form.status" class="mt-1 block w-full rounded-md border-gray-300"><option value="active">Active</option><option value="inactive">Inactive</option><option value="blacklisted">Blacklisted</option></select></div>
            <div class="flex justify-end gap-2"><Link :href="route('vendors.index')" class="px-4 py-2 border rounded">Batal</Link><button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Perbarui</button></div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
<script setup>
import { Head, useForm, Link  } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
const props = defineProps({ vendor: Object });
const form = useForm({ code: props.vendor.code, name: props.vendor.name, type: props.vendor.type, contact_person: props.vendor.contact_person, phone: props.vendor.phone, email: props.vendor.email, website: props.vendor.website, address: props.vendor.address, tax_id: props.vendor.tax_id, notes: props.vendor.notes, status: props.vendor.status });
</script>