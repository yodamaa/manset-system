<script setup>
import { ref, computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { VDataTableServer, VSelect, VTextField, VBtn } from 'vuetify/components'

const props = defineProps({
  columns: {
    type: Array,
    required: true,
  },
  url: {
    type: String,
    required: true,
  },
  search: {
    type: String,
    default: '',
  },
  perPageOptions: {
    type: Array,
    default: () => [10, 20, 50],
  },
})

const { data, fetch, setPage, setPerPage, error } = useDataTable({
  url,
  search,
  perPageOptions,
})

const columnsWithSearch = computed(() => props.columns.map(col => ({
  ...col,
  title: col.title,
  align: col.align || 'start',
  sortable: col.sortable || false,
})))
</script>

<template>
  <VDataTableServer
    :columns="columnsWithSearch"
    :items="data.value"
    :search="search"
    :pagination="{
      page: page.value,
      perPage: perPage.value,
    }"
    :options="{
      itemsPerPageOptions: perPageOptions,
    }"
  >
    <template #top>
      <v-text-field
        v-model="search"
        label="Cari"
        solo-density
        clearable
        class="mx-2"
      />
      <v-btn
        color="primary"
        @click="fetch"
        disabled="data.loading"
        class="mx-2"
      >
        Muat
      </v-btn>
    </template>

    <template #no-data>
      <v-alert variant="error" >Tidak ada data</v-alert>
    </template>
  </VDataTableServer>
</template>
