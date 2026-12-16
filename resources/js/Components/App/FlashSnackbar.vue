<script setup>
import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()
const flash = computed(() => page.props.flash)
</script>

<template>
  <v-snackbar
    v-if="flash.value"
    color="success"
    multi-line
  >
    {{ flash.value.message }}
  </v-snackbar>
</template>
