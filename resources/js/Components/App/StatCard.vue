<script setup>
defineProps({
  title: {
    type: String,
    required: true,
  },
  value: {
    type: String,
    required: true,
  },
  subtitle: {
    type: String,
    default: '',
  },
  icon: {
    type: String,
    default: 'ri-trend-line-2-line',
  },
  color: {
    type: String,
    default: 'primary',
  },
})
</script>

<template>
  <v-card
    class="pa-4 fill-height"
    elevation="2"
    :color="color"
    outlined
  >
    <v-card-title>
      <v-row>
        <v-col cols="12">
          <span class="headline pb-3">{{ value }}</span>
          <v-subtitle-text class="caption">{{ subtitle }}</v-subtitle-text>
        </v-col>
        <v-col cols="12">
          <v-icon right>{{ icon }}</v-icon>
        </v-col>
      </v-row>
    </v-card-title>
  </v-card>
</template>
