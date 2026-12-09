<template>
  <AuthenticatedLayout>
    <Head :title="`Ubah Aset: ${asset.asset_code}`" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah Aset: {{ asset.asset_code }}</h2>
    </template>

    <div class="py-6">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
          <form @submit.prevent="submitForm" enctype="multipart/form-data">
            <!-- Basic Info -->
            <div class="mb-6">
              <h3 class="text-lg font-semibold mb-4">Informasi Dasar</h3>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Nama Aset *</label>
                  <input v-model="form.name" type="text" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                  <span v-if="errors.name" class="text-sm text-red-600">{{ errors.name }}</span>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Kategori</label>
                  <select v-model="form.category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option :value="null">-- Pilih --</option>
                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                  <select v-model="form.location_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option :value="null">-- Pilih --</option>
                    <option v-for="loc in locations" :key="loc.id" :value="loc.id">{{ loc.name }}</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Departemen</label>
                  <select v-model="form.department_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option :value="null">-- Pilih --</option>
                    <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Detail -->
            <div class="mb-6">
              <h3 class="text-lg font-semibold mb-4">Detail Aset</h3>
              <div class="grid grid-cols-2 gap-4">
                <input v-model="form.brand_manufacturer" type="text" placeholder="Brand/Pabrikan" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <input v-model="form.model_type" type="text" placeholder="Model/Tipe" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <input v-model="form.serial_number" type="text" placeholder="Nomor Seri" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <input v-model="form.supplier" type="text" placeholder="Supplier" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
              </div>
            </div>

            <!-- Purchase & Warranty -->
            <div class="mb-6">
              <h3 class="text-lg font-semibold mb-4">Pembelian & Garansi</h3>
              <div class="grid grid-cols-2 gap-4">
                <input v-model="form.purchase_date" type="date" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <input v-model="form.purchase_price" type="number" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <input v-model="form.warranty_period" type="number" placeholder="Masa Garansi (bulan)" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <input v-model="form.warranty_expiry_date" type="date" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
              </div>
            </div>

            <!-- Status -->
            <div class="mb-6">
              <h3 class="text-lg font-semibold mb-4">Status & Kondisi</h3>
              <div class="grid grid-cols-2 gap-4">
                <select v-model="form.condition" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                  <option value="new">New</option>
                  <option value="good">Good</option>
                  <option value="fair">Fair</option>
                  <option value="poor">Poor</option>
                  <option value="damaged">Damaged</option>
                </select>
                <select v-model="form.status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                  <option value="available">Available</option>
                  <option value="assigned">Assigned</option>
                  <option value="under_maintenance">Under Maintenance</option>
                  <option value="retired">Retired</option>
                </select>
              </div>
            </div>

            <!-- Description -->
            <div class="mb-6">
              <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
              <textarea v-model="form.description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>

            <div class="flex justify-end gap-2">
              <Link :href="route('assets.index')" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</Link>
              <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Perbarui</button>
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
  asset: Object,
  categories: Array,
  locations: Array,
  departments: Array,
  errors: Object,
});

const form = useForm({
  name: props.asset.name,
  category_id: props.asset.category_id,
  location_id: props.asset.location_id,
  department_id: props.asset.department_id,
  brand_manufacturer: props.asset.brand_manufacturer,
  model_type: props.asset.model_type,
  serial_number: props.asset.serial_number,
  purchase_date: props.asset.purchase_date,
  purchase_price: props.asset.purchase_price,
  supplier: props.asset.supplier,
  warranty_period: props.asset.warranty_period,
  warranty_expiry_date: props.asset.warranty_expiry_date,
  condition: props.asset.condition,
  status: props.asset.status,
  description: props.asset.description,
});

const submitForm = () => {
  form.patch(route('assets.update', props.asset.id));
};
</script>