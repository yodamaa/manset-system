<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: '' },
  actions: { type: Array, default: () => [] },
})

const variantOf = (v) => {
  if (v === 'primary') return 'flat'
  if (v === 'outline') return 'outlined'
  return 'tonal'
}
</script>

<template>
  <div class="d-flex flex-wrap align-center justify-space-between ga-4 pa-4">
    <div>
      <h1 class="text-h5 font-weight-medium">{{ title }}</h1>
      <p v-if="subtitle" class="text-body-2 text-medium-emphasis mt-1">{{ subtitle }}</p>
    </div>
    <div class="d-flex align-center ga-2">
      <slot name="actions" />
      <template v-for="(action, i) in actions" :key="i">
        <VBtn
          v-if="action.action"
          :color="action.variant === 'primary' ? 'primary' : undefined"
          :variant="variantOf(action.variant)"
          @click="action.action"
        >
          {{ action.label }}
        </VBtn>
        <Link v-else :href="action.to">
          <VBtn
            :color="action.variant === 'primary' ? 'primary' : undefined"
            :variant="variantOf(action.variant)"
          >
            {{ action.label }}
          </VBtn>
        </Link>
      </template>
    </div>
  </div>
</template>
