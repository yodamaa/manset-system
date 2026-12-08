<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard Manajemen Aset
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                <!-- Stat Cards -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
                        <div class="text-sm font-medium text-gray-500">Total Aset</div>
                        <div class="text-2xl font-bold text-gray-900 mt-1">{{ stats.total_assets }}</div>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
                        <div class="text-sm font-medium text-gray-500">Aset Available</div>
                        <div class="text-2xl font-bold text-gray-900 mt-1">{{ stats.available_assets }}</div>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-indigo-500">
                        <div class="text-sm font-medium text-gray-500">Aset Assigned</div>
                        <div class="text-2xl font-bold text-gray-900 mt-1">{{ stats.assigned_assets }}</div>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-yellow-500">
                        <div class="text-sm font-medium text-gray-500">Under Maintenance</div>
                        <div class="text-2xl font-bold text-gray-900 mt-1">{{ stats.maintenance_assets }}</div>
                    </div>
                </div>

                <!-- Secondary Stats -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="text-sm font-medium text-gray-500">Nilai Aset Total</div>
                        <div class="text-xl font-bold text-gray-900 mt-1">Rp {{ Number(stats.total_value || 0).toLocaleString('id-ID') }}</div>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="text-sm font-medium text-gray-500">Pengadaan Pending</div>
                        <div class="text-xl font-bold text-gray-900 mt-1">{{ stats.pending_requests }}</div>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="text-sm font-medium text-gray-500">Maintenance Aktif</div>
                        <div class="text-xl font-bold text-gray-900 mt-1">{{ stats.active_maintenance }}</div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Aset Terbaru</h3>
                        <ul v-if="recentAssets.length > 0" class="divide-y divide-gray-200">
                            <li v-for="asset in recentAssets" :key="asset.id" class="py-3 flex justify-between">
                                <div>
                                    <span class="font-medium text-gray-900">{{ asset.asset_code }}</span> - {{ asset.name }}
                                </div>
                                <span class="text-sm text-gray-500">{{ asset.category?.name }}</span>
                            </li>
                        </ul>
                        <div v-else class="text-sm text-gray-500">Belum ada aset.</div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Penugasan Terbaru</h3>
                        <ul v-if="recentAssignments.length > 0" class="divide-y divide-gray-200">
                            <li v-for="assignment in recentAssignments" :key="assignment.id" class="py-3 flex justify-between">
                                <div>
                                    <span class="font-medium text-gray-900">{{ assignment.asset?.asset_code }}</span> ke {{ assignment.user?.name }}
                                </div>
                                <span class="text-sm text-gray-500">{{ assignment.assigned_at }}</span>
                            </li>
                        </ul>
                        <div v-else class="text-sm text-gray-500">Belum ada penugasan.</div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    recentAssets: Array,
    recentAssignments: Array,
    upcomingMaintenance: Array,
});
</script>