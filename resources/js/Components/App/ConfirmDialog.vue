<script setup>
import { confirmStore } from './confirmStore'

const store = confirmStore
</script>

<template>
  <VDialog
    :model-value="store.state.open"
    max-width="400"
    @update:model-value="(v) => { if (!v) store.cancel() }"
  >
    <VCard>
      <VCardTitle class="text-h6">{{ store.state.title }}</VCardTitle>
      <VCardText>{{ store.state.message }}</VCardText>
      <VCardActions>
        <VSpacer />
        <VBtn variant="text" @click="store.cancel()">Batal</VBtn>
        <VBtn color="primary" variant="flat" @click="store.accept()">Ya</VBtn>
      </VCardActions>
    </VCard>
  </VDialog>
</template>
