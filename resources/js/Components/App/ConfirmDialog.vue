<script setup>
import { usePage, router } from '@inertiajs/vue3'
import { ref } from 'vue'

const isOpen = ref(false)
const resolve = ref(null)

const open = (message) => {
  isOpen.value = true
  resolve.value = null
}

const close = () => {
  isOpen.value = false
}

const accept = () => {
  resolve.value && resolve.value(true)
  close()
}

const cancel = () => {
  resolve.value && resolve.value(false)
  close()
}

watch(isOpen, (val) => {
  if (!val) {
    resolve.value = null
  }
})
</script>

<template>
  <v-dialog v-model="isOpen" max-width="290">
    <v-card>
      <v-card-title>
        <span class="headline">Konfirmasi</span>
      </v-card-title>

      <v-card-text>
        <p>{{ message }}</p>
      </v-card-text>

      <v-card-actions>
        <v-btn
          text
          color="blue"
          @click="cancel"
        >
          Batal
        </v-btn>
        <v-btn
          text
          color="green"
          @click="accept"
        >
          Ya
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>
