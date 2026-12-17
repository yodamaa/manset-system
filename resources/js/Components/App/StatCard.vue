<script setup>
defineProps({
  label: { type: String, default: '' },
  title: { type: String, default: '' },
  value: { type: [String, Number], default: 0 },
  subtitle: { type: String, default: '' },
  icon: { type: String, default: 'ri-line-chart-line' },
  color: { type: String, default: 'primary' },
})
</script>

<template>
  <VCard class="pa-2" :color="color" variant="tonal">
    <VCardText class="d-flex align-center justify-space-between">
      <div>
        <div class="text-body-2 text-medium-emphasis">{{ label || title }}</div>
        <div class="text-h5 font-weight-medium">{{ value }}</div>
        <div v-if="subtitle" class="text-caption text-medium-emphasis">{{ subtitle }}</div>
      </div>
      <VIcon :icon="icon" size="32" :color="color" />
    </VCardText>
  </VCard>
</template>
