<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { usePage, router } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FormCard from '@/components/App/FormCard.vue';
import FormActions from '@/components/App/FormActions.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';

const page = usePage();
const assets = page.props.assets ?? [];
const users = page.props.users ?? [];

const form = useForm({
    asset_id: null,
    schedule_type: 'preventive',
    next_maintenance_date: '',
    frequency: 'monthly',
    maintenance_type: 'corrective',
    assigned_to: null,
    est_hours: null,
    est_cost: null,
    status: 'scheduled',
});
</script>

<template>
  <MaterioLayout>
    <Head title="Tambah Jadwal Maintenance" />
    <PageHeader title="Tambah Jadwal Maintenance" :actions="[
      { label: 'Batal', to: route('maintenance.schedules.index'), variant: 'tonal' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200 p-6">
          <FormCard title="Detail Jadwal">
            <VRow>
              <VCol cols="12">
                <VSelect :items="assets" item-label="name" item-value="id" label="Aset" required />
              </VCol>
              <VCol cols="12">
                <VSelect :items="[{ label: 'Preventive', value: 'preventive' }, { label: 'Corrective', value: 'corrective' }]" item-label="label" item-value="value" label="Tipe Maintenance" />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.next_maintenance_date" label="Jadwal Berikut" type="date" required />
              </VCol>
              <VCol cols="12">
                <VSelect :items="[{ label: 'Harian', value: 'daily' }, { label: 'Mingguan', value: 'weekly' }, { label: 'Bulan', value: 'monthly' }]" item-label="label" item-value="value" label="Frekuensi" />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VSelect :items="[{ label: 'Berbaik', value: 'baik' }, { label: 'Rusak Ringan', value: 'minor' }, { label: 'Rusak Berat', value: 'major' }]" item-label="label" item-value="value" label="Tipe Maintenance" />
              </VCol>
              <VCol cols="12">
                <VSelect :items="users" item-label="name" item-value="id" label="Diajukan Ke" clearable />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.est_hours" label="Estimasi Jam" type="number" />
              </VCol>
              <VCol cols="12">
                <VTextField v-model="form.est_cost" label="Estimasi Biaya" />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VSelect v-model="form.status" :items="[{ label: 'Scheduled', value: 'scheduled' }, { label: 'In Progress', value: 'in_progress' }, { label: 'Completed', value: 'completed' }]" item-label="label" item-value="value" />
              </VCol>
            </VRow>
          </FormCard>

          <FormActions :cancel-href="route('maintenance.schedules.index')" @submit="form.post(route('maintenance.schedules.store'))">
            <template #actions>
              <VBtn type="submit">Simpan</VBtn>
            </template>
          </FormActions>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
