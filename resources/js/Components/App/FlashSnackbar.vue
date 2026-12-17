<script setup>
import { computed, ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()
const flash = computed(() => page.props.flash ?? {})
const message = computed(() => flash.value.success || flash.value.error || '')
const color = computed(() => (flash.value.error && !flash.value.success ? 'error' : 'success'))
const show = ref(false)

watch(message, (m) => {
  if (m) show.value = true
}, { immediate: true })
</script>

<template>
  <VSnackbar v-model="show" :color="color" :timeout="3000" location="top right">
    {{ message }}
  </VSnackbar>
</template>
