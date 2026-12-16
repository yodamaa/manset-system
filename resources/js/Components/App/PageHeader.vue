<script setup>
defineProps({
  title: {
    type: String,
    required: true,
  },
  subtitle: {
    type: String,
    default: '',
  },
  actionLabel: {
    type: String,
    default: '',
  },
  actionHref: {
    type: String,
    default: '',
  },
})
</script>

<template>
  <v-row
    class="pa-4 fill-height"
    justify="space-between"
    align="center"
  >
    <v-col cols="3" md="4">
      <v-card
        class="elevation-2"
        outlined
        dark
        color="primary"
        vertical
      >
        <v-card-title>
          <span class="headline">{{ title }}</span>
        </v-card-title>
        <v-card-subtitle>
          {{ subtitle }}
        </v-card-subtitle>
      </v-card>
    </v-col>

    <v-col
      v-if="actionHref"
      cols="3" md="4"
      class="text-right"
    >
      <v-btn
        small
        :href="actionHref"
        target="_blank"
        depressed
        color="primary"
        :title="actionLabel"
      >
        {{ actionLabel }}
      </v-btn>
    </v-col>

    <v-col cols="6" md="4">
      <v-divider class="mx-2" />
    </v-col>
  </v-row>
</template>
