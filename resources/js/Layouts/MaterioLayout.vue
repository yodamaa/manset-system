<script setup>
import VerticalNavLayout from '@layouts/components/VerticalNavLayout.vue'
import NavItems from '@/layouts/layouts/components/NavItems.vue'
import UserProfile from '@/layouts/layouts/components/UserProfile.vue'
import NavbarThemeSwitcher from '@/layouts/layouts/components/NavbarThemeSwitcher.vue'
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <VerticalNavLayout>
    <template #navbar="{ toggleVerticalOverlayNavActive }">
      <div class="d-flex h-100 align-center justify-space-between w-100">
        <div class="d-flex align-center cursor-pointer">
          <VIcon icon="ri-menu-line" @click="toggleVerticalOverlayNavActive" />
        </div>
        <div class="d-flex align-center gap-2">
          <NavbarThemeSwitcher />
          <UserProfile />
        </div>
      </div>
    </template>

    <template #vertical-nav-content>
      <NavItems />
    </template>

    <slot />
  </VerticalNavLayout>
</template>