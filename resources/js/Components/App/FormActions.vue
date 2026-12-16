<script setup>
defineProps({
  submitLabel: {
    type: String,
    default: 'Simpan',
  },
  cancelHref: {
    type: String,
    default: '/',
  },
  processing: {
    type: Boolean,
    default: false,
  },
})
</script>

<template>
  <div class="d-flex align-center gap-4 pt-4">
    <v-btn
      depressed
      color="primary"
      type="submit"
      :loading="processing"
    >
      {{ submitLabel }}
    </v-btn>
    <v-btn
      text
      :href="cancelHref"
    >
      Batal
    </v-btn>
  </div>
</template>
