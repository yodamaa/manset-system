<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FormCard from '@/components/App/FormCard.vue';
import FormActions from '@/components/App/FormActions.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';

const page = usePage();
const users = page.props.users ?? [];
const departments = page.props.departments ?? [];
const categories = page.props.categories ?? [];

const form = useForm({
    request_number: '',
    user_id: null,
    department_id: null,
    category_id: null,
    priority: 'medium',
    description: '',
});
</script>

<template>
  <MaterioLayout>
    <Head title="Buat Request" />
    <PageHeader title="Buat Request Baru" :actions="[
      { label: 'Batal', to: route('requests.index'), variant: 'tonal' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200 p-6">
          <FormCard title="Detail Request">
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.request_number" label="No Request *" required />
              </VCol>
              <VCol cols="12">
                <VSelect :items="users" item-label="name" item-value="id" label="User" required />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VSelect :items="departments" item-label="name" item-value="id" label="Departemen" required />
              </VCol>
              <VCol cols="12">
                <VSelect :items="categories" item-label="name" item-value="id" label="Kategori" required />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VSelect v-model="form.priority" :items="[{ label: 'Low', value: 'low' }, { label: 'Medium', value: 'medium' }, { label: 'High', value: 'high' }]" item-label="label" item-value="value" label="Prioritas" />
              </VCol>
              <VCol cols="12">
                <VTextarea v-model="form.description" label="Deskripsi" />
              </VCol>
            </VRow>
          </FormCard>

          <FormActions :cancel-href="route('requests.index')" @submit="form.post(route('requests.store'))">
            <template #actions>
              <VBtn type="submit">Simpan</VBtn>
            </template>
          </FormActions>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
