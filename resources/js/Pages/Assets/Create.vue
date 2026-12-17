<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { usePage, router } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FormCard from '@/Components/App/FormCard.vue';
import FormActions from '@/Components/App/FormActions.vue';
import FlashSnackbar from '@/Components/App/FlashSnackbar.vue';
import { useForm } from '@inertiajs/vue3';

const page = usePage();
const categories = page.props.categories ?? [];
const locations = page.props.locations ?? [];
const departments = page.props.departments ?? [];

const form = useForm({
    name: '',
    category_id: null,
    location_id: null,
    department_id: null,
    brand_manufacturer: null,
    model_type: null,
    serial_number: null,
    purchase_date: '',
    purchase_price: null,
    supplier: null,
    warranty_period: null,
    warranty_expiry_date: null,
    condition: 'new',
    status: 'available',
    photos: [],
    attachments: [],
});
</script>

<template>
  <MaterioLayout>
    <Head title="Tambah Aset" />
    <PageHeader title="Tambah Aset" :actions="[
      { label: 'Batal', to: route('assets.index'), variant: 'tonal' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <FormCard title="Informasi Dasar">
          <VRow>
            <VCol cols="12" sm="6">
              <VTextField v-model="form.name" label="Nama Aset *" type="text" required />
            </VCol>
            <VCol cols="12" sm="6">
              <VSelect :items="categories" item-label="name" item-value="id" label="Kategori" />
            </VCol>
          </VRow>
          <VRow>
            <VCol cols="12" sm="6">
              <VSelect :items="locations" item-label="name" item-value="id" label="Lokasi" />
            </VCol>
            <VCol cols="12" sm="6">
              <VSelect :items="departments" item-label="name" item-value="id" label="Departemen" />
            </VCol>
          </VRow>
          <VRow>
            <VCol cols="12">
              <VTextField v-model="form.serial_number" label="Serial Number" />
            </VCol>
          </VRow>
        </FormCard>

        <FormCard title="Detail">
          <VRow>
            <VCol cols="12" sm="6">
              <VTextField v-model="form.brand_manufacturer" label="Brand Manufacturer" />
            </VCol>
            <VCol cols="12" sm="6">
              <VTextField v-model="form.model_type" label="Model Type" />
            </VCol>
          </VRow>
          <VRow>
            <VCol cols="12">
              <VTextField v-model="form.purchase_date" label="Purchase Date" type="date" />
            </VCol>
            <VCol cols="12">
              <VTextField v-model="form.purchase_price" label="Purchase Price" />
            </VCol>
          </VRow>
          <VRow>
            <VCol cols="12">
              <VTextField v-model="form.supplier" label="Supplier" />
            </VCol>
          </VRow>
          <VRow>
            <VCol cols="12">
              <VSelect :items="[{ label: '1 tahun', value: '1' }, { label: '2 tahun', value: '2' }]" item-label="label" item-value="value" label="Warranty Period" />
            </VCol>
            <VCol cols="12">
              <VTextField v-model="form.warranty_expiry_date" label="Warranty Expiry Date" type="date" />
            </VCol>
          </VRow>
        </FormCard>

        <FormCard title="Kondisi & Status">
          <VRow>
            <VCol cols="12">
              <VSelect v-model="form.condition" :items="[{ label: 'New', value: 'new' }, { label: 'Good', value: 'good' }, { label: 'Fair', value: 'fair' }, { label: 'Poor', value: 'poor' }, { label: 'Damaged', value: 'damaged' }]" item-label="label" item-value="value" />
            </VCol>
            <VCol cols="12">
              <VSelect v-model="form.status" :items="[{ label: 'Available', value: 'available' }, { label: 'Assigned', value: 'assigned' }, { label: 'Under Maintenance', value: 'under_maintenance' }, { label: 'Retired', value: 'retired' }]" item-label="label" item-value="value" />
            </VCol>
          </VRow>
        </FormCard>

        <FormCard title="Foto & Dokumen">
          <VRow>
            <VCol cols="12">
              <VFileInput v-model="form.photos" accept="image/*" :max="5" label="Foto" />
            </VCol>
          </VRow>
          <VRow>
            <VCol cols="12">
              <VFileInput v-model="form.attachments" accept=".pdf,.doc,.docx,.jpg,.png" :max="3" label="Dokumen" />
            </VCol>
          </VRow>
        </FormCard>

        <FormActions :cancel-href="route('assets.index')" :processing="false" @submit="form.post(route('assets.store'), { preserveState: true, preserveScroll: true })">
          <template #actions>
            <VBtn type="submit" :loading="false">Simpan</VBtn>
            <Link :href="cancelHref" class="text-slate-600 hover underline">Batal</Link>
          </template>
        </FormActions>
      </div>
    </div>
  </MaterioLayout>
</template>