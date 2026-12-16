<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
  <div class="auth-wrapper d-flex align-center justify-center pa-4">
    <VCard class="auth-card pa-4 pt-7" max-width="448" width="100%">
      <VCardItem class="justify-center">
        <Link href="/" class="d-flex align-center gap-3">
          <span class="font-weight-bold text-2xl text-uppercase">MANSET</span>
        </Link>
      </VCardItem>

      <VCardText>
        <slot />
      </VCardText>
    </VCard>
  </div>
</template>

<style lang="scss">
@use "@core/scss/template/pages/page-auth.scss";
</style>
