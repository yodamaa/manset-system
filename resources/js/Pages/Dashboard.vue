<script setup>
import { Head } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import StatCard from '@/components/App/StatCard.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';

const page = usePage();

// Stats from Inertia props
const stats = page.props.stats ?? {};
const recentAssets = page.props.recent_assets ?? [];
const recentAssignments = page.props.recent_assignments ?? [];
</script>

<template>
  <MaterioLayout>
    <Head title="Dashboard" />
    <PageHeader title="Dashboard" subtitle="Ringkasan aset, penugasan, maintenance, dan pengadaan" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Stat Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <StatCard label="Total Aset" :value="String(stats?.total_assets ?? 0)" icon="ri-archive-2-line" color="primary" />
          <StatCard label="Aset Available" :value="String(stats?.available_assets ?? 0)" icon="ri-checkbox-circle-line" color="success" />
          <StatCard label="Aset Assigned" :value="String(stats?.assigned_assets ?? 0)" icon="ri-radio-box-line" color="info" />
          <StatCard label="Under Maintenance" :value="String(stats?.maintenance_assets ?? 0)" icon="ri-tools-line" color="warning" />
        </div>

        <!-- Recent Assets & Assignments -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div v-if="recentAssets.length > 0" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <h3 class="text-sm font-medium text-slate-500 mb-2">Aset Terbaru</h3>
            <ul class="space-y-1 text-sm">
              <li v-for="asset in recentAssets" :key="asset.id">{{ asset.asset_code }} - {{ asset.name }}</li>
            </ul>
          </div>

          <div v-if="recentAssignments.length > 0" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <h3 class="text-sm font-medium text-slate-500 mb-2">Penugasan Terbaru</h3>
            <ul class="space-y-1 text-sm">
              <li v-for="assignment in recentAssignments" :key="assignment.id">{{ assignment.asset_code }} - {{ assignment.user_name }}</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>