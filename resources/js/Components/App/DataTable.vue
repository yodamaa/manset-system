<script setup>
import { computed } from 'vue'
import { VDataTableServer } from 'vuetify/components'

const props = defineProps({
  paginator: {
    type: Object,
    default: () => ({ data: [], total: 0, current_page: 1, last_page: 1, per_page: 10 }),
  },
  headers: { type: Array, default: () => [] },
  searchValue: { type: String, default: '' },
  loading: { type: Boolean, default: false },
})

const emit = defineEmits(['search', 'page', 'update:searchValue'])

const slug = (s) => String(s || '')
  .toLowerCase()
  .trim()
  .replace(/[^a-z0-9]+/g, '_')
  .replace(/^_|_$/g, '')

const normalizedHeaders = computed(() => props.headers.map((h) => {
  const title = h.title ?? h.text ?? ''
  let key = h.key ?? h.value
  if (!key) key = slug(title) === 'aksi' ? 'actions' : slug(title)
  return { title, key, align: h.align || 'start', sortable: h.sortable ?? false }
}))

const items = computed(() => props.paginator?.data ?? [])
const page = computed(() => props.paginator?.current_page ?? 1)
const perPage = computed(() => props.paginator?.per_page ?? 10)
const total = computed(() => props.paginator?.total ?? 0)

const onOptions = (opts) => {
  if (opts.page && opts.page !== page.value) emit('page', opts.page)
}

const onSearchInput = (v) => emit('update:searchValue', v)
const updateSearch = (v) => emit('update:searchValue', v)
</script>

<template>
  <VDataTableServer
    :headers="normalizedHeaders"
    :items="items"
    :items-length="total"
    :items-per-page="perPage"
    :page="page"
    :loading="loading"
    :search="searchValue"
    @update:options="onOptions"
  >
    <template #top>
      <div class="d-flex align-center ga-2 pa-2">
        <VTextField
          :model-value="searchValue"
          label="Cari"
          density="compact"
          hide-details
          clearable
          @update:model-value="updateSearch"
          @keyup.enter="emit('search')"
        />
        <VBtn color="primary" @click="emit('search')">Cari</VBtn>
        <VSpacer />
        <slot name="toolbar" />
      </div>
    </template>

    <template v-for="(_, name) in $slots" #[name]="slotProps">
      <slot v-if="name !== 'top' && name !== 'toolbar'" :name="name" v-bind="slotProps || {}" />
    </template>

    <template #no-data>
      <div class="pa-4 text-medium-emphasis">Tidak ada data</div>
    </template>
  </VDataTableServer>
</template>
