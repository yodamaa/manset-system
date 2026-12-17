<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import StatCard from '@/Components/App/StatCard.vue';
import FlashSnackbar from '@/Components/App/FlashSnackbar.vue';

const page = usePage();
const stats = page.props.stats ?? {};
const recentAssets = page.props.recent_assets ?? [];
const recentAssignments = page.props.recent_assignments ?? [];
</script>

<template>
  <MaterioLayout>
    <Head title="Dashboard" />
    <PageHeader title="Dashboard" subtitle="Ringkasan aset, penugasan, maintenance, dan pengadaan" />
    <FlashSnackbar />

    <div class="pa-6">
      <VRow>
        <!-- Stat Cards -->
        <VCol cols="12" sm="6" lg="3">
          <StatCard label="Total Aset" :value="String(stats?.total_assets ?? 0)" icon="ri-archive-2-line" color="primary" />
        </VCol>
        <VCol cols="12" sm="6" lg="3">
          <StatCard label="Aset Available" :value="String(stats?.available_assets ?? 0)" icon="ri-checkbox-circle-line" color="success" />
        </VCol>
        <VCol cols="12" sm="6" lg="3">
          <StatCard label="Aset Assigned" :value="String(stats?.assigned_assets ?? 0)" icon="ri-radio-box-line" color="info" />
        </VCol>
        <VCol cols="12" sm="6" lg="3">
          <StatCard label="Under Maintenance" :value="String(stats?.maintenance_assets ?? 0)" icon="ri-tools-line" color="warning" />
        </VCol>

        <!-- Recent Assets & Assignments -->
        <VCol cols="12" md="6" v-if="recentAssets.length > 0">
          <VCard title="Aset Terbaru">
            <VCardText>
              <VList>
                <VListItem v-for="asset in recentAssets" :key="asset.id" :title="asset.name" :subtitle="asset.asset_code" />
              </VList>
            </VCardText>
          </VCard>
        </VCol>

        <VCol cols="12" md="6" v-if="recentAssignments.length > 0">
          <VCard title="Penugasan Terbaru">
            <VCardText>
              <VList>
                <VListItem v-for="assignment in recentAssignments" :key="assignment.id" :title="assignment.asset_code" :subtitle="assignment.user_name" />
              </VList>
            </VCardText>
          </VCard>
        </VCol>
      </VRow>
    </div>
  </MaterioLayout>
</template>
