<script setup>
import VerticalNavSectionTitle from '@layouts/components/VerticalNavSectionTitle.vue'
import VerticalNavGroup from '@layouts/components/VerticalNavGroup.vue'
import VerticalNavLink from '@layouts/components/VerticalNavLink.vue'
</script>

<template>
  <VerticalNavLink
    :item="{
      title: 'Dashboard',
      href: route('dashboard'),
      icon: 'ri-home-smile-line',
    }"
  />
  <VerticalNavLink
    :item="{
      title: 'Aset',
      href: route('assets.index'),
      icon: 'ri-box-3-line',
    }"
  />
  <VerticalNavSectionTitle
    :item="{
      heading: 'Master Data',
    }"
  />
  <VerticalNavLink
    :item="{
      title: 'Kategori',
      href: route('categories.index'),
      icon: 'ri-tag-line',
    }"
  />
  <VerticalNavLink
    :item="{
      title: 'Lokasi',
      href: route('locations.index'),
      icon: 'ri-map-pin-line',
    }"
  />
  <VerticalNavLink
    :item="{
      title: 'Departemen',
      href: route('departments.index'),
      icon: 'ri-building-line',
    }"
  />
  <VerticalNavSectionTitle
    :item="{
      heading: 'Operasional',
    }"
  />
  <VerticalNavLink
    :item="{
      title: 'Penugasan',
      href: route('asset-assignments.index'),
      icon: 'ri-clipboard-line',
    }"
  />
  <VerticalNavLink
    :item="{
      title: 'Transfer',
      href: route('asset-transfers.index'),
      icon: 'ri-arrow-left-right-line',
    }"
  />
  <VerticalNavLink
    :item="{
      title: 'Maintenance',
      href: route('maintenance-schedules.index'),
      icon: 'ri-calendar-2-line',
    }"
  />
  <VerticalNavSectionTitle
    :item="{
      heading: 'Pengadaan',
    }"
  />
  <VerticalNavLink
    :item="{
      title: 'Vendor',
      href: route('vendors.index'),
      icon: 'ri-store-3-line',
    }"
  />
  <VerticalNavLink
    :item="{
      title: 'Purchase Order',
      href: route('purchase-orders.index'),
      icon: 'ri-shopping-cart-line',
    }"
  />
  <VerticalNavSectionTitle
    :item="{
      heading: 'Laporan',
    }"
  />
  <VerticalNavLink
    :item="{
      title: 'Laporan Aset',
      href: route('reports.index'),
      icon: 'ri-pie-chart-line',
    }"
  />
</template>