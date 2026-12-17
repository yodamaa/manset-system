<script setup>
import VerticalNavLayout from '@layouts/components/VerticalNavLayout.vue'
import NavItems from '@/Layouts/layouts/components/NavItems.vue'
import UserProfile from '@/Layouts/layouts/components/UserProfile.vue'
import NavbarThemeSwitcher from '@/Layouts/layouts/components/NavbarThemeSwitcher.vue'
import ConfirmDialog from '@/Components/App/ConfirmDialog.vue'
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
  <ConfirmDialog />
</template>
