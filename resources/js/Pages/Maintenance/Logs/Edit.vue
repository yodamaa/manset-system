<script setup>
import { defineProps } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FormCard from '@/components/App/FormCard.vue';
import FormActions from '@/components/App/FormActions.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';

const props = defineProps({ log: Object });
const page = usePage();
const assets = page.props.assets ?? [];
const schedules = page.props.schedules ?? [];

const form = useForm({
    asset_id: props.log.asset_id,
    schedule_id: props.log.schedule_id,
    vendor_name: props.log.vendor_name,
    maintenance_date: props.log.maintenance_date,
    work_description: props.log.work_description,
    action_taken: props.log.action_taken,
    actual_cost: props.log.actual_cost,
    status: props.log.status,
});
</script>

<template>
  <MaterioLayout>
    <Head title="Ubah Log Maintenance" />
    <PageHeader title="Ubah Log Maintenance" :actions="[
      { label: 'Batal', to: route('maintenance.logs.index'), variant: 'tonal' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200 p-6">
          <FormCard title="Detail Log">
            <VRow>
              <VCol cols="12">
                <VSelect :items="assets" item-label="name" item-value="id" label="Aset" required />
              </VCol>
              <VCol cols="12">
                <VSelect :items="schedules" item-label="id" item-value="id" label="Jadwal Terkait" clearable />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.vendor_name" label="Nama Vendor" />
              </VCol>
              <VCol cols="12">
                <VTextField v-model="form.maintenance_date" label="Tanggal" type="date" required />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VTextarea v-model="form.work_description" label="Deskripsi Pekerjaan" />
              </VCol>
              <VCol cols="12">
                <VTextarea v-model="form.action_taken" label="Tindakan Diambil" />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.actual_cost" label="Biaya Aktual" />
              </VCol>
            </VRow>
          </FormCard>

          <FormActions :cancel-href="route('maintenance.logs.index')" @submit="form.patch(route('maintenance.logs.update', log.id))">
            <template #actions>
              <VBtn type="submit">Perbarui</VBtn>
            </template>
          </FormActions>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
