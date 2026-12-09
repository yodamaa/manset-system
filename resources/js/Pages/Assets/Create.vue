<template>
  <AuthenticatedLayout>
    <Head title="Tambah Aset" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Aset</h2>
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
                <input v-model="form.purchase_date" type="date" placeholder="Tgl Pembelian" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <input v-model="form.purchase_price" type="number" placeholder="Harga Pembelian" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <input v-model="form.warranty_period" type="number" placeholder="Masa Garansi (bulan)" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                <input v-model="form.warranty_expiry_date" type="date" placeholder="Tgl Kadaluarsa Garansi" class="rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
              </div>
            </div>

            <!-- Status -->
            <div class="mb-6">
              <h3 class="text-lg font-semibold mb-4">Status & Kondisi</h3>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Kondisi *</label>
                  <select v-model="form.condition" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="new">New</option>
                    <option value="good">Good</option>
                    <option value="fair">Fair</option>
                    <option value="poor">Poor</option>
                    <option value="damaged">Damaged</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Status *</label>
                  <select v-model="form.status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="available">Available</option>
                    <option value="assigned">Assigned</option>
                    <option value="under_maintenance">Under Maintenance</option>
                    <option value="retired">Retired</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Files -->
            <div class="mb-6">
              <h3 class="text-lg font-semibold mb-4">Media</h3>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Foto</label>
                  <input type="file" @change="form.photos = $event.target.files" multiple accept="image/*" class="mt-1 block w-full" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Lampiran (Invoice, Manual, dll)</label>
                  <input type="file" @change="form.attachments = $event.target.files" multiple class="mt-1 block w-full" />
                </div>
              </div>
            </div>

            <!-- Description -->
            <div class="mb-6">
              <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
              <textarea v-model="form.description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2">
              <Link :href="route('assets.index')" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</Link>
              <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan</button>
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
  categories: Array,
  locations: Array,
  departments: Array,
  users: Array,
  errors: Object,
});

const form = useForm({
  name: '',
  category_id: null,
  location_id: null,
  department_id: null,
  brand_manufacturer: '',
  model_type: '',
  serial_number: '',
  purchase_date: '',
  purchase_price: '',
  supplier: '',
  warranty_period: '',
  warranty_expiry_date: '',
  condition: 'good',
  status: 'available',
  description: '',
  photos: null,
  attachments: null,
});

const submitForm = () => {
  form.post(route('assets.store'), {
    preserveScroll: true,
  });
};
</script>